<?php
declare(strict_types=1);

if (!class_exists('ThemeEditorEditorBootstrapper')) {
    class ThemeEditorEditorBootstrapper
    {
        private ThemeEditorLayoutStorage $layoutStorage;
        private ThemeEditorPreviewBuilder $previewBuilder;
        private ?ThemeEditorLayoutNormalizer $layoutNormalizer;

        public function __construct(
            ThemeEditorLayoutStorage $layoutStorage,
            ThemeEditorPreviewBuilder $previewBuilder,
            ?ThemeEditorLayoutNormalizer $layoutNormalizer = null
        ) {
            $this->layoutStorage = $layoutStorage;
            $this->previewBuilder = $previewBuilder;
            $this->layoutNormalizer = $layoutNormalizer;
        }

        public function bootstrap(string $domain, string $relativePath): array
        {
            $layoutResult = $this->layoutStorage->load($domain, $relativePath);
            if (($layoutResult['status'] ?? 'error') !== 'success') {
                return $layoutResult;
            }

            $meta = $layoutResult['meta'] ?? [];
            $layoutData = $layoutResult['layout'] ?? null;
            $htmlMarkup = $layoutResult['html'] ?? null;
            if (
                is_array($layoutData)
                && $this->layoutNormalizer instanceof ThemeEditorLayoutNormalizer
            ) {
                $layoutData = $this->layoutNormalizer->normalize($layoutData);
                $layoutResult['layout'] = $layoutData;
            }
            $scope = $meta['scope'] ?? 'pages';
            $preview = $this->previewBuilder->build(
                $meta['domain'] ?? $domain,
                $meta['relative'] ?? $relativePath,
                $scope,
                is_array($layoutData) ? $layoutData : null
            );

            return [
                'status' => 'success',
                'layout' => $layoutResult['layout'] ?? null,
                'html' => $htmlMarkup,
                'meta' => $meta,
                'layoutUpdatedAt' => $meta['updatedAt'] ?? null,
                'layoutVersion' => $meta['version'] ?? null,
                'preview' => $preview,
                'assets' => $meta['assets'] ?? [
                    'css' => $this->layoutStorage->getStylesheetWebPath($meta['domain'] ?? $domain),
                ],
                'blocks' => $this->layoutNormalizer instanceof ThemeEditorLayoutNormalizer
                    ? $this->layoutNormalizer->getDefinitions()
                    : ($layoutResult['layout']['blocks'] ?? []),
            ];
        }
    }
}
