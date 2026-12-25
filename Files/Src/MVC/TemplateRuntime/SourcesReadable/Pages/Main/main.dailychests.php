<?php

return [
    'prepare_dailychestslisturl_dailychestsopenurl_dailychestsloggedin' => [
        'kind' => 'php',
        'code' => '$dailyChestsListUrl = getControllers("DailyChests", "DailyChestsPublicListController");
$dailyChestsOpenUrl = getControllers("DailyChests", "DailyChestsOpenController");
$dailyChestsLoggedIn = isset($getAccount[\'id\']) && (int)$getAccount[\'id\'] > 0;
',
    ],
    'value_dailychestslisturl_data_list_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($dailyChestsListUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_dailychestsopenurl_data_open_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($dailyChestsOpenUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_dailychestsloggedin_data_logged_in' => [
        'kind' => 'echo',
        'code' => ' $dailyChestsLoggedIn ? \'1\' : \'0\'; ',
    ],
    'if_not_dailychestsloggedin' => [
        'kind' => 'php',
        'code' => 'if (!$dailyChestsLoggedIn): ',
    ],
    'end_not_dailychestsloggedin' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
