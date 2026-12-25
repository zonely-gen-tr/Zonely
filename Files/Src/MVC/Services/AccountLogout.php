<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

final class AccountLogout
{
    public static function end($db): void
    {
        $tokens = array_unique(array_filter([
            $_SESSION['login'] ?? null,
            $_COOKIE['rememberMe'] ?? null,
        ], static fn($token) => is_string($token) && $token !== ''));

        if ($tokens) {
            $delete = $db->prepare('DELETE FROM userssesions WHERE loginToken = ? AND created_ip = ?');
            foreach ($tokens as $token) {
                $delete->execute([$token, \getIP()]);
            }
        }

        \removeCookie('rememberMe');
        unset($_COOKIE['rememberMe']);
        $_SESSION = [];
        $GLOBALS['getAccount'] = [];
        if (session_status() !== PHP_SESSION_ACTIVE)
            return;

        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            $cookie['expires'] = time() - 3600;
            unset($cookie['lifetime']);
            setcookie(session_name(), '', $cookie);
        }
        session_destroy();
    }
}
