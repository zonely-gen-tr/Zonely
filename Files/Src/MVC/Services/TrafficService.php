<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class TrafficService
{
    private ?array $meta = null;

    public function __construct(
        private $db,
        private ?string $file = null
    ) {}

    public static function runtime(): self
    {
        return new self($GLOBALS['db'] ?? null, !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) ? __ROOT__ . '/demo/traffic-state.json' : null);
    }

    public static function authorized(): bool
    {
        $id = (int) ($GLOBALS['getAccount']['id'] ?? 0);
        if (!$id || !function_exists('getMergedPermissions'))
            return false;
        $p = getMergedPermissions($id);
        if (is_string($p))
            $p = json_decode($p, true);
        return is_array($p) && (in_array('traffic', $p, true) || in_array('logs', $p, true));
    }

    public static function text($v, int $max): string
    {
        if (!is_string($v) && !is_numeric($v))
            return '';
        return mb_substr(trim(preg_replace('/[\x00-\x1F\x7F]/u', ' ', strip_tags((string) $v)) ?? ''), 0, $max);
    }

    public static function path(string $url): ?string
    {
        if (strlen($url) > 2048 || preg_match('/[\x00-\x20\\\\]/', $url) || !str_starts_with($url, '/') || str_starts_with($url, '//'))
            return null;
        $path = parse_url($url, PHP_URL_PATH);
        if (!is_string($path) || str_contains(rawurldecode($path), '..') || preg_match('~^/(?:Files|__demo|cdn-cgi|\.well-known)(?:/|$)~i', $path))
            return null;
        $path = preg_replace('~/(?:reset-password|verify-email|password-reset|recovery)/[^/]+.*$~i', '/recovery', $path);
        parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
        if (isset($q['page']) && is_scalar($q['page']) && ctype_digit((string) $q['page']) && (int) $q['page'] > 1)
            $path .= '?page=' . min(100000, (int) $q['page']);
        return mb_substr($path, 0, 512);
    }

    public static function bot(string $ua): ?array
    {
        $list = ['Googlebot-Image' => \mvc_i18n_label('ui_9f8bd4c2abba4065'), 'Googlebot-News' => 'Google Haberler', 'Googlebot' => 'Google', 'GoogleOther' => 'GoogleOther', 'bingbot' => 'Bing', 'BingPreview' => 'Bing Preview', 'YandexBot' => 'Yandex', 'DuckDuckBot' => 'DuckDuckGo', 'Baiduspider' => 'Baidu', 'Applebot' => 'Apple', 'PetalBot' => 'Petal', 'SeznamBot' => 'Seznam', 'AhrefsBot' => 'Ahrefs', 'SemrushBot' => 'Semrush', 'DotBot' => 'DotBot', 'MJ12bot' => 'Majestic', 'Bytespider' => 'Bytespider', 'GPTBot' => 'GPTBot', 'OAI-SearchBot' => 'ChatGPT Arama', 'ChatGPT-User' => 'ChatGPT', 'ClaudeBot' => 'Claude', 'Claude-SearchBot' => 'Claude Arama', 'PerplexityBot' => 'Perplexity', 'facebookexternalhit' => 'Facebook', 'Twitterbot' => 'X', 'Discordbot' => 'Discord', 'TelegramBot' => 'Telegram', 'Slackbot' => 'Slack', 'LinkedInBot' => 'LinkedIn'];
        foreach ($list as $token => $name)
            if (stripos($ua, $token) !== false)
                return ['key' => strtolower($token), 'name' => $name];
        return preg_match('/(?:bot\b|crawler|spider|slurp)/i', $ua) ? ['key' => 'other', 'name' => \mvc_i18n_label('ui_d4868adeea49b44d')] : null;
    }

    private function query(string $sql, array $args = [])
    {
        $s = $this->db->prepare($sql);
        $s->execute($args);
        return $s;
    }

    private static function initial(): array
    {
        return ['meta' => ['secret' => bin2hex(random_bytes(32)), 'retention_days' => 30], 'sessions' => [], 'events' => [], 'next_session' => 1, 'next_event' => 1];
    }

    private function state(): array
    {
        return is_file($this->file) ? json_decode(file_get_contents($this->file), true, 64, JSON_THROW_ON_ERROR) : self::initial();
    }

    private function fileWrite(callable $fn)
    {
        $lock = fopen($this->file . '.lock', 'c+');
        if (!$lock || !flock($lock, LOCK_EX))
            throw new \RuntimeException(\mvc_i18n_label('ui_745f05c1c99bb716'));
        $tmp = null;
        try {
            $s = $this->state();
            $r = $fn($s);
            $tmp = tempnam(dirname($this->file), 'traffic-');
            file_put_contents($tmp, json_encode($s, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            $done = false;
            for ($i = 0; $i < 20; $i++) {
                if (@rename($tmp, $this->file)) {
                    $done = true;
                    break;
                }
                usleep(20000);
            }
            if (!$done)
                throw new \RuntimeException(\mvc_i18n_label('ui_5954fec8ecd45e76'));
            $tmp = null;
            return $r;
        } finally {
            if ($tmp && is_file($tmp))
                unlink($tmp);
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public function settings(): array
    {
        if ($this->meta !== null)
            return $this->meta;
        if ($this->file !== null)
            return $this->meta = $this->fileWrite(fn(&$s) => $s['meta']);
        if (!is_object($this->db))
            throw new \RuntimeException(\mvc_i18n_label('ui_b4dc431e53554666'));
        try {
            $meta = $this->query('SELECT * FROM zonely_traffic_settings WHERE id=1')->fetch(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            if ((string) $e->getCode() !== '42S02')
                throw $e;
            $this->schema();
            $meta = false;
        }
        if (!$meta) {
            $this->query('INSERT IGNORE INTO zonely_traffic_settings (id,secret,retention_days) VALUES (1,?,30)', [bin2hex(random_bytes(32))]);
            $meta = $this->query('SELECT * FROM zonely_traffic_settings WHERE id=1')->fetch(\PDO::FETCH_ASSOC);
        }
        return $this->meta = $meta;
    }

    private function schema(): void
    {
        $this->db->exec("CREATE TABLE IF NOT EXISTS zonely_traffic_sessions (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,session_key CHAR(64) NOT NULL UNIQUE,user_id BIGINT UNSIGNED NOT NULL DEFAULT 0,kind VARCHAR(12) NOT NULL,name VARCHAR(190) NOT NULL,bot_key VARCHAR(80) NOT NULL DEFAULT '',ua VARCHAR(400) NOT NULL,first_seen DATETIME NOT NULL,last_seen DATETIME NOT NULL,last_path VARCHAR(512) NOT NULL,last_title VARCHAR(255) NOT NULL,last_scope VARCHAR(8) NOT NULL,last_status SMALLINT NOT NULL DEFAULT 200,page_views INT UNSIGNED NOT NULL DEFAULT 0,KEY(last_seen),KEY(kind,last_seen),KEY(user_id,last_seen)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->db->exec("CREATE TABLE IF NOT EXISTS zonely_traffic_events (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,session_id BIGINT UNSIGNED NOT NULL,event_key CHAR(64) NOT NULL UNIQUE,path VARCHAR(512) NOT NULL,title VARCHAR(255) NOT NULL,scope VARCHAR(8) NOT NULL,status SMALLINT NOT NULL,recorded_at DATETIME NOT NULL,KEY(session_id,id),KEY(recorded_at),KEY(scope,recorded_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->db->exec("CREATE TABLE IF NOT EXISTS zonely_traffic_settings (id TINYINT PRIMARY KEY,secret CHAR(64) NOT NULL,retention_days SMALLINT NOT NULL DEFAULT 30,last_cleanup DATETIME NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function identity(array $account, string $ua, string $ip, string $session): array
    {
        $bot = self::bot($ua);
        $id = $bot ? 0 : (int) ($account['id'] ?? 0);
        $key = $bot ? 'bot|' . $ua . '|' . $ip . '|' . gmdate('Y-m-d') : 'browser|' . $session . '|' . $id;
        return ['session_key' => hash_hmac('sha256', $key, $this->settings()['secret']), 'user_id' => $id, 'kind' => $bot ? 'bot' : ($id ? 'member' : 'guest'), 'name' => self::text($bot['name'] ?? ($id ? ($account['username'] ?? $account['nick'] ?? \mvc_i18n_label('ui_a32d5e4424ca21f5') . $id) : 'Misafir'), 190), 'bot_key' => $bot['key'] ?? '', 'ua' => self::text($ua, 400)];
    }

    public function token(string $path, string $scope, int $user, string $session, int $status = 200): string
    {
        $data = rtrim(strtr(base64_encode(json_encode(['status' => $status, 'path' => $path, 'scope' => $scope, 'user' => $user, 'session' => hash('sha256', $session), 'expires' => time() + 3600], JSON_THROW_ON_ERROR)), '+/', '-_'), '=');
        return $data . '.' . hash_hmac('sha256', $data, $this->settings()['secret']);
    }

    public function verify(string $token, int $user, string $session, bool $allowExpired = false): array
    {
        $p = explode('.', $token);
        if (count($p) !== 2 || !hash_equals(hash_hmac('sha256', $p[0], $this->settings()['secret']), $p[1]))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_3e426f25b3d48652'));
        $d = json_decode(base64_decode(strtr($p[0], '-_', '+/'), true) ?: '', true, 16, JSON_THROW_ON_ERROR);
        if (!is_array($d) || (($d['expires'] ?? 0) < time() && !$allowExpired) || ($d['user'] ?? -1) !== $user || !hash_equals($d['session'] ?? '', hash('sha256', $session)) || self::path($d['path'] ?? '') !== ($d['path'] ?? '') || !in_array($d['scope'] ?? '', ['site', 'admin'], true))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_3e426f25b3d48652'));
        return $d;
    }

    public function record(array $who, array $page, string $eventId, bool $pulse = false): void
    {
        $this->settings();
        $now = gmdate('Y-m-d H:i:s');
        $page = ['path' => self::path((string) $page['path']), 'title' => self::text($page['title'] ?? '', 255), 'scope' => $page['scope'] === 'admin' ? 'admin' : 'site', 'status' => max(100, min(599, (int) ($page['status'] ?? 200)))];
        if (!$page['path'] || !preg_match('/^[a-zA-Z0-9_-]{8,80}$/D', $eventId))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_5934d32b038f347a'));
        $event = hash_hmac('sha256', $who['session_key'] . '|' . $eventId, $this->settings()['secret']);
        if ($this->file !== null) {
            $this->fileWrite(function (&$s) use ($who, $page, $now, $event, $pulse) {
                $key = $who['session_key'];
                $row = $s['sessions'][$key] ?? null;
                if ($pulse && !$row)
                    return;
                if (!$row)
                    $row = $who + ['id' => $s['next_session']++, 'first_seen' => $now, 'page_views' => 0];
                $seen = false;
                foreach ($s['events'] as $e)
                    if ($e['event_key'] === $event) {
                        $seen = true;
                        break;
                    }
                if (!$pulse && !$seen) {
                    $s['events'][] = $page + ['id' => $s['next_event']++, 'session_id' => $row['id'], 'event_key' => $event, 'recorded_at' => $now];
                    $row['page_views']++;
                }
                $s['sessions'][$key] = array_replace($row, ['last_seen' => $now, 'last_path' => $page['path'], 'last_title' => $page['title'], 'last_scope' => $page['scope'], 'last_status' => $page['status']]);
                $cut = gmdate('Y-m-d H:i:s', time() - 86400 * (int) $s['meta']['retention_days']);
                $s['sessions'] = array_filter($s['sessions'], fn($r) => $r['last_seen'] >= $cut);
                $s['events'] = array_values(array_filter($s['events'], fn($e) => $e['recorded_at'] >= $cut));
                if (count($s['events']) > 20000)
                    $s['events'] = array_slice($s['events'], -20000);
            });
            return;
        }
        $db = $this->db;
        $owns = !$db->inTransaction();
        if ($owns)
            $db->beginTransaction();
        try {
            if (!$pulse)
                $this->query('INSERT INTO zonely_traffic_sessions (session_key,user_id,kind,name,bot_key,ua,first_seen,last_seen,last_path,last_title,last_scope,last_status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name)', [$who['session_key'], $who['user_id'], $who['kind'], $who['name'], $who['bot_key'], $who['ua'], $now, $now, $page['path'], $page['title'], $page['scope'], $page['status']]);
            $row = $this->query('SELECT id FROM zonely_traffic_sessions WHERE session_key=? FOR UPDATE', [$who['session_key']])->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                $new = !$pulse && !$this->query('SELECT id FROM zonely_traffic_events WHERE event_key=?', [$event])->fetchColumn();
                if ($new)
                    $this->query('INSERT INTO zonely_traffic_events (session_id,event_key,path,title,scope,status,recorded_at) VALUES (?,?,?,?,?,?,?)', [$row['id'], $event, $page['path'], $page['title'], $page['scope'], $page['status'], $now]);
                $this->query('UPDATE zonely_traffic_sessions SET last_seen=?,last_path=?,last_title=?,last_scope=?,last_status=?,page_views=page_views+? WHERE id=?', [$now, $page['path'], $page['title'], $page['scope'], $page['status'], $new ? 1 : 0, $row['id']]);
            }
            if ($owns)
                $db->commit();
        } catch (\Throwable $e) {
            if ($owns && $db->inTransaction())
                $db->rollBack();
            throw $e;
        }
    }

    private static function publicSession(array $s): array
    {
        $s += self::avatar($s);
        unset($s['session_key'], $s['ua']);
        $s['id'] = (int) $s['id'];
        $s['user_id'] = (int) $s['user_id'];
        $s['page_views'] = (int) $s['page_views'];
        $s['online'] = ($s['last_seen'] ?? '') >= gmdate('Y-m-d H:i:s', time() - 180);
        if ($s['kind'] === 'guest')
            $s['name'] = 'Misafir #' . $s['id'];
        return $s;
    }

    public function listing(array $f): array
    {
        $this->settings();
        $draw = max(0, (int) ($f['draw'] ?? 0));
        $start = max(0, min(100000, (int) ($f['start'] ?? 0)));
        $length = max(10, min(100, (int) ($f['length'] ?? 25)));
        $kind = in_array($f['kind'] ?? '', ['member', 'guest', 'bot'], true) ? $f['kind'] : '';
        $q = self::text(is_array($f['search'] ?? null) ? ($f['search']['value'] ?? '') : ($f['q'] ?? ''), 100);
        $active = ($f['active'] ?? '1') === '1';
        $cut = gmdate('Y-m-d H:i:s', time() - ($active ? 180 : 86400 * (int) $this->settings()['retention_days']));
        if ($this->file !== null) {
            $rows = array_values($this->state()['sessions']);
            $total = count($rows);
            $rows = array_filter($rows, fn($s) => $s['last_seen'] >= $cut && (!$kind || $s['kind'] === $kind) && ($q === '' || mb_stripos($s['name'] . ' ' . $s['last_title'] . ' ' . $s['last_path'], $q) !== false));
            usort($rows, fn($a, $b) => [$b['last_seen'], $b['id']] <=> [$a['last_seen'], $a['id']]);
            $filtered = count($rows);
            $rows = array_slice($rows, $start, $length);
        } else {
            $where = 'last_seen>=?';
            $args = [$cut];
            if ($kind) {
                $where .= ' AND kind=?';
                $args[] = $kind;
            }
            if ($q !== '') {
                $where .= ' AND (name LIKE ? OR last_title LIKE ? OR last_path LIKE ?)';
                $term = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
                $where = str_replace(' LIKE ?', ' LIKE ? ESCAPE \'!\'', $where);
                array_push($args, $term, $term, $term);
            }
            $total = (int) $this->query('SELECT COUNT(*) FROM zonely_traffic_sessions')->fetchColumn();
            $filtered = (int) $this->query('SELECT COUNT(*) FROM zonely_traffic_sessions WHERE ' . $where, $args)->fetchColumn();
            $rows = $this->query('SELECT * FROM zonely_traffic_sessions WHERE ' . $where . ' ORDER BY last_seen DESC,id DESC LIMIT ' . $length . ' OFFSET ' . $start, $args)->fetchAll(\PDO::FETCH_ASSOC);
        }
        return ['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => array_map([self::class, 'publicSession'], $rows), 'retention_days' => (int) $this->settings()['retention_days']];
    }

    public function details(int $id, int $before = 0): array
    {
        $this->settings();
        $cut = gmdate('Y-m-d H:i:s', time() - 86400 * (int) $this->settings()['retention_days']);
        if ($this->file !== null) {
            $s = $this->state();
            $row = null;
            foreach ($s['sessions'] as $v)
                if ((int) $v['id'] === $id)
                    $row = $v;
            $events = array_values(array_filter($s['events'], fn($e) => (int) $e['session_id'] === $id && $e['recorded_at'] >= $cut && (!$before || $e['id'] < $before)));
            usort($events, fn($a, $b) => $b['id'] <=> $a['id']);
            $events = array_slice($events, 0, 51);
        } else {
            $row = $this->query('SELECT * FROM zonely_traffic_sessions WHERE id=?', [$id])->fetch(\PDO::FETCH_ASSOC);
            $events = $this->query('SELECT id,path,title,scope,status,recorded_at FROM zonely_traffic_events WHERE session_id=? AND recorded_at>=?' . ($before ? ' AND id<?' : '') . ' ORDER BY id DESC LIMIT 51', $before ? [$id, $cut, $before] : [$id, $cut])->fetchAll(\PDO::FETCH_ASSOC);
        }
        if (!$row || $row['last_seen'] < gmdate('Y-m-d H:i:s', time() - 86400 * (int) $this->settings()['retention_days']))
            throw new \OutOfBoundsException(\mvc_i18n_label('ui_e8351dc772c1f839'));
        $more = count($events) > 50;
        $events = array_slice($events, 0, 50);
        return ['visitor' => self::publicSession($row) + ['ua' => $row['ua']], 'events' => $events, 'more' => $more];
    }

    public static function browser(string $ua): array
    {
        foreach (['Edg/' => ['Microsoft Edge', 'edge.svg'], 'EdgA/' => ['Microsoft Edge', 'edge.svg'], 'EdgiOS/' => ['Microsoft Edge', 'edge.svg'], 'OPR/' => ['Opera', 'opera.svg'], 'Opera/' => ['Opera', 'opera.svg'], 'SamsungBrowser/' => ['Samsung Internet', 'samsung.svg'], 'Firefox/' => ['Firefox', 'firefox.png'], 'FxiOS/' => ['Firefox', 'firefox.png'], 'Chrome/' => ['Chrome', 'chrome.svg'], 'CriOS/' => ['Chrome', 'chrome.svg'], 'Safari/' => ['Safari', 'safari.png']] as $token => $browser)
            if (stripos($ua, $token) !== false)
                return $browser;
        return ['', 'browser.svg'];
    }

    private static function avatar(array $s): array
    {
        $base = '/Files/Assets/img/visitors/';
        $browser = self::browser($s['ua'] ?? '');
        $image = $base . $browser[1];
        $name = $browser[0];
        if ($s['kind'] === 'bot') {
            $name = '';
            $key = $s['bot_key'] ?? '';
            $image = $base . (str_starts_with($key, 'google') ? 'google.svg' : (in_array($key, ['bingbot', 'bingpreview'], true) ? 'bing.svg' : ($key === 'duckduckbot' ? 'duckduckgo.svg' : 'robot.svg')));
        } elseif ($s['kind'] === 'member') {
            $image = $base . 'user.svg';
            $id = (int) $s['user_id'];
            static $cache = [];
            if (!array_key_exists($id, $cache)) {
                $cache[$id] = '';
                if (function_exists('getUserAvatar'))
                    try {
                        $v = (string) \getUserAvatar($id);
                        if ((str_starts_with($v, '/') && !str_starts_with($v, '//') && !str_contains($v, '\\')) || (filter_var($v, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($v, PHP_URL_SCHEME)), ['https', 'http'], true)))
                            $cache[$id] = $v;
                    } catch (\Throwable $e) {
                    }
            }
            if ($cache[$id] !== '')
                $image = $cache[$id];
        }
        return ['avatar' => $image, 'browser' => $name];
    }

    public function history(int $id, array $f): array
    {
        $this->settings();
        $cut = gmdate('Y-m-d H:i:s', time() - 86400 * (int) $this->settings()['retention_days']);
        $draw = max(0, (int) ($f['draw'] ?? 0));
        $start = max(0, min(100000, (int) ($f['start'] ?? 0)));
        $length = max(5, min(100, (int) ($f['length'] ?? 10)));
        $q = self::text($f['q'] ?? '', 100);
        $column = ['recorded_at', 'path', 'scope', 'status'][(int) ($f['order_column'] ?? 0)] ?? 'recorded_at';
        $dir = ($f['order_dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
        if ($this->file !== null) {
            $s = $this->state();
            $session = null;
            foreach ($s['sessions'] as $v)
                if ((int) $v['id'] === $id)
                    $session = $v;
            if (!$session || $session['last_seen'] < $cut)
                throw new \OutOfBoundsException(\mvc_i18n_label('ui_e8351dc772c1f839'));
            $rows = array_values(array_filter($s['events'], fn($e) => (int) $e['session_id'] === $id && $e['recorded_at'] >= $cut));
            $total = count($rows);
            $errors = count(array_filter($rows, fn($e) => (int) $e['status'] !== 200)) > 0;
            if ($q !== '')
                $rows = array_values(array_filter($rows, fn($e) => mb_stripos($e['title'] . ' ' . $e['path'] . ' ' . $e['scope'] . ' ' . $e['status'], $q) !== false));
            $filtered = count($rows);
            usort($rows, fn($a, $b) => ($dir === 'ASC' ? 1 : -1) * ([$a[$column], $a['id']] <=> [$b[$column], $b['id']]));
            $rows = array_slice($rows, $start, $length);
            foreach ($rows as &$row)
                unset($row['session_id'], $row['event_key']);
            unset($row);
        } else {
            $session = $this->query('SELECT last_seen FROM zonely_traffic_sessions WHERE id=?', [$id])->fetch(\PDO::FETCH_ASSOC);
            if (!$session || $session['last_seen'] < $cut)
                throw new \OutOfBoundsException(\mvc_i18n_label('ui_e8351dc772c1f839'));
            $where = 'session_id=? AND recorded_at>=?';
            $args = [$id, $cut];
            $total = (int) $this->query('SELECT COUNT(*) FROM zonely_traffic_events WHERE ' . $where, $args)->fetchColumn();
            $errors = (bool) $this->query('SELECT id FROM zonely_traffic_events WHERE ' . $where . ' AND status<>200 LIMIT 1', $args)->fetchColumn();
            if ($q !== '') {
                $where .= " AND (title LIKE ? ESCAPE '!' OR path LIKE ? ESCAPE '!' OR scope LIKE ? ESCAPE '!' OR CAST(status AS CHAR) LIKE ? ESCAPE '!')";
                $term = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
                array_push($args, $term, $term, $term, $term);
            }
            $filtered = (int) $this->query('SELECT COUNT(*) FROM zonely_traffic_events WHERE ' . $where, $args)->fetchColumn();
            $rows = $this->query('SELECT id,path,title,scope,status,recorded_at FROM zonely_traffic_events WHERE ' . $where . ' ORDER BY ' . $column . ' ' . $dir . ',id ' . $dir . ' LIMIT ' . $length . ' OFFSET ' . $start, $args)->fetchAll(\PDO::FETCH_ASSOC);
        }
        return ['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => $rows, 'has_errors' => $errors];
    }

    public function pages(bool $active = false): array
    {
        $this->settings();
        $cut = gmdate('Y-m-d H:i:s', time() - ($active ? 180 : 86400 * (int) $this->settings()['retention_days']));
        if ($this->file === null)
            return $this->query('SELECT E.path,MAX(E.title) title,COUNT(*) views,COUNT(DISTINCT E.session_id) visitors,SUM(CASE WHEN S.kind=\'bot\' THEN 1 ELSE 0 END) bot_views,MAX(E.recorded_at) last_seen FROM zonely_traffic_events E INNER JOIN zonely_traffic_sessions S ON S.id=E.session_id WHERE E.recorded_at>=? GROUP BY E.path ORDER BY views DESC LIMIT 500', [$cut])->fetchAll(\PDO::FETCH_ASSOC);
        $s = $this->state();
        $rows = [];
        $sessions = array_column(array_values($s['sessions']), null, 'id');
        foreach ($s['events'] as $e) {
            if ($e['recorded_at'] < $cut)
                continue;
            $r = $rows[$e['path']] ?? ['path' => $e['path'], 'title' => $e['title'], 'views' => 0, 'visitors' => [], 'bot_views' => 0, 'last_seen' => ''];
            $r['views']++;
            $r['visitors'][$e['session_id']] = 1;
            $r['bot_views'] += ($sessions[$e['session_id']]['kind'] ?? '') === 'bot' ? 1 : 0;
            $r['last_seen'] = max($r['last_seen'], $e['recorded_at']);
            $rows[$e['path']] = $r;
        }
        foreach ($rows as &$r)
            $r['visitors'] = count($r['visitors']);
        unset($r);
        usort($rows, fn($a, $b) => $b['views'] <=> $a['views']);
        return array_slice($rows, 0, 500);
    }

    public function summary(): array
    {
        $this->settings();
        $cut = gmdate('Y-m-d H:i:s', time() - 180);
        $today = gmdate('Y-m-d') . ' 00:00:00';
        if ($this->file === null) {
            $r = $this->query('SELECT kind,COUNT(*) total FROM zonely_traffic_sessions WHERE last_seen>=? GROUP BY kind', [$cut])->fetchAll(\PDO::FETCH_ASSOC);
            $groups = array_column($r, 'total', 'kind');
            $views = (int) $this->query('SELECT COUNT(*) FROM zonely_traffic_events WHERE recorded_at>=?', [$today])->fetchColumn();
        } else {
            $s = $this->state();
            $groups = [];
            foreach ($s['sessions'] as $r)
                if ($r['last_seen'] >= $cut)
                    $groups[$r['kind']] = ($groups[$r['kind']] ?? 0) + 1;
            $views = count(array_filter($s['events'], fn($e) => $e['recorded_at'] >= $today));
        }
        return ['member' => (int) ($groups['member'] ?? 0), 'guest' => (int) ($groups['guest'] ?? 0), 'bot' => (int) ($groups['bot'] ?? 0), 'views' => $views, 'retention_days' => (int) $this->settings()['retention_days']];
    }

    public function prune(): void
    {
        $m = $this->settings();
        if ($this->file !== null)
            return;
        $now = gmdate('Y-m-d H:i:s');
        if (($m['last_cleanup'] ?? '') > gmdate('Y-m-d H:i:s', time() - 3600))
            return;
        $cut = gmdate('Y-m-d H:i:s', time() - 86400 * (int) $m['retention_days']);
        $this->query('DELETE FROM zonely_traffic_events WHERE recorded_at<? LIMIT 5000', [$cut]);
        $this->query('DELETE FROM zonely_traffic_sessions WHERE last_seen<? LIMIT 1000', [$cut]);
        $this->query('UPDATE zonely_traffic_settings SET last_cleanup=? WHERE id=1', [$now]);
    }
}
