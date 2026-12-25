<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.livesupports/prepare/csrf_next\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_get_target_equal_support' => [
        'kind' => 'php',
        'code' => 'if (get("target") == \'support\') : ',
    ],
    'if_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'if (get("action") == \'getAll\') : ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.livesupports/data/load_support_categories\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_supportcategories' => [
        'kind' => 'php',
        'code' => 'echo ($supportCategories->rowCount() == 0) ? "disabled" : null; ',
    ],
    'if_supportcategories_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($supportCategories->rowCount() > 0) : ',
    ],
    'loop_supportcategories_as_getsupportcategories' => [
        'kind' => 'php',
        'code' => 'foreach ($supportCategories as $getSupportCategories) : ',
    ],
    'value_getsupportcategories_id_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getSupportCategories["id"]; ',
    ],
    'value_getsupportcategories_name' => [
        'kind' => 'php',
        'code' => 'echo $getSupportCategories["name"]; ',
    ],
    'end_supportcategories_as_getsupportcategories' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_supportcategories_rowcount' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_supportcategories_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'insertSupports\'); ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load(\'/404\'); ',
    ],
    'end_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
