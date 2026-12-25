<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_commentlist_round' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$commentlistRound = $db->prepare("SELECT * FROM commentlist WHERE id = ?");
    $commentlistRound->execute(array(get("id")));
    $getcommentlistRound = $commentlistRound->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'if_isset_getcommentlist_round_server_logo_logo_display_files_assets' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($getcommentlistRound["serverLogo"])) {
                                                                                                                    $logoDisplay = ('/Files/Assets/img/comments/' . $getcommentlistRound["serverLogo"] . '.' . $getcommentlistRound["serverLogoType"]);
                                                                                                                }
                                                                                                                echo $logoDisplay;
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateReferences');
ZONELY_MVC_CODE,
    ],
    'end_if_references_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
