<?php

declare(strict_types=1);

final class ZonelyInstallSeedLocale
{
    private const COLUMNS = [
        'menus' => ['title', 'description', 'modal_text'],
        'footermenus' => ['title', 'description', 'modal_text'],
        'productcategories' => ['name', 'content', 'description'],
        'products' => ['name', 'content', 'description'],
        'broadcasts' => ['title', 'content'],
        'news' => ['title', 'content'],
        'faqs' => ['question', 'answer', 'title', 'content'],
        'consultationssections' => ['name', 'content'],
        'forums' => ['name', 'content', 'description'],
        'seo_settings' => ['title', 'description'],
        'settings' => ['slogan', 'desc', 'supporttemplate', 'webhookcredittitle', 'webhookstoretitle', 'webhooksupporttitle', 'webhookbroadcaststitle', 'webhookspiwintitle', 'webhookcreditmsg', 'webhookstoremsg', 'webhooksupportmsg', 'webhookbroadcastmsg', 'webhookspinwinmsg'],
        'spinwin' => ['title'],
        'spinwinawards' => ['title'],
        'choosewin' => ['name'],
        'choosewinitem' => ['name'],
        'pages' => ['headerHtml', 'htmlHeaderAlt', 'htmlGizlilik', 'htmlKayit', 'htmlSatis', 'premiumPage', 'portfolyo', 'videos', 'whois', 'footerBroadcasts'],
        'perms' => ['permName'],
        'broadcastscategories' => ['name', 'title', 'description', 'content'],
        'supportcategories' => ['name', 'title', 'description', 'content'],
        'suggestionscategories' => ['name', 'title', 'description', 'content'],
        'specialpages' => ['title', 'name', 'content', 'description'],
        'sliders' => ['title', 'subtitle', 'description', 'content'],
        'widgets' => ['title', 'description', 'content'],
    ];

    public static function catalog(string $locale, bool $ui = false): array
    {
        if (preg_match('/^[a-z]{2}_[a-z]{2}$/iD', $locale))
            $locale = strtolower(substr($locale, 0, 2)) . '_' . strtoupper(substr($locale, 3, 2));
        if (!preg_match('/^[a-z]{2}_[A-Z]{2}$/D', $locale) || $locale === 'tr_TR')
            return [];
        static $cache = [];
        $index = $locale . ($ui ? ':ui' : ':seed');
        if (isset($cache[$index])) return $cache[$index];
        $file = dirname(__DIR__, 3) . '/Lang/' . $locale . '/LC_MESSAGES/' . $locale . '.mo';
        if (!is_file($file)) $file = dirname(__DIR__, 3) . '/Lang/' . $locale . '.mo';
        $cacheKey = null;
        if ($ui && function_exists('apcu_enabled') && apcu_enabled() && is_file($file)) {
            $cacheKey = 'zonely:mo:1:' . hash('sha256', $file . '|' . filemtime($file) . '|' . filesize($file));
            $existing = apcu_fetch($cacheKey);
            if (is_array($existing)) return $cache[$index] = $existing;
        }
        $raw = @file_get_contents($file);
        if ($raw === false || strlen($raw) < 28)
            return [];
        $magic = unpack('V', substr($raw, 0, 4))[1];
        $order = $magic === 0x950412de ? 'V' : ($magic === 0xde120495 ? 'N' : '');
        if (!$order)
            return [];
        $h = unpack($order . '7', substr($raw, 0, 28));
        $count = $h[3];
        $original = $h[4];
        $translated = $h[5];
        if ($count > 100000 || $original + $count * 8 > strlen($raw) || $translated + $count * 8 > strlen($raw))
            return [];
        $map = [];
        $demo = [];
        for ($i = 0; $i < $count; $i++) {
            $a = unpack($order . '2', substr($raw, $original + $i * 8, 8));
            $b = unpack($order . '2', substr($raw, $translated + $i * 8, 8));
            if ($a[2] + $a[1] > strlen($raw) || $b[2] + $b[1] > strlen($raw))
                continue;
            $key = substr($raw, $a[2], $a[1]);
            $value = explode("\0", substr($raw, $b[2], $b[1]))[0];
            if ($value === '' || $key === '' || $value === $key)
                continue;
            if ($ui) {
                if (!str_contains($key, "\0")) $map[$key] = $value;
                continue;
            }
            if (str_starts_with($key, "demo\004"))
                $demo[substr($key, 5)] = $value;
            elseif (!str_contains($key, "\004") && !str_contains($key, "\0"))
                $map[$key] = $value;
        }
        if ($ui) {
            if ($cacheKey !== null) apcu_store($cacheKey, $map, 3600);
            return $cache[$index] = $map;
        }
        $seedFile = __DIR__ . '/install-data/' . $locale . '.json';
        $seed = is_file($seedFile) ? json_decode((string) file_get_contents($seedFile), true) : [];
        return $cache[$index] = array_replace($map, $demo, is_array($seed) ? $seed : []);
    }

    public static function translateValue(string $value, string $locale): string
    {
        return $locale === 'tr_TR' ? $value : self::copy($value, self::catalog($locale));
    }

