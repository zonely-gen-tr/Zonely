<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class CommunityRepository
{
    public function __construct(
        public $db,
        private ?string $file = null
    ) {
        if ($file !== null)
            return;
        if (!$db instanceof \PDO)
            throw new \RuntimeException(\mvc_i18n_label('ui_b4dc431e53554666'));
        try {
            $hasState = $db->query('SELECT id FROM zonely_community_state WHERE id=1')->fetchColumn() !== false;
        } catch (\PDOException $tableError) {
            if ((int)($tableError->errorInfo[1] ?? 0) !== 1146 || $db->inTransaction()) throw $tableError;
            $db->exec('CREATE TABLE IF NOT EXISTS zonely_community_state (id INT PRIMARY KEY, payload LONGTEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
            $hasState = false;
        }
        if (!$hasState) {
            $db->prepare('INSERT IGNORE INTO zonely_community_state (id,payload) VALUES (1,?)')->execute([json_encode(self::initial())]);
        }
    }

    public static function runtime(): self
    {
        $local = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) && isset($GLOBALS['demoData']);
        return new self($GLOBALS['db'] ?? null, $local ? __ROOT__ . '/demo/community-state.json' : null);
    }

    public function isDemo(): bool
    {
        return $this->file !== null;
    }

    public static function initial(): array
    {
        return ['next_poll' => 1, 'polls' => [], 'ballots' => [], 'season_features' => [], 'season_records' => [], 'claims' => [], 'deliveries' => [], 'wallets' => []];
    }

    public function transaction(callable $fn)
    {
        if ($this->file !== null) {
            $lock = fopen($this->file . '.lock', 'c+');
            if (!$lock || !flock($lock, LOCK_EX))
                throw new \RuntimeException(\mvc_i18n_label('ui_551407214fc8a3b4'));
            $tmp = null;
            try {
                $raw = is_file($this->file) ? file_get_contents($this->file) : '';
                $state = $raw !== '' ? json_decode($raw, true, 512, JSON_THROW_ON_ERROR) : self::initial();
                $result = $fn($state, $this);
                $json = json_encode($state, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                if ($raw !== $json) {
                    $tmp = tempnam(dirname($this->file), 'community-');
                    if (file_put_contents($tmp, $json) !== strlen($json) || !rename($tmp, $this->file))
                        throw new \RuntimeException(\mvc_i18n_label('ui_90ccda5b0f7e5744'));
                    $tmp = null;
                }
                return $result;
            } finally {
                if ($tmp && is_file($tmp))
                    unlink($tmp);
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
        $db = $this->db;
        $owns = !$db->inTransaction();
        if ($owns)
            $db->beginTransaction();
        try {
            $s = json_decode($db->query('SELECT payload FROM zonely_community_state WHERE id=1 FOR UPDATE')->fetchColumn(), true, 512, JSON_THROW_ON_ERROR);
            $r = $fn($s, $this);
            $db->prepare('UPDATE zonely_community_state SET payload=? WHERE id=1')->execute([json_encode($s, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
            if ($owns)
                $db->commit();
            return $r;
        } catch (\Throwable $e) {
            if ($owns && $db->inTransaction())
                $db->rollBack();
            throw $e;
        }
    }

    public function rows(string $table): array
    {
        if (!in_array($table, ['seasons', 'plugin_servers', 'perms', 'crates', 'dailychests', 'widgets'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_b3c71afe110c8cfa'));
        if ($this->isDemo())
            return array_values($GLOBALS['demoData'][$table] ?? []);
        return $this->db->query('SELECT * FROM `' . $table . '`')->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function text($value, int $max, bool $required = true): string
    {
        if (!is_string($value) && !is_numeric($value))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_d4e781c10d353ee1'));
        $s = trim((string) $value);
        if (($required && $s === '') || mb_strlen($s) > $max)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_97ae3962cfc21a5b'));
        return $s;
    }

    public static function integer($value, int $min, int $max): int
    {
        $n = filter_var($value, FILTER_VALIDATE_INT);
        if ($n === false || $n < $min || $n > $max)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_e71029dfb8dce46e'));
        return $n;
    }

    public static function date($v): ?string
    {
        if ($v === null || $v === '')
            return null;
        $s = self::text($v, 19);
        $s = str_replace('T', ' ', $s);
        if (strlen($s) === 16)
            $s .= ':00';
        $d = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $s);
        if (!$d || $d->format('Y-m-d H:i:s') !== $s)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_0ba28b14f605f041'));
        return $s;
    }

    public static function identifier($v): string
    {
        if (!is_string($v) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]{0,63}$/D', $v))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_3388067b5a3f76f6'));
        return '`' . $v . '`';
    }
}
