<?php

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class MinecraftRepositoryService
{
    public static function metadata($schema): array
    {
        if (is_string($schema))
            $schema = json_decode($schema, true);
        $data = is_array($schema) ? ($schema['minecraft'] ?? []) : [];
        if (!is_array($data) || ($data['type'] ?? 'custom') !== 'minecraft_web')
            return ['type' => 'custom'];
        $repository = trim((string) ($data['repository'] ?? ''));
        if (!preg_match('~^[A-Za-z0-9][A-Za-z0-9-]{0,38}/[A-Za-z0-9_.-]{1,100}$~D', $repository))
            throw new \RuntimeException(\mvc_i18n_label('ui_b79b8a29f9e37782'));
        $url = trim((string) ($data['published_url'] ?? ''));
        $p = parse_url($url);
        if (!is_array($p) || ($p['scheme'] ?? '') !== 'https' || empty($p['host']) || isset($p['user']) || isset($p['pass']) || isset($p['fragment']) || strlen($url) > 500)
            throw new \RuntimeException(\mvc_i18n_label('ui_db839a12c924d3bf'));
        return ['type' => 'minecraft_web', 'repository' => $repository, 'published_url' => $url];
    }

    public static function filePath(string $path): string
    {
        if ($path === '' || strlen($path) > 240 || preg_match('~[\\\\\x00-\x1f]~', $path) || !preg_match('~^[A-Za-z0-9_./-]+$~D', $path))
            throw new \RuntimeException(\mvc_i18n_label('ui_eed32f1aa628df49'));
        foreach (explode('/', $path) as $part)
            if ($part === '' || $part === '.' || $part === '..')
                throw new \RuntimeException(\mvc_i18n_label('ui_5db15121f85c4632'));
        if ($path !== 'server.yml' && $path !== 'README.md' && $path !== 'package.json' && !preg_match('~^(plugins|worlds|client|src|scripts|config|docs)(/|$)~', $path))
            throw new \RuntimeException(\mvc_i18n_label('ui_d38efffc5ac3004d'));
        return $path;
    }

    private $token;
    private $transport;

    public function __construct(string $token, ?callable $transport = null)
    {
        if ($token === '')
            throw new \RuntimeException(\mvc_i18n_label('ui_faaacd49fb1579be'));
        $this->token = $token;
        $this->transport = $transport;
    }

    private function request(string $method, string $path, ?array $body = null): array
    {
        if ($this->transport)
            return ($this->transport)($method, $path, $body);
        if (!function_exists('curl_init'))
            throw new \RuntimeException(\mvc_i18n_label('ui_338da08eb4c6a9bf'));
        $ch = curl_init('https://api.github.com' . $path);
        $options = [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => 60, CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Accept: application/vnd.github+json',
                'User-Agent: Zonely-Minecraft-Studio', 'X-GitHub-Api-Version: 2022-11-28', 'Content-Type: application/json']];
        if ($body !== null)
            $options[CURLOPT_POSTFIELDS] = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        curl_setopt_array($ch, $options);
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($raw === false || $status < 200 || $status >= 300) {
            throw new \RuntimeException($status === 409 || $status === 422 ? \mvc_i18n_label('ui_8541c4fe2cb1136d') : \mvc_i18n_label('ui_7ef7a568312104cb') . $status);
        }
        return json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    }

    private static function repo(string $repository): string
    {
        self::metadata(['minecraft' => ['type' => 'minecraft_web', 'repository' => $repository, 'published_url' => 'https://example.com/']]);
        return '/repos/' . implode('/', array_map('rawurlencode', explode('/', $repository)));
    }

    public function read(string $repository, string $path): array
    {
        if ($path !== '')
            $path = self::filePath($path);
        $result = $this->request('GET', self::repo($repository) . '/contents/' . implode('/', array_map('rawurlencode', explode('/', $path))));
        if (isset($result['type']) && $result['type'] === 'file') {
            if (($result['size'] ?? 0) > 1024 * 1024 || ($result['encoding'] ?? '') !== 'base64')
                throw new \RuntimeException(\mvc_i18n_label('ui_4ad878fb67ad505c'));
            $text = base64_decode(str_replace(["\r", "\n"], '', (string) ($result['content'] ?? '')), true);
            if ($text === false || !preg_match('//u', $text) || strpos($text, "\0") !== false)
                throw new \RuntimeException(\mvc_i18n_label('ui_19201419bb93bd93'));
            return ['type' => 'file', 'path' => $path, 'sha' => $result['sha'], 'content' => $text];
        }
        $entries = [];
        foreach ($result as $file) {
            if (!is_array($file) || !in_array($file['type'] ?? '', ['file', 'dir'], true))
                continue;
            try {
                self::filePath((string) ($file['path'] ?? ''));
            } catch (\RuntimeException $e) {
                continue;
            }
            $entries[] = ['type' => $file['type'], 'path' => $file['path'], 'name' => $file['name'] ?? '', 'sha' => $file['sha'] ?? ''];
        }
        return ['type' => 'directory', 'entries' => $entries];
    }

    public function write(string $repository, string $path, string $content, string $sha = ''): array
    {
        self::filePath($path);
        if (strlen($content) > 1024 * 1024 || !preg_match('//u', $content) || strpos($content, "\0") !== false)
            throw new \RuntimeException(\mvc_i18n_label('ui_70519e8751a7907f'));
        if ($sha !== '' && !preg_match('/^[0-9a-f]{40}$/D', $sha))
            throw new \RuntimeException(\mvc_i18n_label('ui_6ae15b679587ae52'));
        $data = ['message' => \mvc_i18n_label('ui_febbb2931e9ed785') . $path, 'content' => base64_encode($content)];
        if ($sha !== '')
            $data['sha'] = $sha;
        $result = $this->request('PUT', self::repo($repository) . '/contents/' . $path, $data);
        return ['sha' => $result['content']['sha'] ?? '', 'path' => $path];
    }

    public function delete(string $repository, string $path, string $sha): void
    {
        self::filePath($path);
        if (!preg_match('/^[0-9a-f]{40}$/D', $sha))
            throw new \RuntimeException(\mvc_i18n_label('ui_be2412e11e6fde6d'));
        $this->request('DELETE', self::repo($repository) . '/contents/' . $path, ['message' => \mvc_i18n_label('ui_71ad775906b7b0a1') . $path, 'sha' => $sha]);
    }

    public function create(string $name): array
    {
        if (!preg_match('/^[A-Za-z0-9_-]{1,80}$/D', $name))
            throw new \RuntimeException(\mvc_i18n_label('ui_53c5064ad755366f'));
        $repo = $this->request('POST', '/user/repos', ['name' => $name, 'private' => false, 'auto_init' => true, 'description' => \mvc_i18n_label('ui_27f9b4eedfa9f4e7')]);
        return ['repository' => $repo['full_name'] ?? '', 'url' => $repo['html_url'] ?? ''];
    }

    public function seed(string $repository, string $starter): array
    {
        $root = realpath($starter);
        if ($root === false || !is_file($root . '/server.yml') || !is_file($root . '/docs/index.html'))
            throw new \RuntimeException(\mvc_i18n_label('ui_181872e5cf66d321'));
        $prefix = self::repo($repository);
        $info = $this->request('GET', $prefix);
        $branch = (string) ($info['default_branch'] ?? 'main');
        $ref = $this->request('GET', $prefix . '/git/ref/heads/' . rawurlencode($branch));
        $parent = (string) ($ref['object']['sha'] ?? '');
        $commit = $this->request('GET', $prefix . '/git/commits/' . $parent);
        $tree = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->isLink())
                continue;
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            if ($relative !== '.gitignore')
                self::filePath($relative);
            if ($file->getSize() > 100 * 1024 * 1024)
                throw new \RuntimeException(\mvc_i18n_label('ui_c0b28f6cee6acb95'));
            $blob = $this->request('POST', $prefix . '/git/blobs', ['content' => base64_encode(file_get_contents($file->getPathname())), 'encoding' => 'base64']);
            $tree[] = ['path' => $relative, 'mode' => '100644', 'type' => 'blob', 'sha' => $blob['sha']];
        }
        $treeResult = $this->request('POST', $prefix . '/git/trees', ['base_tree' => $commit['tree']['sha'], 'tree' => $tree]);
        $newCommit = $this->request('POST', $prefix . '/git/commits', ['message' => \mvc_i18n_label('ui_cfc2e0ff8eb350f3'), 'tree' => $treeResult['sha'], 'parents' => [$parent]]);
        $this->request('PATCH', $prefix . '/git/refs/heads/' . rawurlencode($branch), ['sha' => $newCommit['sha'], 'force' => false]);
        $pages = $this->request('POST', $prefix . '/pages', ['source' => ['branch' => $branch, 'path' => '/docs']]);
        return ['published_url' => $pages['html_url'] ?? '', 'commit' => $newCommit['sha']];
    }

    public static function loader(string $url): string
    {
        $template = file_get_contents(__DIR__ . '/minecraft-loader.html');
        if ($template === false)
            throw new \RuntimeException(\mvc_i18n_label('ui_cb0281a0469405bb'));
        return str_replace('"__MINECRAFT_PUBLISHED_URL__"', json_encode($url, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES), $template);
    }
}
