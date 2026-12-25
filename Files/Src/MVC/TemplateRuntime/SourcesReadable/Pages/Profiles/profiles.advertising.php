<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.advertising/prepare/csrf_advertising_list_url_advertising_purchase_url\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Profiles/profiles.advertising.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'value_advertisinglisturl_data_list_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($advertisingListUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_advertisingpurchaseurl_data_purchase_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($advertisingPurchaseUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_advertisingupdateurl_data_update_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($advertisingUpdateUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_advertisingloggedin_data_logged_in' => [
        'kind' => 'echo',
        'code' => ' $advertisingLoggedIn ? \'1\' : \'0\'; ',
    ],
    'if_not_advertisingloggedin' => [
        'kind' => 'php',
        'code' => 'if (!$advertisingLoggedIn): ',
    ],
    'end_not_advertisingloggedin' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'echo',
        'code' => ' $csrf->input(\'purchaseAdvertising\'); ',
    ],
    'value_csrf_primary' => [
        'kind' => 'echo',
        'code' => ' $csrf->input(\'updateUserAdvertising\'); ',
    ],
];
