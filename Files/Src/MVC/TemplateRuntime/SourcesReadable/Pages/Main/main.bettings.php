<?php

return [
    'prepare_bettingslisturl_bettingsplaceurl_bettingsloggedin' => [
        'kind' => 'php',
        'code' => '$bettingsListUrl = getControllers("Bettings", "BettingsPublicListController");
$bettingsPlaceUrl = getControllers("Bettings", "BettingsPlaceController");
$bettingsLoggedIn = isset($getAccount[\'id\']) && (int)$getAccount[\'id\'] > 0;
',
    ],
    'value_bettingslisturl_data_list_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($bettingsListUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_bettingsplaceurl_data_place_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($bettingsPlaceUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_bettingsloggedin_data_logged_in' => [
        'kind' => 'echo',
        'code' => ' $bettingsLoggedIn ? \'1\' : \'0\'; ',
    ],
    'if_not_bettingsloggedin' => [
        'kind' => 'php',
        'code' => 'if (!$bettingsLoggedIn): ',
    ],
    'end_not_bettingsloggedin' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
