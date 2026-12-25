<?php
namespace Zonely\MVC\TemplateRuntime;

final class Compiler
{
    const VERSION = '80.0.5';

    public function compile($template, array $blocks, $wrapContext = true)
    {
        $compiled = (string) $template;
        TemplateSourceGuard::assertSafe($compiled);
        $compiled = self::normalizeControlTemplateWhitespace($compiled);
        $compiled = preg_replace_callback('~url\(\s*(["\']?)\s*(\[%\s*settings_asset:(?:logo|favicon|header|light|dark)\s*%\])\s*(\?[^"\'()]*?)?\s*\1\s*\)~is', function ($m) {
            return 'url(' . $m[1] . $m[2] . trim($m[3] ?? '') . $m[1] . ')';
        }, $compiled);
        $compiled = preg_replace_callback('~(\b(?:src|href|data-src)\s*=\s*(["\']))\s*(\[%\s*settings_asset:(?:logo|favicon|header|light|dark)\s*%\])\s*\2~is', function ($m) {
            return $m[1] . $m[3] . $m[2];
        }, $compiled);
        $compiled = preg_replace_callback('~/Files/Assets/img/(?:logo|favicon|header|themes)/[^\x00"\'()<>]*~i', function ($m) {
            $url = $m[0];
            if (!preg_match('/[\r\n]|\[%/', $url)) return $url;
            $url = preg_replace('/[ \t]*[\r\n]+[ \t]*/', '', $url);
            $url = preg_replace('/\s*(\[%.*?%\])\s*/s', '$1', $url);
            return preg_replace('~[ \t]+(?=[.?&#]|$)|(?<=[/.?])[ \t]+~', '', $url);
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*settings_asset:(logo|favicon|header|light|dark)\s*%\]/', function ($m) {
            return '<?= mvc_e(mvc_settings_image_url((array)($getSettings ?? []), ' . var_export($m[1], true) . ')) ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*image_remove:([A-Za-z][A-Za-z0-9_.-]*)\s*%\]/', function ($m) {
            return '<?= \\Zonely\\MVC\\Admin\\Core\\ImageRemoval::attributes(' . var_export($m[1], true) . ', get_defined_vars()) ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*text:([A-Za-z][A-Za-z0-9_.-]*)\s*%\]/', function ($m) {
            return '<?= mvc_e(mvc_theme_text(' . var_export($m[1], true) . ')) ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*_\(\s*(["\'])(.*?)\1\s*\)\s*%\]/s', function ($m) {
            $text = $this->decodeQuoted($m[2], $m[1]);
            return '<?= mvc_e(function_exists("mvc_translate") ? mvc_translate(' . var_export($text, true) . ') : ' . var_export($text, true) . ') ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*t\s+(["\'])(.*?)\1\s*%\]/s', function ($m) {
            $text = $this->decodeQuoted($m[2], $m[1]);
            return '<?= mvc_e(function_exists("mvc_translate") ? mvc_translate(' . var_export($text, true) . ') : ' . var_export($text, true) . ') ?>';
        }, $compiled);
        $compiled = preg_replace_callback('/\[%\s*traw\s+(["\'])(.*?)\1\s*%\]/s', function ($m) {
            $text = $this->decodeQuoted($m[2], $m[1]);
            return '<?= function_exists("mvc_translate") ? mvc_translate(' . var_export($text, true) . ') : ' . var_export($text, true) . ' ?>';
        }, $compiled);
        $compiled = preg_replace_callback('/\[%\s*value\s+([A-Za-z0-9_.-]+)\s*%\]/', function ($m) {
            return '<?= mvc_e(mvc_tpl_value(' . var_export($m[1], true) . ', get_defined_vars())) ?>';
        }, $compiled);
        $compiled = preg_replace_callback('/\[%\s*raw\s+([A-Za-z0-9_.-]+)\s*%\]/', function ($m) {
            return '<?= mvc_tpl_value(' . var_export($m[1], true) . ', get_defined_vars(), "") ?>';
        }, $compiled);
        $compiled = preg_replace_callback('/\[%\s*admin_include\s+(["\'])(.*?)\1\s*%\]/s', function ($m) {
            $path = TemplateSourceGuard::assertDirectivePath($this->decodeQuoted($m[2], $m[1]), 'admin include');
            return '<?php $__adminInclude = mvc_admin_compiled_path(__ROOT__ . "/Files/Src/Admin/" . ' . var_export($path, true) . '); require $__adminInclude; ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*include\s+(["\'])(.*?)\1\s*%\]/s', function ($m) {
            $path = TemplateSourceGuard::assertDirectivePath($this->decodeQuoted($m[2], $m[1]), 'theme include');
            return '<?php $__themeInclude = mvc_theme_compiled_path(mvc_tpl_current_theme_root() . "/" . ' . var_export($path, true) . '); require $__themeInclude; ?>';
        }, $compiled);
        $compiled = preg_replace_callback('/\[%\s*if\s+([A-Za-z0-9_.-]+)\s*%\]/', function ($m) {
            return '<?php if (mvc_tpl_truthy(' . var_export($m[1], true) . ', get_defined_vars())): ?>';
        }, $compiled);
        $compiled = preg_replace_callback('/\[%\s*ifnot\s+([A-Za-z0-9_.-]+)\s*%\]/', function ($m) {
            return '<?php if (!mvc_tpl_truthy(' . var_export($m[1], true) . ', get_defined_vars())): ?>';
        }, $compiled);
        $compiled = str_replace('[% endif %]', '<?php endif; ?>', $compiled);
        $compiled = preg_replace_callback('/\[%\s*foreach\s+([A-Za-z0-9_.-]+)\s+as\s+([A-Za-z_][A-Za-z0-9_]*)\s*%\]/', function ($m) {
            return '<?php foreach ((array) mvc_tpl_value(' . var_export($m[1], true) . ', get_defined_vars(), array()) as $' . $m[2] . '): ?>';
        }, $compiled);
        $compiled = str_replace('[% endforeach %]', '<?php endforeach; ?>', $compiled);

        $compiled = preg_replace_callback('/\[%\s*endpoint:([A-Za-z][A-Za-z0-9_.-]*)\s*%\]/', function ($m) {
            return '<?= mvc_e(mvc_endpoint_url(' . var_export($m[1], true) . ')) ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*icon\s+(["\'])(.*?)\1\s*%\]/s', function ($m) {
            $path = TemplateSourceGuard::assertDirectivePath($this->decodeQuoted($m[2], $m[1]), 'icon');
            return '<?= mvc_theme_icon(' . var_export($path, true) . ') ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*style\s+(["\'])(.*?)\1(?:\s+attrs=(["\'])(.*?)\3)?\s*%\]/s', function ($m) {
            $path = TemplateSourceGuard::assertDirectivePath($this->decodeQuoted($m[2], $m[1]), 'style');
            $attrs = isset($m[4]) ? $this->decodeQuoted($m[4], $m[3]) : '';
            return '<?= mvc_theme_plain_style_tag(' . var_export($path, true) . ', get_defined_vars(), ' . var_export($attrs, true) . ') ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*script\s+(["\'])(.*?)\1(?:\s+bundle=(["\'])(.*?)\3)?(?:\s+config=(["\'])(.*?)\5)?(?:\s+attrs=(["\'])(.*?)\7)?\s*%\]/s', function ($m) {
            $path = TemplateSourceGuard::assertDirectivePath($this->decodeQuoted($m[2], $m[1]), 'script');
            $bundle = isset($m[4]) ? $this->decodeQuoted($m[4], $m[3]) : 'default';
            $config = isset($m[6]) ? $this->decodeQuoted($m[6], $m[5]) : '';
            $attrs = isset($m[8]) ? $this->decodeQuoted($m[8], $m[7]) : '';
            return '<?= mvc_theme_plain_script_tag(' . var_export($path, true) . ', ' . var_export($bundle, true) . ', ' . var_export($config, true) . ', get_defined_vars(), ' . var_export($attrs, true) . ') ?>';
        }, $compiled);

        $compiled = preg_replace_callback('/([="\'][^"\']*?)\s*\[%\s*server:([A-Za-z][A-Za-z0-9_.-]*)\s*%\]\s*(["\'])/s', function ($m) {
            return $m[1] . '[% server:' . $m[2] . ' %]' . $m[3];
        }, $compiled);

        $compiled = preg_replace_callback('/\[%\s*server:([A-Za-z][A-Za-z0-9_.-]*)\s*%\]/', function ($m) use ($blocks) {
            $id = $m[1];
            if (!isset($blocks[$id])) throw new \RuntimeException('Template server bloğu bulunamadı: ' . $id);
            $block = $blocks[$id];
            $code = isset($block['code']) ? (string) $block['code'] : '';
            return (isset($block['kind']) && $block['kind'] === 'echo')
                ? '<?=' . $code . '?>'
                : '<?php ' . $code . '?>';
        }, $compiled);

        if (preg_match('/\[%\s*[^%]+%\]/', $compiled, $unresolved)) {
            throw new \RuntimeException('Çözülemeyen template etiketi kaldı: ' . $unresolved[0]);
        }

        if (!$wrapContext) {
            return $compiled;
        }

        return '<?php \\Zonely\\MVC\\TemplateRuntime\\RuntimeContext::enterPending(); try { ?>'
            . $compiled
            . '<?php } finally { \\Zonely\\MVC\\TemplateRuntime\\RuntimeContext::leave(); } ?>';
    }

    public static function normalizeControlTemplateWhitespace(string $template): string
    {
        $token = '\\[%\\s*server:[A-Za-z][A-Za-z0-9_.-]*\\s*%\\]';
        $template = preg_replace_callback('~<input\\b[^>]*>~is', static function ($tag) use ($token) {
            return preg_replace('~(\\bvalue\\s*=\\s*)(["\\\'])\\s*(' . $token . ')\\s*\\2~is', '$1$2$3$2', $tag[0]);
        }, $template);
        $template = preg_replace('~(<textarea\\b[^>]*>)\\s*(' . $token . ')\\s*(</textarea\\s*>)~is', '$1$2$3', $template);
        return preg_replace_callback('~<textarea\\b[^>]*\\bname=["\\\']maintenance_message["\\\'][^>]*>~i', static function ($match) {
            if (preg_match('~\\b(?:data-toggle|data-froala|data-zonely-editor)=~i', $match[0])) return $match[0];
            return substr($match[0], 0, -1) . ' data-zonely-editor="plain">';
        }, $template);
    }

    private function decodeQuoted($text, $quote)
    {
        if ($quote === '"') return stripcslashes($text);
        return str_replace(array("\\'", "\\\\"), array("'", "\\"), $text);
    }
}
