<?php

if (!function_exists('zonely_mvc_theme_palette_style')) {
    function zonely_mvc_theme_palette_style(array $settings, string $themeName = ''): string
    {
        $palette = json_decode((string)($settings['themes'] ?? ''), true);
        if (!is_array($palette)) {
            return '';
        }

        $normalize = static function ($value): string {
            if (!is_string($value)) {
                return '';
            }
            $hex = strtolower(trim($value));
            if (preg_match('/^#[0-9a-f]{3}$/', $hex)) {
                return '#' . $hex[1] . $hex[1] . $hex[2] . $hex[2] . $hex[3] . $hex[3];
            }
            return preg_match('/^#[0-9a-f]{6}$/', $hex) ? $hex : '';
        };

        $light = $normalize($palette['--bs-primary'] ?? '');
        if ($light === '') {
            return '';
        }
        $dark = $normalize($palette['--bs-dark-primary'] ?? '');

        $themeAliases = [
            'norix' => ['--norix-purple', '--norix-purple-2', '--norix-purple-3'],
            'elvyn' => ['--elvyn-primary', '--elvyn-primary-hover'],
            'ovrix' => ['--ovrix-primary'],
            'brivn' => ['--brivn-primary'],
            'dovra' => ['--dovra-accent'],
        ];
        $aliases = [
            '--bs-primary', '--zn-primary', '--zonely-system-color',
            '--primary', '--primary-400', '--accent', '--gp-primary',
            '--vx-accent', '--c-primary',
        ];
        $theme = strtolower(trim($themeName));
        if (isset($themeAliases[$theme])) {
            $aliases = array_merge($aliases, $themeAliases[$theme]);
        }

        $renderRule = static function (string $color) use ($aliases): string {
            $r = hexdec(substr($color, 1, 2));
            $g = hexdec(substr($color, 3, 2));
            $b = hexdec(substr($color, 5, 2));
            $css = '';
            foreach ($aliases as $alias) {
                $css .= $alias . ':' . $color . ' !important;';
            }
            $css .= '--bs-primary-rgb:' . $r . ',' . $g . ',' . $b . ' !important;';
            return $css;
        };

        $result = '<style id="zonely-saved-theme-palette">html{' . $renderRule($light) . '}';
        if ($dark !== '') {
            $result .= 'html[data-theme="dark"],html.dark-theme,html[data-bs-theme="dark"]{' . $renderRule($dark) . '}';
        }
        return $result . '</style>';
    }
}

if (!function_exists('zonely_mvc_inject_theme_palette')) {
    function zonely_mvc_inject_theme_palette(string $html, array $settings, string $themeName = ''): string
    {
        if ($html === '' || stripos($html, 'id="zonely-saved-theme-palette"') !== false) {
            return $html;
        }
        $headEnd = stripos($html, '</head>');
        if ($headEnd === false) {
            return $html;
        }
        $style = zonely_mvc_theme_palette_style($settings, $themeName);
        return $style === '' ? $html : substr_replace($html, $style . "\n", $headEnd, 0);
    }
}
