<?php

if (!defined("__ROOT__")) {
    define("__ROOT__", $_SERVER["DOCUMENT_ROOT"] ?? dirname(__DIR__, 3));
}
$zonelyMailControllersAll = __ROOT__ . "/Files/Controllers/ControllersAll.php";
if (is_file($zonelyMailControllersAll)) {
    require_once($zonelyMailControllersAll);
}
if (!function_exists('zonely_mail_trim')) {
    function zonely_mail_trim($value, int $max = 255): string
    {
        if (is_array($value) || is_object($value)) {
            return '';
        }

        $text = trim((string)$value);
        if ($text === '' || $max <= 0) {
            return $text;
        }

        return function_exists('mb_substr') ? mb_substr($text, 0, $max, 'UTF-8') : substr($text, 0, $max);
    }
}

if (!function_exists('zonely_mail_root')) {
    function zonely_mail_root(): string
    {
        return defined('__ROOT__') ? (string)__ROOT__ : dirname(__DIR__, 3);
    }
}

if (!function_exists('zonely_mail_db')) {
    function zonely_mail_db(): PDO
    {
        global $db, $loggedDb;

        if ($db instanceof PDO) {
            return $db;
        }
        if ($loggedDb instanceof PDO) {
            return $loggedDb;
        }

        throw new RuntimeException('Veritabanı bağlantısı bulunamadı.');
    }
}

if (!function_exists('zonely_mail_ensure_tables')) {
    function zonely_mail_ensure_tables(PDO $db): void
    {
        $db->exec(
            'CREATE TABLE IF NOT EXISTS `mail_delivery_settings` ('
            . '`id` TINYINT UNSIGNED NOT NULL DEFAULT 1,'
            . '`provider` VARCHAR(16) NOT NULL DEFAULT "smtp",'
            . '`google_admin_id` INT NULL DEFAULT NULL,'
            . '`created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,'
            . '`updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,'
            . 'PRIMARY KEY (`id`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        $stmt = $db->prepare(
            'INSERT INTO `mail_delivery_settings` (`id`, `provider`, `created_at`, `updated_at`) '
            . 'VALUES (1, "smtp", NOW(), NOW()) '
            . 'ON DUPLICATE KEY UPDATE `id` = `id`'
        );
        $stmt->execute();
    }
}

if (!function_exists('zonely_mail_settings_row')) {
    function zonely_mail_settings_row(PDO $db): array
    {
        zonely_mail_ensure_tables($db);

        $stmt = $db->query('SELECT * FROM `mail_delivery_settings` WHERE `id` = 1 LIMIT 1');
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;

        return is_array($row) ? $row : ['provider' => 'smtp', 'google_admin_id' => null];
    }
}

if (!function_exists('zonely_mail_update_delivery_settings')) {
    function zonely_mail_update_delivery_settings(PDO $db, string $provider, ?int $googleAdminId = null): void
    {
        zonely_mail_ensure_tables($db);
        $provider = in_array($provider, ['google', 'smtp'], true) ? $provider : 'smtp';

        $stmt = $db->prepare(
            'INSERT INTO `mail_delivery_settings` (`id`, `provider`, `google_admin_id`, `created_at`, `updated_at`) '
            . 'VALUES (1, ?, ?, NOW(), NOW()) '
            . 'ON DUPLICATE KEY UPDATE `provider` = VALUES(`provider`), `google_admin_id` = VALUES(`google_admin_id`), `updated_at` = NOW()'
        );
        $stmt->execute([$provider, $googleAdminId && $googleAdminId > 0 ? $googleAdminId : null]);
    }
}

if (!function_exists('zonely_mail_base64url_encode')) {
    function zonely_mail_base64url_encode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}

if (!function_exists('zonely_mail_base64url_decode')) {
    function zonely_mail_base64url_decode(string $value): string
    {
        $value = strtr($value, '-_', '+/');
        $padding = strlen($value) % 4;
        if ($padding > 0) {
            $value .= str_repeat('=', 4 - $padding);
        }

        $decoded = base64_decode($value, true);
        return $decoded === false ? '' : $decoded;
    }
}

