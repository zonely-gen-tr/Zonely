<?php

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class RewardGamesRepository
{
    private $db;
    private $file;

    public function __construct($db = null, ?string $file = null)
    {
        $this->db = $db;
        $this->file = $file;
    }

    public static function runtime(): self
    {
        $root = defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4);
        $local = isset($GLOBALS['demoData']) && in_array(get_class($GLOBALS['db']), ['DemoDb', 'DemoAdminPdo'], true);
        return new self($GLOBALS['db'] ?? null, $local ? $root . '/demo/reward-games-state.json' : null);
    }

    public function isDemo(): bool
    {
        return $this->file !== null;
    }

    public function transaction(callable $fn)
    {
        if ($this->file !== null) {
            $h = fopen($this->file . '.lock', 'c+');
            if (!$h || !flock($h, LOCK_EX))
                throw new \RuntimeException(\mvc_i18n_label('ui_a76d8ae57961be1f'));
            $tmp = null;
            try {
                $raw = is_file($this->file) ? file_get_contents($this->file) : '';
                $state = $raw !== '' ? json_decode($raw, true, 512, JSON_THROW_ON_ERROR) : self::initial(true);
                $result = $fn($state, $this);
                $json = json_encode($state, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                if ($raw !== $json) {
                    $tmp = tempnam(dirname($this->file), 'rg-state-');
                    if (file_put_contents($tmp, $json) !== strlen($json) || !rename($tmp, $this->file))
                        throw new \RuntimeException(\mvc_i18n_label('ui_90ccda5b0f7e5744'));
                    $tmp = null;
                }
                return $result;
            } finally {
                if ($tmp && is_file($tmp))
                    unlink($tmp);
                flock($h, LOCK_UN);
                fclose($h);
            }
        }
        if (!($this->db instanceof \PDO))
            throw new \RuntimeException(\mvc_i18n_label('ui_b4dc431e53554666'));
        try {
            $hasState = $this->db->query('SELECT id FROM zonely_reward_games_state WHERE id=1')->fetchColumn() !== false;
        } catch (\PDOException $tableError) {
            if ((int)($tableError->errorInfo[1] ?? 0) !== 1146 || $this->db->inTransaction()) throw $tableError;
            $this->db->exec('CREATE TABLE IF NOT EXISTS zonely_reward_games_state (id INT PRIMARY KEY, payload LONGTEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
            $hasState = false;
        }
        if (!$hasState) {
            $seed = $this->db->prepare('INSERT IGNORE INTO zonely_reward_games_state (id,payload) VALUES (1,?)');
            $seed->execute([json_encode(self::initial(false))]);
        }
        $this->db->beginTransaction();
        try {
            $state = json_decode($this->db->query('SELECT payload FROM zonely_reward_games_state WHERE id=1 FOR UPDATE')->fetchColumn(), true, 512, JSON_THROW_ON_ERROR);
            $r = $fn($state, $this);
            $q = $this->db->prepare('UPDATE zonely_reward_games_state SET payload=? WHERE id=1');
            $q->execute([json_encode($state, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
            $this->db->commit();
            return $r;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction())
                $this->db->rollBack();
            throw $e;
        }
    }

    public function balance(array &$state, int $id): float
    {
        if ($this->isDemo())
            return (float) ($state['wallets'][$id] ?? 1000);
        $q = $this->db->prepare('SELECT credit FROM userslist WHERE id=? FOR UPDATE');
        $q->execute([$id]);
        $v = $q->fetchColumn();
        if ($v === false)
            throw new \RuntimeException(\mvc_i18n_label('ui_3ef9015c68c78fb5'));
        return (float) $v;
    }

    public function credit(array &$state, int $id, float $value): void
    {
        if ($this->isDemo()) {
            $state['wallets'][$id] = $value;
            return;
        }
        $q = $this->db->prepare('UPDATE userslist SET credit=? WHERE id=?');
        $q->execute([$value, $id]);
    }

    public static function flags(array $addons): array
    {
        return ['SPIN' => (int) ($addons['spin_to_win'] ?? 0) === 1, 'PICK' => (int) ($addons['choose_to_win'] ?? 0) === 1];
    }

    public function enabledModes(array $state): array
    {
        $a = $this->isDemo() ? ($state['addons'] ?? []) : (json_decode((string) $this->db->query('SELECT addons FROM settings ORDER BY id DESC LIMIT 1')->fetchColumn(), true) ?: []);
        return self::flags($a);
    }

    public function enabled(array $state, ?string $mode = null): bool
    {
        $flags = $this->enabledModes($state);
        return $mode === null ? in_array(true, $flags, true) : ($flags[$mode] ?? false);
    }

    public function enable(array &$state, bool $on, ?string $mode = null): void
    {
        if ($this->isDemo()) {
            $flags = $this->enabledModes($state);
            $r = null;
            $a = [];
        } else {
            $r = $this->db->query('SELECT id,addons FROM settings ORDER BY id DESC LIMIT 1 FOR UPDATE')->fetch(\PDO::FETCH_ASSOC);
            $a = json_decode($r['addons'], true) ?: [];
            $flags = self::flags($a);
        }
        foreach (['SPIN' => 'spin_to_win', 'PICK' => 'choose_to_win'] as $type => $key) {
            if ($mode === null || $mode === $type)
                $flags[$type] = $on;
            $a[$key] = $flags[$type] ? 1 : 0;
        }
        $state['addons'] = ['spin_to_win' => $a['spin_to_win'], 'choose_to_win' => $a['choose_to_win']];
        $state['enabled'] = in_array(true, $flags, true);
        if ($this->isDemo())
            return;
        $q = $this->db->prepare('UPDATE settings SET addons=? WHERE id=?');
        $q->execute([json_encode($a), $r['id']]);
    }

    private static function initial(bool $demo): array
    {
        return ['enabled' => false, 'addons' => ['spin_to_win' => 0, 'choose_to_win' => 0], 'next_id' => 1, 'games' => [], 'usage' => [], 'wallets' => [], 'receipts' => [], 'recent' => []];
    }
}
