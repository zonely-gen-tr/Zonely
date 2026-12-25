<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class DiscordMirrorI18n
{
    private static function catalog(): array
    {
        static $catalog;
        return $catalog ??= json_decode(file_get_contents(__DIR__ . '/../I18n/discord-mirror.json'), true, 32, JSON_THROW_ON_ERROR);
    }

    public static function locale(?string $requested = null): string
    {
        $candidate = $requested ?? (is_string($_SESSION['countryFlags'] ?? null) ? $_SESSION['countryFlags'] : \mvc_i18n_language_tag());
        $language = strtolower(explode('-', str_replace('_', '-', trim($candidate)), 2)[0]);
        foreach (self::catalog() as $locale => $translations) {
            if (strtolower(explode('-', $locale, 2)[0]) === $language)
                return $locale;
        }
        return 'tr-TR';
    }

    public static function text(string $key, ?string $locale = null): string
    {
        $catalog = self::catalog();
        return $catalog[self::locale($locale)][$key] ?? $catalog['en-US'][$key];
    }

    public static function escaped(string $key): string
    {
        return htmlspecialchars(self::text($key), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function client(array $keys): string
    {
        $selected = array_intersect_key(self::catalog()[self::locale()], array_fill_keys($keys, true));
        return htmlspecialchars(json_encode($selected, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), ENT_QUOTES, 'UTF-8');
    }

    public static function detail(string $locale): string
    {
        $escape = static fn(string $key): string => htmlspecialchars(self::text($key, $locale), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return '<div class="gp-addon-topic" data-addon-key="discord_mirror"><figure><img src="https://zonely.gen.tr/Files/Assets/img/modules/discord-web-chat-banner.webp" width="1672" height="941" alt="'
            . $escape('title') . '"></figure><h2>' . $escape('title') . '</h2><p>' . $escape('description')
            . '</p><h3>' . $escape('what_it_does') . '</h3><p>' . $escape('details') . '</p><h3>' . $escape('where_visible')
            . '</h3><p>' . $escape('menu_detail') . '</p><h3>' . $escape('setup_steps') . '</h3><ol><li>' . $escape('setup_install')
            . '</li><li>' . $escape('setup_settings') . '</li><li>' . $escape('setup_save') . '</li></ol></div>';
    }
}
