<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/RouteCatalog.php';
require_once __DIR__ . '/NavigationRoutePolicy.php';

final class NavigationService
{
    public RouteCatalog $catalog;

    public function __construct(
        private string $root,
        private $db,
        private ?string $file = null
    ) {
        $this->catalog = new RouteCatalog($root);
    }

    public static function runtime(): self
    {
        return new self(__ROOT__, $GLOBALS['db'] ?? null, !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) ? __ROOT__ . '/demo/navigation-state.json' : null);
    }

    public function state(): array
    {
        if ($this->file !== null)
            return is_file($this->file) ? json_decode(file_get_contents($this->file), true, 512, JSON_THROW_ON_ERROR) : [];
        try {
            $v = $this->db->query('SELECT payload FROM zonely_navigation_state WHERE id=1')->fetchColumn();
            return $v ? json_decode($v, true, 512, JSON_THROW_ON_ERROR) : [];
        } catch (\PDOException $e) {
            if ((string) $e->getCode() === '42S02')
                return [];
            throw $e;
        }
    }

    public function filters(?array $state = null): array
    {
        $s = $state ?? $this->state();
        if (isset($s['filters']))
            return $s['filters'];
        if ($this->file !== null)
            return $GLOBALS['demoData']['routefilters'] ?? [];
        return $this->db->query('SELECT * FROM routefilters ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,row_order,id')->fetchAll(\PDO::FETCH_ASSOC);
    }

    private function transaction(callable $fn)
    {
        if ($this->file !== null) {
            $lock = fopen($this->file . '.lock', 'c+');
            if (!$lock || !flock($lock, LOCK_EX))
                throw new \RuntimeException(\mvc_i18n_label('ui_551407214fc8a3b4'));
            $tmp = null;
            try {
                $s = $this->state();
                $r = $fn($s);
                $json = json_encode($s, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                $tmp = tempnam(dirname($this->file), 'navigation-');
                if (file_put_contents($tmp, $json) !== strlen($json))
                    throw new \RuntimeException(\mvc_i18n_label('ui_90ccda5b0f7e5744'));
                $saved = false;
                for ($attempt = 0; $attempt < 20; $attempt++) {
                    if (@rename($tmp, $this->file)) {
                        $saved = true;
                        break;
                    }
                    usleep(50000);
                }
                if (!$saved)
                    throw new \RuntimeException(\mvc_i18n_label('ui_90ccda5b0f7e5744'));
                $tmp = null;
                return $r;
            } finally {
                if ($tmp && is_file($tmp))
                    unlink($tmp);
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
        $db = $this->db;
        try {
            $hasState = $db->query('SELECT id FROM zonely_navigation_state WHERE id=1')->fetchColumn() !== false;
        } catch (\PDOException $tableError) {
            if ((int)($tableError->errorInfo[1] ?? 0) !== 1146 || $db->inTransaction()) throw $tableError;
            $db->exec('CREATE TABLE IF NOT EXISTS zonely_navigation_state (id INT PRIMARY KEY,payload LONGTEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
            $hasState = false;
        }
        if (!$hasState) {
            $db->prepare('INSERT IGNORE INTO zonely_navigation_state (id,payload) VALUES (1,?)')->execute(['{}']);
        }
        $db->beginTransaction();
        try {
            $s = json_decode($db->query('SELECT payload FROM zonely_navigation_state WHERE id=1 FOR UPDATE')->fetchColumn(), true, 512, JSON_THROW_ON_ERROR);
            $r = $fn($s);
            $db->prepare('UPDATE zonely_navigation_state SET payload=? WHERE id=1')->execute([json_encode($s, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
            $db->commit();
            return $r;
        } catch (\Throwable $e) {
            if ($db->inTransaction())
                $db->rollBack();
            throw $e;
        }
    }

    public function saveFilter(array $body): array
    {
        foreach (['lastUrl', 'newUrl', 'name', 'kind', 'origin'] as $key)
            if (isset($body[$key]) && !is_string($body[$key]))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_c44b6b9fb5b88a42'));
        $id = filter_var($body['id'] ?? 0, FILTER_VALIDATE_INT);
        if ($id === false || $id < 0)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_c010f3239f4ca08e'));
        $origin = $body['origin'] ?? 'custom';
        $kind = $body['kind'] ?? 'alias';
        if (!in_array($origin, ['default', 'custom'], true) || !in_array($kind, ['alias', 'redirect'], true) || ($kind === 'redirect' && $origin !== 'custom'))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_fcec5b2ed760788d'));
        $from = trim($body['lastUrl'] ?? '');
        $to = trim($body['newUrl'] ?? '');
        $name = trim($body['name'] ?? '');
        if (strlen($name) > 180 || preg_match('/[\x00-\x1f\x7f]/', $name))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_d8856ca7525bb80f'));
        $r = $this->catalog->find($from);
        if ($kind === 'redirect') {
            if (!NavigationRoutePolicy::path($from) || str_contains($from, '%') || $from === '/' || str_contains($from, '.'))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_c2f20fb15a55cf8e'));
            $from = rtrim($from, '/');
            $site = (string) ($GLOBALS['getSettings']['siteURL'] ?? '');
            if (!NavigationRoutePolicy::destination($to, $site))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_763984f37f7f3e52'));
            foreach ($this->catalog->all() as $other)
                if (RouteCatalog::match($other['canonical'], $from) !== null)
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_0458f5f1460629f2'));
        } else {
            if (!$r)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_2e856cd687440652'));
            if (!NavigationRoutePolicy::path($to, $r['scope'] === 'admin', true) || str_contains($to, '%'))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_f05542b78a79a56f'));
            $to = rtrim($to, '/') ?: '/';
            preg_match_all('/\{([A-Za-z0-9_]+)\}/', $to, $p);
            $a = $p[1];
            $b = $r['parameters'];
            sort($a);
            sort($b);
            if ($a !== $b || str_contains(preg_replace('/\{[A-Za-z0-9_]+\}/', '', $to), '{') || str_contains(preg_replace('/\{[A-Za-z0-9_]+\}/', '', $to), '}'))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_94b9f611bd23ac92'));
            if ($from === $to && $name === '')
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_5fd129fd3e10c5ec'));
            foreach ($this->catalog->all() as $other) {
                if ($other['canonical'] === $from)
                    continue;
                if ($to === $other['canonical'] || RouteCatalog::match($other['canonical'], preg_replace('/\{[A-Za-z0-9_]+\}/', '1', $to)) !== null)
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_0458f5f1460629f2'));
            }
        }
        return $this->transaction(function (&$s) use ($id, $from, $to, $name, $origin, $kind) {
            $filters = $s['filters'] ?? $this->filters();
            $found = false;
            foreach ($filters as $f) {
                if ((int) $f['id'] === $id) {
                    $found = true;
                    $origin = $f['origin'] ?? 'custom';
                    if ($origin === 'default' && ($from !== $f['lastUrl'] || $kind !== 'alias'))
                        throw new \InvalidArgumentException(\mvc_i18n_label('ui_436750e03624defd'));
                    continue;
                }
                $fKind = $f['kind'] ?? 'alias';
                $paths = $kind === 'redirect' ? [$from] : [$from, $to];
                $otherPaths = $fKind === 'redirect' ? [$f['lastUrl']] : [$f['lastUrl'], $f['newUrl']];
                foreach ($paths as $a)
                    foreach ($otherPaths as $b)
                        if (RouteCatalog::match($a, preg_replace('/\{[A-Za-z0-9_]+\}/', '1', $b)) !== null || RouteCatalog::match($b, preg_replace('/\{[A-Za-z0-9_]+\}/', '1', $a)) !== null)
                            throw new \InvalidArgumentException(\mvc_i18n_label('ui_fccdc0c56f60f7c6'));
            }
            if ($id && !$found)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_513f740a3cd4ffa5'));
            $row = ['id' => $id ?: max(array_merge([0], array_column($filters, 'id'))) + 1, 'origin' => $origin, 'kind' => $kind, 'name' => $name, 'lastUrl' => $from, 'newUrl' => $to, 'userid' => (int) ($GLOBALS['getAccount']['id'] ?? 0), 'created_at' => date('Y-m-d H:i:s')];
            if ($id) {
                foreach ($filters as &$f) {
                    if ((int) $f['id'] !== $id)
                        continue;
                    if ($f['lastUrl'] !== $from && ($f['kind'] ?? 'alias') === 'redirect' && !empty($s['disabledRoutes'][$f['lastUrl']])) {
                        unset($s['disabledRoutes'][$f['lastUrl']]);
                        $s['disabledRoutes'][$from] = true;
                    }
                    $f = $row;
                    break;
                }
                unset($f);
            } else
                $filters[] = $row;
            $s['filters'] = array_values($filters);
            $this->mirrorFilters($s['filters']);
            return $row;
        });
    }

    public function redirectTarget(string $path, ?array $filters = null): ?string
    {
        if (!NavigationRoutePolicy::path($path))
            return null;
        foreach ($filters ?? $this->filters() as $filter) {
            if (($filter['kind'] ?? 'alias') !== 'redirect' || !NavigationRoutePolicy::path((string) $filter['lastUrl']))
                continue;
            if (rtrim($path, '/') !== $filter['lastUrl'])
                continue;
            return NavigationRoutePolicy::destination((string) $filter['newUrl'], (string) ($GLOBALS['getSettings']['siteURL'] ?? ''));
        }
        return null;
    }

    public function setRouteEnabled(string $canonical, bool $enabled): void
    {
        $this->transaction(function (array &$state) use ($canonical, $enabled) {
            if (!$this->catalog->canDisable($canonical, $this->filters($state))) {
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_2e856cd687440652'));
            }
            if ($enabled) {
                unset($state['disabledRoutes'][$canonical]);
            } else {
                $state['disabledRoutes'][$canonical] = true;
            }
        });
    }

    private function mirrorFilters(array $filters): void
    {
        if ($this->file !== null)
            return;
        $this->db->exec('DELETE FROM routefilters');
        $stmt = $this->db->prepare('INSERT INTO routefilters (id,row_order,userid,lastUrl,newUrl,created_at) VALUES (?,?,?,?,?,?)');
        foreach ($filters as $i => $f)
            $stmt->execute([$f['id'], $i, $f['userid'] ?? 0, $f['lastUrl'], $f['newUrl'], $f['created_at'] ?? date('Y-m-d H:i:s')]);
    }

    public function deleteFilter(int $id): void
    {
        $this->transaction(function (&$state) use ($id) {
            $filters = $this->filters($state);
            foreach ($filters as $index => $filter) {
                if ((int) $filter['id'] !== $id)
                    continue;
                if (($filter['origin'] ?? 'custom') === 'default') {
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_a989718de0abcc4e'));
                }
                if (($filter['kind'] ?? 'alias') === 'redirect') {
                    unset($state['disabledRoutes'][$filter['lastUrl']]);
                }
                unset($filters[$index]);
                $state['filters'] = array_values($filters);
                $this->mirrorFilters($state['filters']);
                return;
            }
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_513f740a3cd4ffa5'));
        });
    }

    public function reorderFilters(array $ids): void
    {
        $this->transaction(function (&$s) use ($ids) {
            $filters = $s['filters'] ?? $this->filters();
            $ids = array_map('intval', $ids);
            $all = array_map('intval', array_column($filters, 'id'));
            $sorted = $ids;
            sort($sorted);
            sort($all);
            if ($all !== $sorted)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_697136d233c7caee'));
            $byId = array_column($filters, null, 'id');
            $s['filters'] = array_map(fn($id) => $byId[$id], $ids);
            $this->mirrorFilters($s['filters']);
        });
    }

    public function defaultsKey(): string
    {
        $a = $GLOBALS['getSettings']['addons'] ?? [];
        if (is_string($a))
            $a = json_decode($a, true) ?: [];
        if (empty($a['ingame']))
            return !empty($a['smmPanel']) || !empty($a['smm']) || !empty($a['smmpanel']) ? 'smm' : 'other';
        $game = strtolower((string) ($a['game'] ?? 'minecraft'));
        if ($game === '')
            $game = 'minecraft';
        return ['minecraft' => 'game', 'counter-strike' => 'csgo', 'ark' => 'arksurvival', 'ark_survival' => 'arksurvival', 'gmod' => 'garrysmod'][$game] ?? (in_array($game, ['game', 'hytale', 'gtavi', 'fivem', 'roblox', 'csgo', 'rust', 'arksurvival', 'garrysmod', 'unturned'], true) ? $game : 'other');
    }

    public static function seedRows(string $sql, string $table): array
    {
        if (!in_array($table, ['menus', 'footermenus'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_a621d669529eeab8'));
        if (!preg_match('~INSERT\s+INTO\s+`?' . preg_quote($table, '~') . '`?\s*\(([^)]+)\)\s*VALUES\s*~i', $sql, $m, PREG_OFFSET_CAPTURE))
            throw new \RuntimeException(\mvc_i18n_label('ui_3fd28864677944fb'));
        preg_match_all('/`([^`]+)`/', $m[1][0], $cols);
        $cols = $cols[1];
        $start = $m[0][1] + strlen($m[0][0]);
        $rows = [];
        $row = [];
        $token = '';
        $quoted = false;
        $wasString = false;
        $inRow = false;
        $n = strlen($sql);
        $emit = function () use (&$row, &$token, &$wasString) {
            $v = trim($token);
            $row[] = $wasString ? $token : (strtoupper($v) === 'NULL' ? null : $v);
            $token = '';
            $wasString = false;
        };
        for ($i = $start; $i < $n; $i++) {
            $c = $sql[$i];
            if ($quoted) {
                if ($c === '\\' && $i + 1 < $n) {
                    $next = $sql[++$i];
                    $token .= ['n' => "\n", 'r' => "\r", 't' => "\t", '0' => "\0"][$next] ?? $next;
                } elseif ($c === "'") {
                    if (($sql[$i + 1] ?? '') === "'") {
                        $token .= "'";
                        $i++;
                    } else
                        $quoted = false;
                } else
                    $token .= $c;
                continue;
            }
            if ($c === ';' && !$inRow)
                break;
            if (!$inRow) {
                if ($c === '(') {
                    $inRow = true;
                    $row = [];
                    $token = '';
                }
                continue;
            }
            if ($c === "'") {
                $quoted = true;
                $wasString = true;
                $token = '';
            } elseif ($c === ',')
                $emit();
            elseif ($c === ')') {
                $emit();
                if (count($row) !== count($cols))
                    throw new \RuntimeException(\mvc_i18n_label('ui_2bbe32e7b01ca050'));
                $rows[] = array_combine($cols, $row);
                $inRow = false;
            } elseif (!$wasString)
                $token .= $c;
        }
        if (!$rows || $quoted || $inRow)
            throw new \RuntimeException(\mvc_i18n_label('ui_808a4182c9550944'));
        return $rows;
    }

    public function defaults(string $table): array
    {
        $key = $this->defaultsKey();
        $file = $this->root . '/Files/Src/Install/install-' . $key . '.sql';
        if (is_file($file))
            $rows = self::seedRows(file_get_contents($file), $table);
        else {
            $seeds = json_decode(file_get_contents(__DIR__ . '/../Config/navigation-defaults.json'), true, 512, JSON_THROW_ON_ERROR);
            $rows = $seeds[$key][$table] ?? [];
        }
        if (!$rows)
            throw new \RuntimeException(\mvc_i18n_label('ui_3fd28864677944fb'));
        $site = rtrim((string) ($GLOBALS['getSettings']['siteURL'] ?? ''), '/');
        $ids = array_column($rows, 'id');
        foreach ($rows as &$row) {
            foreach (['link', 'modal_text', 'button_json', 'description'] as $field)
                if (isset($row[$field]))
                    $row[$field] = str_replace(['{{siteURL}}', '{siteURL}', '{domain}', 'https://alanadiniz.com', 'http://alanadiniz.com'], $site, (string) $row[$field]);
            if (array_key_exists('parent_id', $row) && !in_array($row['parent_id'], $ids))
                $row['parent_id'] = null;
        }
        unset($row);
        return $rows;
    }

    public function reset(string $table): array
    {
        if (!in_array($table, ['menus', 'footermenus'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_a621d669529eeab8'));
        $rows = $this->defaults($table);
        return $this->transaction(function (&$s) use ($table, $rows) {
            if ($this->file !== null)
                $s[$table] = $rows;
            else {
                $columns = $this->db->query('SHOW COLUMNS FROM `' . $table . '`')->fetchAll(\PDO::FETCH_COLUMN);
                $allowed = array_values(array_intersect(array_keys($rows[0]), $columns));
                if (!in_array('id', $allowed, true) || !in_array('link', $allowed, true))
                    throw new \RuntimeException(\mvc_i18n_label('ui_980f8ad1ebe23ad5'));
                $this->db->exec('DELETE FROM `' . $table . '`');
                $stmt = $this->db->prepare('INSERT INTO `' . $table . '` (`' . implode('`,`', $allowed) . '`) VALUES (' . implode(',', array_fill(0, count($allowed), '?')) . ')');
                foreach ($rows as $row)
                    $stmt->execute(array_map(fn($c) => $c === 'parent_id' ? null : ($row[$c] ?? null), $allowed));
                if (in_array('parent_id', $allowed, true)) {
                    $parent = $this->db->prepare('UPDATE `' . $table . '` SET parent_id=?' . (in_array('updated_at', $allowed, true) ? ',updated_at=updated_at' : '') . ' WHERE id=?');
                    foreach ($rows as $row)
                        if ($row['parent_id'] !== null)
                            $parent->execute([$row['parent_id'], $row['id']]);
                }
            }
            return ['count' => count($rows), 'installation' => $this->defaultsKey()];
        });
    }

    public function overlay(): void
    {
        if ($this->file === null)
            return;
        $s = $this->state();
        foreach (['menus', 'footermenus'] as $table)
            if (isset($s[$table]))
                $GLOBALS['demoData'][$table] = $s[$table];
        if (isset($s['settings']))
            $GLOBALS['demoData']['settings'] = array_replace($GLOBALS['demoData']['settings'], $s['settings']);
    }

    public function previewWrite(callable $fn)
    {
        if ($this->file === null)
            throw new \RuntimeException(\mvc_i18n_label('ui_ec58d91916003f6e'));
        return $this->transaction($fn);
    }
}
