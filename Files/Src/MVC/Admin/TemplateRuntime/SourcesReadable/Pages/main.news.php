<?php

return [
    'if_broadcast_panel' => ['kind' => 'php', 'code' => 'if (!isset($zonelyBroadcastEditor)):'],
    'if_broadcast_create' => ['kind' => 'php', 'code' => 'if (($zonelyBroadcastEditor ?? null) === "create"):'],
    'if_broadcast_edit' => ['kind' => 'php', 'code' => 'if (($zonelyBroadcastEditor ?? null) === "edit"):'],
    'if_broadcast_copy' => ['kind' => 'php', 'code' => 'if (($zonelyBroadcastEditor ?? null) === "copy"):'],
    'end_broadcast_panel' => ['kind' => 'php', 'code' => 'endif;'],
    'value_group_reorder_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(getControllers('Broadcasts', 'CategoriesReorderController'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_group_catalog' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(json_encode($db->query('SELECT id, name FROM broadcastscategories ORDER BY CAST(row_order AS SIGNED), id')->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'run_admin_main_news' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "broadcasts");
ZONELY_MVC_CODE,
    ],
    'if_get_target_broadcasts_get_route_home' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'broadcasts' || get("route") == 'home') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all_get_route_home' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll' || get("route") == 'home') :
ZONELY_MVC_CODE,
    ],
    'prepare_broadcasts_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$broadcastsCategories = $db->query("SELECT * FROM broadcastscategories");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_broadcasts_categories_as_cat' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (($broadcastsCategories ?? []) as $cat):
ZONELY_MVC_CODE,
    ],
    'value_cat' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$cat['id'];
ZONELY_MVC_CODE,
    ],
    'value_cat_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ((int)$cat['id'] === $currentCategoryId) ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_cat_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cat['name']);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_news' => [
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
            echo $csrf->input('insertbroadcasts');
ZONELY_MVC_CODE,
    ],
    'prepare_broadcasts_categories_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$broadcastsCategories = $db->query("SELECT * FROM broadcastscategories");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_broadcasts_categories_as_cat_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (($broadcastsCategories ?? []) as $cat):
ZONELY_MVC_CODE,
    ],
    'value_cat_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$cat['id'];
ZONELY_MVC_CODE,
    ],
    'value_cat_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ((int)$cat['id'] === $currentCategoryId) ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_cat_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cat['name']);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_news_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
            $csrf = new CSRF('csrf-sessions', 'csrf-token');
            echo $csrf->input('updatebroadcasts');
ZONELY_MVC_CODE,
    ],
    'prepare_broadcasts_categories_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$broadcastsCategories = $db->query("SELECT * FROM broadcastscategories");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_broadcasts_categories_as_cat_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (($broadcastsCategories ?? []) as $cat):
ZONELY_MVC_CODE,
    ],
    'value_cat_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$cat['id'];
ZONELY_MVC_CODE,
    ],
    'value_cat_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ((int)$cat['id'] === $currentCategoryId) ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_cat_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cat['name']);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_news_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
            $csrf = new CSRF('csrf-sessions', 'csrf-token');
            echo $csrf->input('copybroadcasts');
ZONELY_MVC_CODE,
    ],
    'else_admin_main_news' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_news_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_news' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_target_comment' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif (get("target") == 'comment') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll') :
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_news_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_news_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_news_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_news_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
