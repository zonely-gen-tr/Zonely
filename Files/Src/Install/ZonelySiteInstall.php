<?php
declare(strict_types=1);

final class ZonelySiteInstall
{
    public const BROADCAST_CATEGORIES_SQL = 'CREATE TABLE IF NOT EXISTS broadcastscategories (
        id INT(11) NOT NULL AUTO_INCREMENT,
        row_order TEXT DEFAULT NULL,
        userid INT(11) DEFAULT NULL,
        name TEXT DEFAULT NULL,
        slug TEXT DEFAULT NULL,
        color TEXT DEFAULT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
    public const BROADCAST_CATEGORY_TYPE = 'TEXT DEFAULT NULL';
    public const TEBEX_STORE_COLUMN_TYPE = 'TEXT DEFAULT NULL';

    private const GAMES = [
        'minecraft' => 'install-game.sql', 'fivem' => 'install-fivem.sql', 'gtavi' => 'install-gtavi.sql',
        'hytale' => 'install-hytale.sql', 'roblox' => 'install-roblox.sql', 'csgo' => 'install-csgo.sql',
        'rust' => 'install-rust.sql', 'arksurvival' => 'install-arksurvival.sql',
        'garrysmod' => 'install-garrysmod.sql', 'unturned' => 'install-unturned.sql', 'other' => 'install-other.sql',
    ];

    public static function package(int $method, string $game): string
    {
        if ($method === 6) return 'install-smm.sql';
        if ($method !== 1) return self::GAMES['other'];
        $aliases = ['counter-strike' => 'csgo', 'ark' => 'arksurvival', 'ark_survival' => 'arksurvival', 'gmod' => 'garrysmod'];
        return self::GAMES[$aliases[$game] ?? $game] ?? self::GAMES['other'];
    }

    public static function loadSchema(PDO $db, string $package): void
    {
        if (!in_array($package, self::GAMES, true) && $package !== 'install-smm.sql') {
            throw new InvalidArgumentException('Zonely kurulum paketi geçersiz.');
        }
        $sql = file_get_contents(__DIR__ . '/' . $package);
        if ($sql === false) throw new RuntimeException('SQL dosyası bulunamadı.');
        $db->exec($sql);
    }

    public static function insertOwner(PDO $db, array $owner, string $hash, $ip): int
    {
        $profile = isset($owner['nick'])
            ? ['nick' => $owner['nick']]
            : ['subname' => $owner['subname'], 'lastname' => $owner['lastname']];
        $values = $profile + ['email' => $owner['email'], 'password' => $hash, 'created_ip' => $ip, 'created_at' => date('Y-m-d H:i:s')];
        $columns = implode(', ', array_keys($values));
        $placeholders = implode(', ', array_fill(0, count($values), '?'));
        $db->prepare("INSERT INTO userslist ({$columns}) VALUES ({$placeholders})")->execute(array_values($values));
        return (int)$db->lastInsertId();
    }

    public static function updateSettings(PDO $db, array $fields, bool $game): void
    {
        $values = [$fields['comnpanyname'], $fields['address1'], $fields['maintenance'], $fields['channelemail'], $fields['channelphone']];
        $gameSet = '';
        if ($game) {
            $gameSet = ', ingameServer=?';
            $values[] = $fields['ipadress'];
        }
        $db->prepare("UPDATE settings SET team=?, adress=?, maintenance=?, mail=?, phone=?, cyrpto='BCRYPT', installStatus=1{$gameSet} WHERE id=1")
            ->execute($values);
    }

    public static function selectLanguage(PDO $db, string $locale): void
    {
        $db->beginTransaction();
        try {
            $query = $db->prepare('SELECT 1 FROM languages WHERE LOWER(name) = LOWER(?) LIMIT 1');
            $query->execute([$locale]);
            if (!$query->fetchColumn()) {
                $db->rollBack();
                return;
            }
            $db->prepare('UPDATE languages SET is_default = CASE WHEN LOWER(name) = LOWER(?) THEN 1 ELSE 0 END')
                ->execute([$locale]);
            $currency = strtolower($locale) === 'tr_tr' ? 'TRY' : 'USD';
            $query = $db->prepare('SELECT 1 FROM currencies WHERE code = ? LIMIT 1');
            $query->execute([$currency]);
            $db->prepare('UPDATE currencies SET is_default = CASE WHEN code = ? THEN 1 ELSE 0 END')
                ->execute([$query->fetchColumn() ? $currency : 'USD']);
            $db->commit();
        } catch (Throwable $error) {
            if ($db->inTransaction()) $db->rollBack();
            throw $error;
        }
    }

