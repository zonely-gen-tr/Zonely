<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

use PDO;

final class WebsenderPortlessBridge
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->ensureSchema();
    }

    private function ensureSchema(): void
    {
        try {
            $probe = $this->db->query('SELECT s.server_id, c.id FROM zonely_websender_sessions s, zonely_websender_commands c LIMIT 0');
            if ($probe !== false) {
                $probe->closeCursor();
                return;
            }
            $error = $this->db->errorInfo();
            if ((int) ($error[1] ?? 0) !== 1146) {
                throw new \RuntimeException('WebSender tablolari kontrol edilemedi.');
            }
        } catch (\PDOException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) !== 1146)
                throw $error;
        }

        if ($this->db->inTransaction()) {
            throw new \RuntimeException('WebSender ilk kurulumu acik veritabani islemi disinda yapilmalidir.');
        }

        $statements = [
            'CREATE TABLE IF NOT EXISTS zonely_websender_sessions (
                server_id INT NOT NULL PRIMARY KEY,
                last_seen BIGINT NOT NULL DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4',
            "CREATE TABLE IF NOT EXISTS zonely_websender_commands (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                server_id INT NOT NULL,
                action VARCHAR(16) NOT NULL,
                payload TEXT NOT NULL,
                state VARCHAR(16) NOT NULL DEFAULT 'pending',
                created_at BIGINT NOT NULL,
                expires_at BIGINT NOT NULL,
                lease_until BIGINT NOT NULL DEFAULT 0,
                KEY idx_server_queue (server_id, state, id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        ];
        foreach ($statements as $statement) {
            if ($this->db->exec($statement) === false) {
                throw new \RuntimeException('WebSender tablolari olusturulamadi.');
            }
        }
    }

    public function server(string $host, string $password): ?int
    {
        $statement = $this->db->prepare("SELECT id, password FROM plugin_servers WHERE plugin_id = 1 AND port = '0' AND ip = ?");
        $statement->execute([$host]);
        $matches = [];
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            if (hash_equals((string) $row['password'], $password)) {
                $matches[] = (int) $row['id'];
            }
        }
        return count($matches) === 1 && $this->passwordServer($password) === $matches[0] ? $matches[0] : null;
    }

    public function passwordServer(string $password): ?int
    {
        if ($password === '')
            return null;
        $statement = $this->db->prepare("SELECT id, password FROM plugin_servers WHERE plugin_id = 1 AND port = '0' AND password = ?");
        $statement->execute([$password]);
        $matches = [];
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            if (hash_equals((string) $row['password'], $password))
                $matches[] = (int) $row['id'];
        }
        return count($matches) === 1 ? $matches[0] : null;
    }

    public function authenticate(int $serverId, string $password): bool
    {
        if ($serverId <= 0 || $password === '')
            return false;
        $statement = $this->db->prepare("SELECT password FROM plugin_servers WHERE id = ? AND plugin_id = 1 AND port = '0'");
        $statement->execute([$serverId]);
        $value = $statement->fetchColumn();
        return is_string($value) && hash_equals($value, $password);
    }

    public function heartbeat(int $serverId): void
    {
        $sql = 'INSERT INTO zonely_websender_sessions (server_id, last_seen) VALUES (?, ?) '
            . 'ON DUPLICATE KEY UPDATE last_seen = VALUES(last_seen)';
        $this->db->prepare($sql)->execute([$serverId, time()]);
    }

    public function online(int $serverId): bool
    {
        $statement = $this->db->prepare('SELECT last_seen FROM zonely_websender_sessions WHERE server_id = ?');
        $statement->execute([$serverId]);
        return (int) $statement->fetchColumn() >= time() - 15;
    }

    public function enqueue(int $serverId, string $type, string $payload): int
    {
        if (!in_array($type, ['command', 'message'], true) || trim($payload) === '' || strlen($payload) > 2048)
            return 0;
        if (!$this->online($serverId))
            return 0;
        $this
            ->db
            ->prepare("DELETE FROM zonely_websender_commands WHERE server_id = ? AND expires_at < ?")
            ->execute([$serverId, time()]);
        $statement = $this->db->prepare("INSERT INTO zonely_websender_commands (server_id, action, payload, state, created_at, expires_at, lease_until) VALUES (?, ?, ?, 'pending', ?, ?, 0)");
        $now = time();
        $statement->execute([$serverId, $type, $payload, $now, $now + 30]);
        return (int) $this->db->lastInsertId();
    }

    public function poll(int $serverId): ?array
    {
        $this->db->beginTransaction();
        try {
            $guard = $this->db->prepare('SELECT server_id FROM zonely_websender_sessions WHERE server_id = ? FOR UPDATE');
            $guard->execute([$serverId]);
            if (!$guard->fetchColumn()) {
                $this->db->commit();
                return null;
            }
            $now = time();
            $leased = $this->db->prepare("SELECT id FROM zonely_websender_commands WHERE server_id = ? AND state = 'leased' AND lease_until >= ? AND expires_at >= ? LIMIT 1");
            $leased->execute([$serverId, $now, $now]);
            if ($leased->fetchColumn()) {
                $this->db->commit();
                return null;
            }
            $statement = $this->db->prepare("SELECT id, action, payload FROM zonely_websender_commands WHERE server_id = ? AND expires_at >= ? AND (state = 'pending' OR (state = 'leased' AND lease_until < ?)) ORDER BY id ASC LIMIT 1 FOR UPDATE");
            $statement->execute([$serverId, $now, $now]);
            $item = $statement->fetch(PDO::FETCH_ASSOC);
            if ($item) {
                $this
                    ->db
                    ->prepare("UPDATE zonely_websender_commands SET state = 'leased', lease_until = ? WHERE id = ?")
                    ->execute([$now + 12, (int) $item['id']]);
            }
            $this->db->commit();
            return $item ?: null;
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function acknowledge(int $serverId, int $commandId, bool $success): void
    {
        $this
            ->db
            ->prepare("UPDATE zonely_websender_commands SET state = ?, lease_until = 0 WHERE id = ? AND server_id = ? AND state = 'leased'")
            ->execute([$success ? 'done' : 'failed', $commandId, $serverId]);
    }

    public function cancelPending(int $serverId, int $commandId): bool
    {
        $statement = $this->db->prepare("UPDATE zonely_websender_commands SET state = 'failed' WHERE id = ? AND server_id = ? AND state = 'pending'");
        $statement->execute([$commandId, $serverId]);
        return $statement->rowCount() === 1;
    }

    public function result(int $serverId, int $commandId): ?bool
    {
        $statement = $this->db->prepare('SELECT state FROM zonely_websender_commands WHERE id = ? AND server_id = ?');
        $statement->execute([$commandId, $serverId]);
        $state = $statement->fetchColumn();
        return $state === 'done' ? true : ($state === 'failed' ? false : null);
    }
}
