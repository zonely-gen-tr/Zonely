<?php

declare(strict_types=1);

require_once __DIR__ . '/DisplayRates.php';
if (!function_exists("p2_load_ZonelyPriceDisplay")) {
    $__p2Unit = "@boot";
    require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
}
\p2_load_ZonelyPriceDisplay();

final class ZonelyDisplayCurrency
{
    public static function preferred(string $locale): string
    {
        return ['tr_TR' => 'TRY', 'en_US' => 'USD', 'de_DE' => 'EUR', 'cs_CZ' => 'CZK', 'es_ES' => 'EUR', 'fr_FR' => 'EUR', 'hi_IN' => 'INR', 'hu_HU' => 'HUF', 'it_IT' => 'EUR', 'ja_JP' => 'JPY', 'nb_NO' => 'NOK', 'nl_NL' => 'EUR', 'pl_PL' => 'PLN', 'pt_BR' => 'BRL', 'ro_RO' => 'RON', 'ru_RU' => 'RUB', 'sv_SE' => 'SEK', 'vi_VN' => 'VND', 'zh_CN' => 'CNY'][str_replace('-', '_', $locale)] ?? 'USD';
    }

    public static function syncLocale(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE)
            return;
        $locale = str_replace('-', '_', mvc_i18n_language_tag());
        if (($_SESSION['zonely_display_locale'] ?? null) === $locale && !empty($_COOKIE['active_currency'])) {
            if (class_exists('ZonelyLocalePreference') && empty($_SESSION['zonely_currency_cookie_migrated'])) {
                ZonelyLocalePreference::writeCookie('active_currency', (string) $_COOKIE['active_currency']);
                $_SESSION['zonely_currency_cookie_migrated'] = true;
            }
            return;
        }
        $_SESSION['zonely_display_locale'] = $locale;
        $code = self::preferred($locale);
        $_COOKIE['active_currency'] = $code;
        if (class_exists('ZonelyLocalePreference')) {
            ZonelyLocalePreference::writeCookie('active_currency', $code);
            $_SESSION['zonely_currency_cookie_migrated'] = true;
        } elseif (!headers_sent())
            setcookie('active_currency', $code, ['expires' => time() + 31536000, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'httponly' => false, 'samesite' => 'Lax']);
    }

    public static function context(): array
    {
        $locale = mvc_i18n_language_tag();
        $code = strtoupper((string) ($_COOKIE['active_currency'] ?? self::preferred($locale)));
        if (!preg_match('/^[A-Z]{3}$/D', $code))
            $code = 'TRY';
        $db = $GLOBALS['db'] ?? $GLOBALS['REAL_PDO_DB'] ?? null;
        static $cache = [];
        $key = (is_object($db) ? spl_object_id($db) : 0) . '|' . $locale . '|' . $code;
        if (isset($cache[$key]))
            return $cache[$key];
        $row = null;
        if (is_object($db) && method_exists($db, 'prepare')) {
            try {
                $stmt = $db->prepare('SELECT code, rate, symbol, auto_update FROM currencies WHERE code = ? AND is_active = 1 LIMIT 1');
                $stmt->execute([$code]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (Throwable $e) {
            }
        }
        if ((int) ($row['auto_update'] ?? 0) === 1) {
            $rates = ZonelyDisplayRates::rates();
            if (isset($rates[$code]))
                $row['rate'] = $rates[$code];
        }
        if (!is_array($row) || !is_numeric($row['rate'] ?? null) || !is_finite((float) $row['rate']) || (float) $row['rate'] <= 0) {
            $rates = ZonelyDisplayRates::rates();
            if (isset($rates[$code]))
                $row = ['rate' => (float) $rates[$code], 'symbol' => $code];
            else {
                $code = 'TRY';
                $row = ['rate' => 1, 'symbol' => '₺'];
            }
        }
        $symbols = ['TRY' => '₺', 'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'JPY' => '¥', 'CNY' => '¥', 'RUB' => '₽'];
        $symbol = html_entity_decode((string) ($row['symbol'] ?? $symbols[$code] ?? $code), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $context = ['locale' => $locale, 'code' => $code, 'rate' => (float) $row['rate'], 'symbol' => $symbol];
        if (is_object($db))
            $cache[$key] = $context;
        return $context;
    }

    public static function format($amount, string $creditLabel = 'ZC'): string
    {
        $display = self::context();
        $amount = (float) $amount * $display['rate'];
        if (!is_finite($amount))
            $amount = 0;
        $decimals = zonelyPriceDisplayDecimals();
        $hideSymbol = zonelyHideCurrencySymbol();
        $text = false;
        if (class_exists('NumberFormatter')) {
            $formatter = new NumberFormatter($display['locale'], $hideSymbol ? NumberFormatter::DECIMAL : NumberFormatter::CURRENCY);
            $formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, $decimals);
            $formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, $decimals);
            if ($decimals === 0) {
                $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_HALFUP);
            }
            $text = $hideSymbol ? $formatter->format($amount) : $formatter->formatCurrency($amount, $display['code']);
        }
        if ($text === false) {
            $comma = in_array(substr($display['locale'], 0, 2), ['tr', 'de', 'cs', 'es', 'fr', 'hu', 'it', 'nb', 'nl', 'pl', 'pt', 'ro', 'ru', 'sv', 'vi'], true);
            $number = number_format($amount, $decimals, $comma ? ',' : '.', $comma ? '.' : ',');
            $text = $hideSymbol ? $number : ($display['code'] === 'TRY' ? $number . ' ' . $display['symbol'] : $display['symbol'] . ' ' . $number);
        }
        return trim($text . ' ' . trim($creditLabel));
    }

    public static function script(): string
    {
        $json = json_encode(self::context() + ['decimals' => zonelyPriceDisplayDecimals(), 'hideSymbol' => zonelyHideCurrencySymbol()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
        return '<script data-zonely-display-currency="1">(function(C){window.ZonelyMoney={context:C,format:function(value,label){var amount=Number(value);if(!Number.isFinite(amount))amount=0;var text;try{text=new Intl.NumberFormat(C.locale,{style:C.hideSymbol?"decimal":"currency",currency:C.code,minimumFractionDigits:C.decimals,maximumFractionDigits:C.decimals}).format(amount*C.rate);}catch(e){text=(amount*C.rate).toFixed(C.decimals)+(C.hideSymbol?"":" "+C.code);}return text+" "+String(label===undefined?"ZC":label);}};})(' . $json . ');</script>';
    }
}