    public static function ensureVoteSites(PDO $db): void
    {
        $db->exec(
            'CREATE TABLE IF NOT EXISTS `vote_sites` ('
            . '`id` INT NOT NULL AUTO_INCREMENT,'
            . '`row_order` INT NOT NULL DEFAULT 0,'
            . '`name` VARCHAR(140) NOT NULL,'
            . '`description` VARCHAR(255) NULL DEFAULT NULL,'
            . '`url_template` VARCHAR(2000) NOT NULL,'
            . '`reward_ids_json` LONGTEXT NULL,'
            . '`reward_type` VARCHAR(16) NOT NULL DEFAULT "CREDIT",'
            . '`reward_amount` DECIMAL(10,2) NOT NULL DEFAULT 0,'
            . '`product_id` INT NOT NULL DEFAULT 0,'
            . '`product_variant` VARCHAR(32) NOT NULL DEFAULT "",'
            . '`reward_servers_json` LONGTEXT NULL,'
            . '`delay_mode` VARCHAR(24) NOT NULL DEFAULT "INTERVAL",'
            . '`delay_minutes` INT NOT NULL DEFAULT 720,'
            . '`reset_time` TIME NULL DEFAULT NULL,'
            . '`verify_type` VARCHAR(24) NOT NULL DEFAULT "NONE",'
            . '`verify_url` VARCHAR(2000) NULL DEFAULT NULL,'
            . '`verify_method` VARCHAR(16) NOT NULL DEFAULT "GET",'
            . '`verify_success_value` VARCHAR(255) NULL DEFAULT NULL,'
            . '`verify_json_path` VARCHAR(255) NULL DEFAULT NULL,'
            . '`secret_key` VARCHAR(128) NULL DEFAULT NULL,'
            . '`is_enabled` TINYINT(1) NOT NULL DEFAULT 1,'
            . '`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,'
            . '`updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,'
            . 'PRIMARY KEY (`id`),'
            . 'INDEX `idx_vote_sites_row_order` (`row_order`),'
            . 'INDEX `idx_vote_sites_enabled` (`is_enabled`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    public static function ensureImportColumns(PDO $db): void
    {
        $db->exec(self::BROADCAST_CATEGORIES_SQL);
        self::ensureColumns($db, [
            ['broadcasts', 'category', self::BROADCAST_CATEGORY_TYPE],
            ['products', 'grant_role_ids', 'JSON NOT NULL DEFAULT (JSON_ARRAY())'],
        ]);
    }

    public static function ensureTebexStoreColumns(PDO $db): void
    {
        self::ensureColumns($db, [
            ['settings', 'tebexPublic', self::TEBEX_STORE_COLUMN_TYPE],
            ['settings', 'tebexSecret', self::TEBEX_STORE_COLUMN_TYPE],
        ]);
    }

    public static function ensureLeaderOsForumColumns(PDO $db): void
    {
        self::ensureColumns($db, [
            ['consultations', 'is_pinned', 'TINYINT(1) NOT NULL DEFAULT 0'],
            ['consultations', 'is_locked', 'TINYINT(1) NOT NULL DEFAULT 0'],
        ]);
    }

    public static function ensureAnnouncementColumns(PDO $db): void
    {
        self::ensureColumns($db, [
            ['settings', 'announcement', 'TEXT DEFAULT NULL'],
            ['settings', 'announcement_message', 'TEXT DEFAULT NULL'],
        ]);
    }

    private static function ensureColumns(PDO $db, array $columns): void
    {
        $exists = $db->prepare('SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
        foreach ($columns as [$table, $column, $definition]) {
            $exists->execute([$table, $column]);
            if ($exists->fetchColumn()) continue;
            try {
                $db->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
            } catch (PDOException $error) {
                if (($error->errorInfo[1] ?? null) !== 1060) throw $error;
            }
        }
    }
}
