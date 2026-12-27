<?php
declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

final class Release
{
    private const BUILD = 8;
    private const NAMES = [1 => '3.0.0', 2 => '3.0.0-r1', 3 => '3.0.1', 4 => '3.0.2', 5 => '3.0.3', 6 => '3.0.3-r1', 7 => '3.0.4', 8 => '3.0.5'];

    public static function names(): array
    {
        return self::NAMES;
    }

    public static function version(int $build): string
    {
        return self::NAMES[$build] ?? '';
    }

    public static function initialize(\PDO $db): void
    {
        try {
            \p2_load_PremiumLocal();
            $dir = \PremiumLocal::dir();
            $marker = $dir . '/schema-3.0.1';
            if (is_file($marker) && is_file($dir . '/release.json')) return;
            $lock = fopen($dir . '/update-check.lock', 'c+');
            if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) return;
            try {
                if (is_file($dir . '/update-pending.json')) return;
                if (!is_file($dir . '/release.json')) {
                    $meta = dirname(__DIR__, 3) . '/Install/release.json';
                    if (!is_file($meta)) return;
                    $release = json_decode(file_get_contents($meta), true);
                    if (($release['version'] ?? 0) !== self::BUILD) return;
                    \p2_load_PremiumCenter();
                    \PremiumCenter::write($dir . '/release.json', json_encode(['version' => self::BUILD, 'applied' => time()]));
                }
                if (is_file($marker) || $db->inTransaction()) return;
                self::migrate($db);
                if (file_put_contents($marker, '3.0.1', LOCK_EX) === false) throw new \RuntimeException('schema marker');
            } finally {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        } catch (\Throwable $error) {
            error_log('Zonely 3.0.1 schema check failed (' . get_class($error) . ' ' . $error->getCode() . ')');
        }
    }

    private static function migrate(\PDO $db): void
    {
        $tables = ['settings' => [], 'carts' => [], 'cartproducts' => []];
        $query = $db->query("SELECT TABLE_NAME, COLUMN_NAME, COLUMN_DEFAULT, IS_NULLABLE, DATA_TYPE
            FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME IN ('settings', 'carts', 'cartproducts')");
        foreach ($query->fetchAll(\PDO::FETCH_NUM) as [$table, $name, $default, $nullable, $type]) {
            $tables[$table][strtolower($name)] = [$default, $nullable, $type];
        }
        if (!$tables['settings']) throw new \RuntimeException('No settings table');
        $changes = [];
        foreach (['maintenance_message', 'announcement', 'announcement_message', 'announcement_color', 'voice', 'hidePublicProfiles'] as $field) {
            if (isset($tables['settings'][strtolower($field)])) continue;
            $type = $field === 'hidePublicProfiles' ? 'TINYINT(1) NOT NULL DEFAULT 0' : 'TEXT DEFAULT NULL';
            $changes['settings'][] = "ADD COLUMN $field $type";
        }
        foreach (['carts' => ['userid'], 'cartproducts' => ['cart_id', 'productid']] as $table => $fields) {
            foreach ($fields as $field) {
                if (!isset($tables[$table][$field])) continue;
                [$default, $nullable, $type] = $tables[$table][$field];
                if ($default === null && $nullable === 'NO' && in_array($type, ['int', 'bigint', 'smallint'], true)) {
                    $changes[$table][] = "ALTER COLUMN $field SET DEFAULT 0";
                }
            }
        }
        foreach ($changes as $table => $clauses) {
            if ($db->exec("ALTER TABLE $table " . implode(', ', $clauses)) === false) throw new \RuntimeException('Schema change');
        }
    }
}