    private static function copy(string $value, array $map): string
    {
        if (isset($map[$value]))
            return $map[$value];
        if ($value === 'Satışlarımıza destek ol!' && isset($map['Mağaza']))
            return $map['Mağaza'];
        if (!str_contains($value, '<'))
            return $map[trim($value)] ?? $value;
        return preg_replace_callback('~<(script|style|code|pre|textarea)\b[^>]*>[\s\S]*?</\1\s*>|<!--.*?-->|<[^>]+>|[^<]+~is', static function ($m) use ($map) {
            $text = $m[0];
            if ($text === '')
                return $text;
            if ($text[0] === '<') {
                if (preg_match('~^<\?=\s*_\("Kullan(?:ı|�)c(?:ı|�)"\);?\s*\?>$~u', $text))
                    return htmlspecialchars($map['Kullanıcı'] ?? 'User', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ' ';
                return $text;
            }
            $key = trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? $text);
            if (!isset($map[$key]))
                return $text;
            preg_match('/^(\s*)(.*?)(\s*)$/us', $text, $parts);
            return ($parts[1] ?? '') . htmlspecialchars($map[$key], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ($parts[3] ?? '');
        }, $value) ?? $value;
    }

    public static function localize(string $sql, string $locale, ?array &$audit = null): string
    {
        $map = self::catalog($locale);
        if (!$map)
            return $sql;
        preg_match_all('/INSERT\s+INTO\s+`?([a-zA-Z0-9_]+)`?\s*\(([^)]+)\)\s*VALUES\s*/i', $sql, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        $replacements = [];
        foreach ($matches as $match) {
            $table = strtolower($match[1][0]);
            if (!isset(self::COLUMNS[$table]))
                continue;
            $columns = array_map(static fn($v) => trim($v, " \t\r\n`"), explode(',', $match[2][0]));
            $offset = $match[0][1] + strlen($match[0][0]);
            $depth = 0;
            $column = 0;
            $length = strlen($sql);
            for ($i = $offset; $i < $length; $i++) {
                $char = $sql[$i];
                if ($char === ';' && $depth === 0)
                    break;
                if ($char === '(') {
                    $depth++;
                    if ($depth === 1)
                        $column = 0;
                    continue;
                }
                if ($char === ')') {
                    $depth--;
                    continue;
                }
                if ($char === ',' && $depth === 1) {
                    $column++;
                    continue;
                }
                if ($char !== "'" && $char !== '"')
                    continue;
                $quote = $char;
                $start = $i;
                $i++;
                for (; $i < $length; $i++) {
                    if ($sql[$i] === '\\') {
                        $i++;
                        continue;
                    }
                    if ($sql[$i] === $quote) {
                        if (($sql[$i + 1] ?? '') === $quote) {
                            $i++;
                            continue;
                        }
                        break;
                    }
                }
                if ($depth !== 1 || !in_array($columns[$column] ?? '', self::COLUMNS[$table], true))
                    continue;
                $raw = substr($sql, $start + 1, $i - $start - 1);
                $value = strtr($raw, ["\\0" => "\0", "\\n" => "\n", "\\r" => "\r", "\\t" => "\t", "\\Z" => "\x1a", "\\'" => "'", '\\"' => '"', "\\\\" => '\\', "''" => "'", '""' => '"']);
                $next = self::copy($value, $map);
                if ($audit !== null)
                    $audit[] = ['table' => $table, 'column' => $columns[$column], 'changed' => $next !== $value, 'source' => $value, 'target' => $next];
                if ($next === $value)
                    continue;
                $encoded = "'" . strtr($next, ["\\" => "\\\\", "\0" => "\\0", "\n" => "\\n", "\r" => "\\r", "\x1a" => "\\Z", "'" => "\\'"]) . "'";
                $replacements[] = [$start, $i - $start + 1, $encoded];
            }
        }
        usort($replacements, static fn($a, $b) => $b[0] <=> $a[0]);
        foreach ($replacements as [$at, $length, $value])
            $sql = substr_replace($sql, $value, $at, $length);
        return $sql;
    }

    public static function withSupportedCurrencies(string $sql): string
    {
        if (!preg_match('/CREATE TABLE\s+`?currencies`?\s*\(/i', $sql))
            return $sql;
        require_once __DIR__ . '/SiteLocale.php';
        require_once __DIR__ . '/DisplayCurrency.php';
        $rates = ZonelyDisplayRates::rates();
        $codes = array_unique(array_map([ZonelyDisplayCurrency::class, 'preferred'], array_keys(ZonelySiteLocale::locales())));
        foreach ($codes as $code) {
            $rate = (float) ($rates[$code] ?? 0);
            if (!is_finite($rate) || $rate <= 0)
                continue;
            $decimal = number_format($rate, 10, '.', '');
            $sql .= "\nINSERT INTO `currencies` (`code`,`symbol`,`label`,`suffix`,`rate`,`auto_update`,`is_active`,`row_order`) "
                . "SELECT '$code', '$code', '$code', '$code', $decimal, 1, 1, 100 "
                . "FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `currencies` WHERE `code` = '$code');";
        }
        return $sql;
    }
}
