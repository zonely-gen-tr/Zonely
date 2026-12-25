<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.page.error/http/send_not_found_headers\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_getsettings_logo_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($getSettings["logo"] ?? \'\', ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'value_getsettings_logotype_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($getSettings["logoType"] ?? \'\', ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'result_content' => [
        'kind' => 'php',
        'code' => 'echo _(\'Sorgu sonucu böyle bir sayfaya ulaşılamadı. Ulaşılma durumu söz konusu olduğunda, rastgele bir hatayla karşılaşıldı. Lütfen ana sayfaya dönmek için aşağıda ki butonu kullanın.\'); ',
    ],
];
