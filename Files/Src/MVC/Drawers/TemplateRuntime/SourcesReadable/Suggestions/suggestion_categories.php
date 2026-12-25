<?php

return [
    'value_group_catalog' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(json_encode($db->query('SELECT id, name FROM suggestionscategories ORDER BY CAST(row_order AS SIGNED), id')->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'ajax_update_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(getControllers("Suggestions", "CategoriesAddController"), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "campaing");
ZONELY_DRAWER_CODE,
    ],
    'csrf_insert_suggestions_categories_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('insertSuggestionsCategories');
ZONELY_DRAWER_CODE,
    ],
];
