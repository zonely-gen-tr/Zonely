<?php
declare(strict_types=1);

if (!class_exists('ThemeEditorDomainLockManager')) {
    class ThemeEditorDomainLockManager
    {
        private string $root;
        private int $ttl;

        public function __construct(string $rootPath, int $ttlSeconds = 900)
        {
            $this->root = rtrim($rootPath, DIRECTORY_SEPARATOR);
            $this->ttl = max(60, $ttlSeconds);
        }

        public function acquire(string $domain, string $holder): bool
        {
            $path = $this->getLockPath($domain);
            $dir = dirname($path);
            if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
                return false;
            }

            $now = time();
            if (is_file($path)) {
                $existing = $this->parseLock((string)file_get_contents($path));
                if ($existing && ($now - $existing['timestamp']) < $this->ttl && $existing['holder'] !== $holder) {
                    return false;
                }
            }

            $payload = json_encode([
                'holder' => $holder,
                'timestamp' => $now
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            return @file_put_contents($path, $payload, LOCK_EX) !== false;
        }

        public function release(string $domain, string $holder): void
        {
            $path = $this->getLockPath($domain);
            if (!is_file($path)) {
                return;
            }
            $existing = $this->parseLock((string)file_get_contents($path));
            if (!$existing || $existing['holder'] === $holder) {
                @unlink($path);
            }
        }

        public function isLocked(string $domain, ?string $holder = null): bool
        {
            $path = $this->getLockPath($domain);
            if (!is_file($path)) {
                return false;
            }
            $existing = $this->parseLock((string)file_get_contents($path));
            if (!$existing) {
                return false;
            }
            if ((time() - $existing['timestamp']) >= $this->ttl) {
                @unlink($path);
                return false;
            }
            if ($holder !== null && $existing['holder'] === $holder) {
                return false;
            }
            return true;
        }

        public function touch(string $domain, string $holder): bool
        {
            $path = $this->getLockPath($domain);
            if (!is_file($path)) {
                return $this->acquire($domain, $holder);
            }
            $existing = $this->parseLock((string)file_get_contents($path));
            if (!$existing || $existing['holder'] !== $holder) {
                return false;
            }
            $payload = json_encode([
                'holder' => $holder,
                'timestamp' => time()
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            return @file_put_contents($path, $payload, LOCK_EX) !== false;
        }

        public function getLockPath(string $domain): string
        {
            $safeDomain = preg_replace('/[^a-z0-9.\-]/i', '_', $domain);
            return $this->root . '/Files/Templates/' . $safeDomain . '/editor/.lock/lock.json';
        }

        private function parseLock(string $content): ?array
        {
            $decoded = json_decode($content, true);
            if (!is_array($decoded) || !isset($decoded['holder'], $decoded['timestamp'])) {
                return null;
            }
            return [
                'holder' => (string)$decoded['holder'],
                'timestamp' => (int)$decoded['timestamp'],
            ];
        }
    }
}
