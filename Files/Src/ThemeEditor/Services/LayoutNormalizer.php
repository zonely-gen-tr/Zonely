<?php
declare(strict_types=1);

if (!class_exists('ThemeEditorLayoutNormalizer')) {
    class ThemeEditorLayoutNormalizer
    {
        private ?ThemeEditorBlockRegistry $registry;
        private ThemeEditorBlockTransformer $transformer;

        public function __construct(
            ?ThemeEditorBlockRegistry $registry = null,
            ?ThemeEditorBlockTransformer $transformer = null
        ) {
            $this->registry = $registry;
            if ($this->registry === null && class_exists('ThemeEditorBlockRegistry')) {
                $this->registry = new ThemeEditorBlockRegistry();
            }

            if ($transformer !== null) {
                $this->transformer = $transformer;
            } else {
                $this->transformer = new ThemeEditorBlockTransformer($this->registry);
            }
        }

        /**
         * @param array<string,mixed> $layout
         * @return array<string,mixed>
         */
        public function normalize(array $layout): array
        {
            $normalized = $layout;
            $normalized['canvas'] = $normalized['canvas'] ?? [
                'breakpoint' => 'desktop',
                'grid' => ['columns' => 12, 'gutter' => 24],
                'background' => '#eff4fb',
            ];
            $normalized['tokens'] = $normalized['tokens'] ?? [
                'primary' => '#2563eb',
                'secondary' => '#0ea5e9',
                'accent' => '#f97316',
                'neutral' => '#0f172a',
            ];

            $tree = [];
            if (!empty($normalized['tree']) && is_array($normalized['tree'])) {
                foreach ($normalized['tree'] as $node) {
                    if (!is_array($node)) {
                        continue;
                    }
                    $tree[] = $this->transformer->normalize($node);
                }
            }
            $normalized['tree'] = $tree;

            if (!isset($normalized['blocks']) && $this->registry instanceof ThemeEditorBlockRegistry) {
                $normalized['blocks'] = $this->registry->all();
            }

            return $normalized;
        }

        /**
         * @return array<string,array<string,mixed>>
         */
        public function getDefinitions(): array
        {
            return $this->registry instanceof ThemeEditorBlockRegistry ? $this->registry->all() : [];
        }

        public function getRegistry(): ?ThemeEditorBlockRegistry
        {
            return $this->registry;
        }
    }
}