if (!function_exists('zonely_mail_crypto_key')) {
    function zonely_mail_crypto_key(): string
    {
        if (function_exists('zgmail_crypto_key')) {
            return zgmail_crypto_key();
        }

        $envKey = (string)(getenv('GOOGLE_MAIL_TOKEN_KEY') ?: getenv('GMAIL_TOKEN_KEY'));
        if ($envKey !== '') {
            $decoded = base64_decode($envKey, true);
            if ($decoded !== false && strlen($decoded) >= 32) {
                return substr($decoded, 0, 32);
            }

            return substr(hash('sha256', $envKey, true), 0, 32);
        }

        if (function_exists('getMasterKeyByEnv') && defined('ZONELY_DB_PASS_KEY_ENV')) {
            try {
                $masterKey = getMasterKeyByEnv(ZONELY_DB_PASS_KEY_ENV);
                if (is_string($masterKey) && strlen($masterKey) >= 32) {
                    return substr($masterKey, 0, 32);
                }
            } catch (Throwable $ignored) {
            }
        }

        return substr(hash('sha256', implode('|', [
            defined('DB_NAME') ? DB_NAME : '',
            defined('DB_USERNAME') ? DB_USERNAME : '',
            zonely_mail_root(),
        ]), true), 0, 32);
    }
}

if (!function_exists('zonely_mail_decrypt_token')) {
    function zonely_mail_decrypt_token($stored): string
    {
        if (function_exists('zgmail_decrypt_token')) {
            return zgmail_decrypt_token($stored);
        }

        $stored = zonely_mail_trim($stored, 20000);
        if ($stored === '') {
            return '';
        }
        if (strpos($stored, 'enc:v1:') !== 0) {
            return $stored;
        }
        if (!function_exists('openssl_decrypt')) {
            return '';
        }

        $raw = zonely_mail_base64url_decode(substr($stored, 7));
        if (strlen($raw) < 17) {
            return '';
        }

        $plain = openssl_decrypt(substr($raw, 16), 'aes-256-cbc', zonely_mail_crypto_key(), OPENSSL_RAW_DATA, substr($raw, 0, 16));
        return $plain === false ? '' : $plain;
    }
}

if (!function_exists('zonely_mail_encrypt_token')) {
    function zonely_mail_encrypt_token(string $plain): string
    {
        if (function_exists('zgmail_encrypt_token')) {
            return zgmail_encrypt_token($plain);
        }
        if ($plain === '') {
            return '';
        }
        if (!function_exists('openssl_encrypt')) {
            throw new RuntimeException('Token şifreleme için OpenSSL gerekli.');
        }

        $iv = random_bytes(16);
        $cipher = openssl_encrypt($plain, 'aes-256-cbc', zonely_mail_crypto_key(), OPENSSL_RAW_DATA, $iv);
        if ($cipher === false) {
            throw new RuntimeException('Token şifrelenemedi.');
        }

        return 'enc:v1:' . zonely_mail_base64url_encode($iv . $cipher);
    }
}

if (!function_exists('zonely_mail_setting')) {
    function zonely_mail_setting(array $keys): string
    {
        global $getSettings;

        foreach ($keys as $key) {
            $value = '';
            if (is_array($getSettings ?? null) && isset($getSettings[$key])) {
                $value = zonely_mail_trim((string)$getSettings[$key], 4096);
            }
            if ($value === '' || $value === '0') {
                $value = zonely_mail_trim((string)getenv($key), 4096);
            }
            if ($value !== '' && $value !== '0') {
                return $value;
            }
        }

        return '';
    }
}

if (!function_exists('zonely_mail_t')) {
    function zonely_mail_t(string $text): string
    {
        return function_exists('_') ? (string)_($text) : $text;
    }
}

if (!function_exists('zonely_mail_delivery_status')) {
    function zonely_mail_delivery_status(?PDO $db = null): array
    {
        $db = $db instanceof PDO ? $db : zonely_mail_db();
        $delivery = zonely_mail_settings_row($db);
        $provider = zonely_mail_trim($delivery['provider'] ?? 'smtp', 16) === 'google' ? 'google' : 'smtp';
        $googleAdminId = isset($delivery['google_admin_id']) ? (int)$delivery['google_admin_id'] : null;
        $googleAccount = zonely_mail_google_account($db, $googleAdminId);

        if ($provider === 'google' && !$googleAccount) {
            return [
                'provider' => 'smtp',
                'configured_provider' => 'google',
                'google_connected' => false,
                'google_account' => null,
                'fallback' => 'smtp',
            ];
        }

        return [
            'provider' => $provider,
            'configured_provider' => $provider,
            'google_connected' => (bool)$googleAccount,
            'google_account' => $googleAccount,
            'fallback' => null,
        ];
    }
}

