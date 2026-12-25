<?php

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class TreasApiException extends \RuntimeException
{
    public $details;

    public function __construct(string $message, array $details = [])
    {
        parent::__construct($message);
        $this->details = $details;
    }
}

final class TreasHostingService
{
    private $directory;

    public function __construct()
    {
        if (!function_exists("p2_load_PremiumLocal")) {
            $__p2Unit = "@boot";
            require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
        }
        \p2_load_PremiumLocal();
        $this->directory = \PremiumLocal::dir() . '/Treas';
    }

    public static function authorized(array $account): bool
    {
        if (empty($account['id']) || !function_exists('getMergedPermissions'))
            return false;
        $permissions = getMergedPermissions((int) $account['id']);
        if (is_string($permissions))
            $permissions = json_decode($permissions, true);
        return is_array($permissions) && in_array('settings', $permissions, true);
    }

    private function read(string $name): array
    {
        $file = $this->directory . '/' . $name . '.php';
        if (!is_file($file))
            return [];
        if (!defined('ZONELY_TREAS_STORAGE'))
            define('ZONELY_TREAS_STORAGE', true);
        $value = require $file;
        if (!is_array($value))
            throw new \RuntimeException(\mvc_i18n_label('ui_e23819d9eb35f7fd'));
        return $value;
    }

    private function initialize(): void
    {
        if (!is_dir($this->directory) && !mkdir($this->directory, 0700, true) && !is_dir($this->directory)) {
            throw new \RuntimeException(\mvc_i18n_label('ui_6676c6ba37986d3e'));
        }
        if (!is_file($this->directory . '/.htaccess')) {
            if (file_put_contents($this->directory . '/.htaccess', "Require all denied\n", LOCK_EX) === false) {
                throw new \RuntimeException(\mvc_i18n_label('ui_29252823d20b511c'));
            }
        }
    }

    private function write(string $name, array $data): void
    {
        $source = "<?php\nif (!defined('ZONELY_TREAS_STORAGE')) { http_response_code(404); exit; }\nreturn " . var_export($data, true) . ";\n";
        $temporary = tempnam($this->directory, 'trs-');
        if ($temporary === false)
            throw new \RuntimeException(\mvc_i18n_label('ui_6fc506985e019466'));
        try {
            chmod($temporary, 0600);
            if (file_put_contents($temporary, $source, LOCK_EX) !== strlen($source) || !rename($temporary, $this->directory . '/' . $name . '.php')) {
                throw new \RuntimeException(\mvc_i18n_label('ui_6fc506985e019466'));
            }
            if (function_exists('opcache_invalidate'))
                @opcache_invalidate($this->directory . '/' . $name . '.php', true);
        } finally {
            if (is_file($temporary))
                unlink($temporary);
        }
    }

