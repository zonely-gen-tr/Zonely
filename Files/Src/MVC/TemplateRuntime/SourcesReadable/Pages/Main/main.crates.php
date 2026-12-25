<?php

return [
    'prepare_crateslisturl_cratesopenurl_cratesloggedin' => [
        'kind' => 'php',
        'code' => '$cratesListUrl = getControllers("Crates", "CratesPublicListController");
$cratesOpenUrl = getControllers("Crates", "CratesOpenController");
$cratesLoggedIn = isset($getAccount[\'id\']) && (int)$getAccount[\'id\'] > 0;
',
    ],
    'value_crateslisturl_data_list_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cratesListUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_cratesopenurl_data_open_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cratesOpenUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_cratesloggedin_data_logged_in' => [
        'kind' => 'echo',
        'code' => ' $cratesLoggedIn ? \'1\' : \'0\'; ',
    ],
    'if_not_cratesloggedin' => [
        'kind' => 'php',
        'code' => 'if (!$cratesLoggedIn): ',
    ],
    'end_not_cratesloggedin' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
