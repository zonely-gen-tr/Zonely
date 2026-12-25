<?php
namespace Zonely\MVC\TemplateRuntime;
require_once __DIR__.'/../I18n/Runtime.php';


final class Renderer
{
    private $mvcRoot;
    private $map;
    private $compiler;

    public function __construct($mvcRoot)
    {
        $this->mvcRoot = rtrim((string) $mvcRoot, '/\\');
        $mapFile = $this->mvcRoot . '/Config/templates.php';
        $this->map = is_file($mapFile) ? (array) require $mapFile : array();
        $this->compiler = new Compiler();
    }

    public function prepareLegacyPath($legacyPath, $once = false)
    {
$zonelyTiming_template_prepare = class_exists('ZonelyRequestTiming', false) ? \ZonelyRequestTiming::begin('template_prepare') : 0;
try {
        list($themeRoot, $relativeLegacy) = $this->resolveThemePath($legacyPath);
        if ($once && !RuntimeContext::claimOnce($legacyPath)) return null;
        $compiled = $this->compiledPath($themeRoot, $relativeLegacy);
        RuntimeContext::queue($legacyPath, $themeRoot);
        return $compiled;
} finally {
    if ($zonelyTiming_template_prepare) \ZonelyRequestTiming::end('template_prepare', $zonelyTiming_template_prepare);
}
    }

    public function validateLegacyPath($legacyPath)
    {
        list($themeRoot, $relativeLegacy) = $this->resolveThemePath($legacyPath);
        return $this->validateActiveTemplate($themeRoot, $relativeLegacy);
    }

    public function validateActiveTemplate($themeRoot, $relativeLegacy)
    {
        $themeRoot = rtrim(str_replace('\\', '/', (string) $themeRoot), '/');
        $relativeLegacy = ltrim(str_replace('\\', '/', (string) $relativeLegacy), '/');
        if (strpos($relativeLegacy, '..') !== false) throw new \RuntimeException(\mvc_i18n_label('ui_ae6d61a69c081b2e'));

        $entry = isset($this->map[$relativeLegacy]) ? $this->map[$relativeLegacy] : null;
        $templateRelative = $entry && !empty($entry['template']) ? $entry['template'] : $relativeLegacy;
        $blocks = array();
        if ($entry && !empty($entry['source'])) {
            $sourceFile = $this->mvcRoot . '/' . ltrim($entry['source'], '/');
            if (!is_file($sourceFile)) throw new \RuntimeException(\mvc_i18n_label('ui_42d8620797f72c6f') . $sourceFile);
            $blocks = (array) require $sourceFile;
        }

        $sourceTemplatePath = $themeRoot . '/' . $templateRelative;
        $activeTemplatePath = function_exists('mvc_domain_template_override_path')
            ? \mvc_domain_template_override_path($sourceTemplatePath)
            : $sourceTemplatePath;
        if (!is_file($activeTemplatePath)) throw new \RuntimeException(\mvc_i18n_label('ui_246a5f3acda0a80f') . $activeTemplatePath);
        $template = @file_get_contents($activeTemplatePath);
        if ($template === false) throw new \RuntimeException(\mvc_i18n_label('ui_27f796da766b0cff') . $activeTemplatePath);

        $this->compiler->compile((string) $template, $blocks);
        return true;
    }