    private function locked(callable $callback)
    {
        $this->initialize();
        $handle = fopen($this->directory . '/connection.lock', 'c');
        if (!$handle || !flock($handle, LOCK_EX)) {
            if ($handle)
                fclose($handle);
            throw new \RuntimeException(\mvc_i18n_label('ui_3efdc1c24238fb4d'));
        }
        try {
            return $callback();
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private function encryptionKey(bool $create = false): string
    {
        $environment = getenv('ZONELY_TREAS_ENCRYPTION_KEY');
        if (is_string($environment) && $environment !== '')
            return hash('sha256', $environment, true);
        $stored = $this->read('key');
        if (!$stored && $create) {
            $stored = ['key' => base64_encode(random_bytes(32))];
            $this->write('key', $stored);
        }
        $key = base64_decode((string) ($stored['key'] ?? ''), true);
        if ($key === false || strlen($key) !== 32)
            throw new \RuntimeException(\mvc_i18n_label('ui_f9f6c87c7e5e2a8e'));
        return $key;
    }

    public function status(): array
    {
        $stored = $this->read('connection');
        return ['connected' => !empty($stored['cipher']), 'connectedAt' => $stored['connectedAt'] ?? null,
            'keyHint' => $stored['keyHint'] ?? null];
    }

    private function token(): string
    {
        $stored = $this->read('connection');
        if (empty($stored['cipher']))
            throw new TreasApiException(\mvc_i18n_label('ui_a553c9094225d13d'), ['code' => 'NOT_CONNECTED']);
        $token = openssl_decrypt(base64_decode($stored['cipher'], true), 'aes-256-gcm', $this->encryptionKey(), OPENSSL_RAW_DATA,
            base64_decode($stored['iv'], true), base64_decode($stored['tag'], true));
        if ($token === false)
            throw new \RuntimeException(\mvc_i18n_label('ui_d055214b45c00e71'));
        return $token;
    }

    private function request(string $token, string $method, string $path, ?array $body = null, ?string $requestKey = null): array
    {
        if (!function_exists('curl_init'))
            throw new \RuntimeException(\mvc_i18n_label('ui_735068fa237efbbf'));
        $curl = curl_init('https://service.treas.net.tr/api/public/v1' . $path);
        $raw = '';
        $headers = ['Authorization: Bearer ' . $token, 'Accept: application/json'];
        if ($body !== null)
            $headers[] = 'Content-Type: application/json';
        if ($requestKey !== null)
            $headers[] = 'Idempotency-Key: ' . $requestKey;
        curl_setopt_array($curl, [CURLOPT_HTTPHEADER => $headers, CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_CONNECTTIMEOUT => 7, CURLOPT_TIMEOUT => 20, CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_WRITEFUNCTION => static function ($curl, $chunk) use (&$raw) {
                if (strlen($raw) + strlen($chunk) > 4194304)
                    return 0;
                $raw .= $chunk;
                return strlen($chunk);
            }]);
        if ($body !== null)
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($body, JSON_THROW_ON_ERROR));
        try {
            $ok = curl_exec($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            if ($ok === false)
                throw new TreasApiException($method === 'GET' ? \mvc_i18n_label('ui_5c0d2da5025cf20f') : \mvc_i18n_label('ui_1808c4179a6ca656'), ['code' => 'CONNECTION_FAILED']);
        } finally {
            curl_close($curl);
        }
        if ($status === 204)
            return [];
        $response = json_decode($raw, true);
        if (!is_array($response))
            throw new TreasApiException(\mvc_i18n_label('ui_f9b6b17e1c0dafe9'), ['code' => 'INVALID_RESPONSE']);
        if (!in_array($status, [200, 201, 202], true) || empty($response['success'])) {
            $code = (string) ($response['code'] ?? 'API_ERROR');
            $messages = [
                'INVALID_API_KEY' => \mvc_i18n_label('ui_91d8c7cb53a609d0'),
                'API_KEY_EXPIRED' => \mvc_i18n_label('ui_82437928fb921855'),
                'API_KEY_DISABLED' => \mvc_i18n_label('ui_df46ebe9c7da9ac3'),
                'IP_ALLOWLIST_REQUIRED' => \mvc_i18n_label('ui_70c9f8c3d54796ef'),
                'IP_NOT_ALLOWED' => \mvc_i18n_label('ui_79f25f6ff4a8bd97'),
                'INSUFFICIENT_SCOPE' => \mvc_i18n_label('ui_1d5dfd4e3bfb4df0'),
                'RATE_LIMIT_EXCEEDED' => \mvc_i18n_label('ui_ecccafa3cb367deb'),
                'DAILY_QUOTA_EXCEEDED' => \mvc_i18n_label('ui_c36133809e9e8c94'),
                'ACCOUNT_INCOMPLETE' => \mvc_i18n_label('ui_fc99d0d6028dcadb'),
                'MAINTENANCE' => \mvc_i18n_label('ui_900b1b3e63d090fa'),
                'FEATURE_DISABLED' => \mvc_i18n_label('ui_b4995450dafe5835'),
                'OPERATION_IN_PROGRESS' => \mvc_i18n_label('ui_982d634aa0aaf2a6'),
                'SERVICE_NOT_ACTIVE' => \mvc_i18n_label('ui_63e554571dfcd2b0'),
                'INVALID_STATE' => \mvc_i18n_label('ui_4c4be6c9fb7537f7'),
                'VALIDATION_FAILED' => \mvc_i18n_label('ui_0dcf10c445b44dd5'),
                'NOT_FOUND' => \mvc_i18n_label('ui_284d4588161e5fb8'),
                'UPSTREAM_UNAVAILABLE' => \mvc_i18n_label('ui_55deceb8dfa62884'),
                'IDEMPOTENCY_IN_PROGRESS' => \mvc_i18n_label('ui_13f37d00eee43a09'),
                'IDEMPOTENCY_CONFLICT' => \mvc_i18n_label('ui_f3ac4559c0b7b1f4'),
            ];
            $details = ['code' => $code];
            if ($code === 'INSUFFICIENT_SCOPE' && preg_match('/^[a-z_]+:[a-z_]+$/', (string) ($response['requiredScope'] ?? ''))) {
                $messages[$code] = \mvc_i18n_label('ui_85262a0a13ca8141') . $response['requiredScope'] . ' izni verin.';
            }
            if (in_array($code, ['IP_ALLOWLIST_REQUIRED', 'IP_NOT_ALLOWED'], true) && filter_var($response['clientIp'] ?? '', FILTER_VALIDATE_IP)) {
                $details['clientIp'] = $response['clientIp'];
            }
            throw new TreasApiException($messages[$code] ?? \mvc_i18n_label('ui_8d2462c5744d203b'), $details);
        }
        if (!isset($response['data']) || !is_array($response['data']))
            throw new TreasApiException(\mvc_i18n_label('ui_ecfbea4c0a049827'));
        return $response['data'];
    }

    private function requestServices(string $token): array
    {
        $data = $this->request($token, 'GET', '/services');
        return array_values(array_map(static function (array $service): array {
            $result = [];
            foreach (['id', 'name', 'productName', 'type', 'status', 'ipAddress', 'createdAt', 'renewalDate'] as $field) {
                $result[$field] = isset($service[$field]) && is_scalar($service[$field]) ? (string) $service[$field] : null;
            }
            return $result;
        }, $data));
    }

    private function serverPath(string $id): string
    {
        if (!preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/i', $id)) {
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_58a179f0c031ce79'));
        }
        return '/vms/' . $id;
    }

    public function server(string $id): array
    {
        $data = $this->request($this->token(), 'GET', $this->serverPath($id));
        return array_intersect_key($data, array_flip(['serviceId', 'serviceName', 'serviceStatus', 'renewalDate', 'ipAddress', 'gateway', 'subnetMask', 'rdns', 'sshPort', 'osType', 'rdpPort', 'vmInfo', 'stats', 'operation']));
    }

    public function manage(string $id, string $operation, array $body): array
    {
        $path = $this->serverPath($id);
        $key = $body['requestKey'] ?? '';
        if (!is_string($key) || !preg_match('/^[a-zA-Z0-9-]{16,128}$/', $key))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_3cfa5c136978d511'));
        switch ($operation) {
            case 'power':
                if (!in_array($body['power'] ?? '', ['on', 'shutdown', 'graceful_reboot'], true))
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_da42c177f77fdb71'));
                $method = 'POST';
                $path .= '/power';
                $payload = ['action' => $body['power']];
                break;
            case 'rename':
                $name = is_string($body['name'] ?? null) ? trim($body['name']) : '';
                $length = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
                if ($length < 1 || $length > 255 || preg_match('/[\x00-\x1F\x7F]/', $name))
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_ab5be454ec3313a0'));
                $method = 'PATCH';
                $payload = ['name' => $name];
                break;
            case 'hostname':
            case 'rdns':
                $hostname = is_string($body['hostname'] ?? null) ? strtolower(trim($body['hostname'])) : '';
                if ($hostname === '' ||
                    strlen($hostname) > 253 ||
                    !filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) ||
                    ($operation === 'rdns' && strpos($hostname, '.') === false))
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_ddb282220f0089ae'));
                $method = 'PUT';
                $path .= '/' . $operation;
                $payload = ['hostname' => $hostname];
                break;
            default:
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_942263d655c03c10'));
        }
        $result = $this->request($this->token(), $method, $path, $payload, $key);
        unset($_SESSION['treas_services']);
        return array_intersect_key($result, array_flip(['id', 'name', 'hostname', 'action', 'actionRecord', 'alreadyInState', 'status', 'serviceId', 'ip', 'rebootMode', 'shutdownMode']));
    }

    public function connect(string $token, int $accountId): array
    {
        $token = trim($token);
        if (strlen($token) < 16 || strlen($token) > 512 || preg_match('/[^\x21-\x7E]/', $token)) {
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_e0a415832bb839c3'));
        }
        if (!function_exists('openssl_encrypt'))
            throw new \RuntimeException(\mvc_i18n_label('ui_a73331524b5fed2f'));
        $services = $this->requestServices($token);
        $this->locked(function () use ($token, $accountId) {
            $iv = random_bytes(12);
            $tag = '';
            $cipher = openssl_encrypt($token, 'aes-256-gcm', $this->encryptionKey(true), OPENSSL_RAW_DATA, $iv, $tag);
            if ($cipher === false)
                throw new \RuntimeException(\mvc_i18n_label('ui_c48b3a651bfd8971'));
            $this->write('connection', ['cipher' => base64_encode($cipher), 'iv' => base64_encode($iv), 'tag' => base64_encode($tag),
                'connectedAt' => gmdate('c'), 'connectedBy' => $accountId, 'keyHint' => '•••• ' . substr($token, -4)]);
        });
        $this->cache($token, $services);
        return $this->status() + ['services' => $services, 'syncedAt' => gmdate('c')];
    }

    private function cache(string $token, array $services): void
    {
        $_SESSION['treas_services'] = ['fingerprint' => hash('sha256', $token), 'at' => time(), 'services' => $services];
    }

    public function services(bool $refresh = false): array
    {
        $token = $this->token();
        $cache = $_SESSION['treas_services'] ?? [];
        $age = time() - (int) ($cache['at'] ?? 0);
        if (($cache['fingerprint'] ?? '') !== hash('sha256', $token) || $age >= ($refresh ? 10 : 60)) {
            $this->cache($token, $this->requestServices($token));
            $cache = $_SESSION['treas_services'];
        }
        return $this->status() + ['services' => $cache['services'], 'syncedAt' => gmdate('c', $cache['at'])];
    }

    public function disconnect(): array
    {
        $this->locked(function () {
            $this->write('connection', []);
        });
        unset($_SESSION['treas_services']);
        return $this->status();
    }
}
