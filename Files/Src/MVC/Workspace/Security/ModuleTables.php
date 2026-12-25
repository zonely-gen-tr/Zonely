<?php

declare(strict_types=1);

namespace Zonely\MVC\Workspace\Security;

use PDO;
use RuntimeException;
use InvalidArgumentException;
use Zonely\MVC\Workspace\Core\Runtime;

if (!class_exists(Runtime::class))
    require_once __DIR__ . '/../Core/Runtime.php';

final class ModuleTables
{
    private const TYPES = [
        'key64' => 'CHAR(64) NOT NULL', 'bigint' => 'BIGINT NOT NULL',
        'counter' => 'BIGINT NOT NULL DEFAULT 0', 'flag_on' => 'INTEGER NOT NULL DEFAULT 1',
        'text' => 'TEXT NOT NULL', 'text?' => 'TEXT NULL', 'month?' => 'CHAR(7) NULL',
        'mediumtext?' => 'MEDIUMTEXT NULL'
    ];

    private $db;
    private $tables;
    private $prefix;
    private $write;

    private function __construct(PDO $db, array $tables, string $prefix, bool $write)
    {
        $this->db = $db;
        $this->tables = $tables;
        $this->prefix = $prefix;
        $this->write = $write;
    }

    private static function identifier($name): bool
    {
        return is_string($name) && (bool) preg_match('/^[a-z][a-z0-9_]{0,30}$/D', $name);
    }

    public static function validate(array $config): array
    {
        if (!array_key_exists('moduleTables', $config))
            return [];
        $tables = $config['moduleTables'];
        if (($config['public'] ?? null) !== false || !is_array($tables) || !$tables || count($tables) > 12) {
            throw new InvalidArgumentException('Only private packages can define 1-12 module tables.');
        }
        foreach ($tables as $name => $definition) {
            if (!self::identifier($name) ||
                    !is_array($definition) ||
                    count($definition) !== 2 ||
                    !self::identifier($definition['key'] ?? null) ||
                    !is_array($definition['columns'] ?? null) ||
                    count($definition['columns']) > 32 ||
                    ($definition['columns'][$definition['key']] ?? '') !== 'key64') {
                throw new InvalidArgumentException('Invalid module table definition.');
            }
            foreach ($definition['columns'] as $column => $type) {
                if (!self::identifier($column) || !is_string($type) || !isset(self::TYPES[$type])) {
                    throw new InvalidArgumentException('Invalid module column or type.');
                }
            }
        }
        return $tables;
    }

    public static function prefix(string $domain, string $engine, string $id): string
    {
        $domain = strtolower(preg_replace('/^www\./i', '', $domain));
        if ($domain === '' ||
                $domain !== Runtime::domain() ||
                !in_array($engine, ['modern', 'legacy'], true) ||
                !preg_match('/^[a-z0-9][a-z0-9_-]{0,127}$/D', $id)) {
            throw new RuntimeException('Invalid module owner.');
        }
        return 'zm_' . substr(hash('sha256', $domain . "\n" . $engine . "\n" . $id), 0, 24) . '_';
    }

    public static function open(array $config, string $domain, string $engine, string $id, bool $write): self
    {
        $tables = self::validate($config);
        $prefix = self::prefix($domain, $engine, $id);
        $db = Runtime::database();
        if (!$tables || !$db instanceof PDO || !in_array($db->getAttribute(PDO::ATTR_DRIVER_NAME), ['mysql', 'sqlite'], true)) {
            throw new RuntimeException('Module database unavailable.');
        }
        return new self($db, $tables, $prefix, $write);
    }

    public static function provision(array $config, string $domain, string $engine, string $id): void
    {
        if (!array_key_exists('moduleTables', $config))
            return;
        $store = self::open($config, $domain, $engine, $id, false);
        if ($store->db->inTransaction())
            throw new RuntimeException('Module schema needs its own database operation.');
        $mysql = $store->db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $ddl = [];
        foreach ($store->tables as $logical => $def) {
            $table = $store->prefix . $logical;
            $current = $store->columns($table, $mysql);
            $columns = [];
            foreach ($def['columns'] as $name => $type) {
                $columns[$name] = self::quote($name) . ' ' . self::TYPES[$type];
            }
            if (!$current) {
                $columns[] = 'PRIMARY KEY (' . self::quote($def['key']) . ')';
                $ddl[] = 'CREATE TABLE IF NOT EXISTS ' . self::quote($table) . ' (' . implode(', ', $columns) . ')'
                    . ($mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '');
                continue;
            }
            foreach ($current as $name => $shape) {
                $type = $def['columns'][$name] ?? null;
                if ($type === null || !self::matches($type, $shape, $def['key'] === $name)) {
                    throw new RuntimeException('Removing or changing an existing module column needs a reviewed migration.');
                }
            }
            foreach (array_diff_key($columns, $current) as $name => $sql) {
                if ($def['key'] === $name || !in_array($def['columns'][$name], ['counter', 'flag_on', 'text?', 'mediumtext?', 'month?'], true)) {
                    throw new RuntimeException('New columns must be nullable or have a default.');
                }
                $ddl[] = 'ALTER TABLE ' . self::quote($table) . ' ADD COLUMN ' . $sql;
            }
        }
        foreach ($ddl as $sql) {
            if ($store->db->exec($sql) === false)
                throw new RuntimeException('Could not provision module tables.');
        }
    }

