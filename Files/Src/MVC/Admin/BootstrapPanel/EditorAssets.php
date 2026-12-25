<?php

declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

use Zonely\MVC\TemplateRuntime\RuntimeContext;

final class EditorAssets
{
    public static function urls(): array
    {
        $root = __ROOT__ . '/Files/Src/Admin';
        RuntimeContext::queue($root . '/Navigations/header.php', $root);
        RuntimeContext::enterPending();
        try {
            $relative = 'Scripts/Navigations/scripts.php';
            $script = mvc_theme_plain_script_bundle($relative, 'editor_experience');
            $script = mvc_theme_plain_script_resolve_server_blocks($relative, $script, []);
            $script = mvc_theme_plain_asset_replace_values($script, [], 'js');
            $script = mvc_theme_plain_asset_translate($script, 'js');
            $styles = mvc_unified_asset_extract($root . '/Styles/theme.php', 'Styles/Navigations/scripts.php');
            if (!preg_match('~/\* Editor experience styles \*/(.*?)/\* End editor experience styles \*/~s', (string) $styles, $match)) {
                return ['', ''];
            }
            return [
                mvc_admin_publish_plain_asset($relative, 'js', $script, 'editor_experience'),
                mvc_admin_publish_plain_asset('Styles/Navigations/scripts.php', 'css', $match[1], 'editor_experience'),
            ];
        } catch (\Throwable) {
            return ['', ''];
        } finally {
            RuntimeContext::leave();
        }
    }
}
