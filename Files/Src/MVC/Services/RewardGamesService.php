<?php

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class RewardGamesService
{
    private RewardGamesRepository $repo;

    public function __construct(RewardGamesRepository $repo)
    {
        $this->repo = $repo;
    }

    public function listing(int $user, bool $admin = false): array
    {
        return $this->repo->transaction(function (&$s, $repo) use ($user, $admin) {
            $modes = $repo->enabledModes($s);
            $games = [];
            foreach ($s['games'] as $g) {
                if (!$admin && (!$g['active'] || empty($modes[$g['mode']])))
                    continue;
                $u = $s['usage'][$user . ':' . $g['id']] ?? ['count' => 0, 'last' => 0];
                $g['usage_count'] = $u['count'];
                $g['remaining'] = max(0, $g['interval'] - (time() - $u['last']));
                $g['can_play'] = $user > 0 && !empty($modes[$g['mode']]) && $g['active'] && $g['remaining'] === 0 && (!$g['limit'] || $u['count'] < $g['limit']);
                $g['recent'] = array_slice(array_values(array_filter($s['recent'], fn($r) => $r['game_id'] === $g['id'])), 0, $g['history_limit']);
                $g['leaderboard'] = self::leaderboard($s['recent'], (int) $g['id'], (int) $g['history_limit']);
                $games[] = $g;
            }
            return ['status' => 'success', 'demo' => $repo->isDemo(), 'authenticated' => $user > 0, 'enabled' => in_array(true, $modes, true), 'enabled_modes' => $modes, 'games' => $games, 'credit' => $user > 0 ? $repo->balance($s, $user) : 0];
        });
    }

    public function save(array $data): array
    {
        $g = self::validate($data);
        return $this->repo->transaction(function (&$s) use ($g) {
            $id = (int) ($g['id'] ?? 0);
            if ($id && !isset($s['games'][$id]))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_fa316d9f7f4fdca4'));
            if ($id && $s['games'][$id]['mode'] !== $g['mode'])
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_7124c225bd023cbe'));
            if (!$id)
                $id = $s['next_id']++;
            $g['id'] = $id;
            $g['updated_at'] = gmdate('c');
            $s['games'][$id] = $g;
            return ['status' => 'success', 'game' => $g];
        });
    }

    private static function leaderboard(array $recent, int $gameId, int $limit): array
    {
        $players = [];
        foreach ($recent as $record) {
            if ((int) ($record['game_id'] ?? 0) !== $gameId || (float) ($record['amount'] ?? 0) <= 0)
                continue;
            $nick = (string) ($record['nick'] ?? '');
            if ($nick === '')
                continue;
            $key = mb_strtolower($nick);
            if (!isset($players[$key]))
                $players[$key] = ['nick' => $nick, 'amount' => 0, 'wins' => 0];
            $players[$key]['amount'] = round($players[$key]['amount'] + (float) $record['amount'], 2);
            $players[$key]['wins']++;
        }
        $players = array_values($players);
        usort($players, static function ($a, $b) {
            return ($b['amount'] <=> $a['amount']) ?: ($b['wins'] <=> $a['wins']) ?: strnatcasecmp($a['nick'], $b['nick']);
        });
        return array_slice($players, 0, max(1, min(50, $limit)));
    }

    public function toggle(bool $on, ?string $mode = null): array
    {
        if ($mode !== null && !in_array($mode, ['SPIN', 'PICK'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_65209ac8c189c46d'));
        return $this->repo->transaction(function (&$s, $r) use ($on, $mode) {
            $r->enable($s, $on, $mode);
            return ['status' => 'success', 'enabled' => $on, 'enabled_modes' => $r->enabledModes($s)];
        });
    }

    public function delete(int $id): array
    {
        return $this->repo->transaction(function (&$s) use ($id) {
            if (!isset($s['games'][$id]))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_fa316d9f7f4fdca4'));
            unset($s['games'][$id]);
            return ['status' => 'success'];
        });
    }

    private static function requireMode(string $mode): void
    {
        if (!in_array($mode, ['PICK', 'SPIN'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_65209ac8c189c46d'));
    }

    public function adminTable(string $mode, array $query): array
    {
        self::requireMode($mode);
        $all = array_values(array_filter($this->listing(0, true)['games'], fn($g) => $g['mode'] === $mode));
        $total = count($all);
        $search = $query['search'] ?? '';
        if (is_array($search))
            $search = $search['value'] ?? '';
        $search = mb_strtolower(mb_substr(trim((string) $search), 0, 200));
        foreach ($all as $i => &$g) {
            $g['position'] = $i;
            $g['reward_count'] = count($g['rewards']);
            $g['updated_at'] = $g['updated_at'] ?? '';
        }
        unset($g);
        if ($search !== '')
            $all = array_values(array_filter($all, fn($g) => mb_strpos(mb_strtolower($g['name']), $search) !== false));
        $filtered = count($all);
        $order = $query['order'][0] ?? [];
        $column = (int) ($order['column'] ?? 0);
        $field = [2 => 'name', 3 => 'price', 4 => 'reward_count', 5 => 'updated_at'][$column] ?? null;
        if ($field) {
            $direction = ($order['dir'] ?? 'asc') === 'desc' ? -1 : 1;
            usort($all, fn($a, $b) => $direction * (is_string($a[$field]) ? strnatcasecmp($a[$field], $b[$field]) : ($a[$field] <=> $b[$field])));
        }
        $start = max(0, (int) ($query['start'] ?? 0));
        $length = max(1, min(100, (int) ($query['length'] ?? 10)));
        return ['status' => 'success', 'draw' => max(0, (int) ($query['draw'] ?? 0)), 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => array_slice($all, $start, $length)];
    }

    public function deleteSelected(string $mode, array $ids): array
    {
        self::requireMode($mode);
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids || count($ids) > 100)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_1c99054f84eb5ae3'));
        return $this->repo->transaction(function (&$s) use ($mode, $ids) {
            foreach ($ids as $id)
                if (!isset($s['games'][$id]) || $s['games'][$id]['mode'] !== $mode)
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_187aa9873041aded'));
            foreach ($ids as $id)
                unset($s['games'][$id]);
            return ['status' => 'success'];
        });
    }

    public function reorder(string $mode, array $ids): array
    {
        self::requireMode($mode);
        $ids = array_map('intval', array_values($ids));
        if (count($ids) < 2 || count($ids) > 100 || count(array_unique($ids)) !== count($ids))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_dc0cf1dce663a980'));
        return $this->repo->transaction(function (&$s) use ($mode, $ids) {
            foreach ($ids as $id)
                if (!isset($s['games'][$id]) || $s['games'][$id]['mode'] !== $mode)
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_f56fd112fabf35ef'));
            $ordered = [];
            $index = 0;
            foreach ($s['games'] as $id => $g) {
                $next = in_array($id, $ids, true) ? $ids[$index++] : $id;
                $ordered[$next] = $s['games'][$next];
            }
            $s['games'] = $ordered;
            return ['status' => 'success'];
        });
    }

    public function play(int $user, string $nick, int $id, string $key, int $pick = 0): array
    {
        if ($user < 1)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_39d8e152f113df0b'));
        if (!preg_match('/^[a-f0-9-]{32,64}$/i', $key))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_a6bac1092b4696fb'));
        return $this->repo->transaction(function (&$s, $repo) use ($user, $nick, $id, $key, $pick) {
            $receipt = $user . ':' . $id . ':' . $key;
            if (isset($s['receipts'][$receipt]))
                return $s['receipts'][$receipt];
            $g = $s['games'][$id] ?? null;
            if (!$g || !$g['active'] || !$repo->enabled($s, $g['mode']))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_0bb13e370125cade'));
            if ($g['mode'] === 'PICK' && ($pick < 0 || $pick > 7))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_fbb70e5aad35dc62'));
            $u = $s['usage'][$user . ':' . $id] ?? ['count' => 0, 'last' => 0];
            if ($g['interval'] > time() - $u['last'])
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_8a8fe237e7e17999'));
            if ($g['limit'] && $u['count'] >= $g['limit'])
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_f33b27270ca9de95'));
            $balance = $repo->balance($s, $user);
            if ($balance < $g['price'])
                throw new \InvalidArgumentException('Yeterli kredi yok.');
            $total = array_sum(array_column($g['rewards'], 'weight'));
            $roll = random_int(1, $total);
            $index = 0;
            foreach ($g['rewards'] as $i => $reward) {
                $roll -= $reward['weight'];
                if ($roll <= 0) {
                    $index = $i;
                    break;
                }
            }
            $reward = $g['rewards'][$index];
            $amount = $reward['type'] === 'CREDIT' ? $reward['amount'] : 0;
            $balance = round($balance - $g['price'] + $amount, 2);
            $repo->credit($s, $user, $balance);
            $s['usage'][$user . ':' . $id] = ['count' => $u['count'] + 1, 'last' => time()];
            $record = ['game_id' => $id, 'nick' => mb_substr($nick, 0, 64), 'reward' => $reward['name'], 'amount' => $amount, 'created_at' => gmdate('c')];
            array_unshift($s['recent'], $record);
            $s['recent'] = array_slice($s['recent'], 0, 1000);
            $result = ['status' => 'success', 'demo' => $repo->isDemo(), 'reward' => $reward, 'index' => $index, 'credit' => $balance, 'request_key' => $key];
            $s['receipts'][$receipt] = $result;
            return $result;
        });
    }

    public static function validate(array $d): array
    {
        $name = trim((string) ($d['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 80)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_baf688de5ee5fb3c'));
        $mode = (string) ($d['mode'] ?? '');
        if (!in_array($mode, ['SPIN', 'PICK'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_9436fbb17fcf128d'));
        $price = filter_var($d['price'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($price === false || !is_finite($price) || $price < 0 || $price > 1000000)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_ea0106dbc784f922'));
        foreach (['interval' => 604800, 'limit' => 1000000, 'history_limit' => 50] as $k => $max) {
            $v = filter_var($d[$k] ?? null, FILTER_VALIDATE_INT);
            if ($v === false || $v < ($k === 'history_limit' ? 1 : 0) || $v > $max)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_2bf54606f64e8e7b'));
            $d[$k] = $v;
        }
        $rewards = $d['rewards'] ?? [];
        if (!is_array($rewards) || count($rewards) < 2 || count($rewards) > 24)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_d9259781f8caa58c'));
        $clean = [];
        foreach ($rewards as $r) {
            $type = $r['type'] ?? '';
            $n = trim((string) ($r['name'] ?? ''));
            $amount = filter_var($r['amount'] ?? 0, FILTER_VALIDATE_FLOAT);
            $weight = filter_var($r['weight'] ?? null, FILTER_VALIDATE_INT);
            if (!in_array($type, ['CREDIT', 'PASS'], true) || $n === '' || mb_strlen($n) > 80 || $amount === false || !is_finite($amount) || $amount < 0 || $amount > 1000000 || ($type === 'CREDIT' && $amount <= 0) || $weight === false || $weight < 1 || $weight > 100000)
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_bbcb3450aed21ab2'));
            $clean[] = ['name' => $n, 'type' => $type, 'amount' => $type === 'PASS' ? 0 : round($amount, 2), 'weight' => $weight];
        }
        return ['id' => (int) ($d['id'] ?? 0), 'name' => $name, 'mode' => $mode, 'price' => round($price, 2), 'interval' => $d['interval'], 'limit' => $d['limit'], 'history_limit' => $d['history_limit'], 'active' => !empty($d['active']), 'rewards' => $clean];
    }
}
