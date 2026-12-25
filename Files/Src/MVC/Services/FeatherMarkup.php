<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

final class FeatherMarkup
{
    private const TAG = <<<'REGEX'
~<!--|<(/?)([a-z][a-z0-9:-]*)(?=[\s/>])((?:[^"'<>]++|"[^"]*"|'[^']*')*+)>~i
REGEX;

    private const ATTRIBUTE = <<<'REGEX'
~([^\s"'<>/=]+)(?:\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s"'=<>`]+)))?~
REGEX;

    private const ALIASES = [
        'address-card' => 'user',
        'bars' => 'menu',
        'cart-plus' => 'shopping-cart',
        'comment' => 'message-square',
        'comments' => 'message-circle',
        'pencil' => 'edit-3',
        'question-circle' => 'help-circle',
        'shopping-basket' => 'shopping-cart',
        'sign-in' => 'log-in',
        'sign-out' => 'log-out',
        'store' => 'shopping-bag',
        'ticket-alt' => 'tag',
    ];

    public static function render(string $html): string
    {
        if (($html[strspn($html, " \t\r\n")] ?? '') !== '<' ||
                (stripos($html, 'data-feather') === false && stripos($html, 'data-stored-icon') === false)) {
            return $html;
        }

        $parts = [];
        $offset = $copied = $templateDepth = 0;
        while (preg_match(self::TAG, $html, $tag, PREG_OFFSET_CAPTURE, $offset) === 1) {
            [$markup, $start] = $tag[0];
            $offset = $start + strlen($markup);
            if ($markup === '<!--') {
                $end = strpos($html, '-->', $offset);
                if ($end === false)
                    break;
                $offset = $end + 3;
                continue;
            }

            $name = strtolower($tag[2][0]);
            $closing = $tag[1][0] === '/';
            if (!$closing && in_array($name, ['script', 'style', 'textarea', 'title', 'iframe', 'xmp', 'noembed', 'noframes', 'noscript'], true)) {
                if (preg_match('~</' . $name . '[\s/]*>~i', $html, $end, PREG_OFFSET_CAPTURE, $offset) !== 1)
                    break;
                $offset = $end[0][1] + strlen($end[0][0]);
                continue;
            }
            if ($name === 'plaintext')
                break;
            if ($name === 'template') {
                $templateDepth = max(0, $templateDepth + ($closing ? -1 : 1));
                continue;
            }
            if ($closing || $templateDepth || !in_array($name, ['i', 'span'], true))
                continue;
            if (stripos($tag[3][0], 'data-feather') === false && stripos($tag[3][0], 'data-stored-icon') === false)
                continue;
            if (preg_match('~\G\s*</' . $name . '\s*>~i', $html, $end, 0, $offset) !== 1)
                continue;

            $svg = self::icon($tag[3][0]);
            if ($svg === null)
                continue;
            $parts[] = substr($html, $copied, $start - $copied);
            $parts[] = $svg;
            $copied = $offset += strlen($end[0]);
        }

        return $parts ? implode('', $parts) . substr($html, $copied) : $html;
    }

    private static function icon(string $markup): ?string
    {
        preg_match_all(self::ATTRIBUTE, $markup, $matches, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);
        $attributes = [];
        foreach ($matches as [, $name, $double, $single, $plain]) {
            $name = strtolower($name);
            if (str_starts_with($name, 'on'))
                return null;
            $attributes[$name] ??= html_entity_decode($double ?? $single ?? $plain ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        static $paths;
        $paths ??= require __DIR__ . '/FeatherIconPaths.php';
        $stored = !isset($attributes['data-feather']) && isset($attributes['data-stored-icon']);
        $icon = strtolower(trim($attributes['data-feather'] ?? $attributes['data-stored-icon'] ?? ''));
        if ($stored && preg_match('/^(?:(?:fa[rsldb]?|fa-solid|fa-regular|fa-brands|bi)\s+)?(?:fa|bi)-([a-z0-9-]+)$/D', $icon, $parts)) {
            $icon = $parts[1];
        }
        if (!isset($paths[$icon]))
            $icon = self::ALIASES[$icon] ?? '';
        if (!isset($paths[$icon]))
            return null;
        unset($attributes['data-feather'], $attributes['data-stored-icon']);
        if ($stored && isset($attributes['class'])) {
            $attributes['class'] = preg_replace('/(?:^|\s)(?:fa[rsldb]?|bi|(?:fa|bi)-[a-z0-9-]+)(?=\s|$)/i', '', $attributes['class']);
        }
        $attributes['class'] = rtrim('feather feather-' . $icon . ' ' . trim($attributes['class'] ?? ''));
        $attributes['data-zonely-feather'] = 'server';
        $size = $stored ? '18' : '24';
        $attributes += [
            'width' => $size,
            'height' => $size,
            'viewbox' => '0 0 24 24',
            'fill' => 'none',
            'stroke' => 'currentColor',
            'stroke-width' => '1.8',
            'stroke-linecap' => 'round',
            'stroke-linejoin' => 'round',
        ];

        $svg = '<svg';
        foreach ($attributes as $name => $value) {
            $svg .= ' ' . ($name === 'viewbox' ? 'viewBox' : $name) . '="' . htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
        }
        return $svg . '>' . $paths[$icon] . '</svg>';
    }
}
