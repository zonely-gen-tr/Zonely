<?php

return [
    'ajax_update_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(getControllers("Suggestions", "SuggestionsUserUpdateController"), ENT_QUOTES, 'UTF-8');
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
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (get("id")) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$product = $db->prepare("SELECT * FROM suggestions WHERE id = ?");
    $product->execute(array(get("id")));
    $getCheckIssue = $product->fetch();
                if (!$getCheckIssue || $getCheckIssue["userid"] != $getAccount["id"]) {
                    load("/404");
                }
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_check_issue_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getCheckIssue["name"];
ZONELY_DRAWER_CODE,
    ],
    'value_check_issue_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getCheckIssue["content"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateSuggestions');
ZONELY_DRAWER_CODE,
    ],
    'end_suggestion_user_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
