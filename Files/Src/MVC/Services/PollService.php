<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/CommunityRepository.php';

final class PollService
{
    public function __construct(
        private CommunityRepository $repo
    ) {}

    public static function open(array $p): bool
    {
        $now = date('Y-m-d H:i:s');
        return !empty($p['active']) && (!$p['start'] || $p['start'] <= $now) && (!$p['end'] || $p['end'] > $now);
    }

    public function save(array $d): array
    {
        $id = CommunityRepository::integer($d['id'] ?? 0, 0, PHP_INT_MAX);
        $question = CommunityRepository::text($d['question'] ?? '', 250);
        $options = $d['options'] ?? [];
        if (!is_array($options) || count($options) < 2 || count($options) > 20)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_78a954c10627dd19'));
        $options = array_map(fn($v) => CommunityRepository::text($v, 150), array_values($options));
        if (count(array_unique(array_map('mb_strtolower', $options))) !== count($options))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_125375f71fa2b884'));
        $p = ['id' => $id, 'question' => $question, 'options' => $options, 'multiple' => !empty($d['multiple']), 'active' => !empty($d['active']), 'start' => CommunityRepository::date($d['start'] ?? null), 'end' => CommunityRepository::date($d['end'] ?? null), 'show_results' => !empty($d['show_results']), 'updated_at' => date('Y-m-d H:i:s')];
        if ($p['start'] && $p['end'] && $p['start'] >= $p['end'])
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_e14e520f5bb4aa7c'));
        return $this->repo->transaction(function (&$s) use ($id, $p) {
            if ($id && !isset($s['polls'][$id]))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_c5efc4f8a4cbe1e9'));
            if ($id) {
                $old = $s['polls'][$id];
                $hasVotes = false;
                foreach ($s['ballots'] as $ballot)
                    if ($ballot['poll_id'] === $id) {
                        $hasVotes = true;
                        break;
                    }
                if ($hasVotes && ($old['options'] !== $p['options'] || $old['multiple'] !== $p['multiple'])) {
                    $before = $old['options'];
                    $after = $p['options'];
                    sort($before, SORT_STRING);
                    sort($after, SORT_STRING);
                    if ($before !== $after || $old['multiple'] !== $p['multiple'])
                        throw new \InvalidArgumentException(\mvc_i18n_label('ui_04ab3093ac54169e'));
                    foreach ($s['ballots'] as &$ballot)
                        if ($ballot['poll_id'] === $id)
                            $ballot['choices'] = array_map(fn($i) => array_search($old['options'][$i], $p['options'], true), $ballot['choices']);
                    unset($ballot);
                }
            }
            $id = $id ?: $s['next_poll']++;
            $p['id'] = $id;
            $s['polls'][$id] = $p;
            return ['status' => 'success', 'poll' => $p];
        });
    }

    public function listing(int $user, bool $admin = false): array
    {
        return $this->repo->transaction(function (&$s) use ($user, $admin) {
            $list = [];
            foreach ($s['polls'] as $p) {
                if (!$admin && !$p['active'])
                    continue;
                $counts = array_fill(0, count($p['options']), 0);
                $voted = [];
                $total = 0;
                foreach ($s['ballots'] as $b) {
                    if ($b['poll_id'] !== $p['id'])
                        continue;
                    $total++;
                    foreach ($b['choices'] as $i)
                        $counts[$i]++;
                    if ($b['user_id'] === $user)
                        $voted = $b['choices'];
                }
                $p['votes'] = $total;
                $p['voted'] = $voted;
                $p['open'] = self::open($p);
                $p['counts'] = ($admin || $p['show_results'] || !$p['open'] || $voted) ? $counts : null;
                $list[] = $p;
            }
            return ['status' => 'success', 'polls' => array_reverse($list)];
        });
    }

    public function vote(int $user, int $id, array $choices): array
    {
        if ($user < 1)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_e69d60d92b7722cb'));
        $choices = array_values(array_unique(array_map(fn($v) => CommunityRepository::integer($v, 0, 19), $choices)));
        return $this->repo->transaction(function (&$s) use ($user, $id, $choices) {
            $p = $s['polls'][$id] ?? null;
            if (!$p || !self::open($p))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_b8b06237c168b3bf'));
            if (!$choices || (!$p['multiple'] && count($choices) !== 1) || max($choices) >= count($p['options']))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_a0e7c3958275043d'));
            $key = $id . ':' . $user;
            if (isset($s['ballots'][$key]))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_98e1c2a484fc6426'));
            $s['ballots'][$key] = ['poll_id' => $id, 'user_id' => $user, 'choices' => $choices, 'date' => date('c')];
            return ['status' => 'success'];
        });
    }

    public function delete(array $ids): array
    {
        if (!$ids || count($ids) > 100)
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_ffb430546d393cb5'));
        $ids = array_map(fn($i) => CommunityRepository::integer($i, 1, PHP_INT_MAX), $ids);
        return $this->repo->transaction(function (&$s) use ($ids) {
            foreach ($ids as $id)
                unset($s['polls'][$id]);
            foreach ($s['ballots'] as $k => $b)
                if (in_array($b['poll_id'], $ids, true))
                    unset($s['ballots'][$k]);
            return ['status' => 'success'];
        });
    }
}
