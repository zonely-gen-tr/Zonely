<?php

return [
    'ajax_update_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(getControllers("Suggestions", "UserCreateController"), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
if (!isset($getAccount["id"])) {
    load("/404");
}
ZONELY_DRAWER_CODE,
    ],
    'prepare_product_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$productCategory = $db->prepare("SELECT * FROM suggestionscategories WHERE id = ?");
$productCategory->execute(array(get("id")));
$getProductCategory = $productCategory->fetch();
ZONELY_DRAWER_CODE,
    ],
    'prepare_support_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$supportCategories = $db->query("SELECT * FROM suggestionscategories");
ZONELY_DRAWER_CODE,
    ],
    'value_support_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($supportCategories->rowCount() == 0) ? "disabled" : null;
ZONELY_DRAWER_CODE,
    ],
    'if_support_categories_row_count_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($supportCategories->rowCount() > 0) :
ZONELY_DRAWER_CODE,
    ],
    'loop_support_categories_as_get_support_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($supportCategories as $getSupportCategories) :
ZONELY_DRAWER_CODE,
    ],
    'value_support_categories_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getSupportCategories["id"];
ZONELY_DRAWER_CODE,
    ],
    'value_support_categories_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getSupportCategories["name"];
ZONELY_DRAWER_CODE,
    ],
    'end_loop_suggestion_create' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'else_suggestion_create' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else :
ZONELY_DRAWER_CODE,
    ],
    'end_suggestion_create' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'csrf_create_suggestions_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('createSuggestions');
ZONELY_DRAWER_CODE,
    ],
];