if (!function_exists('zonely_mail_smtp_configured')) {
    function zonely_mail_smtp_configured(array $settings): bool
    {
        $host = zonely_mail_trim($settings['server'] ?? '', 255);
        $port = (int)($settings['port'] ?? 0);
        $username = zonely_mail_trim($settings['name'] ?? '', 255);
        $password = (string)($settings['passwd'] ?? '');

        return $host !== '' && $port > 0 && $username !== '' && $password !== '';
    }
}

if (!function_exists('zonely_mail_missing_google_oauth_config_message')) {
    function zonely_mail_missing_google_oauth_config_message(): string
    {
        if (function_exists('zgmail_missing_oauth_config_message')) {
            return zgmail_missing_oauth_config_message();
        }

        return 'Google Mail için bridge anahtarı veya local Google OAuth istemci bilgileri eksik. GOOGLE_MAIL_CLIENT_ID/GOOGLE_MAIL_CLIENT_SECRET ya da GOOGLE_MAIL_BRIDGE_KEY tanımlayın.';
    }
}

if (!function_exists('zonely_mail_http_request')) {
    function zonely_mail_http_request(string $method, string $url, array $headers = [], ?string $body = null): array
    {
        if (function_exists('zgmail_http_request')) {
            return zgmail_http_request($method, $url, $headers, $body);
        }

        $method = strtoupper($method);
        $status = 0;
        $raw = '';

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 30,
            ]);
            if ($body !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            }

            $result = curl_exec($ch);
            if ($result === false) {
                $error = curl_error($ch);
                curl_close($ch);
                throw new RuntimeException($error !== '' ? $error : 'Google servisine bağlanılamadı.');
            }
            $raw = (string)$result;
            $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
        } else {
            $context = stream_context_create([
                'http' => [
                    'method' => $method,
                    'header' => implode("\r\n", $headers),
                    'content' => $body ?? '',
                    'ignore_errors' => true,
                    'timeout' => 30,
                ],
            ]);
            $result = @file_get_contents($url, false, $context);
            if ($result === false) {
                throw new RuntimeException('Google servisine bağlanılamadı.');
            }
            $raw = (string)$result;
            if (isset($http_response_header) && is_array($http_response_header)) {
                foreach ($http_response_header as $line) {
                    if (preg_match('/\s(\d{3})\s/', (string)$line, $match) === 1) {
                        $status = (int)$match[1];
                        break;
                    }
                }
            }
        }

        $json = json_decode($raw, true);
        return [
            'status' => $status,
            'body' => $raw,
            'json' => is_array($json) ? $json : null,
        ];
    }
}

if (!function_exists('zonely_mail_google_error_message')) {
    function zonely_mail_google_error_message(array $response): string
    {
        if (function_exists('zgmail_google_error_message')) {
            return zgmail_google_error_message($response);
        }

        $json = is_array($response['json'] ?? null) ? $response['json'] : [];
        if (isset($json['error_description'])) {
            return zonely_mail_trim($json['error_description'], 500);
        }
        if (isset($json['error']['message'])) {
            return zonely_mail_trim($json['error']['message'], 500);
        }
        if (isset($json['message'])) {
            return zonely_mail_trim($json['message'], 500);
        }

        return '';
    }
}