    public function compiledPath($themeRoot, $relativeLegacy)
    {
        $themeRoot = rtrim(str_replace('\\', '/', (string) $themeRoot), '/');
        $relativeLegacy = ltrim(str_replace('\\', '/', (string) $relativeLegacy), '/');
        if (strpos($relativeLegacy, '..') !== false) throw new \RuntimeException(\mvc_i18n_label('ui_ae6d61a69c081b2e'));

        $entry = isset($this->map[$relativeLegacy]) ? $this->map[$relativeLegacy] : null;
        $templateRelative = $entry && !empty($entry['template']) ? $entry['template'] : $relativeLegacy;
        $sourceHash = 'none';
        $blocks = array();
        if ($entry && !empty($entry['source'])) {
            $sourceFile = $this->mvcRoot . '/' . ltrim($entry['source'], '/');
            if (!is_file($sourceFile)) throw new \RuntimeException(\mvc_i18n_label('ui_42d8620797f72c6f') . $sourceFile);
            $sourceHash = hash_file('sha256', $sourceFile);
        }

        $sourceTemplatePath = $themeRoot . '/' . $templateRelative;
        $candidates = array();
        $themeName = '';
        if (function_exists('mvc_theme_locator')) {
            $themeName = \mvc_theme_locator()->themeNameFromRoot($themeRoot);
        }
        if ($themeName !== '' && function_exists('mvc_theme_read_roots')) {
            foreach (array_reverse(\mvc_theme_read_roots($themeName)) as $candidateRoot) {
                $candidate = rtrim((string)$candidateRoot, '/\\') . '/' . $templateRelative;
                if (is_file($candidate)) $candidates[] = $candidate;
            }
        } else {
            $activeTemplatePath = function_exists('mvc_domain_template_override_path')
                ? \mvc_domain_template_override_path($sourceTemplatePath)
                : $sourceTemplatePath;
            if (is_file($activeTemplatePath)) $candidates[] = $activeTemplatePath;
            if ($activeTemplatePath !== $sourceTemplatePath && is_file($sourceTemplatePath)) $candidates[] = $sourceTemplatePath;
        }

        $candidates = array_values(array_unique($candidates));
        if (empty($candidates)) throw new \RuntimeException(\mvc_i18n_label('ui_246a5f3acda0a80f') . $activeTemplatePath);

        $firstError = null;
        foreach ($candidates as $index => $templatePath) {
            try {
                $template = file_get_contents($templatePath);
                if ($template === false) throw new \RuntimeException(\mvc_i18n_label('ui_27f796da766b0cff') . $templatePath);
                if ($relativeLegacy === 'Navigations/footer.php' || strpos($relativeLegacy, 'Pages/Entries/entries.') === 0) {
                    require_once __DIR__ . '/TemplateBranding.php';
                    $template = TemplateBranding::storefront($template, $relativeLegacy);
                } elseif ($relativeLegacy === 'Pages/Profiles/profiles.mycosmetics.php') {
                    $template = str_replace('class="card h-100"', 'class="card zn-cosmetic-tile"', $template);
                    $template = <<<'CSS'
<style data-zn-cosmetic-layout>
.zn-cosmetics-page, .zn-cosmetics-page .row { align-content: start !important; align-items: flex-start !important; grid-auto-rows: max-content }
.zn-cosmetics-page .skin-card { align-self: start; min-width: 0; height: auto !important; min-height: 0 !important }
.zn-cosmetics-page .skin-card > *, .zn-cosmetics-page .skin-card .card-body { height: auto !important; min-height: 0 !important; flex: 0 0 auto !important }
.zn-cosmetics-page .skin-card .card-body { padding: clamp(10px, 1.2vw, 18px) !important }
.zn-cosmetics-page .developer-skin-stage { display: grid !important; place-items: center; position: relative; overflow: hidden; isolation: isolate }
.zn-cosmetics-page .developer-skin-stage:has(.skin-container) { min-height: 0 !important; padding: 0 !important; height: auto !important }
.zn-cosmetics-page .developer-skin-stage .skin-container { width: 100%; min-width: 0; height: clamp(228px, 31vh, 284px) !important; align-items: center; position: relative; cursor: grab }
.zn-cosmetics-page .developer-skin-stage .skin-container:active { cursor: grabbing }
.zn-cosmetics-page .developer-skin-stage .skin-container::before { content: ""; position: absolute; width: 44%; max-width: 134px; height: 9%; bottom: 11%; border-radius: 50%; background: radial-gradient(ellipse, rgba(15,23,42,.27), transparent 72%); pointer-events: none; z-index: -1 }
.zn-cosmetics-page .developer-skin-stage .skin-container canvas { height: 100% !important; width: auto !important; max-width: 100%; object-fit: contain }
.zn-cosmetics-page .developer-skin-stage .badge-text { inset: 12px 12px auto auto; position: absolute; pointer-events: none; z-index: 1 }
.zn-cosmetics-page .skin-card .card-footer { margin-top: 0; padding: 12px 16px !important; min-height: 0; gap: .625rem }
@media(max-width:575px) { .zn-cosmetics-page .skin-card .card-footer button { flex: 1 0 auto } }
</style>
CSS
                    . $template;
                } elseif ($relativeLegacy === 'Pages/Main/main.page.terms.php') {
                    $template = preg_replace('~<p\b[^>]*>\s*<button\b[^>]*\bdata-zonely-privacy-preferences\b[^>]*>[^<]*</button>\s*</p>~iu', '', $template);
                    $template = preg_replace('~<(button|a)\b[^>]*\bdata-zonely-privacy-preferences\b[^>]*>.*?</\1>~isu', '', $template);
                    $template = str_replace(
                        '<a data-no-spa href="/kvkk">Üyelik aydınlatma metni</a> · ',
                        '',
                        $template
                    );
                }
                $key = hash('sha256', Compiler::VERSION . "\0" . $relativeLegacy . "\0" . hash('sha256', $template) . "\0" . $sourceHash);
                $precompiled = $this->mvcRoot . '/TemplateRuntime/Compiled/' . $key . '.php';
                if (is_file($precompiled)) return $precompiled;

                $cacheDir = $this->mvcRoot . '/TemplateRuntime/Cache';
                $target = $cacheDir . '/' . $key . '.php';
                if (is_file($target)) return $target;
                $fallback = rtrim(sys_get_temp_dir(), '/\\') . '/zonely-template-' . $key . '.php';
                if (is_file($fallback)) return $fallback;
                if ($sourceHash !== 'none') $blocks = (array) require $sourceFile;
                $compiled = $this->compiler->compile($template, $blocks);
                if (!is_dir($cacheDir)) @mkdir($cacheDir, 0775, true);
                $temporary = $target . '.tmp-' . getmypid() . '-' . bin2hex(random_bytes(4));
                $written = @file_put_contents($temporary, $compiled, LOCK_EX) !== false;
                if ($written && (@rename($temporary, $target) || is_file($target))) {
                    @unlink($temporary);
                    if ($index > 0) @error_log('[Zonely Template Fallback] ' . $relativeLegacy . ' -> ' . $templatePath);
                    return $target;
                }
                @unlink($temporary);

                if (@file_put_contents($fallback, $compiled, LOCK_EX) === false) {
                    throw new \RuntimeException(\mvc_i18n_label('ui_0c2cee8103b8f03c'));
                }
                if ($index > 0) @error_log('[Zonely Template Fallback] ' . $relativeLegacy . ' -> ' . $templatePath);
                return $fallback;
            } catch (\Throwable $e) {
                if ($firstError === null) $firstError = $e;
                @error_log('[Zonely Template Compile Error] ' . $templatePath . ' :: ' . $e->getMessage());
            }
        }

        if ($firstError instanceof \Throwable) throw $firstError;
        throw new \RuntimeException('Template could not be compiled.');
    }

    private function resolveThemePath($legacyPath)
    {
        $path = str_replace('\\', '/', (string) $legacyPath);
        if (!preg_match('~^(.*?/Views/Themes/[^/]+)/(.*)$~', $path, $m)) {
            throw new \RuntimeException(\mvc_i18n_label('ui_74181801a7c7508e') . $legacyPath);
        }
        return array(rtrim($m[1], '/'), ltrim($m[2], '/'));
    }
}
