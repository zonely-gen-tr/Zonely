<?php

return [
    'prepare_mysteryboxeslisturl_mysteryboxesstarturl_mysteryboxespickurl_mysteryboxescontinueurl_mysteryboxesclaimurl_mysteryboxesloggedin' => [
        'kind' => 'php',
        'code' => '$mysteryBoxesListUrl = getControllers("MysteryBoxes", "MysteryBoxesPublicListController");
$mysteryBoxesStartUrl = getControllers("MysteryBoxes", "MysteryBoxesStartController");
$mysteryBoxesPickUrl = getControllers("MysteryBoxes", "MysteryBoxesPickController");
$mysteryBoxesContinueUrl = getControllers("MysteryBoxes", "MysteryBoxesContinueController");
$mysteryBoxesClaimUrl = getControllers("MysteryBoxes", "MysteryBoxesClaimController");
$mysteryBoxesLoggedIn = isset($getAccount[\'id\']) && (int)$getAccount[\'id\'] > 0;
',
    ],
    'value_mysteryboxeslisturl_data_list_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($mysteryBoxesListUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_mysteryboxesstarturl_data_start_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($mysteryBoxesStartUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_mysteryboxespickurl_data_pick_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($mysteryBoxesPickUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_mysteryboxescontinueurl_data_continue_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($mysteryBoxesContinueUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_mysteryboxesclaimurl_data_claim_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($mysteryBoxesClaimUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_mysteryboxesloggedin_data_logged_in' => [
        'kind' => 'echo',
        'code' => ' $mysteryBoxesLoggedIn ? \'1\' : \'0\' ',
    ],
    'if_not_mysteryboxesloggedin' => [
        'kind' => 'php',
        'code' => 'if (!$mysteryBoxesLoggedIn): ',
    ],
    'end_not_mysteryboxesloggedin' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