if (!function_exists('zonely_mail_google_json')) {
    function zonely_mail_google_json(string $method, string $url, string $accessToken, ?array $payload = null): array
    {
        if (function_exists('zgmail_google_json')) {
            return zgmail_google_json($method, $url, $accessToken, $payload);
        }

        $headers = [
            'Accept: application/json',
            'Authorization: Bearer ' . $accessToken,
        ];
        $body = null;
        if ($payload !== null) {
            $headers[] = 'Content-Type: application/json; charset=UTF-8';
            $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $response = zonely_mail_http_request($method, $url, $headers, $body);
        if ($response['status'] >= 400 || !is_array($response['json'])) {
            $message = zonely_mail_google_error_message($response);
            throw new RuntimeException($message !== '' ? $message : 'Google API isteği başarısız oldu.');
        }

        return $response['json'];
    }
}

if (!function_exists('zonely_mail_google_account')) {
    function zonely_mail_google_account(PDO $db, ?int $adminId = null): ?array
    {
        try {
            if ($adminId !== null && $adminId > 0) {
                $stmt = $db->prepare('SELECT * FROM `google_mail_accounts` WHERE `admin_id` = ? AND `provider` = "google" AND `status` = "connected" LIMIT 1');
                $stmt->execute([$adminId]);
            } else {
                $stmt = $db->query('SELECT * FROM `google_mail_accounts` WHERE `provider` = "google" AND `status` = "connected" ORDER BY `updated_at` DESC, `id` DESC LIMIT 1');
            }

            $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
            return is_array($row) ? $row : null;
        } catch (Throwable $ignored) {
            return null;
        }
    }
}

if (!function_exists('zonely_mail_google_refresh_access_token')) {
    function zonely_mail_google_refresh_access_token(PDO $db, array $account): string
    {
        if (function_exists('zgmail_refresh_access_token')) {
            return zgmail_refresh_access_token($db, $account);
        }

        $refreshToken = zonely_mail_decrypt_token($account['refresh_token'] ?? '');
        if ($refreshToken === '') {
            throw new RuntimeException('Google bağlantısı yenilenemiyor. Lütfen hesabı tekrar eşleyin.');
        }

        $clientId = zonely_mail_setting(['GOOGLE_MAIL_CLIENT_ID', 'GMAIL_CLIENT_ID', 'LOGIN_GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_ID']);
        $clientSecret = zonely_mail_setting(['GOOGLE_MAIL_CLIENT_SECRET', 'GMAIL_CLIENT_SECRET', 'LOGIN_GOOGLE_CLIENT_SECRET', 'GOOGLE_CLIENT_SECRET']);
        if ($clientId === '' || $clientSecret === '') {
            $response = zonely_mail_http_request('POST', zonely_mail_setting(['GOOGLE_MAIL_BRIDGE_REFRESH_URL', 'GOOGLE_MAIL_BRIDGE_URL', 'SOCIAL_BRIDGE_GOOGLE_URL']) ?: 'https://zonely.gen.tr/Files/Api/social/google', [
                'Accept: application/json',
                'Content-Type: application/x-www-form-urlencoded',
            ], http_build_query([
                'action' => 'google_mail_refresh',
                'provider' => 'google',
                'tenant_domain' => zonely_mail_trim($_SERVER['HTTP_HOST'] ?? '', 512),
                'email' => (string)($account['email'] ?? ''),
                'refresh_token' => $refreshToken,
            ]));

            if ($response['status'] >= 400 || !is_array($response['json'])) {
                $message = zonely_mail_google_error_message($response);
                throw new RuntimeException($message !== '' ? $message : 'Google token bridge üzerinden yenilenemedi.');
            }

            $data = is_array($response['json']['data'] ?? null) ? $response['json']['data'] : $response['json'];
        } else {
            $response = zonely_mail_http_request('POST', 'https://oauth2.googleapis.com/token', [
                'Accept: application/json',
                'Content-Type: application/x-www-form-urlencoded',
            ], http_build_query([
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'refresh_token' => $refreshToken,
                'grant_type' => 'refresh_token',
            ]));

            if ($response['status'] >= 400 || !is_array($response['json'])) {
                $message = zonely_mail_google_error_message($response);
                throw new RuntimeException($message !== '' ? $message : 'Google token yenilenemedi.');
            }

            $data = $response['json'];
        }

        $accessToken = zonely_mail_trim($data['access_token'] ?? '', 20000);
        if ($accessToken === '') {
            throw new RuntimeException('Google token yenilenemedi.');
        }

        $newRefreshToken = zonely_mail_trim($data['refresh_token'] ?? '', 20000);
        $expiresAt = zonely_mail_trim($data['token_expires_at'] ?? '', 64);
        if ($expiresAt === '' || strtotime($expiresAt) === false) {
            $expiresAt = date('Y-m-d H:i:s', time() + max(60, (int)($data['expires_in'] ?? 3600)));
        }

        if ($newRefreshToken !== '') {
            $stmt = $db->prepare('UPDATE `google_mail_accounts` SET `access_token` = ?, `refresh_token` = ?, `token_expires_at` = ?, `status` = "connected", `updated_at` = NOW() WHERE `id` = ?');
            $stmt->execute([zonely_mail_encrypt_token($accessToken), zonely_mail_encrypt_token($newRefreshToken), $expiresAt, (int)($account['id'] ?? 0)]);
        } else {
            $stmt = $db->prepare('UPDATE `google_mail_accounts` SET `access_token` = ?, `token_expires_at` = ?, `status` = "connected", `updated_at` = NOW() WHERE `id` = ?');
            $stmt->execute([zonely_mail_encrypt_token($accessToken), $expiresAt, (int)($account['id'] ?? 0)]);
        }

        return $accessToken;
    }
}

if (!function_exists('zonely_mail_google_access_token')) {
    function zonely_mail_google_access_token(PDO $db, array $account): string
    {
        if (function_exists('zgmail_access_token')) {
            return zgmail_access_token($db, $account);
        }

        $accessToken = zonely_mail_decrypt_token($account['access_token'] ?? '');
        $expiresAt = strtotime((string)($account['token_expires_at'] ?? ''));
        if ($accessToken !== '' && $expiresAt !== false && $expiresAt > (time() + 90)) {
            return $accessToken;
        }

        return zonely_mail_google_refresh_access_token($db, $account);
    }
}

if (!function_exists('zonely_mail_recipients')) {
    function zonely_mail_recipients(string $raw): array
    {
        $items = preg_split('/[;,]+/', $raw) ?: [];
        $recipients = [];
        foreach ($items as $item) {
            $email = zonely_mail_trim($item, 255);
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $recipients[] = $email;
            }
        }

        $recipients = array_values(array_unique($recipients));
        if (!$recipients) {
            throw new RuntimeException('Geçerli alıcı adresi bulunamadı.');
        }

        return $recipients;
    }
}

