<?php

return [
    'prepare_scratchcardslisturl_scratchcardsplayurl_scratchcardsloggedin' => [
        'kind' => 'php',
        'code' => '$scratchcardsListUrl = getControllers("Scratchcards", "ScratchcardsPublicListController");
$scratchcardsPlayUrl = getControllers("Scratchcards", "ScratchcardsPlayController");
$scratchcardsLoggedIn = isset($getAccount[\'id\']) && (int)$getAccount[\'id\'] > 0;
',
    ],
    'value_scratchcardslisturl_data_list_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($scratchcardsListUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_scratchcardsplayurl_data_play_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($scratchcardsPlayUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_scratchcardsloggedin_data_logged_in' => [
        'kind' => 'echo',
        'code' => ' $scratchcardsLoggedIn ? \'1\' : \'0\'; ',
    ],
    'if_not_scratchcardsloggedin' => [
        'kind' => 'php',
        'code' => 'if (!$scratchcardsLoggedIn): ',
    ],
    'end_not_scratchcardsloggedin' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
