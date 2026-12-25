<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

final class AccountMigrationHistory
{
    private const PER_PAGE = 20;

    public static function page(PDO $db, int $userId, int $page): array
    {
        $result = ['rows' => [], 'page' => 1, 'pages' => 0];
        if ($userId < 1)
            return $result;

        $tables = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite'
            ? $db->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(PDO::FETCH_COLUMN)
            : $db->query('SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE()')->fetchAll(PDO::FETCH_COLUMN);
        $sources = [];
        if (in_array('zonely_migration_order_history', $tables, true)) {
            $sources[] = "SELECT 'order' AS kind, id AS record_id, '' AS source, CAST(id AS CHAR) AS reference_id,
                created_at AS occurred_at, NULL AS ends_at, state, currency, NULL AS amount, payload, NULL AS title
                FROM zonely_migration_order_history WHERE userid = ?";
        }
        if (in_array('zonely_migration_entitlement_history', $tables, true)) {
            $sources[] = "SELECT 'entitlement' AS kind, H.id AS record_id, '' AS source, CAST(H.source_product_id AS CHAR) AS reference_id,
                H.starts_at AS occurred_at, H.expires_at AS ends_at, H.state, NULL AS currency, NULL AS amount, NULL AS payload, P.name AS title
                FROM zonely_migration_entitlement_history H LEFT JOIN products P ON P.id = H.product_id WHERE H.userid = ?";
        }
        if (in_array('zonely_migration_external_orders', $tables, true)) {
            $sources[] = "SELECT 'external' AS kind, NULL AS record_id, source, source_order_id AS reference_id,
                CASE WHEN JSON_VALID(payload) THEN JSON_UNQUOTE(JSON_EXTRACT(payload, '$.createdAt')) ELSE NULL END AS occurred_at,
                NULL AS ends_at, NULL AS state, NULL AS currency, NULL AS amount, payload, NULL AS title
                FROM zonely_migration_external_orders WHERE userid = ?";
        }
        if (in_array('zonely_tebex_payment_history', $tables, true)) {
            $sources[] = "SELECT 'tebex' AS kind, NULL AS record_id, CAST(store_id AS CHAR) AS source, CAST(payment_id AS CHAR) AS reference_id,
                paid_at AS occurred_at, NULL AS ends_at, payment_status AS state, currency, amount, packages AS payload, NULL AS title
                FROM zonely_tebex_payment_history WHERE userid = ?";
        }
        if (in_array('zonely_migration_external_subscriptions', $tables, true)) {
            $sources[] = "SELECT 'subscription' AS kind, NULL AS record_id, source, source_subscription_id AS reference_id,
                CASE WHEN JSON_VALID(payload) THEN JSON_UNQUOTE(JSON_EXTRACT(payload, '$.createdAt')) ELSE NULL END AS occurred_at,
                NULL AS ends_at, NULL AS state, NULL AS currency, NULL AS amount, payload, NULL AS title
                FROM zonely_migration_external_subscriptions WHERE userid = ?";
        }
        $creditArchives = [
            'zonely_leaderos_credit_history' => 'LeaderOS',
            'zonely_crafter_credit_history' => 'Crafter',
            'zonely_azuriom_credit_history' => 'Azuriom',
            'zonely_migration_credit_history' => '',
        ];
        foreach ($creditArchives as $table => $provider) {
            if (in_array($table, $tables, true)) {
                $sources[] = "SELECT 'credit' AS kind, NULL AS record_id, source, event_key AS reference_id,
                    occurred_at, NULL AS ends_at, NULL AS state, NULL AS currency, NULL AS amount, payload, '$provider' AS title
                    FROM $table WHERE userid = ? AND kind = 'credit-top-up'";
            }
        }
        if (!$sources)
            return $result;

        $union = implode(' UNION ALL ', $sources);
        $parameters = array_fill(0, count($sources), $userId);
        $count = $db->prepare('SELECT COUNT(*) FROM (' . $union . ') AS history');
        $count->execute($parameters);
        $result['pages'] = (int) ceil((int) $count->fetchColumn() / self::PER_PAGE);
        if ($result['pages'] === 0)
            return $result;
        $result['page'] = min(max(1, $page), $result['pages']);
        $offset = ($result['page'] - 1) * self::PER_PAGE;
        $query = $db->prepare('SELECT * FROM (' . $union . ') AS history
            ORDER BY REPLACE(SUBSTR(occurred_at, 1, 19), \'T\', \' \') DESC, kind, source, reference_id DESC, record_id DESC
            LIMIT ' . self::PER_PAGE . ' OFFSET ' . $offset);
        $query->execute($parameters);
        $records = $query->fetchAll(PDO::FETCH_ASSOC);

        $sourceKeys = [];
        $recordIds = array_values(array_column(array_filter($records, static fn(array $row): bool => $row['kind'] === 'order'), 'record_id'));
        $lookup = in_array('zonely_migration_ids', $tables, true);
        if ($lookup && $recordIds) {
            $mapping = $db->prepare("SELECT target_id, source, source_key FROM zonely_migration_ids
                WHERE target_table = 'zonely_migration_order_history' AND target_id IN (" . self::placeholders($recordIds) . ')');
            $mapping->execute($recordIds);
            $sourceKeys = $mapping->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
        }
        $productName = $db->prepare('SELECT name FROM products WHERE id = ?');
        $sourceProductName = $lookup ? $db->prepare("SELECT P.name FROM zonely_migration_ids M
            JOIN products P ON P.id = M.target_id WHERE M.source = ? AND M.target_table = 'products' AND M.source_key = ?") : null;
        $names = [];
        $now = time();
        foreach ($records as $record) {
            $payload = json_decode((string) $record['payload'], true, 32);
            $payload = is_array($payload) ? $payload : [];
            $kind = $record['kind'];
            $mapping = $sourceKeys[$record['record_id']] ?? null;
            $source = $mapping['source'] ?? $record['source'];
            $reference = $mapping['source_key'] ?? $record['reference_id'];
            $lines = $kind === 'tebex' ? $payload : ($payload['items'] ?? []);
            $items = [];
            foreach (is_array($lines) ? $lines : [] as $line) {
                if (!is_array($line))
                    continue;
                $id = self::scalar($line['productId'] ?? $line['tebexId'] ?? null);
                $name = self::scalar($line['name'] ?? $line['productName'] ?? null);
                $targetId = (int) self::scalar($line['zonelyProductId'] ?? $line['zonelyId'] ?? null);
                $nameKey = $targetId > 0 ? 'target:' . $targetId : $source . ':' . $id;
                if ($name === '' && !isset($names[$nameKey])) {
                    $names[$nameKey] = '';
                    if ($targetId > 0) {
                        $productName->execute([$targetId]);
                        $names[$nameKey] = (string) $productName->fetchColumn();
                    } elseif ($sourceProductName && $source !== '' && $id !== '') {
                        $sourceProductName->execute([$source, $id]);
                        $names[$nameKey] = (string) $sourceProductName->fetchColumn();
                    }
                }
                $items[] = ['name' => $name ?: (($names[$nameKey] ?? '') ?: (($line['type'] ?? '') === 'credit' ? _('Kredi yükleme') : _('Ürün') . ($id === '' ? '' : ' #' . $id))),
                    'quantity' => max(0, (int) self::scalar($line['quantity'] ?? null))];
            }
            $status = self::scalar($record['state'] ?? $payload['status'] ?? $payload['state'] ?? null);
            $end = self::date($record['ends_at'] ?? $payload['periodEnd'] ?? $payload['expiresAt'] ?? null);
            if ($end !== null && $end->getTimestamp() <= $now && $kind === 'entitlement' && $status === 'active')
                $status = 'expired';
            if (($payload['kind'] ?? '') === 'store-delivery')
                $status = 'delivered';
            $origin = match ($kind) {
                'credit' => self::scalar($record['title']),
                'tebex' => 'Tebex',
                'subscription' => 'PayNow',
                default => preg_match('/^(?:order|store)-\d+$/D', $reference) && isset($payload['kind']) ? 'Minexon' : '',
            };
            $title = $kind === 'credit' ? _('Kredi yükleme') : self::scalar($record['title']);
            if ($title === '') {
                $title = match ($kind) {
                    'entitlement' => _('Ürün') . ' #' . $reference,
                    'subscription' => _('Abonelik'),
                    default => match ($payload['kind'] ?? null) {
                        'credit-top-up' => _('Kredi yükleme'),
                        'store-delivery' => _('Mağaza teslimatı'),
                        default => _('Sipariş') . ' #' . $reference,
                    },
                };
            }
            $currency = strtoupper(self::scalar($record['currency'] ?? $payload['currency'] ?? null));
            $displayAmount = self::amount($record['amount'] ?? $payload['total'] ?? $payload['amount'] ?? null, $currency);
            $paidAmount = $status === 'completed' ? self::amount($payload['paidAmount'] ?? null, $currency) : '';
            $result['rows'][] = [
                'title' => $title,
                'origin' => $origin,
                'items' => $items,
                'status' => self::statusLabel($status),
                'occurred' => self::date($record['occurred_at']),
                'ends' => $end,
                'endsLabel' => $kind === 'subscription' ? _('Dönem sonu') : _('Bitiş tarihi'),
                'amount' => $displayAmount,
                'paidAmount' => $paidAmount === $displayAmount ? '' : $paidAmount,
                'usedCredit' => $status === 'completed' && (float) self::scalar($payload['credit'] ?? null) > 0
                    ? self::amount($payload['credit'], '')
                    : '',
            ];
        }
        return $result;
    }

    private static function placeholders(array $values): string
    {
        return implode(',', array_fill(0, count($values), '?'));
    }

    private static function scalar($value): string
    {
        return is_string($value) || is_int($value) ? trim((string) $value) : '';
    }

    private static function date($value): ?DateTimeImmutable
    {
        $text = self::scalar($value);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2}/D', $text))
            return null;
        try {
            return new DateTimeImmutable($text, new DateTimeZone('UTC'));
        } catch (\Exception $error) {
            return null;
        }
    }

    private static function amount($value, string $currency): string
    {
        if (is_array($value) && isset($value['minorUnits'])) {
            $units = self::scalar($value['minorUnits']);
            if (!preg_match('/^-?\d{1,18}$/D', $units) || !preg_match('/^[A-Z]{3}$/D', $currency))
                return '';
            if (!class_exists(\NumberFormatter::class))
                return $units . ' ' . _('alt birim') . ' (' . $currency . ')';
            $formatter = new \NumberFormatter('en', \NumberFormatter::CURRENCY);
            if ($formatter->formatCurrency(0, $currency) === false)
                return '';
            $precision = max(0, min(6, (int) $formatter->getAttribute(\NumberFormatter::FRACTION_DIGITS)));
            $sign = str_starts_with($units, '-') ? '-' : '';
            $digits = str_pad(ltrim($units, '-'), $precision + 1, '0', STR_PAD_LEFT);
            $value = $precision ? $sign . substr($digits, 0, -$precision) . '.' . substr($digits, -$precision) : $sign . $digits;
        }
        $amount = self::scalar($value);
        if (!preg_match('/^-?\d{1,18}(?:\.\d{1,8})?$/D', $amount))
            return '';
        return $amount . (preg_match('/^[A-Z]{3}$/D', $currency) ? ' ' . $currency : '');
    }

    private static function statusLabel(string $status): string
    {
        return match (strtolower(str_replace(['-', ' '], '_', $status))) {
            'complete', 'completed', 'paid', 'success', 'succeeded' => _('Tamamlandı'),
            'pending', 'created', 'awaiting_payment', 'unpaid' => _('Bekliyor'),
            'failed', 'denied', 'error', 'declined', 'invalid' => _('Başarısız'),
            'cancelled', 'canceled', 'void' => _('İptal edildi'),
            'refunded', 'reversed', 'partial_refund', 'partially_refunded' => _('İade edildi'),
            'chargeback', 'disputed' => _('İtiraz edildi'),
            'expired' => _('Süresi doldu'),
            'active' => _('Aktif'),
            'used', 'redeemed', 'consumed' => _('Kullanıldı'),
            'revoked' => _('Geri alındı'),
            'delivered' => _('Teslim edildi'),
            default => _('Durum bilinmiyor'),
        };
    }
}
