<?php

namespace Zonely\MVC\Services;

final class AdminCreditService
{
    public static function give(\PDO $db, int $actorId, array $input): bool
    {
        $userId = filter_var($input['user'] ?? null, FILTER_VALIDATE_INT);
        $amount = (string) ($input['price'] ?? '');
        $type = (string) ($input['type'] ?? '');
        $key = (string) ($input['request_key'] ?? '');
        if ($actorId < 1 ||
                !$userId ||
                $userId < 1 ||
                !preg_match('/^\d+(?:\.\d{1,2})?$/D', $amount) ||
                (float) $amount <= 0 ||
                (float) $amount > 999999999.99 ||
                !in_array($type, ['1', '2', '3'], true)) {
            throw new \InvalidArgumentException(_('Geçerli bir kullanıcı ve kredi tutarı girin.'));
        }
        if ($key !== '' && !preg_match('/^[a-zA-Z0-9_-]{16,64}$/D', $key)) {
            throw new \InvalidArgumentException(_('İşlem anahtarı geçersiz.'));
        }
        $amount = number_format((float) $amount, 2, '.', '');
        $type = $type === '3' ? '2' : $type;
        $api = (string) ($input['api'] ?? '');
        $hash = hash('sha256', json_encode([$userId, $amount, $type, $api]));
        if ($key !== '') {
            $db->exec("CREATE TABLE IF NOT EXISTS zonely_admin_credit_requests (
                actor_id BIGINT UNSIGNED NOT NULL,
                request_key VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                payload_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (actor_id, request_key)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
        $db->beginTransaction();
        try {
            if ($key !== '') {
                try {
                    $db
                        ->prepare('INSERT INTO zonely_admin_credit_requests (actor_id, request_key, payload_hash, created_at) VALUES (?, ?, ?, ?)')
                        ->execute([$actorId, $key, $hash, date('Y-m-d H:i:s')]);
                } catch (\PDOException $e) {
                    if ((string) $e->getCode() !== '23000')
                        throw $e;
                    $db->rollBack();
                    $receipt = $db->prepare('SELECT payload_hash FROM zonely_admin_credit_requests WHERE actor_id = ? AND request_key = ?');
                    $receipt->execute([$actorId, $key]);
                    $previous = $receipt->fetchColumn();
                    if (!$previous || !hash_equals((string) $previous, $hash)) {
                        throw new \InvalidArgumentException(_('Bu işlem anahtarı başka bir gönderimde kullanılmış.'));
                    }
                    return false;
                }
            }
            $user = $db->prepare('SELECT id FROM userslist WHERE id = ? FOR UPDATE');
            $user->execute([$userId]);
            if (!$user->fetchColumn())
                throw new \InvalidArgumentException(_('Kullanıcı bulunamadı.'));
            $db->prepare('UPDATE userslist SET credit = credit + ? WHERE id = ?')->execute([$amount, $userId]);
            $db
                ->prepare('INSERT INTO lastcredits (userid, payment, api, status, type, price, gain, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
                ->execute([$userId, 0, $api, 1, $type, $amount, $amount, date('Y-m-d H:i:s')]);
            $db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($db->inTransaction())
                $db->rollBack();
            throw $e;
        }
    }
}
