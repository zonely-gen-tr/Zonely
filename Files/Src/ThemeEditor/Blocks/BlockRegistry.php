<?php
declare(strict_types=1);

if (!class_exists('ThemeEditorBlockRegistry')) {
    class ThemeEditorBlockRegistry
    {
        /**
         * @var array<string,array<string,mixed>>
         */
        private array $definitions;

        public function __construct()
        {
            $this->definitions = $this->loadDefaults();
        }

        /**
         * @return array<string,mixed>
         */
        public function getDefinition(string $type): array
        {
            $type = strtolower(trim($type));
            return $this->definitions[$type] ?? $this->definitions['section'];
        }

        /**
         * @return array<string,array<string,mixed>>
         */
        public function all(): array
        {
            return $this->definitions;
        }

        /**
         * @return array<string,array<string,mixed>>
         */
        private function loadDefaults(): array
        {
            return [
                'section' => [
                    'label' => _('Bölüm'),
                    'props' => [
                        'width' => 12,
                        'background' => [
                            'mode' => 'gradient',
                            'angle' => 180,
                            'colors' => ['#0f172a', '#1d4ed8'],
                        ],
                        'padding' => [72, 48, 72, 48],
                        'border' => [
                            'width' => 0,
                            'style' => 'solid',
                            'color' => 'transparent',
                            'radius' => 24,
                        ],
                        'shadow' => [
                            'x' => 0,
                            'y' => 32,
                            'blur' => 84,
                            'spread' => -32,
                            'color' => 'rgba(15, 23, 42, 0.28)',
                        ],
                        'align' => 'stretch',
                    ],
                    'allowedChildren' => ['card', 'text', 'button', 'media', 'spacer'],
                ],
                'card' => [
                    'label' => _('Kart'),
                    'props' => [
                        'width' => 4,
                        'background' => [
                            'mode' => 'solid',
                            'color' => 'rgba(255,255,255,0.9)',
                        ],
                        'padding' => [28, 28, 28, 28],
                        'border' => [
                            'width' => 1,
                            'style' => 'solid',
                            'color' => 'rgba(148, 163, 184, 0.25)',
                            'radius' => 20,
                        ],
                        'shadow' => [
                            'x' => 0,
                            'y' => 18,
                            'blur' => 48,
                            'spread' => -18,
                            'color' => 'rgba(15, 23, 42, 0.22)',
                        ],
                    ],
                    'allowedChildren' => ['text', 'button', 'media', 'spacer'],
                ],
                'text' => [
                    'label' => _('Metin'),
                    'props' => [
                        'width' => 12,
                        'typography' => [
                            'variant' => 'p',
                            'size' => 18,
                            'weight' => 400,
                            'lineHeight' => 1.6,
                            'letterSpacing' => 0,
                            'color' => 'rgba(15,23,42,0.92)',
                        ],
                    ],
                    'allowedChildren' => [],
                ],
                'button' => [
                    'label' => _('Buton'),
                    'props' => [
                        'width' => 12,
                        'background' => [
                            'mode' => 'gradient',
                            'angle' => 120,
                            'colors' => ['#3b82f6', '#0ea5e9'],
                        ],
                        'padding' => [16, 28, 16, 28],
                        'border' => [
                            'width' => 0,
                            'style' => 'solid',
                            'color' => '#2563eb',
                            'radius' => 999,
                        ],
                        'shadow' => [
                            'x' => 0,
                            'y' => 22,
                            'blur' => 44,
                            'spread' => -12,
                            'color' => 'rgba(37, 99, 235, 0.35)',
                        ],
                    ],
                    'allowedChildren' => [],
                ],
                'media' => [
                    'label' => _('Medya'),
                    'props' => [
                        'width' => 12,
                        'ratio' => '16:9',
                        'border' => [
                            'width' => 0,
                            'style' => 'solid',
                            'color' => 'rgba(255,255,255,0.2)',
                            'radius' => 24,
                        ],
                        'shadow' => [
                            'x' => 0,
                            'y' => 32,
                            'blur' => 72,
                            'spread' => -26,
                            'color' => 'rgba(15, 23, 42, 0.28)',
                        ],
                    ],
                    'allowedChildren' => [],
                ],
                'spacer' => [
                    'label' => _('Boşluk'),
                    'props' => [
                        'width' => 12,
                        'height' => 48,
                    ],
                    'allowedChildren' => [],
                ],
            ];
        }
    }
}
