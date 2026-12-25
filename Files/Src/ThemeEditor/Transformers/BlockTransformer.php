<?php
declare(strict_types=1);

if (!class_exists('ThemeEditorBlockTransformer')) {
    class ThemeEditorBlockTransformer
    {
        private ThemeEditorBlockRegistry $registry;

        public function __construct(?ThemeEditorBlockRegistry $registry = null)
        {
            $this->registry = $registry ?: new ThemeEditorBlockRegistry();
        }

        /**
         * @param array<string,mixed> $node
         * @return array<string,mixed>
         */
        public function normalize(array $node): array
        {
            $type = isset($node['type']) ? strtolower((string)$node['type']) : 'section';
            $definition = $this->registry->getDefinition($type);

            $normalized = $definition;
            $normalized['id'] = $node['id'] ?? $this->generateId($type);
            $normalized['type'] = $type;
            $normalized['props'] = $this->mergeProps($definition['props'] ?? [], $node['props'] ?? []);
            $normalized['content'] = $node['content'] ?? [];
            $normalized['children'] = [];

            if (!empty($node['children']) && is_array($node['children'])) {
                foreach ($node['children'] as $child) {
                    if (!is_array($child)) {
                        continue;
                    }
                    $normalized['children'][] = $this->normalize($child);
                }
            }

            return $normalized;
        }

        private function mergeProps(array $defaults, array $overrides): array
        {
            foreach ($overrides as $key => $value) {
                if (is_array($value) && isset($defaults[$key]) && is_array($defaults[$key])) {
                    $defaults[$key] = $this->mergeProps($defaults[$key], $value);
                } else {
                    $defaults[$key] = $value;
                }
            }
            return $defaults;
        }

        private function generateId(string $type): string
        {
            return $type . '-' . substr(md5((string)microtime(true)), 0, 8);
        }
    }
}
