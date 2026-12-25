<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/SocialWidgetService.php';
require_once __DIR__ . '/SeasonCommunityService.php';
require_once __DIR__ . '/../Views/BootstrapInterior.php';

use Zonely\MVC\Views\BootstrapInterior;

final class CommunityPresentation
{
    public static function ingame(): bool
    {
        $a = $GLOBALS['getSettings']['addons'] ?? $GLOBALS['addons'] ?? [];
        if (is_string($a))
            $a = json_decode($a, true) ?: [];
        return !empty($a['ingame']);
    }

    public static function profileOpen(int $id): void
    {
        if (!self::hasSeasons())
            return;
        $classes = BootstrapInterior::enabled() ? 'community-profile-tabs nav nav-pills gap-2 mb-3' : 'community-profile-tabs';
        $developer = BootstrapInterior::developerEnabled();
        echo '<nav class="' . $classes . '" data-community-profile data-profile-user="' . $id . '" role="tablist" aria-label="Profil bölümleri">';
        foreach (['profile' => 'ui_bf65aa04bd88111d', 'seasons' => 'ui_d4c25eeefd2a3476'] as $tab => $label) {
            $selected = $tab === 'profile';
            $buttonClass = $developer ? 'nav-link' . ($selected ? ' active' : '') : 'btn btn-light';
            echo '<button type="button" class="' . $buttonClass . '" data-community-profile-tab="' . $tab
                . '" role="tab" aria-selected="' . ($selected ? 'true' : 'false') . '">'
                . htmlspecialchars(\mvc_i18n_label($label), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button>';
        }
        echo '</nav>';
    }

    public static function profileClose(int $id): void
    {
        if (!self::hasSeasons())
            return;
        echo '<section class="community-profile" data-community-profile-seasons data-profile-user="' . $id . '" role="tabpanel" hidden>';
        $communityProfileUser = $id;
        require dirname(__DIR__) . '/Views/Community/profile-cards.php';
        echo '</section>';
    }

    public static function ownProfileTab(): void
    {
        if (!self::hasSeasons())
            return;
        $bootstrap = BootstrapInterior::enabled();
        $tab = $bootstrap ? 'gp-record-tab nav-link' : 'gp-record-tab';
        echo '<button type="button" class="' . $tab . ($bootstrap ? '' : ' active') . '" data-profile-tab="seasons" data-community-own-tab role="tab" aria-selected="' . ($bootstrap ? 'false' : 'true') . '">' . htmlspecialchars(\mvc_i18n_label('ui_d4c25eeefd2a3476'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button>';
        if (self::hasPass())
            echo '<button type="button" class="' . $tab . '" data-profile-tab="season-pass" role="tab" aria-selected="false">Sezon Bileti</button>';
    }

    public static function ownProfilePanel(): void
    {
        if (!self::hasSeasons())
            return;
        $bootstrap = BootstrapInterior::enabled();
        $panel = $bootstrap ? 'gp-record-panel tab-pane' : 'gp-record-panel';
        echo '<div class="' . $panel . ($bootstrap ? '' : ' active') . '" data-profile-panel="seasons" data-community-own-panel>';
        $communityProfileUser = (int) ($GLOBALS['getAccount']['id'] ?? 0);
        require dirname(__DIR__) . '/Views/Community/profile-cards.php';
        echo '</div>';
        if (self::hasPass()) {
            echo '<div class="' . $panel . '" data-profile-panel="season-pass" data-community-own-pass-panel>';
            $communityPassOnly = true;
            require dirname(__DIR__) . '/Views/Community/seasons.php';
            echo '</div>';
        }
    }

    private static function profileSeasons(): array
    {
        static $seasons = null;
        if (!self::ingame())
            return [];
        if ($seasons !== null)
            return $seasons;
        try {
            return $seasons = (new SeasonCommunityService(CommunityRepository::runtime()))->catalog()['seasons'];
        } catch (\Throwable $e) {
            error_log('[Profile seasons] ' . $e->getMessage());
            return $seasons = [];
        }
    }

    public static function hasSeasons(): bool
    {
        return self::profileSeasons() !== [];
    }

    public static function hasPass(): bool
    {
        foreach (self::profileSeasons() as $season)
            if (!empty($season['pass_enabled']))
                return true;
        return false;
    }

    public static function homeWidgets(string $area = 'assets'): void
    {
        static $groups = null;
        static $hasSocialWidgets = false;
        $db = $GLOBALS['db'] ?? null;
        if (!$db)
            return;

        if ($groups === null) {
            $groups = ['wide' => [], 'short' => []];
            $settings = $GLOBALS['getSettings'] ?? [];
            $addons = $settings['addons'] ?? [];
            if (is_string($addons))
                $addons = json_decode($addons, true) ?: [];
            $staff = null;
            try {
                $rows = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])
                    ? (new SocialWidgetService(CommunityRepository::runtime()))->listing()
                    : $db->query('SELECT * FROM widgets ORDER BY row_order IS NULL, row_order ASC, id DESC')->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    if (!empty($row['is_passive']))
                        continue;
                    $type = $row['widget_type'] ?? '';
                    $slot = ($row['area'] ?? '') === 'wide' ? 'wide' : 'short';
                    if ($type === 'team') {
                        if ($staff === null) {
                            require_once __DIR__ . '/StaffDirectory.php';
                            try {
                                $staff = StaffDirectory::members($db);
                            } catch (\Throwable $error) {
                                error_log('[Team widget] ' . $error->getMessage());
                                $staff = [];
                            }
                        }
                        $groups[$slot][] = self::teamWidget($row, $staff);
                        continue;
                    }
                    if ($type === 'social') {
                        $config = json_decode((string) ($row['custom_html'] ?? ''), true) ?: [];
                        $type = $config['platform'] ?? '';
                    }
                    if (!in_array($type, ['youtube', 'x'], true))
                        continue;
                    $html = SocialWidgetService::render($row);
                    if ($html !== '') {
                        $groups[$slot][] = $html;
                        $hasSocialWidgets = true;
                    }
                }
                if (!empty($addons['discord-widget']) && preg_match('/^[0-9]{15,22}$/D', (string) ($settings['discordIDwidget'] ?? ''))) {
                    $groups['short'][] = SocialWidgetService::render([
                        'title' => 'Discord',
                        'widget_type' => 'discord',
                        'custom_html' => json_encode(['platform' => 'discord', 'account' => (string) $settings['discordIDwidget']]),
                    ]);
                    $hasSocialWidgets = true;
                }
            } catch (\Throwable $error) {
                error_log('[Community home widgets] ' . $error->getMessage());
            }
        }
        if (isset($groups[$area])) {
            echo implode('', $groups[$area]);
        } elseif ($hasSocialWidgets) {
            require dirname(__DIR__) . '/Views/Community/social-assets.php';
        }
    }

    private static function teamWidget(array $widget, array $members): string
    {
        $escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $body = $members === []
            ? '<p class="mb-0 text-muted">' . $escape(\_('Yetkili bulunamadı.')) . '</p>'
            : '<ul class="list-unstyled mb-0">' . implode('', array_map(
                static fn($member) => '<li class="py-1">' . $escape($member['username']) . '</li>',
                $members
            )) . '</ul>';
        return '<section class="card side-card norix-widget-card" data-widget-team>'
            . '<div class="card-header side-head norix-card-header"><h3 class="card-title mb-0">' . $escape($widget['title'] ?? \_('Ekibimiz'))
            . '</h3></div><div class="card-body norix-widget-body">' . $body . '</div></section>';
    }
}
