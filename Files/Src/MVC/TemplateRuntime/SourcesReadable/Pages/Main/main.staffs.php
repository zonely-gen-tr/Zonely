<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.staffs/data/load_team_users\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_listteamusers_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($listTeamUsers !== []): ',
    ],
    'loop_listteamusers_as_u' => [
        'kind' => 'php',
        'code' => 'foreach ($listTeamUsers as $u): ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.staffs/data/load_user_id\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_avatardisplay_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarDisplay) ',
    ],
    'if_not_empty_avatarframeurl' => [
        'kind' => 'php',
        'code' => 'if (!empty($avatarFrameUrl)): ',
    ],
    'value_avatarframeurl_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarFrameUrl) ',
    ],
    'end_not_empty_avatarframeurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_user_id' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeThree($kullaniciID); ',
    ],
    'value_user_id_primary' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeTwo($kullaniciID); ',
    ],
    'value_supportmsgs' => [
        'kind' => 'php',
        'code' => 'echo $supportmsgs->rowCount(); ',
    ],
    'if_documentedonlineusers_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($documentedOnlineUsers->rowCount() > 0): ',
    ],
    'value_getdocumentedonlineusers_created_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getDocumentedOnlineUsers[\'created_at\']); ',
    ],
    'else_documentedonlineusers_rowcount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_documentedonlineusers_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION[\'login\'])): ',
    ],
    'if_getaccount_id_equal_user_id' => [
        'kind' => 'php',
        'code' => 'if ($getAccount[\'id\'] == $kullaniciID): ',
    ],
    'else_getaccount_id_equal_user_id' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_user_id_url' => [
        'kind' => 'php',
        'code' => 'echo $kullaniciID; ',
    ],
    'end_getaccount_id_equal_user_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_has_session_login' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_listteamusers_as_u' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
