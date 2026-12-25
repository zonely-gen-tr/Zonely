<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.esports/helpers/define_ze_get\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_zetarget_equal_esports' => [
        'kind' => 'php',
        'code' => 'if ($zeTarget === \'esports\') : ',
    ],
    'if_zeaction_equal_getall_zeaction_equal_zeaction_equal' => [
        'kind' => 'php',
        'code' => 'if ($zeAction === \'getAll\' || $zeAction === \'\' || $zeAction === null) : ',
    ],
    'if_not_zeisdetailpage' => [
        'kind' => 'php',
        'code' => 'if (!$zeIsDetailPage) : ',
    ],
    'else_not_zeisdetailpage' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_not_zeisdetailpage' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_zeaction_equal_getall_zeaction_equal_zeaction_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_zetarget_equal_esports' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load(\'/404\'); ',
    ],
    'end_zetarget_equal_esports' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
