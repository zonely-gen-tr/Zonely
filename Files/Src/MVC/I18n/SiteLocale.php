<?php

declare(strict_types=1);

class ZonelySiteLocale
{
    private static bool $booted = false;

    public static function enabled(): bool
    {
        if (!is_file(__DIR__ . '/SandboxLocale.php'))
            return false;
        if (!function_exists('zonely_mvc_is_sandbox_demo_host')) {
            $__p2Unit = '@boot';
            require dirname(__DIR__, 3) . '/Controllers/ControllersAll.php';
        }
        return zonely_mvc_is_sandbox_demo_host();
    }

    public static function locales(): array
    {
        static $map;
        if ($map === null)
            $map = json_decode((string) file_get_contents(__DIR__ . '/site-locales.json'), true) ?: [];
        return $map;
    }

    public static function available(string $locale): bool
    {
        if (!isset(self::locales()[$locale]))
            return false;
        $root = dirname(__DIR__, 3) . '/Lang/';
        return is_file($root . $locale . '/LC_MESSAGES/' . $locale . '.mo') || is_file($root . $locale . '.mo');
    }

    public static function languageRows(): array
    {
        $rows = [];
        foreach (self::locales() as $locale => $meta)
            if (self::available($locale))
                $rows[] = ['id' => count($rows) + 1, 'name' => $locale, 'flag' => $meta['flag'], 'is_active' => 1, 'is_default' => $locale === ($_SESSION['countryFlags'] ?? 'tr_TR') ? 1 : 0];
        return $rows;
    }

    public static function bootstrap(): void
    {
        if (self::$booted)
            return;
        self::$booted = true;
        if (self::enabled()) {
            require_once __DIR__ . '/SandboxLocale.php';
            ZonelySandboxLocale::initialize();
            return;
        }
        $locale = $_COOKIE['zonely_ui_locale'] ?? null;
        if (!is_string($locale) || !self::available($locale))
            return;
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (headers_sent())
                return;
            session_start();
        }
        $_SESSION['countryFlags'] = $locale;
        self::apply($locale);
    }

    protected static function apply(string $locale): void
    {
        $base = dirname(__DIR__, 3) . '/Lang';
        if (function_exists('putenv')) {
            @putenv('LANGUAGE=' . $locale);
            @putenv('LANG=' . $locale . '.UTF-8');
        }
        if (defined('LC_MESSAGES')) {
            @setlocale(LC_MESSAGES, $locale . '.UTF-8', $locale . '.utf8', $locale, 'C.UTF-8', 'C.utf8');
        }
        if (function_exists('bindtextdomain')) {
            bindtextdomain($locale, $base);
            if (function_exists('bind_textdomain_codeset'))
                bind_textdomain_codeset($locale, 'UTF-8');
            textdomain($locale);
        }
        if (!headers_sent())
            header('Content-Language: ' . self::locales()[$locale]['tag']);
    }
}
