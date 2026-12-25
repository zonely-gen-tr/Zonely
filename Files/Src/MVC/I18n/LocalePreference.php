<?php

declare(strict_types=1);

final class ZonelyLocalePreference
{
    public static function cookieOptions(bool $httpOnly = false): array
    {
        $options = ['expires' => time() + 31536000, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'httponly' => $httpOnly, 'samesite' => 'Lax'];
        $host = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
        if ($host === 'zonely.gen.tr' || str_ends_with($host, '.zonely.gen.tr'))
            $options['domain'] = '.zonely.gen.tr';
        return $options;
    }

    public static function select(string $locale): bool
    {
        if (!isset(ZonelySiteLocale::locales()[$locale]) || !ZonelySiteLocale::available($locale))
            return false;
        if (session_status() !== PHP_SESSION_ACTIVE)
            session_start();
        $_SESSION['countryFlags'] = $locale;
        $currency = ZonelyDisplayCurrency::preferred($locale);
        $_SESSION['zonely_display_locale'] = $locale;
        foreach (['zonely_ui_locale' => $locale, 'active_currency' => $currency] as $name => $value)
            self::writeCookie($name, $value, $name !== 'active_currency');
        return true;
    }

    public static function writeCookie(string $name, string $value, bool $httpOnly = false): void
    {
        $_COOKIE[$name] = $value;
        if (headers_sent())
            return;
        $options = self::cookieOptions($httpOnly);
        if (isset($options['domain'])) {
            $old = $options;
            unset($old['domain']);
            $old['expires'] = time() - 3600;
            setcookie($name, '', $old);
        }
        setcookie($name, $value, $options);
    }

    public static function script(): string
    {
        $currencies = [];
        foreach (array_keys(ZonelySiteLocale::locales()) as $locale)
            $currencies[$locale] = ZonelyDisplayCurrency::preferred($locale);
        $json = json_encode($currencies, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE);
        $demo = ZonelySiteLocale::enabled() ? 'true' : 'false';
        return '<script data-zonely-locale-preference="1">(function(M,D){if(window.__zonelyLocaleClick)document.removeEventListener("click",window.__zonelyLocaleClick,true);function set(name,value){var domain=location.hostname==="zonely.gen.tr"||location.hostname.endsWith(".zonely.gen.tr")?"; domain=.zonely.gen.tr":"";document.cookie=name+"="+encodeURIComponent(value)+"; path=/; max-age=31536000; SameSite=Lax"+domain+(location.protocol==="https:"?"; Secure":"");}function enable(){if(D)document.querySelectorAll(".lang-switch[data-country-name]").forEach(function(e){if(M[e.dataset.countryName]){e.disabled=false;e.removeAttribute("disabled");}});}window.ZonelyLocalePreference={select:function(locale){if(!M[locale])return false;set("active_currency",M[locale]);if(D){var url=new URL(location.href);url.searchParams.set("zsd_lang",locale);location.assign(url.href);return true;}return false;}};window.__zonelyLocaleClick=function(event){var e=event.target.closest?.("[data-country-name]");if(!e)return;var locale=e.dataset.countryName;if(!M[locale])return;set("active_currency",M[locale]);if(D){event.preventDefault();event.stopImmediatePropagation();var url=new URL(location.href);url.searchParams.set("zsd_lang",locale);location.assign(url.href);}};document.addEventListener("click",window.__zonelyLocaleClick,true);if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",enable,{once:true});else enable();document.addEventListener("spa:loaded",enable,{once:true});})(' . $json . ',' . $demo . ');</script>';
    }
}
