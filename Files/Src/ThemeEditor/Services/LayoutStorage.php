<?php
declare(strict_types=1);

if (!class_exists('ThemeEditorLayoutStorage')) {
    class ThemeEditorLayoutStorage
    {
        private string $root;
        private string $templatesRoot;
        private ZonelyTemplateManager $templateManager;

        public function __construct(string $rootPath, ZonelyTemplateManager $templateManager)
        {
            $this->root = rtrim($rootPath, DIRECTORY_SEPARATOR);
            $this->templatesRoot = $this->root . '/Files/Templates';
            $this->templateManager = $templateManager;
        }

        public function load(string $domain, string $relativePath): array
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                return [
                    'status' => 'error',
                    'message' => _('Alan adı belirtilmedi.')
                ];
            }

            $relative = $this->normalizeRelative($relativePath);
            if ($relative === '') {
                return [
                    'status' => 'error',
                    'message' => _('Şablon yolu belirtilmedi.')
                ];
            }

            $baseInfo = $this->templateManager->resolveBase($relative);
            if (!$baseInfo) {
                return [
                    'status' => 'error',
                    'message' => _('Şablon yolu bulunamadı.')
                ];
            }

            $layoutPath = $this->getLayoutPath($domain, $relative);
            $payload = null;
            if (is_file($layoutPath)) {
                $decoded = json_decode((string)file_get_contents($layoutPath), true);
                if (is_array($decoded)) {
                    $payload = $decoded;
                }
            }

            $layoutData = null;
            $layoutUpdatedAt = null;
            $layoutVersion = null;
            $htmlContent = null;
            if (is_array($payload)) {
                if (isset($payload['data']) && is_array($payload['data'])) {
                    $layoutData = $payload['data'];
                } elseif (!isset($payload['data'])) {
                    $layoutData = $payload;
                }
                if (isset($payload['updatedAt'])) {
                    $layoutUpdatedAt = $payload['updatedAt'];
                }
                if (array_key_exists('version', $payload)) {
                    $layoutVersion = $payload['version'];
                }
                if (isset($payload['html']) && is_string($payload['html'])) {
                    $htmlContent = $payload['html'];
                }
            }

            $meta = [
                'relative' => $baseInfo['relative'],
                'basename' => basename($baseInfo['relative']),
                'domain' => $domain,
                'scope' => $this->determineScope($baseInfo['relative']),
                'layoutPath' => $layoutPath,
                'layoutPathDisplay' => $layoutPath ? str_replace($this->root, '', $layoutPath) : '',
                'hasLayout' => $layoutData !== null,
                'updatedAt' => $layoutUpdatedAt,
                'version' => $layoutVersion,
                'size' => is_file($baseInfo['path']) ? filesize($baseInfo['path']) : null,
                'modifiedAt' => is_file($baseInfo['path']) ? date('c', filemtime($baseInfo['path'])) : null,
                'assets' => [
                    'css' => $this->getStylesheetWebPath($domain),
                ],
            ];

            $cssFilesystemPath = $this->getStylesheetPath($domain);
            if (!is_file($cssFilesystemPath)) {
                if ($this->ensureAssetsDirectory($domain)) {
                    @file_put_contents($cssFilesystemPath, "/* Theme editor stylesheet placeholder */\n");
                }
            }

            return [
                'status' => 'success',
                'layout' => $layoutData,
                'meta' => $meta,
                'html' => $htmlContent
            ];
        }

        public function save(string $domain, string $relativePath, array $layout, ?string $html = null): array
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                return [
                    'status' => 'error',
                    'message' => _('Alan adı belirtilmedi.')
                ];
            }

            $relative = $this->normalizeRelative($relativePath);
            if ($relative === '') {
                return [
                    'status' => 'error',
                    'message' => _('Şablon yolu belirtilmedi.')
                ];
            }

            $baseInfo = $this->templateManager->resolveBase($relative);
            if (!$baseInfo) {
                return [
                    'status' => 'error',
                    'message' => _('Şablon yolu bulunamadı.')
                ];
            }

            $layoutPath = $this->getLayoutPath($domain, $relative);
            $layoutDir = dirname($layoutPath);
            if (!$this->ensureDirectory($layoutDir)) {
                return [
                    'status' => 'error',
                    'message' => _('Layout dizini oluşturulamadı.')
                ];
            }

            $existing = null;
            if (is_file($layoutPath)) {
                $decoded = json_decode((string)file_get_contents($layoutPath), true);
                if (is_array($decoded)) {
                    $existing = $decoded;
                }
            }

            $version = 1;
            if (is_array($existing) && array_key_exists('version', $existing)) {
                $version = ((int)$existing['version']) + 1;
            }

            $payload = [
                'version' => $version,
                'updatedAt' => date('c'),
                'relative' => $relative,
                'domain' => $domain,
                'data' => $layout,
            ];
            if ($html !== null) {
                $payload['html'] = $html;
            }

            $jsonOptions = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

            if (@file_put_contents($layoutPath, json_encode($payload, $jsonOptions), LOCK_EX) === false) {
                return [
                    'status' => 'error',
                    'message' => _('Layout kaydedilemedi.')
                ];
            }

            return [
                'status' => 'success',
                'layoutPath' => $layoutPath,
                'layoutPathDisplay' => str_replace($this->root, '', $layoutPath),
                'updatedAt' => $payload['updatedAt'],
                'layoutVersion' => $payload['version'],
                'html' => $html,
                'assets' => [
                    'css' => $this->getStylesheetWebPath($domain),
                ],
            ];
        }

        public function getLayoutPath(string $domain, string $relativePath): string
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $relative = $this->normalizeRelative($relativePath);
            $scope = $this->determineScope($relative);

            $editorRoot = $this->templatesRoot . '/' . $domain . '/editor';
            if ($scope === 'header' || $scope === 'footer' || $scope === 'navigation') {
                $editorRoot .= '/navigations';
            } elseif ($scope === 'entries') {
                $editorRoot .= '/entries';
            } elseif ($scope === 'profiles') {
                $editorRoot .= '/profiles';
            } else {
                $editorRoot .= '/pages';
            }

            $filename = str_replace(['/', '\\'], '__', $relative) . '.json';
            return $editorRoot . '/' . $filename;
        }

        public function getStylesheetPath(string $domain): string
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            return $this->templatesRoot . '/' . $domain . '/editor/assets/theme.css';
        }

        public function getStylesheetWebPath(string $domain): string
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            return '/Files/Templates/' . $domain . '/editor/assets/theme.css';
        }

        public function ensureAssetsDirectory(string $domain): bool
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $dir = $this->templatesRoot . '/' . $domain . '/editor/assets';
            return $this->ensureDirectory($dir);
        }

        public function ensureDirectory(string $path): bool
        {
            if (is_dir($path)) {
                return true;
            }
            if (@mkdir($path, 0775, true)) {
                return true;
            }
            return is_dir($path);
        }

        private function normalizeRelative(string $relativePath): string
        {
            $relative = str_replace('\\', '/', $relativePath);
            $relative = ltrim($relative, '/');
            return $relative;
        }

        private function determineScope(string $relativePath): string
        {
            $relative = strtolower($relativePath);
            if (strpos($relative, 'navigations/header') === 0) {
                return 'header';
            }
            if (strpos($relative, 'navigations/footer') === 0) {
                return 'footer';
            }
            if (strpos($relative, 'navigations/') === 0) {
                return 'navigation';
            }
            if (strpos($relative, 'pages/entries/') === 0) {
                return 'entries';
            }
            if (strpos($relative, 'pages/profiles/') === 0) {
                return 'profiles';
            }
            return 'pages';
        }
    }
}
