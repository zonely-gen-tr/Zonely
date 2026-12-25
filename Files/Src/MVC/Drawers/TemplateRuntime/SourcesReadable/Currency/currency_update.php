<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM currencies WHERE id = ?");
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
    'value_get_notifications' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getNotifications['code']);
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getNotifications['symbol']);
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getNotifications['label']);
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getNotifications['prefix']);
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getNotifications['suffix']);
ZONELY_MVC_CODE,
    ],
    'exchange_rate_source' => [
        'kind' => 'php',
        'code' => 'require_once __ROOT__ . "/Files/Src/MVC/I18n/DisplayRates.php"; echo htmlspecialchars(ZonelyDisplayRates::SOURCE, ENT_QUOTES, "UTF-8");',
    ],
    'value_get_notifications_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(number_format($getNotifications['rate'], 9, ',', ''));
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications['auto_update'] == 1 ? 'checked' : '';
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
          echo $csrf->input('updateCurrencies');
ZONELY_MVC_CODE,
    ],
    'end_if_currency_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
