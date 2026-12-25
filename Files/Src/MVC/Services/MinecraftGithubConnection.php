<?php

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class MinecraftGithubConnection
{
    private static function config(): array
    {
        $id = (string) getenv('ZONELY_GITHUB_CLIENT_ID');
        $secret = (string) getenv('ZONELY_GITHUB_CLIENT_SECRET');
        $callback = (string) getenv('ZONELY_GITHUB_CALLBACK_URL');
        $p = parse_url($callback);
        $local = is_array($p) && ($p['scheme'] ?? '') === 'http' && ($p['host'] ?? '') === '127.0.0.1';
        if (!$id || !$secret || !is_array($p) || empty($p['host']) || isset($p['fragment']) || (!$local && ($p['scheme'] ?? '') !== 'https') || isset($p['user']) || isset($p['pass']))
            throw new \RuntimeException(\mvc_i18n_label('ui_28c2930d165dc488'));
        return [$id, $secret, $callback];
    }

    private static function request(string $url, ?array $body = null, string $token = ''): array
    {
        if (!function_exists('curl_init'))
            throw new \RuntimeException(\mvc_i18n_label('ui_338da08eb4c6a9bf'));
        $ch = curl_init($url);
        $headers = ['Accept: application/json', 'User-Agent: Zonely-Minecraft-Studio'];
        if ($token !== '')
            $headers[] = 'Authorization: Bearer ' . $token;
        $options = [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => 30, CURLOPT_FOLLOWLOCATION => false, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_HTTPHEADER => $headers];
        if ($body !== null) {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = http_build_query($body);
        }
        curl_setopt_array($ch, $options);
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($raw === false || $status < 200 || $status >= 300)
            throw new \RuntimeException(\mvc_i18n_label('ui_e7b182f1bbdc49f4'));
        $data = json_decode($raw, true);
        if (!is_array($data) || isset($data['error']))
            throw new \RuntimeException(\mvc_i18n_label('ui_f6085e2360cf6e59'));
        return $data;
    }

    public static function token(int $account): string
    {
        if ($account <= 0)
            throw new \RuntimeException(\mvc_i18n_label('ui_f2e6469aaa12bdb1'));
        if (function_exists('zonelyMinigameGithubToken'))
            return (string) \zonelyMinigameGithubToken($account);
        return (string) ($_SESSION['minecraft_github'][$account]['token'] ?? '');
    }

    public static function status(int $account): array
    {
        $token = self::token($account);
        if ($token !== '') {
            $user = self::request('https://api.github.com/user', null, $token);
            return ['connected' => true, 'login' => (string) ($user['login'] ?? '')];
        }
        try {
            self::config();
            return ['connected' => false, 'configured' => true];
        } catch (\RuntimeException $e) {
            return ['connected' => false, 'configured' => false, 'message' => $e->getMessage()];
        }
    }

    public static function begin(int $account): string
    {
        if ($account <= 0)
            throw new \RuntimeException(\mvc_i18n_label('ui_f2e6469aaa12bdb1'));
        [$id,, $callback] = self::config();
        $state = bin2hex(random_bytes(32));
        $verifier = bin2hex(random_bytes(32));
        $_SESSION['minecraft_github_pending'][$account] = ['state' => $state, 'verifier' => $verifier, 'expires' => time() + 600];
        return 'https://github.com/login/oauth/authorize?' . http_build_query(['client_id' => $id, 'redirect_uri' => $callback, 'scope' => 'public_repo', 'state' => $state, 'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='), 'code_challenge_method' => 'S256', 'allow_signup' => 'false']);
    }

    public static function complete(int $account, string $state, string $code): void
    {
        $pending = $_SESSION['minecraft_github_pending'][$account] ?? null;
        unset($_SESSION['minecraft_github_pending'][$account]);
        if ($account <= 0 || !is_array($pending) || $pending['expires'] < time() || !hash_equals($pending['state'], $state) || $code === '')
            throw new \RuntimeException(\mvc_i18n_label('ui_2a341ecd27b4615f'));
        [$id, $secret, $callback] = self::config();
        $data = self::request('https://github.com/login/oauth/access_token', ['client_id' => $id, 'client_secret' => $secret, 'redirect_uri' => $callback, 'code' => $code, 'code_verifier' => $pending['verifier']]);
        $token = (string) ($data['access_token'] ?? '');
        if (!$token)
            throw new \RuntimeException(\mvc_i18n_label('ui_ae274967e46d5120'));
        $user = self::request('https://api.github.com/user', null, $token);
        if (empty($user['login']))
            throw new \RuntimeException(\mvc_i18n_label('ui_6875d1ccd0901b08'));
        $_SESSION['minecraft_github'][$account] = ['token' => $token, 'login' => $user['login']];
    }

    public static function callbackPage(int $account): void
    {
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: no-store');
        header('Referrer-Policy: no-referrer');
        try {
            self::complete($account, (string) ($_GET['state'] ?? ''), (string) ($_GET['code'] ?? ''));
            $message = \mvc_i18n_label('ui_e25f8e7c6028b4ed');
        } catch (\Throwable $e) {
            $message = $e->getMessage();
        }
        echo ('<!doctype html><html lang="tr"><meta charset="UTF-8"><title>' . htmlspecialchars(\mvc_i18n_label('ui_aadafaee31dbed10'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</title><body><h2>') . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . ('</h2><p>' . htmlspecialchars(\mvc_i18n_label('ui_77b6520d48dbc20f'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p></body></html>');
        exit;
    }
}
