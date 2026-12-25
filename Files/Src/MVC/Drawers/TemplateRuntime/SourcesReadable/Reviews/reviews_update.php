<?php

return [
    'if_get_id_get_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id") && get("userid")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM reviews WHERE id = ?");
    $product->execute(array(get("id")));
    $getNotifications = $product->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_comment_for_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$yorumForUrun = $db->prepare("SELECT L.*, L.id as lisansID, L.productid as urunProduct, P.* FROM licenses L INNER JOIN products P ON P.id = L.productid WHERE L.userid = ? AND L.suspendStatus = 0");
                            $yorumForUrun->execute(array(get("userid")));
ZONELY_MVC_CODE,
    ],
    'value_comment_for_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($yorumForUrun->rowCount() == 0) ? "disabled" : null;
ZONELY_MVC_CODE,
    ],
    'if_comment_for_product_row_count_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($yorumForUrun->rowCount() > 0) :
ZONELY_MVC_CODE,
    ],
    'loop_foreach_comment_for_product_as_get_comment_for_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($yorumForUrun as $getYorumForUrun) :
ZONELY_MVC_CODE,
    ],
    'value_get_comment_for_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getYorumForUrun["urunProduct"];
ZONELY_MVC_CODE,
    ],
    'value_get_comment_for_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getYorumForUrun["name"];
ZONELY_MVC_CODE,
    ],
    'end_loop_reviews_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_reviews_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_reviews_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["content"];
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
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
                    echo $csrf->input('updateReviews');
ZONELY_MVC_CODE,
    ],
    'end_if_reviews_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
