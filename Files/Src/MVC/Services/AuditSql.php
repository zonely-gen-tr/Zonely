<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class AuditSql
{
    public const CATEGORIES = ['all' => 'Tüm işlemler', 'finance' => 'Kredi hareketleri', 'store' => 'Mağaza', 'accounts' => 'Hesaplar', 'content' => 'İçerik', 'settings' => 'Ayarlar', 'database' => 'Veritabanı', 'other' => 'Diğer kayıtlar'];
    public const ACTIONS = ['INSERT' => 'Ekleme', 'UPDATE' => 'Güncelleme', 'DELETE' => 'Silme', 'REPLACE' => 'Yenileme', 'CREATE' => 'Oluşturma', 'ALTER' => 'Yapı değişikliği', 'DROP' => 'Kaldırma', 'TRUNCATE' => 'Boşaltma', 'RENAME' => 'Ad değiştirme'];
    private const LABELS = ['userslist' => 'Hesaplar', 'lastcredits' => 'Kredi hareketleri', 'payment' => 'Ödemeler', 'payments' => 'Ödemeler', 'paymentsettings' => 'Ödeme yöntemleri', 'orders' => 'Siparişler', 'products' => 'Ürünler', 'product' => 'Ürünler', 'categories' => 'Kategoriler', 'menus' => 'Menüler', 'footer' => 'Alt menü', 'settings' => 'Site ayarları', 'userssesions' => 'Oturumlar', 'coupons' => 'Kuponlar', 'permissions' => 'Yetkiler'];

    public static function tokens(string $sql): array
    {
        $sql = self::decodeStorage($sql);
        $sql = mb_strcut($sql, 0, 65536, 'UTF-8');
        preg_match_all('~(?:\x27(?:\\\\.|\x27\x27|[^\x27\\\\])*\x27|"(?:\\\\.|""|[^"\\\\])*"|`(?:``|[^`])*`|--[^\r\n]*|\#[^\r\n]*|/\*[\s\S]*?\*/|:[A-Za-z_][A-Za-z0-9_]*|[A-Za-z_][A-Za-z0-9_]*|\d+(?:\.\d+)?|\s+|.)~u', $sql, $m);
        return $m[0] ?? [];
    }

    public static function bind(string $sql, array $params): string
    {
        $pos = [];
        $named = [];
        foreach ($params as $k => $v) {
            if (is_int($k))
                $pos[$k] = $v;
            else
                $named[ltrim((string) $k, ':')] = $v;
        }
        ksort($pos);
        $pos = array_values($pos);
        $i = 0;
        return implode('', array_map(static function ($t) use ($pos, $named, &$i) {
            if ($t === '?')
                return array_key_exists($i, $pos) ? self::literal($pos[$i++]) : $t;
            if ($t[0] === ':' && array_key_exists(substr($t, 1), $named))
                return self::literal($named[substr($t, 1)]);
            return $t;
        }, self::tokens($sql)));
    }

    private static function literal($v): string
    {
        if ($v === null)
            return 'NULL';
        if (is_bool($v))
            return $v ? '1' : '0';
        if (is_int($v) || is_float($v))
            return (string) $v;
        if (is_resource($v))
            return "'[BINARY]'";
        return "'" . str_replace(['\\', "'"], ["\\\\", "\\'"], (string) $v) . "'";
    }

    private static function ident(string $v): string
    {
        return strtolower(trim($v, '`" '));
    }

    public static function tablePattern(array $tables): string
    {
        $names = implode('|', array_map(static fn($v) => preg_quote($v, '/'), $tables));
        return self::targetTablePattern($names);
    }

    private static function targetTablePattern(string $names): string
    {
        return '^[[:space:]]*(/[*]ZONELY_UTF8_ESCAPED[*]/[[:space:]]*)?(INSERT([[:space:]]+(IGNORE|LOW_PRIORITY|DELAYED))?[[:space:]]+INTO|REPLACE[[:space:]]+INTO|UPDATE([[:space:]]+(LOW_PRIORITY|IGNORE))?|DELETE[[:space:]]+FROM|CREATE[[:space:]]+TABLE([[:space:]]+IF[[:space:]]+NOT[[:space:]]+EXISTS)?|ALTER[[:space:]]+TABLE|DROP[[:space:]]+TABLE([[:space:]]+IF[[:space:]]+EXISTS)?|TRUNCATE([[:space:]]+TABLE)?|RENAME[[:space:]]+TABLE)[[:space:]]+(`[A-Za-z0-9_]+`[.]|[A-Za-z0-9_]+[.])?`?(' . $names . ')`?([[:space:](]|$)';
    }

    public static function encodeStorage(string $sql): string
    {
        if (!preg_match('/[^\x00-\x7F]/', $sql))
            return $sql;
        $sql = str_replace('\\', '\\u005c', $sql);
        return '/*ZONELY_UTF8_ESCAPED*/ ' . preg_replace_callback('/[^\x00-\x7F]+/u', fn($m) => substr((string) json_encode($m[0], JSON_UNESCAPED_SLASHES), 1, -1), $sql);
    }

    public static function decodeStorage(string $sql): string
    {
        $prefix = '/*ZONELY_UTF8_ESCAPED*/ ';
        if (!str_starts_with($sql, $prefix))
            return $sql;
        return preg_replace_callback('/(?:\\\\u[0-9a-fA-F]{4})+/', fn($m) => json_decode('"' . $m[0] . '"') ?? $m[0], substr($sql, strlen($prefix))) ?? $sql;
    }

    private static function routineGroups(): array
    {
        static $groups = null;
        if ($groups !== null)
            return $groups;
        $tail = static function (string $template): string {
            $parts = [];
            foreach (self::tokens($template) as $token) {
                if (trim($token) === '')
                    continue;
                $parts[] = str_starts_with($token, '`') ? '`?' . preg_quote(trim($token, '`'), '~') . '`?' : preg_quote($token, '~');
            }
            return '[[:space:]]' . implode('[[:space:]]*', $parts) . '[[:space:]]*;?[[:space:]]*$';
        };
        $seo = self::tablePattern(['seo_settings_v2']);
        $groups = [
            [self::targetTablePattern('status_logs|online|onlineuserslist|userssesions|userssessions|sessions|visitors|uptime|zonely_cache|zonely_cooldowns|sql_logs|zonely_(traffic|audit)_[A-Za-z0-9_]+|[A-Za-z0-9_]*cache|cache_[A-Za-z0-9_]+|rate_limit[A-Za-z0-9_]*|[A-Za-z0-9_]*nonce')],
            [$seo, $tail('ON DUPLICATE KEY UPDATE `path_pattern` = IF(CHAR_LENGTH(`path_pattern`) = 0, VALUES(`path_pattern`), `path_pattern`), `route_label` = IF(CHAR_LENGTH(`route_label`) = 0, VALUES(`route_label`), `route_label`), `source` = IF(`source` = \'\' OR `source` = \'system\', VALUES(`source`), `source`), `detected` = 1')],
            [$seo, $tail('ON DUPLICATE KEY UPDATE `route_label` = VALUES(`route_label`)')],
            [$seo, $tail('ON DUPLICATE KEY UPDATE `title` = IF(`title` = \'\' OR `source` = \'seo_settings\', VALUES(`title`), `title`), `description` = IF((`description` IS NULL OR `description` = \'\' OR `source` = \'seo_settings\'), VALUES(`description`), `description`), `image` = IF((`image` IS NULL OR `image` = \'\' OR `source` = \'seo_settings\'), VALUES(`image`), `image`)')],
            [$seo, '^[[:space:]]*(/[*]ZONELY_UTF8_ESCAPED[*]/[[:space:]]*)?(CREATE[[:space:]]+TABLE[[:space:]]+IF[[:space:]]+NOT[[:space:]]+EXISTS|ALTER[[:space:]]+TABLE[[:space:]]+[^[:space:]]+[[:space:]]+ADD[[:space:]]+COLUMN)'],
        ];
        return $groups;
    }

    public static function routineFilter(): array
    {
        $or = [];
        $args = [];
        foreach (self::routineGroups() as $group) {
            $and = [];
            foreach ($group as $pattern) {
                $and[] = 'executed_sql REGEXP ?';
                $args[] = $pattern;
            }
            $or[] = '(' . implode(' AND ', $and) . ')';
        }
        return [implode(' OR ', $or), $args];
    }

    public static function routineNoise(string $sql): bool
    {
        $sql = self::decodeStorage($sql);
        foreach (self::routineGroups() as $group) {
            $match = true;
            foreach ($group as $pattern)
                if (preg_match('~' . $pattern . '~i', $sql) !== 1) {
                    $match = false;
                    break;
                }
            if ($match)
                return true;
        }
        return false;
    }

    public static function inspect(string $sql): array
    {
        $t = array_values(array_filter(self::tokens($sql), fn($v) => trim($v) !== '' && !preg_match('~^(--|\#|/\*)~', $v)));
        $action = strtoupper($t[0] ?? '');
        $idx = 1;
        if (in_array(strtoupper($t[$idx] ?? ''), ['IGNORE', 'LOW_PRIORITY', 'DELAYED'], true))
            $idx++;
        if (in_array(strtoupper($t[$idx] ?? ''), ['INTO', 'FROM', 'TABLE'], true))
            $idx++;
        if (strtoupper($t[$idx] ?? '') === 'IF')
            $idx += 3;
        $table = self::ident($t[$idx] ?? '');
        if (($t[$idx + 1] ?? '') === '.') {
            $idx += 2;
            $table = self::ident($t[$idx] ?? '');
        }
        $fields = [];
        $target = '';
        $where = array_search('WHERE', array_map('strtoupper', $t), true);
        if ($where !== false) {
            for ($i = $where + 1; $i < count($t) - 2; $i++)
                if (in_array(self::ident($t[$i]), ['id', 'userid', 'user_id'], true) && $t[$i + 1] === '=' && preg_match('/^\d+$/D', trim($t[$i + 2], "'"))) {
                    $target = trim($t[$i + 2], "'");
                    break;
                }
        }
        if ($action === 'UPDATE') {
            $set = array_search('SET', array_map('strtoupper', $t), true);
            $end = $where === false ? count($t) : $where;
            if ($set !== false) {
                $parts = [];
                $part = [];
                $depth = 0;
                for ($i = $set + 1; $i < $end; $i++) {
                    $v = $t[$i];
                    if ($v === '(')
                        $depth++;
                    if ($v === ')')
                        $depth--;
                    if ($v === ',' && $depth === 0) {
                        $parts[] = $part;
                        $part = [];
                    } else
                        $part[] = $v;
                }
                $parts[] = $part;
                foreach ($parts as $p) {
                    if (($p[1] ?? '') === '=')
                        $fields[self::ident($p[0])] = implode(' ', array_slice($p, 2));
                }
            }
        } elseif (in_array($action, ['INSERT', 'REPLACE'], true) && ($t[$idx + 1] ?? '') === '(') {
            $i = $idx + 2;
            $cols = [];
            while (isset($t[$i]) && $t[$i] !== ')') {
                if ($t[$i] !== ',')
                    $cols[] = self::ident($t[$i]);
                $i++;
            }
            $values = array_search('VALUES', array_map('strtoupper', $t), true);
            if ($values !== false && ($t[$values + 1] ?? '') === '(') {
                $p = [];
                $parts = [];
                $depth = 0;
                for ($i = $values + 2; $i < count($t); $i++) {
                    $v = $t[$i];
                    if ($v === ')' && $depth === 0) {
                        $parts[] = implode(' ', $p);
                        break;
                    }
                    if ($v === '(')
                        $depth++;
                    if ($v === ')')
                        $depth--;
                    if ($v === ',' && $depth === 0) {
                        $parts[] = implode(' ', $p);
                        $p = [];
                    } else
                        $p[] = $v;
                }
                if (count($cols) === count($parts))
                    $fields = array_combine($cols, $parts);
            }
        }
        $category = self::category($table, $fields, $action);
        if ($table === 'userslist' && preg_match('/\bcredit\b/i', $sql))
            $category = 'finance';
        $noise = preg_match('/^(?:sql_logs|zonely_audit_|zonely_traffic_|.*_audit_logs$|.*cache$|cache_|rate_limit|.*nonce)/i', $table) || ($action === 'UPDATE' && $table === 'userslist' && $fields && count(array_diff(array_keys($fields), ['last_seen', 'lastseen', 'lastlogin', 'last_login', 'last_ip', 'online', 'updated_at'])) === 0) || ($action === 'UPDATE' && in_array($table, ['userssesions', 'userssessions'], true));
        return ['action' => $action, 'table' => $table, 'label' => \mvc_i18n_literals(self::LABELS)[$table] ?? $table, 'category' => $category, 'fields' => $fields, 'target' => $target, 'noise' => (bool) $noise || self::routineNoise($sql)];
    }

    private static function category(string $t, array $f, string $action): string
    {
        if (!in_array($action, ['INSERT', 'UPDATE', 'DELETE', 'REPLACE'], true))
            return 'database';
        if (in_array($t, ['lastcredits', 'payment', 'payments', 'orders', 'invoices', 'credit_transfers'], true) || ($t === 'userslist' && isset($f['credit'])))
            return 'finance';
        if (preg_match('/product|categor|coupon|discount|auction|package|variant|store|stock/', $t))
            return 'store';
        if (preg_match('/user|account|role|permission|poll/', $t))
            return 'accounts';
        if (preg_match('/page|post|news|season|menu|footer|widget/', $t))
            return 'content';
        if (preg_match('/setting|config|server|webhook|routefilter/', $t))
            return 'settings';
        return 'other';
    }

    public static function userReference(string $sql): array
    {
        $info = self::inspect($sql);
        $t = array_values(array_filter(self::tokens($sql), fn($v) => trim($v) !== '' && !preg_match('~^(--|\#|/\*)~', $v)));
        $upper = array_map('strtoupper', $t);
        if (!in_array($info['action'], ['INSERT', 'REPLACE', 'UPDATE', 'DELETE'], true))
            return [];
        if (str_contains($sql, '/*!'))
            return [];
        $number = static function ($v): ?int {
            $v = trim((string) $v, "'\"");
            return preg_match('/^[1-9][0-9]{0,9}$/D', $v) && (float) $v <= 2147483647 ? (int) $v : null;
        };
        $keys = [];
        if (in_array($info['action'], ['INSERT', 'REPLACE'], true)) {
            $start = array_search('VALUES', $upper, true);
            if ($start === false)
                return [];
            $depth = 0;
            $end = null;
            for ($i = $start + 1; $i < count($t); $i++) {
                if ($t[$i] === '(')
                    $depth++;
                if ($t[$i] === ')') {
                    $depth--;
                    if ($depth === 0) {
                        $end = $i;
                        break;
                    }
                }
            }
            if ($end === null || array_values(array_diff(array_slice($t, $end + 1), [';'])))
                return [];
            foreach (['id', 'userid', 'user_id'] as $key)
                if (isset($info['fields'][$key]) && ($id = $number($info['fields'][$key])) !== null)
                    $keys[$key] = $id;
        } else {
            $where = array_search('WHERE', $upper, true);
            if ($where === false)
                return [];
            foreach (['OR', 'XOR', \mvc_i18n_label('ui_ccbea9f8f992b7a1'), 'SELECT', 'UNION', 'JOIN', 'IN', 'BETWEEN', 'CASE', 'HAVING'] as $unsafe)
                if (in_array($unsafe, $upper, true))
                    return [];
            $tail = array_slice($t, $where + 1);
            if (count(array_filter($tail, fn($v) => $v === ';')) > 1 || in_array(';', array_slice($tail, 0, -1), true))
                return [];
            if (in_array('(', $tail, true) || in_array(')', $tail, true))
                return [];
            for ($i = 0; $i < count($tail) - 2; $i++) {
                $key = self::ident($tail[$i]);
                if (!in_array($key, ['id', 'userid', 'user_id'], true) || $tail[$i + 1] !== '=')
                    continue;
                $id = $number($tail[$i + 2]);
                $next = strtoupper($tail[$i + 3] ?? '');
                if ($id === null || !in_array($next, ['', 'AND', ')', 'LIMIT', 'ORDER', ';'], true))
                    return [];
                if (isset($keys[$key]) && $keys[$key] !== $id)
                    return [];
                $keys[$key] = $id;
            }
        }
        return $keys ? ['table' => $info['table'], 'action' => $info['action'], 'keys' => $keys] : [];
    }

    public static function auditSummary(string $sql): ?string
    {
        $sql = trim($sql);
        $sql = preg_replace('~\A/\*ZONELY_UTF8_ESCAPED\*/\s*~', '', $sql);
        if (preg_match('~\A(?:/\*|--|\#|WITH\b)~i', $sql) || $sql === '[GIZLENDI]')
            return '[GIZLENDI]';
        if (!preg_match('~\A(INSERT|REPLACE|UPDATE|DELETE)\b~i', $sql, $verb))
            return null;
        $action = strtoupper($verb[1]);
        $prefix = ['UPDATE' => 'UPDATE', 'DELETE' => 'DELETE FROM', 'INSERT' => 'INSERT INTO', 'REPLACE' => 'REPLACE INTO'][$action];
        $mask = ' [GIZLENDI]';
        if (!preg_match('~\A(?:INSERT|REPLACE|UPDATE|DELETE)\s+(?:(?:LOW_PRIORITY|HIGH_PRIORITY|DELAYED|IGNORE|QUICK)\s+)*(?:(?:INTO|FROM)\s+)?(?:\x60?[a-z0-9_]+\x60?\.)?\x60?([a-z_][a-z0-9_]{0,63})\x60?(?=[\s(;]|\z)~i', $sql, $m)) {
            return $prefix . ' kayit' . $mask;
        }
        $table = strtolower($m[1]);
        $summary = $prefix . ' ' . $table;
        if (str_ends_with($sql, $mask))
            return $summary . $mask;
        $rest = substr($sql, strlen($m[0]));
        if ($table === 'userslist' && $action === 'UPDATE') {
            if (preg_match('~\A\s+SET\s+\x60?credit\x60?\s*=\s*(?:\x60?credit\x60?\s*[-+]\s*)?(?:\?|\x27?-?[0-9]+(?:\.[0-9]+)?\x27?)\s+WHERE\s+\x60?id\x60?\s*=\s*(?:\?|\x27?[0-9]+\x27?)\s*;?\z~iD', $rest))
                return null;
            if (preg_match('~\A\s+SET\s+\x60?(credit|lastlogin|userperms)\x60?\s*=~i', $rest, $f))
                return $summary . ' SET ' . strtolower($f[1]) . " = '[GIZLENDI]'";
        }
        if (preg_match('~(?:^|_)(?:users?(?:list|key|sesions|sessions)?|onlineuserslist|profiles?|ips?|ipbans|banneds|sessions?|recovers|tfarecovers|support\w*|tickets?|appeals?|appeal_answers|backups?|settings|mailer|inbox|notifications?|orders?|invoices?|addresses|payments?|licenses?|webhooks?|discord\w*|contact\w*|messages?|chat|billing|privacy|verification\w*|oauth|authorizations|credentials|auth|tokens?|players?|playersessions|accounts?|login\w*|recovery|perms_user_permissions)(?:_|$)~i', $table))
            return $summary . $mask;
        if (preg_match('~password|passwd|pwd|secret|token|authorization|cookie|session|private.?key|api.?key|variables|payload|credentials|e.?mail|phone|address|adress|iban|created_ip|regip|last_ip|ip_address|ipadres|user.?agent|totp|hwid|access.?key|message|subname|lastname|\\b(?:ip|nick|username|mobile|gsm|tckn|otp)\\b|[a-z0-9._%+-]+@[a-z0-9.-]+\\.[a-z]{2,}~i', $sql))
            return $summary . $mask;
        return null;
    }

    public static function privateSql(string $sql): bool
    {
        return (bool) preg_match('/password|passwd|pwd|secret|token|authorization|cookie|session|private.?key|api.?key|variables|payload|credentials|email|phone|address|iban|billing_information|zonely_billing_profiles/i', $sql);
    }

    public static function redact(string $sql): string
    {
        $summary = self::auditSummary($sql);
        if ($summary !== null)
            return $summary;
        if (self::privateSql($sql))
            $sql = implode('', array_map(fn($t) => preg_match('/^[\x27"]|^\d/', $t) ? "'[GIZLENDI]'" : $t, self::tokens($sql)));
        return mb_strcut($sql, 0, 8192, 'UTF-8');
    }

    public static function decimal(string $s): string
    {
        $s = trim($s, "' \t\r\n");
        if (!preg_match('/^([+-]?)(\d+)(?:\.(\d+))?$/D', $s, $m))
            return '';
        $fraction = rtrim($m[3] ?? '', '0');
        return ($m[1] ?? '') . preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', ltrim($m[2], '0') ?: '0') . ($fraction !== '' ? ',' . $fraction : '');
    }

    public static function present(array $row, string $unit = ''): array
    {
        $row['executed_sql'] = self::redact(self::decodeStorage((string) $row['executed_sql']));
        $info = self::inspect((string) $row['executed_sql']);
        $fields = [];
        $sensitive = self::privateSql((string) $row['executed_sql']);
        $amount = '';
        $amountKind = '';
        foreach ($info['fields'] as $k => $v)
            $fields[] = ['field' => $k, 'value' => $sensitive ? \mvc_i18n_label('ui_69d1cd107ef71f3f') : mb_strcut($v, 0, 500, 'UTF-8')];
        if (!$sensitive && $info['table'] === 'userslist' && isset($info['fields']['credit'])) {
            $v = $info['fields']['credit'];
            if (preg_match('/^`?credit`?\s*([+-])\s*(\x27?-?\d+(?:\.\d+)?\x27?)$/iD', $v, $m)) {
                $amount = self::decimal($m[2]);
                $negative = ($m[1] === '-') !== str_starts_with($amount, '-');
                $amount = ($negative ? '-' : '+') . ltrim($amount, '+-');
                $amountKind = \mvc_i18n_label('ui_d9449bd72bb57f58');
            } else {
                $amount = self::decimal($v);
                $amountKind = 'Yeni bakiye';
            }
        } elseif (!$sensitive && $info['action'] === 'INSERT' && $info['category'] === 'finance') {
            foreach (['credit', 'amount', 'price', 'total'] as $k)
                if (isset($info['fields'][$k]) && ($n = self::decimal($info['fields'][$k])) !== '') {
                    $amount = $n;
                    $amountKind = \mvc_i18n_label('ui_6b49394d20ba1840');
                    break;
                }
        }
        return ['id' => (int) $row['id'], 'source' => $row['source'] ?? 'current', 'action' => $row['action_type'] ?? $info['action'], 'action_label' => \mvc_i18n_literals(self::ACTIONS)[$row['action_type'] ?? $info['action']] ?? ($row['action_type'] ?? \mvc_i18n_label('ui_8f81bdcc2bc3b582')), 'table' => $info['table'], 'table_label' => $info['label'] ?: \mvc_i18n_label('ui_c5fe7ac26f4041f9'), 'category' => $row['category'] ?? $info['category'], 'target' => $info['target'], '_user_reference' => self::userReference((string) $row['executed_sql']), 'actor_id' => (int) ($row['actor_id'] ?? $row['executed_by'] ?? 0), 'actor_name' => $row['actor_name'] ?? '', 'affected_rows' => isset($row['affected_rows']) ? (int) $row['affected_rows'] : null, 'request_path' => $row['request_path'] ?? '', 'created_at' => $row['created_at'], 'amount' => $amount === '' ? '' : $amount . ($info['table'] === 'userslist' && $unit !== '' ? ' ' . $unit : ''), 'amount_kind' => $amount === '' ? '' : $amountKind, 'fields' => $fields, 'sql' => self::redact((string) $row['executed_sql'])];
    }
}
