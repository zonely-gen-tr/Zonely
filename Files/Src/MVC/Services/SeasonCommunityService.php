<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/CommunityRepository.php';

final class SeasonCommunityService
{
    public function __construct(
        private CommunityRepository $repo
    ) {}

    private static function json($value): array
    {
        if (is_array($value))
            return $value;
        $r = json_decode((string) $value, true);
        return is_array($r) ? $r : [];
    }

    public static function image($value): string
    {
        $s = CommunityRepository::text($value ?? '', 1000, false);
        if ($s === '')
            return '';
        if (str_starts_with($s, '/Files/Assets/img/') && !str_contains($s, '..') && !preg_match('/[<>"\x00-\x20]/', $s))
            return $s;
        if (filter_var($s, FILTER_VALIDATE_URL) && strtolower((string) parse_url($s, PHP_URL_SCHEME)) === 'https' && !parse_url($s, PHP_URL_USER))
            return $s;
        throw new \InvalidArgumentException(\mvc_i18n_label('ui_dafc53955fbe21e0'));
    }

    public static function icon($value): string
    {
        if (!is_string($value))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_6641680122bfbbe1'));
        $name = trim($value);
        if (preg_match('/^(?:fas|far|fab) fa-([a-z0-9-]+)$/D', $name, $match))
            $name = $match[1];
        if ($name !== '' && !preg_match('/^[a-z][a-z0-9-]{0,63}$/D', $name))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_1cff7c0fd1d9c4cd'));
        return $name;
    }

    private function records(array $state): array
    {
        $rows = [];
        foreach ($this->repo->rows('seasons') as $s)
            $rows[(int) $s['id']] = $s;
        foreach ($state['season_records'] as $id => $s)
            $rows[$id] = $s;
        return $rows;
    }

    public function catalog(bool $admin = false): array
    {
        return $this->repo->transaction(function (&$state) use ($admin) {
            $out = [];
            foreach ($this->records($state) as $s) {
                if (!$admin && empty($s['season_active']))
                    continue;
                $feature = $state['season_features'][$s['id']] ?? array_replace(self::defaults(), ['time_column' => '']);
                $s['feature'] = $feature;
                $s['table_columns'] = self::json($s['table_columns'] ?? []);
                if (!$admin) {
                    $s = array_intersect_key($s, array_flip(['id', 'title', 'season_start', 'season_end', 'season_mode', 'season_active', 'table_columns', 'created_at']));
                    $periods = $this->weeks($s);
                    $s['weeks'] = ($feature['time_column'] ?? 'created_at') !== '' ? $periods['weeks'] : [];
                    $s['current_week'] = $periods['current'];
                    $s['open'] = $this->active($s);
                    $s['summary'] = $feature['summary'] ?? '';
                    $s['image'] = $feature['image'];
                    $s['pass_enabled'] = !empty($feature['pass']['enabled']);
                    $s['pass_title'] = $feature['pass']['title'];
                }
                $out[] = $s;
            }
            return ['status' => 'success', 'seasons' => array_values($out)];
        });
    }

    public static function defaults(): array
    {
        return ['image' => '', 'summary' => '', 'server_id' => 0, 'time_column' => 'created_at', 'pass' => ['enabled' => false, 'title' => 'Sezon Bileti', 'rewards_title' => \mvc_i18n_label('ui_a48aa2f156020f95'), 'progress_column' => '', 'premium_price' => 0, 'tiers' => []]];
    }

    public function profileCards(int $user): array
    {
        $cards = [];
        foreach ($this->catalog()['seasons'] as $season) {
            try {
                $d = $this->details((int) $season['id'], $user);
                $stats = [];
                foreach ($d['columns'] as $c)
                    $stats[] = ['title' => $c['title'], 'value' => (float) ($d['user'][$c['name']] ?? 0)];
                $cards[] = ['id' => $d['id'], 'title' => $d['title'], 'image' => $d['image'], 'summary' => $season['summary'] ?? '', 'server' => $d['server'], 'rank' => $d['user']['rank'] ?? null, 'stats' => $stats];
            } catch (\Throwable $e) {
                error_log('[Profile season] ' . $season['id'] . ' ' . $e->getMessage());
                $cards[] = ['id' => (int) $season['id'], 'title' => $season['title'], 'image' => $season['image'] ?? '', 'server' => '', 'rank' => null, 'stats' => [], 'unavailable' => true];
            }
        }
        return ['status' => 'success', 'cards' => $cards];
    }

