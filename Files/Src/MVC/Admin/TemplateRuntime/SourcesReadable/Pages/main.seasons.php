<?php

return [
    'run_admin_main_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "seasons");
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        echo $csrf->input('insertSeasons');
ZONELY_MVC_CODE,
    ],
    'community_season_editor' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require __ROOT__.'/Files/Src/MVC/Views/Community/season-editor.php';
ZONELY_COMMUNITY_CODE
    ],
];