if (!function_exists('zonely_mail_clean_header')) {
    function zonely_mail_clean_header(string $value): string
    {
        return trim(str_replace(["\r", "\n"], ' ', $value));
    }
}

if (!function_exists('zonely_mail_send_google')) {
    function zonely_mail_send_google(PDO $db, array $account, string $to, string $subject, string $body, array $options = []): array
    {
        $recipients = zonely_mail_recipients($to);
        $subject = zonely_mail_clean_header(zonely_mail_trim($subject, 255));
        $body = zonely_mail_trim($body, 100000);
        if ($subject === '' || $body === '') {
            throw new RuntimeException('Konu ve mesaj zorunludur.');
        }

        $from = zonely_mail_clean_header((string)($account['email'] ?? ''));
        $isHtml = (bool)($options['html'] ?? true);
        $raw = '';
        if ($from !== '') {
            $fromName = zonely_mail_clean_header(zonely_mail_trim($options['from_name'] ?? '', 255));
            $raw .= 'From: ' . ($fromName !== '' ? ('=?UTF-8?B?' . base64_encode($fromName) . '?= <' . $from . '>') : $from) . "\r\n";
        }
        $toName = zonely_mail_clean_header(zonely_mail_trim($options['to_name'] ?? '', 255));
        if ($toName !== '' && count($recipients) === 1) {
            $raw .= 'To: =?UTF-8?B?' . base64_encode($toName) . '?= <' . $recipients[0] . ">\r\n";
        } else {
            $raw .= 'To: ' . implode(', ', $recipients) . "\r\n";
        }
        $raw .= 'Subject: =?UTF-8?B?' . base64_encode($subject) . "?=\r\n";
        $raw .= "MIME-Version: 1.0\r\n";
        $raw .= 'Content-Type: ' . ($isHtml ? 'text/html' : 'text/plain') . "; charset=UTF-8\r\n";
        $raw .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $raw .= chunk_split(base64_encode($body));

        $accessToken = zonely_mail_google_access_token($db, $account);
        $sent = zonely_mail_google_json('POST', 'https://gmail.googleapis.com/gmail/v1/users/me/messages/send', $accessToken, [
            'raw' => zonely_mail_base64url_encode($raw),
        ]);

        $stmt = $db->prepare('UPDATE `google_mail_accounts` SET `last_sync_at` = NOW(), `updated_at` = NOW() WHERE `id` = ?');
        $stmt->execute([(int)($account['id'] ?? 0)]);

        return $sent;
    }
}