    public function rewardCatalog(): array
    {
        $out = [];
        foreach (['dailychests', 'crates'] as $table) {
            try {
                $rows = $this->repo->rows($table);
            } catch (\PDOException $e) {
                if ((int) ($e->errorInfo[1] ?? 0) === 1146)
                    continue;
                throw $e;
            }
            foreach ($rows as $row)
                foreach (self::json($row['rewards_json'] ?? []) as $i => $r) {
                    if (!in_array($r['type'] ?? '', ['CREDIT', 'COMMAND'], true))
                        continue;
                    $out[] = ['key' => $table . ':' . $row['id'] . ':' . $i, 'name' => $row['name'] . ' · ' . (($r['type'] === 'CREDIT') ? ((float) ($r['credit_amount'] ?? 0) . \mvc_i18n_label('ui_fe9db77b0dca2052')) : 'Sunucu komutu'), 'reward' => $r];
                }
        }
        return $out;
    }

    private function feature(array $d, array $native): array
    {
        $f = self::defaults();
        $f['summary'] = CommunityRepository::text($d['summary'] ?? '', 220, false);
        $f['image'] = self::image($d['image'] ?? '');
        $f['server_id'] = 0;
        $servers = array_column($this->repo->rows('plugin_servers'), null, 'id');
        $f['time_column'] = trim((string) ($d['time_column'] ?? 'created_at'));
        if ($f['time_column'] !== '')
            CommunityRepository::identifier($f['time_column']);
        $pass = $d['pass'] ?? [];
        $f['pass']['enabled'] = !empty($pass['enabled']);
        if (!$f['pass']['enabled'])
            return $f;
        $p = &$f['pass'];
        $p['title'] = CommunityRepository::text($pass['title'] ?? 'Sezon Bileti', 100);
        $p['rewards_title'] = CommunityRepository::text($pass['rewards_title'] ?? \mvc_i18n_label('ui_a48aa2f156020f95'), 100);
        $allowed = array_column(self::json($native['table_columns'] ?? []), 'name');
        $allowed[] = $native['score_column'];
        $p['progress_column'] = (string) ($pass['progress_column'] ?? $native['score_column']);
        if (!in_array($p['progress_column'], $allowed, true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_319dd213e1dced3c'));
        $price = filter_var($pass['premium_price'] ?? 0, FILTER_VALIDATE_FLOAT);
        if ($price === false || !is_finite($price) || $price < 0 || $price > 1000000)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_4b628cbc11df5cf3'));
        $p['premium_price'] = round($price, 2);
        $tiers = $pass['tiers'] ?? [];
        if (!is_array($tiers) || !count($tiers) || count($tiers) > 100)
            throw new \InvalidArgumentException('1–100 seviye ekleyin.');
        $last = -1;
        $import = array_column($this->rewardCatalog(), null, 'key');
        foreach (array_values($tiers) as $i => $tier) {
            $goal = CommunityRepository::integer($tier['goal'] ?? null, 1, 1000000000);
            if ($goal <= $last)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_b78669f521ef7190'));
            $last = $goal;
            $item = ['level' => $i + 1, 'goal' => $goal];
            foreach (['free', 'premium'] as $lane) {
                $r = $tier[$lane] ?? null;
                if (!$r) {
                    $item[$lane] = null;
                    continue;
                }
                if ($lane === 'premium' && $p['premium_price'] <= 0)
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_9fecce3054cc9e57'));
                if (!empty($r['source'])) {
                    if (!isset($import[$r['source']]))
                        throw new \InvalidArgumentException(\mvc_i18n_label('ui_38d1d3089bb27a9d'));
                    $source = $r['source'];
                    $selectedIcon = $r['icon'] ?? null;
                    $r = $import[$source]['reward'];
                    $r['source'] = $source;
                    if ($selectedIcon !== null)
                        $r['icon'] = $selectedIcon;
                }
                $name = CommunityRepository::text($r['name'] ?? ($r['type'] === 'CREDIT' ? \mvc_i18n_label('ui_fe9db77b0dca2052') : \mvc_i18n_label('ui_f87e053428217fdf')), 100);
                $reward = ['name' => $name, 'type' => $r['type'] ?? '', 'image' => self::image($r['image'] ?? ''), 'icon' => self::icon($r['icon'] ?? (($r['type'] ?? '') === 'CREDIT' ? 'dollar-sign' : 'gift'))];
                if ($reward['type'] === 'CREDIT') {
                    $n = filter_var($r['credit_amount'] ?? $r['amount'] ?? null, FILTER_VALIDATE_FLOAT);
                    if ($n === false || !is_finite($n) || $n <= 0 || $n > 1000000)
                        throw new \InvalidArgumentException(\mvc_i18n_label('ui_3f96b73a38f8c7ec'));
                    $reward['credit_amount'] = round($n, 2);
                } elseif ($reward['type'] === 'COMMAND') {
                    $reward['servers'] = [];
                    foreach ($r['servers'] ?? [] as $server) {
                        $id = CommunityRepository::integer($server['id'] ?? 0, 1, PHP_INT_MAX);
                        if (!isset($servers[$id]))
                            throw new \InvalidArgumentException(\mvc_i18n_label('ui_c43da97c046ffccb'));
                        $commands = [];
                        foreach ($server['commands'] ?? [] as $cmd) {
                            $text = CommunityRepository::text(is_array($cmd) ? ($cmd['cmd'] ?? '') : $cmd, 500);
                            if (preg_match('/[\r\n\x00]/', $text))
                                throw new \InvalidArgumentException(\mvc_i18n_label('ui_91976b800ebb76db'));
                            $commands[] = ['cmd' => ltrim($text, '/'), 'desc' => CommunityRepository::text(is_array($cmd) ? ($cmd['desc'] ?? '') : '', 500, false)];
                        }
                        if (!$commands || count($commands) > 30)
                            throw new \InvalidArgumentException(\mvc_i18n_label('ui_d7c0891b4e9f0333'));
                        $reward['servers'][] = ['id' => $id, 'commands' => $commands];
                    }
                    if (!$reward['servers'] || count($reward['servers']) > 10)
                        throw new \InvalidArgumentException(\mvc_i18n_label('ui_e60aedf56151bebe'));
                } else
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_6cff84d8def556f0'));
                $item[$lane] = $reward;
            }
            if (!$item['free'] && !$item['premium'])
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_85184510857aad2e'));
            $p['tiers'][] = $item;
        }
        return $f;
    }

    public function save(array $d, int $admin): array
    {
        $id = CommunityRepository::integer($d['id'] ?? 0, 0, PHP_INT_MAX);
        $old = $this->catalog(true)['seasons'];
        $prior = null;
        foreach ($old as $s)
            if ((int) $s['id'] === $id)
                $prior = $s;
        if ($id && !$prior)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_6b2c034f7d186895'));
        $s = ['title' => CommunityRepository::text($d['title'] ?? '', 255), 'connection_type' => ($d['connection_type'] ?? 'local'), 'host' => CommunityRepository::text($d['host'] ?? '', 255, false), 'port' => (string) CommunityRepository::integer(($d['port'] ?? '') ?: 3306, 1, 65535), 'database' => CommunityRepository::text($d['database'] ?? '', 255, false), 'username' => CommunityRepository::text($d['username'] ?? '', 255, false), 'password' => (string) ($d['password'] ?? ''), 'table_name' => (string) ($d['table'] ?? $d['table_name'] ?? ''), 'username_column' => (string) ($d['username_column'] ?? ''), 'score_column' => (string) ($d['score_column'] ?? ''), 'season_mode' => $d['season_mode'] ?? 'fixed', 'season_start' => CommunityRepository::date($d['season_start'] ?? null), 'season_end' => CommunityRepository::date($d['season_end'] ?? null), 'season_active' => empty($d['season_active']) ? 0 : 1];
        foreach (['table_name', 'username_column', 'score_column'] as $key)
            CommunityRepository::identifier($s[$key]);
        if (!in_array($s['connection_type'], ['local', 'remote'], true) || !in_array($s['season_mode'], ['fixed', 'permanent'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_70193b2020da5cfa'));
        if ($s['connection_type'] === 'remote' && (!$s['host'] || !$s['database'] || !$s['username']))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_88e37a6ccf26dd67'));
        if ($s['season_mode'] === 'fixed' && (!$s['season_start'] || !$s['season_end'] || $s['season_start'] >= $s['season_end']))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_b1bddb6f5d051a63'));
        if (!$s['password'] && $prior)
            $s['password'] = $prior['password'] ?? '';
        $cols = [];
        foreach ($d['column_titles'] ?? [] as $i => $label) {
            $name = trim((string) ($d['column_names'][$i] ?? ''));
            if (trim((string) $label) === '' && $name === '')
                continue;
            CommunityRepository::identifier($name);
            $cols[] = ['title' => CommunityRepository::text($label, 100), 'name' => $name];
        }
        if (count($cols) > 20)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_08dc12f2251f47b3'));
        $s['table_columns'] = json_encode($cols, JSON_UNESCAPED_UNICODE);
        $s['servers_json'] = json_encode(self::json($d['servers_json'] ?? []), JSON_UNESCAPED_UNICODE);
        $s['has_reward'] = !empty($d['reward']) ? 1 : 0;
        $extra = self::json($d['community_config'] ?? []);
        $feature = $this->feature($extra, $s);
        return $this->repo->transaction(function (&$state) use ($s, $id, $feature, $admin) {
            $native = $s;
            if ($this->repo->isDemo()) {
                $records = $this->records($state);
                $id = $id ?: max(array_merge([0], array_keys($records))) + 1;
                $native['id'] = $id;
                $native['userid'] = $admin;
                $native['created_at'] = $state['season_records'][$id]['created_at'] ?? date('Y-m-d H:i:s');
                $state['season_records'][$id] = $native;
            } else {
                $db = $this->repo->db;
                if ($id) {
                    $keys = array_keys($s);
                    $q = $db->prepare('UPDATE seasons SET ' . implode(',', array_map(fn($key) => '`' . $key . '`=?', $keys)) . ', updated_at=? WHERE id=?');
                    $q->execute([...array_values($s), date('Y-m-d H:i:s'), $id]);
                } else {
                    $native['userid'] = $admin;
                    $native['created_at'] = date('Y-m-d H:i:s');
                    $keys = array_keys($native);
                    $q = $db->prepare('INSERT INTO seasons (`' . implode('`,`', $keys) . '`) VALUES (' . implode(',', array_fill(0, count($keys), '?')) . ')');
                    $q->execute(array_values($native));
                    $id = (int) $db->lastInsertId();
                }
            }
            $state['season_features'][$id] = $feature;
            return ['status' => 'success', 'id' => $id, 'message' => 'Sezon kaydedildi.'];
        });
    }

    private function account(int $id): array
    {
        if ($id < 1)
            return [];
        if ($this->repo->isDemo()) {
            foreach ($GLOBALS['demoData']['userslist'] ?? [] as $u)
                if ((int) $u['id'] === $id)
                    return $u;
            return [];
        }
        $q = $this->repo->db->prepare('SELECT id,nick,credit FROM userslist WHERE id=?');
        $q->execute([$id]);
        return $q->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    private function aggregate(array $s, array $f, ?string $from = null, ?string $to = null): array
    {
        $columns = array_values(array_unique(array_merge([$s['score_column']], array_column(self::json($s['table_columns']), 'name'), [$f['pass']['progress_column'] ?: $s['score_column']])));
        foreach ($columns as $c)
            CommunityRepository::identifier($c);
        $start = $s['season_mode'] === 'fixed' ? ($s['season_start'] ?? null) : null;
        $end = $s['season_mode'] === 'fixed' ? ($s['season_end'] ?? null) : null;
        if ($from && (!$start || $from > $start))
            $start = $from;
        if ($to && (!$end || $to < $end))
            $end = $to;
        if ($this->repo->isDemo()) {
            $rows = $GLOBALS['demoData'][$s['table_name']] ?? [];
            $group = [];
            foreach ($rows as $r) {
                $date = (string) ($r[$f['time_column']] ?? '');
                if ($f['time_column'] && (($start && $date < $start) || ($end && $date >= $end)))
                    continue;
                $name = (string) ($r[$s['username_column']] ?? '');
                if ($name === '')
                    continue;
                if (!isset($group[$name]))
                    $group[$name] = ['username' => $name];
                foreach ($columns as $c)
                    $group[$name][$c] = ($group[$name][$c] ?? 0) + (float) ($r[$c] ?? 0);
            }
            $rows = array_values($group);
        } else {
            $db = $this->repo->db;
            if ($s['connection_type'] === 'remote') {
                $db = new \PDO('mysql:host=' . $s['host'] . ';port=' . (int) $s['port'] . ';dbname=' . $s['database'] . ';charset=utf8mb4', $s['username'], $s['password'], [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION, \PDO::ATTR_TIMEOUT => 5, \PDO::ATTR_EMULATE_PREPARES => false]);
            }
            $userCol = CommunityRepository::identifier($s['username_column']);
            $select = [$userCol . ' AS username'];
            foreach ($columns as $c)
                $select[] = 'COALESCE(SUM(' . CommunityRepository::identifier($c) . '),0) AS ' . CommunityRepository::identifier($c);
            $where = [];
            $params = [];
            if ($f['time_column']) {
                $time = CommunityRepository::identifier($f['time_column']);
                if ($start) {
                    $where[] = $time . '>=?';
                    $params[] = $start;
                }
                if ($end) {
                    $where[] = $time . '<?';
                    $params[] = $end;
                }
            }
            $q = $db->prepare('SELECT ' . implode(',', $select) . ' FROM ' . CommunityRepository::identifier($s['table_name']) . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' GROUP BY ' . $userCol . ' ORDER BY ' . CommunityRepository::identifier($s['score_column']) . ' DESC, ' . $userCol . ' ASC LIMIT 10001');
            $q->execute($params);
            $rows = $q->fetchAll(\PDO::FETCH_ASSOC);
            if (count($rows) > 10000)
                throw new \RuntimeException(\mvc_i18n_label('ui_fc0394094ea4a55f'));
        }
        usort($rows, fn($a, $b) => ((float) $b[$s['score_column']] <=> (float) $a[$s['score_column']]) ?: strcmp($a['username'], $b['username']));
        foreach ($rows as $i => &$row) {
            $row['rank'] = $i + 1;
            foreach ($columns as $c)
                $row[$c] = (float) $row[$c];
        }
        unset($row);
        return $rows;
    }

    private function publicRewards(array $season, array $servers): array
    {
        if (empty($season['has_reward']))
            return [];
        $names = array_column($servers, 'name', 'id');
        $out = [];
        foreach (self::json($season['servers_json'] ?? []) as $server) {
            $items = [];
            foreach (($server['commands'] ?? []) as $command) {
                $description = mb_substr(trim(strip_tags((string) ($command['desc'] ?? ''))), 0, 500);
                if ($description !== '')
                    $items[] = $description;
            }
            if ($items)
                $out[] = ['server' => (string) ($names[(int) ($server['id'] ?? 0)] ?? ''), 'items' => array_values(array_unique($items))];
        }
        return $out;
    }

    public function details(int $id, int $user, ?string $from = null, ?string $to = null, ?int $week = null): array
    {
        [$s, $f, $claims, $ticket] = $this->repo->transaction(function (&$st) use ($id, $user) {
            $s = $this->records($st)[$id] ?? null;
            if (!$s || empty($s['season_active']))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_6b2c034f7d186895'));
            return [$s, $st['season_features'][$id] ?? array_replace(self::defaults(), ['time_column' => '']), $st['claims'], $st['tickets'][$id . ':' . $user] ?? false];
        });
        $periods = $this->weeks($s);
        if ($week !== null && $f['time_column'] === '')
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_cde4c4f0d24314d5'));
        if ($week !== null) {
            $selected = null;
            foreach ($periods['weeks'] as $period)
                if ($period['id'] === $week)
                    $selected = $period;
            if (!$selected)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_8330c5623e5eab2f'));
            $from = $selected['from'];
            $to = $selected['to'];
        }
        $rows = $this->aggregate($s, $f, $from, $to);
        $account = $this->account($user);
        $own = null;
        foreach ($rows as $r)
            if (mb_strtolower($r['username']) === mb_strtolower((string) ($account['nick'] ?? '')))
                $own = $r;
        $progressOwn = $own;
        if ($from || $to)
            foreach ($this->aggregate($s, $f) as $r)
                if (mb_strtolower($r['username']) === mb_strtolower((string) ($account['nick'] ?? '')))
                    $progressOwn = $r;
        $score = (float) ($progressOwn[$f['pass']['progress_column'] ?: $s['score_column']] ?? 0);
        $level = 0;
        $next = null;
        foreach ($f['pass']['tiers'] as &$tier) {
            if ($score >= $tier['goal'])
                $level = $tier['level'];
            elseif (!$next)
                $next = $tier['goal'];
            foreach (['free', 'premium'] as $lane) {
                $r = $tier[$lane];
                if (!$r)
                    continue;
                $key = $id . ':' . $user . ':' . $tier['level'] . ':' . $lane;
                $receipt = $claims[$key] ?? null;
                $tier[$lane] = ['name' => $r['name'], 'image' => $r['image'] ?? '', 'icon' => self::icon($r['icon'] ?? ($r['type'] === 'CREDIT' ? 'dollar-sign' : 'gift')), 'type' => $r['type'], 'claimed' => $receipt !== null, 'delivery' => $receipt['delivery'] ?? null, 'available' => $user > 0 && !$receipt && $score >= $tier['goal'] && ($lane === 'free' || $ticket)];
            }
        }
        unset($tier);
        $servers = $this->repo->rows('plugin_servers');
        $scoreTitle = \mvc_i18n_label('ui_5c3bc005eeab81ea');
        foreach (self::json($s['table_columns']) as $c)
            if ($c['name'] === $s['score_column'])
                $scoreTitle = $c['title'];
        $columns = [['title' => $scoreTitle, 'name' => $s['score_column']]];
        foreach (self::json($s['table_columns']) as $c)
            if ($c['name'] !== $s['score_column'])
                $columns[] = $c;
        return ['status' => 'success', 'id' => $id, 'title' => $s['title'], 'image' => $f['image'], 'server' => '', 'columns' => $columns, 'weeks' => $periods['weeks'], 'current_week' => $periods['current'], 'leaders' => $this->leaderProfiles(array_slice($rows, 0, 3)), 'rows' => $rows, 'user' => $own, 'score' => $score, 'level' => $level, 'next' => $next, 'premium' => (bool) $ticket, 'pass' => $f['pass'], 'rewards' => $this->publicRewards($s, $servers), 'open' => $this->active($s)];
    }

    private function weeks(array $s): array
    {
        $now = new \DateTimeImmutable('now');
        $raw = $s['season_mode'] === 'fixed' ? ($s['season_start'] ?? null) : ($s['created_at'] ?? $s['season_start'] ?? null);
        try {
            $start = $raw ? new \DateTimeImmutable($raw) : $now;
        } catch (\Throwable $e) {
            $start = $now;
        }
        $start = $start->setTime(0, 0);
        $end = !empty($s['season_end']) && $s['season_mode'] === 'fixed' ? new \DateTimeImmutable($s['season_end']) : null;
        $through = $end && $end <= $now ? $end->modify('-1 second') : $now;
        if ($through < $start)
            $through = $start;
        $current = max(1, (int) floor((int) $start->diff($through)->format('%a') / 7) + 1);
        $weeks = [];
        for ($i = 1; $i <= $current; $i++) {
            $a = $start->modify('+' . (($i - 1) * 7) . ' days');
            $b = $a->modify('+7 days');
            if ($end && $end < $b)
                $b = $end;
            $weeks[] = ['id' => $i, 'label' => $i . '. Hafta', 'from' => $a->format('Y-m-d H:i:s'), 'to' => $b->format('Y-m-d H:i:s'), 'current' => $i === $current && $now >= $a && (!$end || $end > $now)];
        }
        return ['weeks' => $weeks, 'current' => $current];
    }

    private function leaderProfiles(array $rows): array
    {
        if (!$rows)
            return [];
        $accounts = [];
        if ($this->repo->isDemo())
            $accounts = $GLOBALS['demoData']['userslist'] ?? [];
        else {
            $names = array_column($rows, 'username');
            $q = $this->repo->db->prepare('SELECT id,nick FROM userslist WHERE nick IN (' . implode(',', array_fill(0, count($names), '?')) . ')');
            $q->execute($names);
            $accounts = $q->fetchAll(\PDO::FETCH_ASSOC);
        }
        $map = [];
        foreach ($accounts as $a)
            $map[mb_strtolower((string) $a['nick'])] = (int) $a['id'];
        foreach ($rows as &$row) {
            $id = $map[mb_strtolower($row['username'])] ?? 0;
            $row['user_id'] = $id;
            $row['avatar'] = '/Files/Assets/img/seasons/player.svg';
            if ($id && function_exists('getUserAvatar')) {
                try {
                    $avatar = (string) \getUserAvatar($id);
                    if ($avatar && (str_starts_with($avatar, '/') && !str_starts_with($avatar, '//') || filter_var($avatar, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($avatar, PHP_URL_SCHEME)), ['https', 'http'], true)))
                        $row['avatar'] = $avatar;
                } catch (\Throwable $e) {
                    error_log('[Season avatar] ' . $e->getMessage());
                }
            }
        }
        unset($row);
        return $rows;
    }

    private function active(array $s): bool
    {
        $now = date('Y-m-d H:i:s');
        return !empty($s['season_active']) && ($s['season_mode'] === 'permanent' || (($s['season_start'] ?? '') <= $now && ($s['season_end'] ?? '') > $now));
    }

    private function credit(array &$state, int $user, float $delta): void
    {
        if ($this->repo->isDemo()) {
            $balance = (float) ($state['wallets'][$user] ?? $this->account($user)['credit'] ?? 0);
            if ($balance + $delta < 0)
                throw new \InvalidArgumentException('Yeterli kredi yok.');
            $state['wallets'][$user] = $balance + $delta;
            return;
        }
        $db = $this->repo->db;
        $q = $db->prepare('SELECT credit FROM userslist WHERE id=? FOR UPDATE');
        $q->execute([$user]);
        $v = $q->fetchColumn();
        if ($v === false || $v + $delta < 0)
            throw new \InvalidArgumentException('Yeterli kredi yok.');
        $db->prepare('UPDATE userslist SET credit=credit+? WHERE id=?')->execute([$delta, $user]);
        $db->prepare('INSERT INTO lastcredits (userid,payment,api,status,type,price,gain,created_at) VALUES (?,0,?,1,2,?,?,?)')->execute([$user, 'SEASON_PASS', $delta, $delta, date('Y-m-d H:i:s')]);
    }

    public function buy(int $id, int $user): array
    {
        if (!$this->account($user))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_5f83d7786f1724a7'));
        return $this->repo->transaction(function (&$state) use ($id, $user) {
            $s = $this->records($state)[$id] ?? null;
            $p = $state['season_features'][$id]['pass'] ?? null;
            if (!$s || !$this->active($s) || empty($p['enabled']) || $p['premium_price'] <= 0)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_2b3feb806409b45b'));
            $key = $id . ':' . $user;
            if (isset($state['tickets'][$key]))
                return ['status' => 'success', 'message' => 'Biletiniz zaten aktif.'];
            $this->credit($state, $user, -$p['premium_price']);
            $state['tickets'][$key] = ['price' => $p['premium_price'], 'date' => date('c')];
            return ['status' => 'success', 'message' => 'Premium biletiniz aktif.'];
        });
    }

    public function claim(int $id, int $user, int $level, string $lane): array
    {
        if (!$this->account($user) || !in_array($lane, ['free', 'premium'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_004b71a1bde9f2fd'));
        return $this->repo->transaction(function (&$st) use ($id, $user, $level, $lane) {
            $s = $this->records($st)[$id] ?? null;
            $f = $st['season_features'][$id] ?? array_replace(self::defaults(), ['time_column' => '']);
            $p = $f['pass'];
            if (!$s || !$this->active($s) || !$p['enabled'])
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_38d45d52e8cb5e57'));
            $tier = $p['tiers'][$level - 1] ?? null;
            $reward = $tier[$lane] ?? null;
            if (!$tier || !$reward)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_818208f15c74099c'));
            $key = $id . ':' . $user . ':' . $level . ':' . $lane;
            if (isset($st['claims'][$key]))
                return ['status' => 'success', 'message' => \mvc_i18n_label('ui_3305b2c8e03dd994'), 'receipt' => $st['claims'][$key]];
            if ($lane === 'premium' && empty($st['tickets'][$id . ':' . $user]))
                throw new \InvalidArgumentException('Premium sezon bileti gerekiyor.');
            $account = $this->account($user);
            $own = null;
            foreach ($this->aggregate($s, $f) as $r)
                if (mb_strtolower($r['username']) === mb_strtolower($account['nick']))
                    $own = $r;
            $score = (float) ($own[$p['progress_column']] ?? 0);
            if ($score < $tier['goal'])
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_6359c2edabbd250b'));
            $receipt = ['date' => date('c'), 'reward' => $reward['name'], 'delivery' => 'completed'];
            if ($reward['type'] === 'CREDIT')
                $this->credit($st, $user, $reward['credit_amount']);
            else {
                $receipt['delivery'] = 'pending';
                $commands = [];
                foreach ($reward['servers'] as $server)
                    foreach ($server['commands'] as $cmd) {
                        if (!preg_match('/^[A-Za-z0-9_\.\-]{1,32}$/D', $account['nick']))
                            throw new \InvalidArgumentException(\mvc_i18n_label('ui_2c1fab6c233a9058'));
                        $commands[] = ['server_id' => $server['id'], 'command' => str_replace(['%player%', '%userid%', '%user_id%'], [$account['nick'], (string) $user, (string) $user], $cmd['cmd']), 'state' => 'pending'];
                    }
                $st['deliveries'][$key] = ['user_id' => $user, 'commands' => $commands];
            }
            $st['claims'][$key] = $receipt;
            return ['status' => 'success', 'message' => $reward['type'] === 'CREDIT' ? \mvc_i18n_label('ui_09be14c591a55efc') : \mvc_i18n_label('ui_aeed9d2656b88146'), 'receipt' => $receipt, 'key' => $key];
        });
    }

    public function deliver(string $key): array
    {
        $all = $this->repo->transaction(fn(&$s) => $s['deliveries'][$key]['commands'] ?? []);
        foreach ($all as $i => $cmd) {
            if ($cmd['state'] !== 'pending')
                continue;
            $claimed = $this->repo->transaction(function (&$s) use ($key, $i) {
                if (($s['deliveries'][$key]['commands'][$i]['state'] ?? '') !== 'pending')
                    return false;
                $s['deliveries'][$key]['commands'][$i]['state'] = 'sending';
                return true;
            });
            if (!$claimed)
                continue;
            try {
                if ($this->repo->isDemo())
                    $success = true;
                else {
                    $server = null;
                    foreach ($this->repo->rows('plugin_servers') as $r)
                        if ((int) $r['id'] === $cmd['server_id'])
                            $server = $r;
                    if (!$server)
                        throw new \RuntimeException(\mvc_i18n_label('ui_c974fe5f0fa5c5ca'));
                    $class = [1 => 'WebsenderAPI', 2 => 'ZonelyCoreAPI', 3 => 'ZonelyCoreFiveMHTTP', 4 => 'ZonelyCoreRustAPI', 5 => 'ZonelyCoreRCON'][(int) $server['plugin_id']] ?? '';
                    if (!$class || !class_exists($class))
                        throw new \RuntimeException(\mvc_i18n_label('ui_8934dda067e3fca6'));
                    $api = new $class($server['ip'], $server['password'], (int) $server['port']);
                    if (!$api->connect())
                        throw new \RuntimeException(\mvc_i18n_label('ui_0d4bf3244bed4b44'));
                    try {
                        $success = (bool) $api->sendCommand($cmd['command']);
                    } finally {
                        $api->disconnect();
                    }
                }
                $status = $success ? 'completed' : 'review';
            } catch (\Throwable $e) {
                $status = 'review';
                error_log('[Season reward delivery] ' . $key . ' ' . $e->getMessage());
            }
            $this->repo->transaction(function (&$s) use ($key, $i, $status) {
                $s['deliveries'][$key]['commands'][$i]['state'] = $status;
            });
        }
        return $this->repo->transaction(function (&$s) use ($key) {
            $commands = $s['deliveries'][$key]['commands'] ?? [];
            $done = $commands && !array_filter($commands, fn($c) => $c['state'] !== 'completed');
            if (isset($s['claims'][$key]))
                $s['claims'][$key]['delivery'] = $done ? 'completed' : 'review';
            return ['status' => 'success', 'delivery' => $done ? 'completed' : 'review'];
        });
    }
}
