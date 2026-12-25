<?php
declare(strict_types=1);

function zonely_public_ui_inline(string $name): string
{
    static $rendered = [];
    if (isset($rendered[$name])) return '';
    $assets = [
        'scroll' => ['script', '/Files/Src/Views/Themes/Default/Assets/vendor/lenis-1.3.23.min.js'],
        'runtime' => ['script', '/Files/Assets/js/zonely-ui-runtime.js'],
        'components' => ['script', '/Files/Assets/js/zonely-ui-components.js'],
        'countries' => ['style', '/Files/Assets/css/lang/css/countrySelect.css'],
        'widgets' => ['style', '/Files/Src/MVC/Support/public-ui-widgets.css'],
    ];
    if (!isset($assets[$name])) return '';
    [$tag, $relative] = $assets[$name];
    $file = __ROOT__ . $relative;
    if (!is_readable($file)) return '';
    $source = file_get_contents($file);
    if ($source === false) return '';
    $rendered[$name] = true;
    if ($name === 'runtime') {
        $digest = hash('sha256', $source, true);
        return '<script data-zonely-public-ui="runtime" src="' . $relative . '?v=' . substr(bin2hex($digest), 0, 16)
            . '" integrity="sha256-' . base64_encode($digest) . '"></script>';
    }
    if ($name === 'components') {
        $defaultRoot = __ROOT__ . '/Files/Src/Views/Themes/Default';
        \Zonely\MVC\TemplateRuntime\RuntimeContext::queue($defaultRoot . '/Navigations/body.start.php', $defaultRoot);
        \Zonely\MVC\TemplateRuntime\RuntimeContext::enterPending();
        try {
            $progress = mvc_theme_plain_script_bundle('Scripts/Global/head.php', 'page-progress');
        } finally {
            \Zonely\MVC\TemplateRuntime\RuntimeContext::leave();
        }
        $source = $progress . "\n" . $source;
    }
    $source = preg_replace('~</' . $tag . '~i', '<\\/' . $tag, $source);
    return '<' . $tag . ' data-zonely-public-ui="' . $name . '">' . $source . '</' . $tag . '>';
}
