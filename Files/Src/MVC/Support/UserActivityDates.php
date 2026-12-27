<?php

declare(strict_types=1);

final class UserActivityDates
{
    public static function timestamp($value): ?int
    {
        if (!is_scalar($value))
            return null;
        $value = trim((string) $value);
        if (preg_match('/^[0-9]+$/D', $value)) {
            $timestamp = (int) $value;
            if ($timestamp >= 100000000000)
                $timestamp = intdiv($timestamp, 1000);
        } elseif (preg_match('/^(?:19|20)[0-9]{2}-[0-9]{2}-[0-9]{2}(?:[ T][0-9]{2}:[0-9]{2}:[0-9]{2}(?:\.\d+)?(?:Z|[+-][0-9]{2}:?[0-9]{2})?)?$/D', $value)) {
            $date = date_parse($value);
            if ($date['warning_count'] || $date['error_count'])
                return null;
            $timestamp = strtotime($value);
        } else {
            return null;
        }

        return $timestamp > 0 && $timestamp <= time() + 300 ? $timestamp : null;
    }

    public static function registered(array $user): ?int
    {
        $web = self::timestamp($user['created_at'] ?? null);
        $game = self::timestamp($user['authme_created_at'] ?? null)
            ?? self::timestamp($user['creation_date'] ?? null);
        $email = strtolower(trim((string) ($user['email'] ?? '')));
        return $email === '' ? $game ?? $web : $web ?? $game;
    }

    public static function lastSeen(array $user, array $presence): ?int
    {
        $last = max(
            self::timestamp($presence['created_at'] ?? null),
            self::timestamp($user['lastlogin'] ?? null),
            self::timestamp($user['authme_lastlogin'] ?? null),
            self::timestamp($user['last_seen'] ?? null)
        );
        return $last === null ? null : min($last, time());
    }

    public static function recent($db): array
    {
        if ($db instanceof PDO && $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $columns = [];
            if ($db instanceof \ZonelyNativeSchemaPDO && !$db->inTransaction()
                && method_exists($db, 'zonelySchemaCacheIdentity')
                && class_exists('ZonelySchemaCache', false) && method_exists('ZonelySchemaCache', 'columns')) {
                try {
                    $identity = $db->zonelySchemaCacheIdentity();
                    if (($identity['generation'] ?? null) === 1) {
                        $shape = \ZonelySchemaCache::columns($db, 'userslist');
                        $names = array_column($shape, 'COLUMN_NAME');
                        if (count($names) === count($shape) && in_array('id', $names, true)
                            && in_array('created_at', $names, true)) $columns = $names;
                    }
                } catch (\PDOException $e) {
                    $columns = [];
                }
            }
            if (!$columns && $db instanceof \ZonelyNativeSchemaPDO && !$db->inTransaction()) {
                $columns = self::recentColumns($db);
            }
            if (!$columns) {
                $columns = $db->query('SHOW COLUMNS FROM userslist')->fetchAll(PDO::FETCH_COLUMN);
            }
            $web = self::timestampSql('created_at', $columns, true);
            $authMe = self::timestampSql('authme_created_at', $columns);
            $nLogin = self::timestampSql('creation_date', $columns);
            $email = in_array('email', $columns, true) ? "LOWER(TRIM(COALESCE(email, '')))" : "''";
            $game = "COALESCE($authMe, $nLogin)";
            $effective = "CASE WHEN $email = '' THEN COALESCE($game, $web) ELSE COALESCE($web, $game) END";
            return $db->query("SELECT id, ($effective) AS registration_timestamp
                FROM userslist ORDER BY registration_timestamp DESC, id DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
        }

        $users = $db->query('SELECT * FROM userslist')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($users as &$user)
            $user['registration_timestamp'] = self::registered($user);
        unset($user);
        usort($users, static function (array $a, array $b): int {
            return ($b['registration_timestamp'] <=> $a['registration_timestamp']) ?: ((int) $b['id'] <=> (int) $a['id']);
        });
        return array_slice($users, 0, 8);
    }

    // No cross-request state. Avoid scanning INFORMATION_SCHEMA after a schema change.
    private static function recentColumns(PDO $db): array
    {
        try {
            if ($db->getAttribute(PDO::ATTR_ERRMODE) !== PDO::ERRMODE_EXCEPTION ||
                $db->getAttribute(PDO::ATTR_CASE) !== PDO::CASE_NATURAL) {
                return [];
            }
            $definition = $db->query('SHOW CREATE TABLE userslist');
            $ddl = $definition->fetchColumn(1);
            $definition->closeCursor();
            if (!is_string($ddl) || !str_starts_with($ddl, 'CREATE TABLE `userslist` (') ||
                stripos($ddl, 'INVISIBLE') !== false) {
                return [];
            }
            // Read only the result metadata, never fetch accounts.
            $statement = $db->query('SELECT * FROM userslist LIMIT 0');
            $fields = [];
            try {
                $count = $statement->columnCount();
                for ($i = 0; $i < $count; ++$i) {
                    $meta = $statement->getColumnMeta($i);
                    if (!is_string($meta['name'] ?? null) || $meta['name'] === '') {
                        return [];
                    }
                    $fields[] = $meta['name'];
                }
            } finally {
                $statement->closeCursor();
            }
            // Hidden or unreported fields can affect registration order. Ask the original
            // query whenever the two live metadata sources disagree on a relevant field.
            foreach (['id', 'created_at', 'email', 'authme_created_at', 'creation_date'] as $field) {
                if (in_array($field, $fields, true) !== (stripos($ddl, '`' . $field . '`') !== false)) {
                    return [];
                }
            }
            return in_array('id', $fields, true) && in_array('created_at', $fields, true) ? $fields : [];
        } catch (\PDOException $failure) {
            return [];
        }
    }

    private static function timestampSql(string $column, array $columns, bool $dateOnly = false): string
    {
        if (!in_array($column, $columns, true))
            return 'NULL';
        $offset = (int) date('Z');
        $calendar = "TIMESTAMPDIFF(SECOND, '1970-01-01 00:00:00', `$column`) - ($offset)";
        $value = $dateOnly
            ? $calendar
            : "CASE WHEN CAST(`$column` AS CHAR) REGEXP '^[0-9]+$' THEN
                CASE WHEN CAST(`$column` AS UNSIGNED) >= 100000000000 THEN CAST(`$column` AS UNSIGNED) DIV 1000
                     ELSE CAST(`$column` AS UNSIGNED) END
                ELSE $calendar END";
        return "CASE WHEN ($value) BETWEEN 1 AND UNIX_TIMESTAMP() + 300 THEN ($value) END";
    }
}
