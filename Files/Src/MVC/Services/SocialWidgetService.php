<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/CommunityRepository.php';
require_once __DIR__ . '/YouTubeChannelService.php';

final class SocialWidgetService
{
    public const RECORD_LIMIT_COLUMNS = [
        'last_registers' => null,
        'last_orders' => 'maxSiparis',
        'last_credit_loaders' => 'maxKredi',
        'top_credit_loaders' => 'maxKrediToplam',
    ];

    public static function recordLimit(array $widget): ?int
    {
        $config = json_decode((string) ($widget['custom_html'] ?? ''), true);
        $limit = filter_var($config['record_limit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99999]]);
        return $limit === false ? null : $limit;
    }

    public static function displayedLimit($db, string $type, int $fallback): int
    {
        static $limits = null;
        if ($limits === null) {
            $limits = [];
            $rows = $db->query("SELECT widget_type, custom_html FROM widgets
                WHERE widget_type IN ('last_registers', 'last_orders', 'last_credit_loaders', 'top_credit_loaders')
                  AND COALESCE(is_passive, 0) = 0
                ORDER BY row_order IS NULL, row_order ASC, id DESC");
            foreach ($rows ?: [] as $row) {
                $key = $row['widget_type'];
                if (!array_key_exists($key, $limits))
                    $limits[$key] = self::recordLimit($row);
            }
        }
        return $limits[$type] ?? max(1, $fallback);
    }

    public function __construct(
        private CommunityRepository $repo
    ) {}

    public static function normalize(array $d): array
    {
        $platform = (string) ($d['social_platform'] ?? $d['platform'] ?? $d['widget_type'] ?? '');
        $account = trim((string) ($d['social_account'] ?? $d['account'] ?? ''));
        if ($platform === 'x') {
            if (preg_match('~^https://(?:www\.)?(?:x|twitter)\.com/([A-Za-z0-9_]{1,15})/?$~D', $account, $m))
                $account = $m[1];
            $account = ltrim($account, '@');
            if (!preg_match('/^[A-Za-z0-9_]{1,15}$/D', $account))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_bc803ca25cb2937c'));
        } elseif ($platform === 'youtube')
            $account = YouTubeChannelService::account($account);
        elseif ($platform === 'discord') {
            if (!preg_match('/^[0-9]{15,22}$/D', $account))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_53c49c0f906a5253'));
        } else
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_5bf9619f354a0226'));
        return ['platform' => $platform, 'account' => $account, 'height' => 450];
    }

    public function listing(): array
    {
        return $this->repo->transaction(function (&$s) {
            $rows = [];
            foreach ($this->repo->rows('widgets') as $r)
                $rows[(int) $r['id']] = $r;
            foreach ($s['widget_records'] ?? [] as $id => $r)
                $rows[$id] = $r;
            return array_values($rows);
        });
    }

    public function save(array $d, int $user, bool $canEditLimits = false): array
    {
        $types = require __ROOT__ . '/Files/Src/MVC/Config/widget-types.php';
        $type = trim((string) ($d['widget_type'] ?? ''));
        if ($type === 'social')
            $type = (string) ($d['social_platform'] ?? '');
        if (in_array($type, ['discord', 'legacy_discord'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_5f5868118fb11e9f'));
        if (!isset($types[$type]))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_ce0a1642ced5457f'));
        $title = CommunityRepository::text($d['title'] ?? '', 200);
        $id = CommunityRepository::integer($d['id'] ?? 0, 0, PHP_INT_MAX);
        $area = ($d['area'] ?? 'short') === 'wide' ? 'wide' : 'short';
        $content = null;
        if (in_array($type, ['youtube', 'x'], true)) {
            $config = self::normalize([...$d, 'social_platform' => $type]);
            if ($type === 'youtube')
                try {
                    $config['channel_id'] = YouTubeChannelService::channel($config['account']);
                } catch (\RuntimeException $e) {
                    throw new \InvalidArgumentException($e->getMessage());
                }
            $content = json_encode($config, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } elseif ($type === 'custom')
            $content = CommunityRepository::text($d['custom_html'] ?? '', 100000, false);
        $hasRecordLimit = array_key_exists($type, self::RECORD_LIMIT_COLUMNS);
        $limit = null;
        if ($hasRecordLimit && array_key_exists('widget_record_limit', $d)) {
            if (!$canEditLimits) {
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_e4b3a29307e7d26c'));
            }
            $limit = CommunityRepository::integer($d['widget_record_limit'], 1, 99999);
        }
        return $this->repo->transaction(function (&$state) use ($id, $user, $title, $type, $area, $content, $d, $hasRecordLimit, $limit) {
            $record = [
                'userid' => $user,
                'title' => $title,
                'widget_type' => $type,
                'area' => $area,
                'is_passive' => !empty($d['is_passive']) ? 1 : 0,
                'custom_html' => $content,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $applyRecordLimit = static function (array &$record, array $previous) use ($type, $hasRecordLimit, $limit): void {
                if (!$hasRecordLimit)
                    return;
                $effective = $limit ?? (($previous['widget_type'] ?? null) === $type ? self::recordLimit($previous) : null);
                if ($effective !== null)
                    $record['custom_html'] = json_encode(['record_limit' => $effective], JSON_THROW_ON_ERROR);
            };
            if ($this->repo->isDemo()) {
                $rows = array_column($this->repo->rows('widgets'), null, 'id');
                $rows = array_replace($rows, $state['widget_records'] ?? []);
                if ($id && !isset($rows[$id])) {
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_124e44d5993402d5'));
                }
                $applyRecordLimit($record, $rows[$id] ?? []);
                $id = $id ?: max(array_merge([0], array_keys($rows))) + 1;
                $state['widget_records'][$id] = $record + ['id' => $id];
            } else {
                $db = $this->repo->db;
                if ($id) {
                    $query = $db->prepare('SELECT widget_type, custom_html FROM widgets WHERE id = ? FOR UPDATE');
                    $query->execute([$id]);
                    if (!($previous = $query->fetch(\PDO::FETCH_ASSOC))) {
                        throw new \InvalidArgumentException(\mvc_i18n_label('ui_124e44d5993402d5'));
                    }
                    $applyRecordLimit($record, $previous);
                    $db
                        ->prepare('UPDATE widgets SET title = ?, widget_type = ?, area = ?, is_passive = ?, custom_html = ? WHERE id = ?')
                        ->execute([$title, $type, $area, $record['is_passive'], $record['custom_html'], $id]);
                } else {
                    $applyRecordLimit($record, []);
                    $db
                        ->prepare('INSERT INTO widgets (userid, title, widget_type, area, is_passive, custom_html, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)')
                        ->execute(array_values($record));
                    $id = (int) $db->lastInsertId();
                }
            }
            return ['status' => 'success', 'message' => 'Widget kaydedildi.', 'id' => $id];
        });
    }

    public static function render(array $row): string
    {
        $type = $row['widget_type'] ?? '';
        $data = json_decode((string) ($row['custom_html'] ?? ''), true) ?: [];
        if (in_array($type, ['youtube', 'x', 'discord'], true))
            $data['platform'] = $type;
        try {
            $d = self::normalize($data);
        } catch (\InvalidArgumentException $e) {
            return '';
        }
        $e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        $h = $d['height'];
        $a = $d['account'];
        $body = '';
        if ($d['platform'] === 'youtube') {
            $channel = (string) ($data['channel_id'] ?? $a);
            if (!preg_match('/^UC[A-Za-z0-9_-]{22}$/D', $channel))
                return '';
            $playlist = 'UU' . substr($channel, 2);
            $body = '<iframe class="community-youtube-frame" loading="lazy" title="YouTube kanal videoları" src="https://www.youtube-nocookie.com/embed/videoseries?list=' . $e($playlist) . '" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>';
        } elseif ($d['platform'] === 'discord')
            $body = ('<div data-discord-native><div data-discord-summary hidden><strong data-discord-name></strong><span data-discord-count></span></div><div data-discord-members></div><p data-discord-status role="status" aria-live="polite">' . htmlspecialchars(\mvc_i18n_label('ui_6ee5fe65aa8d002d'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p><a class="btn btn-primary" data-discord-join hidden target="_blank" rel="noopener noreferrer">' . htmlspecialchars(\mvc_i18n_label('ui_3cc4be61d9dc3a6f'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a></div>');
        else
            $body = '<div class="community-social-profile"><a class="community-social-account" href="https://x.com/' . $e($a) . '" target="_blank" rel="noopener noreferrer"><span class="community-social-mark" aria-hidden="true">𝕏</span><strong>@' . $e($a) . '</strong></a></div><div class="community-social-feed" data-social-feed></div><div class="community-social-status" data-social-status role="status"></div>';
        $theme = strtolower((string) ($GLOBALS['themeName'] ?? 'default'));
        $card = 'card';
        $head = 'card-header';
        $heading = 'h5';
        $mark = '';
        if ($theme === 'norix')
            return '<section class="norix-widget-card community-social-widget" data-community-social="' . $e($d['platform']) . '" data-social-account="' . $e($a) . '" data-social-height="' . $h . '"><header class="norix-card-header"><h2>' . $e($row['title'] ?? '') . '</h2></header><div class="norix-widget-body">' . $body . '</div></section>';
        if (in_array($theme, ['default', 'zonelyclient'], true)) {
            $card .= ' side-card';
            $head .= ' side-head';
            $heading = 'h3';
            $mark = '<i class="side-head-mark" data-feather="grid"></i>';
        }
        if (in_array($theme, ['velux', 'ovrix', 'elvyn'], true)) {
            $card .= ' side-card rank-card ' . ($theme === 'velux' ? 'gc-rank-card' : 'ovx2-table-block') . ($theme === 'elvyn' ? ' elvyn-widget-card' : '');
            $head .= ' side-head rank-title' . ($theme === 'elvyn' ? ' elvyn-ranking-heading' : '');
            $heading = 'h3';
            $mark = '<i class="side-head-mark" data-feather="grid"></i>';
        }
        return '<section class="' . $card . ' community-social-widget" data-community-social="' . $e($d['platform']) . '" data-social-account="' . $e($a) . '" data-social-height="' . $h . '"><div class="' . $head . '"><' . $heading . ' class="card-title mb-0">' . $e($row['title'] ?? '') . '</' . $heading . '>' . $mark . '</div><div class="card-body">' . $body . '</div></section>';
    }
}
