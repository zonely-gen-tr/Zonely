<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.special.pages/data/load_page\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_readpage_name' => [
        'kind' => 'php',
        'code' => 'echo $readPage["name"]; ',
    ],
    'value_readpage_content' => [
        'kind' => 'php',
        'code' => 'echo $readPage["content"]; ',
    ],
];
