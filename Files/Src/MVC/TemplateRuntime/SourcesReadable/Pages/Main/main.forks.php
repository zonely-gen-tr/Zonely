<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.forks/data/load_listener_forks_foreached\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_listenerforksforeached_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($listenerForksForeached->rowCount() > 0) : ',
    ],
    'loop_listenerforksforeached_as_getlistenerforksforeached' => [
        'kind' => 'php',
        'code' => 'foreach ($listenerForksForeached as $getListenerForksForeached) : ',
    ],
    'value_getlistenerforksforeached_forkname' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($getListenerForksForeached["forkName"] ?? \'\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getlistenerforksforeached_forkimage_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($getListenerForksForeached["forkImage"] ?? \'\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getlistenerforksforeached_forkname_alt_text' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($getListenerForksForeached["forkName"] ?? \'\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getlistenerforksforeached_forkdescription' => [
        'kind' => 'php',
        'code' => 'echo $getListenerForksForeached["forkDescription"]; ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.forks/requests/handle_update_downloads_issue\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_getlistenerforksforeached_forkid_field_name' => [
        'kind' => 'php',
        'code' => 'echo $getListenerForksForeached["forkID"]; ',
    ],
    'value_getlistenerforksforeached_downloadlist' => [
        'kind' => 'php',
        'code' => 'echo (int)$getListenerForksForeached["downloadList"]; ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_listenerforksforeached_as_getlistenerforksforeached' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_listenerforksforeached_as_getlistenerforksforeached' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
