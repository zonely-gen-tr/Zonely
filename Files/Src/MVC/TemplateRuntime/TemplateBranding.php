<?php
declare(strict_types=1);

namespace Zonely\MVC\TemplateRuntime;

final class TemplateBranding
{
    public static function storefront(string $html, string $view = ''): string
    {
        $footer = $view === 'Navigations/footer.php' || ($view === '' && stripos($html, '</footer>') !== false);
        $account = in_array($view, ['Pages/Entries/entries.login.php', 'Pages/Entries/entries.register.php', 'Pages/Entries/entries.recover.php'], true);
        if (!$footer && !$account) return $html;

        if ($view === 'Pages/Entries/entries.register.php' && str_contains($html, 'server:prepare_mvcfragmentvars_primary')) {
            $html = preg_replace('~<div class="fv-row form-check mb-0">\s*<input\b[^>]*\bname="acceptRules"[^>]*>\s*<label\b[^>]*for="zonely_login_toc_agree"[^>]*>[^<]*</label>\s*</div>~i', '', $html) ?? $html;
            if (!str_contains($html, 'server:privacy_open')) {
                $html = preg_replace('~(<form\b[^>]*\bid="registerForm"[^>]*>.*?</form>)~is', '[% server:privacy_open %]$1[% server:privacy_close %]', $html, 1) ?? $html;
            }
        }

        $link = '<a class="zn-site-credit" data-no-spa="true" href="https://zonely.gen.tr/" target="_blank" rel="noopener noreferrer" style="color:inherit;font-size:13px;font-weight:400;white-space:nowrap;text-decoration:none;margin-inline-start:auto;text-align:end">Powered by Zonely</a>';
        $html = preg_replace(
            '~<a\b[^>]*\bhref=["\x27]https?://(?:www\.)?zonely\.gen\.tr/?["\x27][^>]*>\s*'
            . '(?:<img\b[^>]*\b(?:src|data-src)=["\x27][^"\x27<>]*/(?:zonely-footer-wordmark(?:-[a-f0-9]+)?\.(?:png|webp)|footerLogo(?:-compact)?\.jpeg)(?:\?[^"\x27<>]*)?["\x27][^>]*>'
            . '(?:\s*<span\b[^>]*>\s*\[%\s*text:v_lowercase\s*%\]\s*\[%\s*server:result_htmlspecialchars\s*%\]\s*</span>)?'
            . '|\[%\s*text:powered_by_zonely\s*%\]|Powered\s+by\s+Zonely)\s*</a>~i',
            '', $html
        ) ?? $html;
        $position = $footer
            ? '~(\[%\s*server:end_getsettings_dmcastatus_equal\s*%\]\s*</div>\s*</div>)~i'
            : '~(<nav\b[^>]*>(?:(?!</nav>).)*?href="/terms/privacy"[^>]*>.*?</nav>)~is';
        if (preg_match($position, $html, $match, PREG_OFFSET_CAPTURE)) {
            [$part, $offset] = $match[1];
            $where = $offset + strlen($part);
            if (!$footer && !str_contains($html, 'developer-entry-footer')) $where -= strlen('</nav>');
            return substr_replace($html, "\n".$link."\n", $where, 0);
        }
        $where = strripos($html, $footer ? '</footer>' : '</main>');
        $credit = '<div style="padding:12px 16px;text-align:end;margin-inline-start:auto;align-self:flex-end">'.$link.'</div>';
        return $where === false ? $html.$credit : substr_replace($html, $credit, $where, 0);
    }

    public static function admin(string $html): string
    {
        $html = str_replace([
            '<meta name="author" content="Zonely">',
            '[% _("Zonely") %] [% text:admin_footer_message_secondary %]',
            '<small>[% text:admin_footer_message_alternate %]</small>',
            'Zonely CMS & eCommerce Software Developer and CEO',
            "'Zonely Support'",
        ], [
            '',
            '[% text:support %]',
            '',
            'CMS & eCommerce Software Developer and CEO',
            "'Support'",
        ], $html);
        return preg_replace([
            '~<ul class="[^"]*\bsq-footer-brand-list">\s*<li\b[^>]*>\s*<a [^>]*href="https://zonely\.gen\.tr/?"[^>]*>\s*<img [^>]*footerLogo\.jpeg[^>]*>\s*</a>\s*</li>\s*</ul>~i',
            '~<div class="sq-support-powered">\s*<a [^>]*href="https://zonely\.gen\.tr/?"[^>]*>\s*<i [^>]*></i>\s*<span>\s*\[% _\("Zonely"\) %\]\s*</span>\s*</a>\s*</div>~i',
            '~<div class="sq-support-agent-logo"><img [^>]*8914e8l\.png[^>]*></div>~i',
        ], '', $html) ?? $html;
    }
}
