<?php

return [
    'prepare_voteslisturl_votesbeginurl_votesverifyurl_votesloggedin' => [
        'kind' => 'php',
        'code' => '$votesListUrl = getControllers("Votes", "VotesPublicListController");
$votesBeginUrl = getControllers("Votes", "VotesBeginController");
$votesVerifyUrl = getControllers("Votes", "VotesVerifyController");
$votesLoggedIn = isset($getAccount[\'id\']) && (int)$getAccount[\'id\'] > 0;
',
    ],
    'value_voteslisturl_data_list_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($votesListUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_votesbeginurl_data_begin_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($votesBeginUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_votesverifyurl_data_verify_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($votesVerifyUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_votesloggedin_data_logged_in' => [
        'kind' => 'echo',
        'code' => ' $votesLoggedIn ? \'1\' : \'0\'; ',
    ],
    'if_not_votesloggedin' => [
        'kind' => 'php',
        'code' => 'if (!$votesLoggedIn): ',
    ],
    'end_not_votesloggedin' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
