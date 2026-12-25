<?php

declare(strict_types=1);

final class ZonelyDisplayRates
{
    public const SOURCE = 'https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@latest/v1/currencies/try.json';

    private static function valid($data): bool
    {
        if (!is_array($data) || ($data['base_code'] ?? '') !== 'TRY' || ($data['result'] ?? '') !== 'success' || !is_array($data['rates'] ?? null))
            return false;
        $date = (int) ($data['time_last_update_unix'] ?? 0);
        if ($date < time() - 7 * 86400 || $date > time() + 86400 || abs((float) ($data['rates']['TRY'] ?? 0) - 1) > 0.000001)
            return false;
        foreach ($data['rates'] as $code => $rate)
            if (!preg_match('/^[A-Z]{3}$/D', (string) $code) || !is_numeric($rate) || !is_finite((float) $rate) || (float) $rate <= 0)
                return false;
        return count($data['rates']) >= 15;
    }

    public static function rates(): array
    {
        static $memo;
        if ($memo !== null)
            return $memo;
        if (!function_exists("p2_load_PremiumLocal")) {
            $__p2Unit = "@boot";
            require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
        }
        \p2_load_PremiumLocal();
        $file = \PremiumLocal::dir() . '/cache/display-currency-rates.json';
        $data = json_decode((string) @file_get_contents($file), true);
        if ((!self::valid($data) || time() - (int) @filemtime($file) > 21600) && time() - (int) @filemtime($file . '.attempt') > 900) {
            if (!is_dir(dirname($file)))
                @mkdir(dirname($file), 0775, true);
            $lock = @fopen($file . '.lock', 'c');
            if ($lock && flock($lock, LOCK_EX | LOCK_NB)) {
                try {
                    @touch($file . '.attempt');
                    $context = stream_context_create(['http' => ['timeout' => 2, 'follow_location' => 0, 'user_agent' => 'Zonely-Display-Currency/1.0'], 'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
                    $raw = @file_get_contents(self::SOURCE, false, $context, 0, 262144);
                    $payload = $raw !== false ? json_decode($raw, true) : null;
                    $fresh = self::normalize($payload);
                    if (self::valid($fresh)) {
                        $temp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
                        if (@file_put_contents($temp, json_encode($fresh, JSON_UNESCAPED_SLASHES)) !== false)
                            @rename($temp, $file);
                        $data = $fresh;
                    }
                } finally {
                    flock($lock, LOCK_UN);
                    fclose($lock);
                }
            } elseif ($lock)
                fclose($lock);
        }
        return $memo = self::valid($data) ? $data['rates'] : ['TRY' => 1.0];
    }

    public static function normalize($payload): ?array
    {
        if (!is_array($payload) || !is_array($payload['try'] ?? null) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', (string) ($payload['date'] ?? '')))
            return null;
        $rates = [];
        foreach ($payload['try'] as $code => $rate)
            if (preg_match('/^[a-z]{3}$/D', (string) $code))
                $rates[strtoupper($code)] = $rate;
        $data = ['base_code' => 'TRY', 'result' => 'success', 'time_last_update_unix' => strtotime($payload['date'] . ' UTC'), 'rates' => $rates];
        return self::valid($data) ? $data : null;
    }
}
