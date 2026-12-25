<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserPermDisplayNameOppositeThree(get("id"));
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'prepare_payment_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$paymentSettings = $db->prepare("SELECT name, slug FROM paymentsettings WHERE status = ? ORDER BY slug ASC");
                                    $paymentSettings->execute(array(1));
ZONELY_MVC_CODE,
    ],
    'if_payment_settings_row_count_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($paymentSettings->rowCount() > 0) :
ZONELY_MVC_CODE,
    ],
    'loop_foreach_payment_settings_as_get_payment_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($paymentSettings as $getPaymentSettings) :
ZONELY_MVC_CODE,
    ],
    'value_get_payment_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPaymentSettings["slug"];
ZONELY_MVC_CODE,
    ],
    'value_get_payment_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPaymentSettings["name"];
ZONELY_MVC_CODE,
    ],
    'end_loop_product_credits_give' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_if_product_credits_give' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('giveCredit');
ZONELY_MVC_CODE,
    ],
    'end_if_product_credits_give_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
