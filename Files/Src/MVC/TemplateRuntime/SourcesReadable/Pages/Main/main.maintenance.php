<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.maintenance/headers/send_retry_after\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_logofile_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($logoFile !== \'\'): ',
    ],
    'value_logofile_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($logoFile, ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'end_logofile_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_maintenancemessage' => [
        'kind' => 'php',
        'code' => 'echo $maintenanceMessage; ',
    ],
    'value_loginurl_url' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($loginUrl, ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'value_spaallowed' => [
        'kind' => 'php',
        'code' => 'echo $spaAllowed ? \'\' : \'data-no-spa="1"\'; ',
    ],
];
