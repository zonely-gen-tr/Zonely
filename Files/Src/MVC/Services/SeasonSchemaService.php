<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/CommunityRepository.php';

final class SeasonSchemaService
{
    public function __construct(
        private CommunityRepository $repo
    ) {}

    private static function supported($name): bool
    {
        return is_string($name) && preg_match('/^[A-Za-z_][A-Za-z0-9_]{0,63}$/D', $name) === 1;
    }

    public function describe(array $request): array
    {
        $table = $request['table'] ?? '';
        if (!is_string($table))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_b487c6668eabf2e4'));
        $table = trim($table);
        if ($table !== '')
            CommunityRepository::identifier($table);
        $id = CommunityRepository::integer($request['id'] ?? 0, 0, PHP_INT_MAX);
        $tables = [];
        $columns = [];
        if ($this->repo->isDemo()) {
            foreach ($GLOBALS['demoData'] ?? [] as $name => $rows) {
                if (self::supported($name) && is_array($rows) && array_is_list($rows))
                    $tables[] = $name;
            }
            sort($tables, SORT_NATURAL | SORT_FLAG_CASE);
            if (in_array($table, $tables, true)) {
                $names = [];
                foreach (array_slice($GLOBALS['demoData'][$table], 0, 25) as $row)
                    if (is_array($row))
                        foreach ($row as $name => $value)
                            if (self::supported($name))
                                $names[$name] = true;
                foreach (array_keys($names) as $name)
                    $columns[] = ['name' => $name, 'type' => ''];
            }
        } else {
            $db = $this->repo->db;
            if ($id) {
                $query = $db->prepare('SELECT connection_type,host,port,`database`,username,password FROM seasons WHERE id=? LIMIT 1');
                $query->execute([$id]);
                $season = $query->fetch(\PDO::FETCH_ASSOC);
                if (!$season)
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_6b2c034f7d186895'));
                if (($season['connection_type'] ?? 'local') === 'remote')
                    $db = new \PDO('mysql:host=' . $season['host'] . ';port=' . (int) $season['port'] . ';dbname=' . $season['database'] . ';charset=utf8mb4', $season['username'], $season['password'], [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION, \PDO::ATTR_TIMEOUT => 5, \PDO::ATTR_EMULATE_PREPARES => false]);
            }
            $query = $db->query('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() ORDER BY TABLE_NAME LIMIT 5001');
            foreach ($query->fetchAll(\PDO::FETCH_COLUMN) as $name)
                if (self::supported($name))
                    $tables[] = $name;
            if (count($tables) > 5000)
                throw new \RuntimeException(\mvc_i18n_label('ui_36cb87a2b041c870'));
            if ($table !== '' && in_array($table, $tables, true)) {
                $query = $db->prepare('SELECT COLUMN_NAME,DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? ORDER BY ORDINAL_POSITION LIMIT 2049');
                $query->execute([$table]);
                foreach ($query->fetchAll(\PDO::FETCH_ASSOC) as $column)
                    if (self::supported($column['COLUMN_NAME']))
                        $columns[] = ['name' => $column['COLUMN_NAME'], 'type' => $column['DATA_TYPE']];
                if (count($columns) > 2048)
                    throw new \RuntimeException(\mvc_i18n_label('ui_d8ca8fb1bcdb8343'));
            }
        }
        return ['status' => 'success', 'tables' => $tables, 'columns' => $columns, 'table' => $table, 'table_exists' => $table !== '' && in_array($table, $tables, true)];
    }
}
