<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "routefilters");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "routefilters");

$defaultDifficulties = [
  'easy' => ['label' => 'Kolay', 'multiplier' => '2', 'chance' => '45', 'enabled' => 1],
  'medium' => ['label' => 'Orta', 'multiplier' => '4', 'chance' => '30', 'enabled' => 1],
  'hard' => ['label' => 'Zor', 'multiplier' => '8', 'chance' => '20', 'enabled' => 1],
];
ZONELY_MVC_CODE,
    ],
    'loop_foreach_default_difficulties_as_key_difficulty' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($defaultDifficulties as $key => $difficulty):
ZONELY_MVC_CODE,
    ],
    'value_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_key_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_difficulty' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($difficulty['label'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_key_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_difficulty_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($difficulty['label'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_key_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_difficulty_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($difficulty['multiplier'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_key_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_difficulty_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($difficulty['chance'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_mysteryboxes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertMysteryBoxes');
ZONELY_MVC_CODE,
    ],
];
