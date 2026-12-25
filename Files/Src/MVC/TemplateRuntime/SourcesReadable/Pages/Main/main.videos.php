<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.videos/data/load_pages\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_not_empty_videourls' => [
        'kind' => 'php',
        'code' => 'if (!empty($videoUrls)): ',
    ],
    'prepare_i_videolink_thumb' => [
        'kind' => 'php',
        'code' => '                function convertEmbedToWatch($url) {
                    if (strpos($url, \'youtube.com/embed/\') !== false) {
                        return str_replace(\'/embed/\', \'/watch?v=\', $url);
                    }

                    return $url;
                }

                for ($i = 0; $i < count($videoUrls); $i++):
                    $videoLink = convertEmbedToWatch($videoUrls[$i]);
                    $thumb = htmlspecialchars($videoImageUrls[$i] ?? \'\', ENT_QUOTES, \'UTF-8\');
                ',
    ],
    'value_videolink_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($videoLink, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_thumb' => [
        'kind' => 'echo',
        'code' => ' $thumb; ',
    ],
    'value_i' => [
        'kind' => 'echo',
        'code' => ' str_pad((string)($i + 1), 2, \'0\', STR_PAD_LEFT); ',
    ],
    'end_not_empty_videourls' => [
        'kind' => 'php',
        'code' => 'endfor; ',
    ],
    'else_prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'text_video_not_found' => [
        'kind' => 'php',
        'code' => 'echo noDataAlert(
                            _("Video bulunamadı!"),
                            _("Tanıttığımız videolar sitemiz eklenmemiş."),
                            "bg-light-info"
                        ); ',
    ],
    'end_prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
