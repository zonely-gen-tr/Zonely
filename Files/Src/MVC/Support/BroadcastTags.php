<?php

function zonelyBroadcastTagNames($input): array
{
    $tags = [];
    $collect = static function ($value, $depth = 0) use (&$collect, &$tags): void {
        if ($depth > 5 || count($tags) >= 50) {
            return;
        }
        if (is_array($value)) {
            if (array_key_exists('value', $value)) {
                if (is_string($value['value'])) {
                    $tag = trim(html_entity_decode($value['value'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                    if ($tag !== '') {
                        $tags[$tag] = $tag;
                    }
                }
                return;
            }
            foreach ($value as $item) {
                $collect($item, $depth + 1);
            }
            return;
        }
        if (!is_string($value)) {
            return;
        }
        $value = trim($value);
        for ($i = 0; $i < 2; $i++) {
            $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $value) {
                break;
            }
            $value = $decoded;
        }
        if ($value === '') {
            return;
        }
        if ($value[0] === '[' || $value[0] === '{') {
            $structured = json_decode($value, true);
            if (is_array($structured)) {
                $collect($structured, $depth + 1);
                return;
            }
            preg_match_all('/"value"\s*:\s*("(?:[^"\\\\]|\\\\.)*")/u', $value, $matches);
            foreach ($matches[1] as $match) {
                $collect(['value' => json_decode($match, true)], $depth + 1);
            }
            return;
        }
        foreach (explode(',', $value) as $part) {
            $tag = trim($part);
            if ($tag !== '') {
                $tags[$tag] = $tag;
            }
            if (count($tags) >= 50) {
                break;
            }
        }
    };
    $collect($input);
    return array_values($tags);
}
