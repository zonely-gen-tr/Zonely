<?php
namespace Zonely\MVC\Views;

final class BootstrapInterior
{
    public static function developerEnabled(): bool
    {
        return self::enabled() && basename(\mvc_tpl_current_theme_root()) === 'Developer';
    }

    public static function enabled(): bool
    {
        if (($_GET['route'] ?? $GLOBALS['route'] ?? '') === 'main.home' || !function_exists('mvc_tpl_current_theme_root')) {
            return false;
        }
        $root = \mvc_tpl_current_theme_root();
        if (!is_string($root) || $root === '') {
            return false;
        }
        static $themes = [];
        if (!array_key_exists($root, $themes)) {
            $file = $root . '/theme.json';
            $manifest = is_readable($file) ? json_decode((string) file_get_contents($file), true) : [];
            $themes[$root] = ($manifest['interiorFramework'] ?? null) === 'bootstrap';
        }
        return $themes[$root];
    }

    public static function start(array $classes): bool
    {
        if (!self::enabled()) {
            return false;
        }
        ob_start(static function (string $html) use ($classes): string {
            return preg_replace_callback(
                '~\bclass=(\\\\?")([a-z][a-z0-9-]*)(?=[\s"\'\\\\])~i',
                static fn(array $match): string => 'class=' . $match[1] . $match[2] .
                    (isset($classes[$match[2]]) ? ' ' . $classes[$match[2]] : ''),
                $html
            ) ?? $html;
        });
        return true;
    }
}
