<?php
declare(strict_types=1);

if (!class_exists('ThemeEditorPreviewBuilder')) {
    class ThemeEditorPreviewBuilder
    {
        private ZonelyTemplateManager $templateManager;
        private ?ThemeEditorBlockRegistry $registry;

        public function __construct(
            ZonelyTemplateManager $templateManager,
            ?ThemeEditorBlockRegistry $registry = null
        ) {
            $this->templateManager = $templateManager;
            $this->registry = $registry;

            if ($this->registry === null && class_exists('ThemeEditorBlockRegistry')) {
                $this->registry = new ThemeEditorBlockRegistry();
            }
        }

        /**
         * @param array<string,mixed>|null $layout
         */
        public function build(
            string $domain,
            string $relativePath,
            string $scope,
            ?array $layout = null
        ): array {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $relative = $this->normalizeRelative($relativePath);

            $context = [
                'header' => '',
                'headerPath' => '',
                'footer' => '',
                'footerPath' => '',
                'content' => '',
                'path' => $relative,
                'scope' => $scope,
                'domain' => $domain,
            ];

            if ($relative !== '') {
                try {
                    $pagePreview = $this->templateManager->getConvertedTemplate($domain, $relative);
                } catch (\Throwable $exception) {
                    $pagePreview = null;
                }

                if ($pagePreview && isset($pagePreview['converted'])) {
                    $context['content'] = $pagePreview['converted'];
                    $context['path'] = $pagePreview['relative'] ?? $relative;
                } else {
                    $context['content'] = $this->renderPlaceholderLayout($layout);
                }
            }

            foreach ($this->headerCandidates() as $candidate) {
                $preview = $this->safeGetTemplate($domain, $candidate);
                if ($preview && isset($preview['converted'])) {
                    $context['header'] = $preview['converted'];
                    $context['headerPath'] = $preview['relative'] ?? $candidate;
                    break;
                }
            }

            foreach ($this->footerCandidates() as $candidate) {
                $preview = $this->safeGetTemplate($domain, $candidate);
                if ($preview && isset($preview['converted'])) {
                    $context['footer'] = $preview['converted'];
                    $context['footerPath'] = $preview['relative'] ?? $candidate;
                    break;
                }
            }

            return $context;
        }

        private function safeGetTemplate(string $domain, string $relative)
        {
            try {
                return $this->templateManager->getConvertedTemplate($domain, $relative);
            } catch (\Throwable $exception) {
                return null;
            }
        }

        private function headerCandidates(): array
        {
            return [
                'Views/Navigations/header.php',
                'Views/Navigations/userheader.php',
                'Navigations/header.php',
                'Navigations/userheader.php',
            ];
        }

        private function footerCandidates(): array
        {
            return [
                'Views/Navigations/footer.php',
                'Navigations/footer.php',
            ];
        }

        private function normalizeRelative(string $relative): string
        {
            $relative = str_replace('\\', '/', $relative);
            return ltrim($relative, '/');
        }

        /**
         * @param array<string,mixed>|null $layout
         */
        private function renderPlaceholderLayout(?array $layout): string
        {
            if (!is_array($layout) || empty($layout['tree']) || !is_array($layout['tree'])) {
                return '<div class="te-preview__placeholder te-preview__placeholder--empty">'
                    . htmlspecialchars(_('Henüz bir layout oluşturulmadı.'), ENT_QUOTES, 'UTF-8')
                    . '</div>';
            }

            $html = '<div class="te-preview__placeholder te-preview__placeholder--layout">';
            foreach ($layout['tree'] as $node) {
                if (!is_array($node)) {
                    continue;
                }
                $html .= $this->renderPlaceholderNode($node, 0);
            }
            $html .= '</div>';
            return $html;
        }

        /**
         * @param array<string,mixed> $node
         */
        private function renderPlaceholderNode(array $node, int $depth): string
        {
            $type = strtolower((string)($node['type'] ?? 'section'));
            $id = preg_replace('/[^a-z0-9\-]/i', '-', (string)($node['id'] ?? $type . '-placeholder'));
            $label = $this->getBlockLabel($type, $node);

            $childrenHtml = '';
            if (!empty($node['children']) && is_array($node['children'])) {
                foreach ($node['children'] as $child) {
                    if (!is_array($child)) {
                        continue;
                    }
                    $childrenHtml .= $this->renderPlaceholderNode($child, $depth + 1);
                }
            }

            $contentHtml = $this->getPlaceholderContent($type, $node, $label);

            $classes = [
                'te-placeholder-node',
                'te-placeholder-node--' . $type,
                'te-placeholder-depth-' . $depth,
            ];
            if ($type === 'card') {
                $classes[] = 'show';
            }

            return sprintf(
                '<div class="%1$s" data-node-id="%2$s" data-block-type="%3$s" data-block-label="%6$s">%4$s%5$s</div>',
                htmlspecialchars(implode(' ', $classes), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($type, ENT_QUOTES, 'UTF-8'),
                $contentHtml,
                $childrenHtml,
                htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
            );
        }

        private function getBlockLabel(string $type, array $node): string
        {
            if ($this->registry instanceof ThemeEditorBlockRegistry) {
                $definition = $this->registry->getDefinition($type);
                if (isset($definition['label'])) {
                    return (string)$definition['label'];
                }
            }
            if (isset($node['label'])) {
                return (string)$node['label'];
            }
            return ucfirst($type);
        }

        /**
         * @param array<string,mixed> $node
         */
        private function getPlaceholderContent(string $type, array $node, string $label): string
        {
            switch ($type) {
                case 'text':
                    $text = $node['content']['text'] ?? $node['content']['html'] ?? _('Metin içeriği buraya gelecek.');
                    return '<p class="te-placeholder-text">'
                        . htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8')
                        . '</p>';
                case 'button':
                    $labelText = $node['content']['label'] ?? $label;
                    return '<a href="#" class="te-placeholder-button">'
                        . htmlspecialchars((string)$labelText, ENT_QUOTES, 'UTF-8')
                        . '</a>';
                case 'card':
                    $title = $node['content']['title'] ?? $label;
                    $body = $node['content']['body'] ?? _('Kart içeriği için örnek metin.');
                    return '<div class="te-placeholder-card">'
                        . '<div class="te-placeholder-card__title">'
                        . htmlspecialchars((string)$title, ENT_QUOTES, 'UTF-8')
                        . '</div>'
                        . '<div class="te-placeholder-card__body">'
                        . htmlspecialchars((string)$body, ENT_QUOTES, 'UTF-8')
                        . '</div>'
                        . '</div>';
                case 'media':
                    return '<div class="te-placeholder-media"><span>16:9</span></div>';
                case 'spacer':
                    return '<div class="te-placeholder-spacer"></div>';
                default:
                    return '<div class="te-placeholder-block">'
                        . htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8')
                        . '</div>';
            }
        }
    }
}
