<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/titles/helpers/define_zseo_get\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_sitetitle' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($siteTitle, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_seotitle' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoTitle, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_sepayscription' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoDescription, ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_seoauthor_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($seoAuthor !== \'\'): ',
    ],
    'value_seoauthor' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoAuthor, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_seoauthor_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_keywords_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($keywords !== \'\'): ',
    ],
    'value_keywords' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($keywords, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_keywords_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_robots' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($robots, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_themecolor' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($themeColor, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_canonicalabs_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($canonicalAbs, ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_rssenabled' => [
        'kind' => 'php',
        'code' => 'if ($rssEnabled): ',
    ],
    'value_sitetitle_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($siteTitle, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_rssurl_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($rssUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_rssenabled' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_faviconabs_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($faviconAbs !== \'\'): ',
    ],
    'value_faviconmime' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($faviconMime, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_faviconabs_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($faviconAbs, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_faviconmime_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($faviconMime, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_faviconabs' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($faviconAbs, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_faviconabs_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_seolocale' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoLocale, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_sitetitle_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($siteTitle, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_canonicalabs' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($canonicalAbs, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_seotitle_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoTitle, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_sepayscription_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoDescription, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_seoimageabs' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoImageAbs, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_seoimageabs_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoImageAbs, ENT_QUOTES, \'UTF-8\') ',
    ],
    'prepare_seoimagepath_seoimageext_seoimagemime' => [
        'kind' => 'php',
        'code' => '$seoImagePath = (string)(parse_url($seoImageAbs, PHP_URL_PATH) ?: \'\');
$seoImageExt = strtolower(pathinfo($seoImagePath, PATHINFO_EXTENSION));
$seoImageMime = [
    \'png\' => \'image/png\',
    \'jpg\' => \'image/jpeg\',
    \'jpeg\' => \'image/jpeg\',
    \'webp\' => \'image/webp\',
    \'gif\' => \'image/gif\',
    \'svg\' => \'image/svg+xml\',
][$seoImageExt] ?? \'\';
',
    ],
    'if_seoimagemime_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($seoImageMime !== \'\'): ',
    ],
    'value_seoimagemime' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoImageMime, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_seoimagemime_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_strpos_seoimagepath_files_assets_img_seo_og' => [
        'kind' => 'php',
        'code' => 'if (strpos($seoImagePath, \'/Files/Assets/img/seo/og-\') !== false): ',
    ],
    'end_strpos_seoimagepath_files_assets_img_seo_og' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_embedlogoabs_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($embedLogoAbs !== \'\'): ',
    ],
    'value_embedlogoabs' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($embedLogoAbs, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_embedlogoabs_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_seotitle_tertiary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoTitle, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_seocardtype' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoCardType, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_sepayscription_tertiary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoDescription, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_seoimageabs_tertiary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($seoImageAbs, ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_notificationenabled_marqueeenabled' => [
        'kind' => 'php',
        'code' => 'if ($notificationEnabled || $marqueeEnabled): ',
    ],
    'end_notificationenabled_marqueeenabled' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
