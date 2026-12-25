<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.creatorcenter/prepare/creator_is_logged_in_csrf_creator_controller_url\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_creatoruiuid_element_id' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'value_creatorisloggedin_data_logged_in' => [
        'kind' => 'echo',
        'code' => ' $creatorIsLoggedIn ? \'1\' : \'0\'; ',
    ],
    'value_creatoruiuid_target' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'value_creatoruiuid' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'value_creatoruiuid_primary' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'value_creatoruiuid_tertiary' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'value_creatoruiuid_alternate' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'if_creatorisloggedin' => [
        'kind' => 'php',
        'code' => 'if ($creatorIsLoggedIn): ',
    ],
    'value_creatoruiuid_detail' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'else_creatorisloggedin' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_creatorisloggedin' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_creatoruiuid_item' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'value_creatoruiuid_state' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'if_creatorisloggedin_primary' => [
        'kind' => 'php',
        'code' => 'if ($creatorIsLoggedIn): ',
    ],
    'else_creatorisloggedin_primary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_creatorisloggedin_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_creatoruiuid_content' => [
        'kind' => 'echo',
        'code' => ' $creatorUiUid; ',
    ],
    'value_csrf' => [
        'kind' => 'echo',
        'code' => ' $csrf->input(\'creatorCenterAction\'); ',
    ],
];
