<?php

return [
    'prepare_takvime_eklenenler' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "roadmaps");

if (!isset($takvimeEklenenler) || !is_array($takvimeEklenenler)) {
  $takvimeEklenenler = [];
}
ZONELY_MVC_CODE,
    ],
    'prepare_roadmapssections' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$roadmapssections = $db->query("SELECT * FROM roadmapssections ORDER BY id DESC");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_roadmapssections_as_section' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($roadmapssections as $bolum):
ZONELY_MVC_CODE,
    ],
    'if_in_array_section_id_takvime_eklenenler' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!in_array($bolum['id'], $takvimeEklenenler)) :
ZONELY_MVC_CODE,
    ],
    'value_section' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($bolum['id'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_section_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($bolum['title'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_section_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($bolum['title'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_roadmaps' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_roadmaps' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        echo $csrf->input('insertRoadMaps');
ZONELY_MVC_CODE,
    ],
];