    private static function quote(string $value): string
    {
        return '`' . $value . '`';
    }

    private function columns(string $table, bool $mysql): array
    {
        if ($mysql) {
            $q = $this->run('SELECT COLUMN_NAME AS col, COLUMN_TYPE AS kind, IS_NULLABLE AS nullable, '
                . 'COLUMN_DEFAULT AS initial, COLUMN_KEY AS pk FROM INFORMATION_SCHEMA.COLUMNS '
                . 'WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?', [$table]);
        } else {
            $q = $this->run('PRAGMA table_info(' . self::quote($table) . ')', []);
        }
        $result = [];
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $name = $mysql ? $row['col'] : $row['name'];
            $kind = strtoupper($mysql ? $row['kind'] : $row['type']);
            $kind = preg_replace('/^(BIGINT|INT)\([0-9]+\)$/D', '$1', $kind);
            $initial = $mysql ? $row['initial'] : $row['dflt_value'];
            $result[$name] = [
                $kind === 'INT' ? 'INTEGER' : $kind,
                $mysql ? $row['nullable'] === 'YES' : !$row['notnull'],
                $initial === null || $initial === 'NULL' ? null : (string) $initial,
                $mysql ? $row['pk'] === 'PRI' : (bool) $row['pk']
            ];
        }
        return $result;
    }

    private static function matches(string $type, array $actual, bool $key): bool
    {
        $spec = self::TYPES[$type];
        $default = explode(' DEFAULT ', $spec)[1] ?? null;
        return $actual === [explode(' ', $spec)[0], strpos($spec, 'NOT NULL') === false, $default, $key];
    }

    private function run(string $sql, array $values)
    {
        $stmt = $this->db->prepare($sql);
        if (!$stmt || !$stmt->execute($values))
            throw new RuntimeException('Module storage operation failed.');
        return $stmt;
    }

    private function definition(string $table, string $key): array
    {
        if (!isset($this->tables[$table]) || !preg_match('/^[a-zA-Z0-9_.:-]{1,64}$/D', $key)) {
            throw new InvalidArgumentException('Unknown module table or invalid row key.');
        }
        return $this->tables[$table];
    }

    public function findByKey(string $table, string $key): ?array
    {
        $def = $this->definition($table, $key);
        $fields = array_map([self::class, 'quote'], array_keys($def['columns']));
        $sql = 'SELECT ' . implode(',', $fields) . ' FROM ' . self::quote($this->prefix . $table)
            . ' WHERE ' . self::quote($def['key']) . ' = ?';
        return $this->run($sql, [$key])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function putNewer(string $table, string $key, string $revision, array $values): void
    {
        $def = $this->definition($table, $key);
        if (!$this->write ||
                !in_array($def['columns'][$revision] ?? '', ['counter', 'bigint'], true) ||
                !is_int($values[$revision] ?? null) ||
                $values[$revision] < 0 ||
                array_key_exists($def['key'], $values) ||
                array_diff_key($values, $def['columns'])) {
            throw new InvalidArgumentException('Module write not permitted.');
        }
        $version = $values[$revision];
        unset($values[$revision]);
        $values[$revision] = $version;
        foreach ($values as $value) {
            if ($value !== null && !is_string($value) && !is_int($value))
                throw new InvalidArgumentException('Invalid value.');
        }
        $mysql = $this->db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $rev = self::quote($revision);
        $fields = [self::quote($def['key'])];
        $updates = [];
        foreach (array_keys($values) as $field) {
            $col = self::quote($field);
            $fields[] = $col;
            $updates[] = $mysql ? "$col = IF($rev < VALUES($rev), VALUES($col), $col)" : "$col = excluded.$col";
        }
        $sql = 'INSERT INTO ' . self::quote($this->prefix . $table) . ' (' . implode(',', $fields)
            . ') VALUES (' . implode(',', array_fill(0, count($fields), '?')) . ') '
            . ($mysql ? 'ON DUPLICATE KEY UPDATE ' : 'ON CONFLICT (' . $fields[0] . ') DO UPDATE SET ')
            . implode(',', $updates) . ($mysql ? '' : " WHERE $rev < excluded.$rev");
        $this->run($sql, array_merge([$key], array_values($values)));
    }
}