if (!function_exists('zonely_mail_send_smtp')) {
    function zonely_mail_send_smtp(array $settings, string $to, string $subject, string $body, array $options = []): bool
    {
        $root = zonely_mail_root();
        $files = [
            $root . '/Files/Middlewares/phpmailer/exception.php',
            $root . '/Files/Middlewares/phpmailer/phpmailer.php',
            $root . '/Files/Middlewares/phpmailer/smtp.php',
        ];
        foreach ($files as $file) {
            if (!is_file($file)) {
                throw new RuntimeException('PHPMailer dosyaları bulunamadı.');
            }
            require_once($file);
        }

        $host = zonely_mail_trim($settings['server'] ?? '', 255);
        $port = (int)($settings['port'] ?? 0);
        $secure = (int)($settings['secure'] ?? 0);
        $username = zonely_mail_trim($settings['name'] ?? '', 255);
        $fromMail = zonely_mail_trim($settings['username'] ?? '', 255);
        $password = (string)($settings['passwd'] ?? '');
        if ($host === '' || $port <= 0 || $username === '' || $password === '') {
            throw new RuntimeException('SMTP ayarları eksik.');
        }
        if ($fromMail === '' || !filter_var($fromMail, FILTER_VALIDATE_EMAIL)) {
            $fromMail = $username;
        }

        mb_internal_encoding('UTF-8');
        $phpMailer = new \PHPMailer\PHPMailer\PHPMailer(true);
        $phpMailer->isSMTP();
        $phpMailer->setLanguage('tr', $root . '/Files/Middlewares/phpmailer/lang/');
        $phpMailer->SMTPAuth = true;
        $phpMailer->Host = $host;
        $phpMailer->Port = $port;
        $phpMailer->Username = $username;
        $phpMailer->Password = $password;
        $phpMailer->SMTPSecure = ($secure === 2)
            ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS
            : (($secure === 1) ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : false);

        $phpMailer->CharSet = 'UTF-8';
        $phpMailer->Encoding = 'base64';
        $phpMailer->setFrom($fromMail, zonely_mail_trim($settings['team'] ?? ($options['from_name'] ?? ''), 255));
        $toName = zonely_mail_trim($options['to_name'] ?? '', 255);
        foreach (zonely_mail_recipients($to) as $recipient) {
            $phpMailer->addAddress($recipient, $toName);
        }
        $phpMailer->isHTML((bool)($options['html'] ?? true));
        $phpMailer->Subject = $subject;
        $phpMailer->Body = $body;

        return $phpMailer->send();
    }
}

if (!function_exists('zonely_send_system_mail')) {
    function zonely_send_system_mail(string $to, string $subject, string $body, array $options = []): array
    {
        global $getSettings;

        $db = $options['db'] ?? zonely_mail_db();
        if (!$db instanceof PDO) {
            throw new RuntimeException('Veritabanı bağlantısı bulunamadı.');
        }

        $settings = is_array($options['settings'] ?? null) ? $options['settings'] : (is_array($getSettings ?? null) ? $getSettings : []);
        $deliveryStatus = zonely_mail_delivery_status($db);
        $provider = zonely_mail_trim($options['provider'] ?? ($deliveryStatus['provider'] ?? 'smtp'), 16);
        $forcedProvider = isset($options['provider']);
        if ($provider !== 'google' && !$forcedProvider && !zonely_mail_smtp_configured($settings) && !empty($deliveryStatus['google_account'])) {
            $provider = 'google';
        }

        if ($provider === 'google') {
            $account = is_array($deliveryStatus['google_account'] ?? null) ? $deliveryStatus['google_account'] : null;
            if (!$account) {
                throw new RuntimeException('Sistem maili için bağlı Google Mail hesabı bulunamadı.');
            }
            $sent = zonely_mail_send_google($db, $account, $to, $subject, $body, $options);
            return ['provider' => 'google', 'success' => true, 'data' => $sent];
        }

        zonely_mail_send_smtp($settings, $to, $subject, $body, $options);
        return ['provider' => 'smtp', 'success' => true, 'data' => null];
    }
}

