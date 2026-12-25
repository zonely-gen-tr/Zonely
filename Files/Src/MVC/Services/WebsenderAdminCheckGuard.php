<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

final class WebsenderAdminCheckGuard
{
    private const SESSION_KEY = 'zonely_websender_admin_check_token';

    public static function token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent())
            session_start();
        if (session_status() !== PHP_SESSION_ACTIVE)
            return '';
        if (!isset($_SESSION[self::SESSION_KEY]) ||
                !is_string($_SESSION[self::SESSION_KEY]) ||
                !preg_match('/^[a-f0-9]{64}$/D', $_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    public static function validate(string $provided): bool
    {
        return session_status() === PHP_SESSION_ACTIVE &&
            isset($_SESSION[self::SESSION_KEY]) &&
            is_string($_SESSION[self::SESSION_KEY]) &&
            preg_match('/^[a-f0-9]{64}$/D', $_SESSION[self::SESSION_KEY]) === 1 &&
            hash_equals($_SESSION[self::SESSION_KEY], $provided);
    }
}