if (!function_exists('zonely_password_recovery_display_email')) {
    function zonely_password_recovery_display_email(string $email): string
    {
        $source = function_exists('post') ? (string)post('email') : $email;
        $source = strip_tags($source);

        if (function_exists('limitText')) {
            return (string)limitText($source, 6);
        }

        $length = function_exists('mb_strlen') ? mb_strlen($source, 'UTF-8') : strlen($source);
        if ($length <= 6) {
            return $source;
        }

        return (function_exists('mb_substr') ? mb_substr($source, 0, 6, 'UTF-8') : substr($source, 0, 6)) . '...';
    }
}

if (!function_exists('zonely_send_password_recovery_mail')) {
    function zonely_send_password_recovery_mail(array $account, array $options = []): array
    {
        global $db, $loggedDb, $getSettings;

        $mailDb = ($options['db'] ?? null) instanceof PDO ? $options['db'] : ($db instanceof PDO ? $db : zonely_mail_db());
        $writeDb = ($options['logged_db'] ?? null) instanceof PDO
            ? $options['logged_db']
            : (($loggedDb ?? null) instanceof PDO ? $loggedDb : $mailDb);
        $settings = is_array($options['settings'] ?? null) ? $options['settings'] : (is_array($getSettings ?? null) ? $getSettings : []);

        $userId = (int)($account['id'] ?? 0);
        $email = zonely_mail_trim($account['email'] ?? '', 255);
        $name = zonely_mail_trim($account['subname'] ?? ($account['nick'] ?? ''), 255);
        if ($userId <= 0 || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Şifre sıfırlama maili için geçerli kullanıcı bulunamadı.');
        }

        $token = md5(uniqid((string)mt_rand(), true));
        $serverName = zonely_mail_trim($_SERVER['SERVER_NAME'] ?? ($_SERVER['HTTP_HOST'] ?? ''), 255);
        $url = $serverName . zonely_mail_t('/recovery/') . $userId . '/' . $token;

        $template = (string)($settings['passwdtemplate'] ?? '');
        $content = str_replace(['%username%', '%url%'], [$name, $url], $template);
        if (trim($content) === '') {
            $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            $content = '<p>Merhaba ' . $safeName . ',</p><p>Şifrenizi yenilemek için bağlantıya tıklayın:</p><p><a href="' . $safeUrl . '">' . $safeUrl . '</a></p>';
        }
        $subject = zonely_mail_trim(($settings['team'] ?? '') . ' ' . zonely_mail_t('- Şifre Hiddenme İsteği'), 255);

        $sent = zonely_send_system_mail($email, $subject, $content, [
            'db' => $mailDb,
            'settings' => $settings,
            'html' => true,
            'from_name' => (string)($settings['team'] ?? ''),
            'to_name' => $name,
        ]);

        $checkRecovers = $mailDb->prepare('SELECT * FROM recovers WHERE userid = ? LIMIT 1');
        $checkRecovers->execute([$userId]);
        $createdIp = function_exists('getIP') ? getIP() : zonely_mail_trim($_SERVER['REMOTE_ADDR'] ?? '', 64);
        $expiryAt = function_exists('createTime') ? createTime(0.04166666666) : date('Y-m-d H:i:s', time() + 3600);
        $createdAt = date('Y-m-d H:i:s');

        if ($checkRecovers->rowCount() > 0) {
            $updateRecovers = $writeDb->prepare(
                'UPDATE recovers SET token = ?, created_ip = ?, expiry_at = ?, created_at = ? WHERE userid = ?'
            );
            $updateRecovers->execute([$token, $createdIp, $expiryAt, $createdAt, $userId]);
        } else {
            $insertRecovers = $writeDb->prepare(
                'INSERT INTO recovers (userid, token, created_ip, expiry_at, created_at) VALUES (?, ?, ?, ?, ?)'
            );
            $insertRecovers->execute([$userId, $token, $createdIp, $expiryAt, $createdAt]);
        }

        return [
            'status' => 'success',
            'provider' => $sent['provider'] ?? 'smtp',
            'message' => zonely_mail_t('Şifre Hiddenme bağlantısı') . ' '
                . zonely_password_recovery_display_email($email) . ' '
                . zonely_mail_t('adresine gönderildi.'),
        ];
    }
}
