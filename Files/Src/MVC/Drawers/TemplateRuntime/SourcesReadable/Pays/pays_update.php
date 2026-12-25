<?php

return [
    "payment_paynow_storeID" => ['kind' => 'php', 'code' => <<<'PAYNOW_FIELD'
echo htmlspecialchars((string)($getVariables['storeID'] ?? ''), ENT_QUOTES, 'UTF-8');
PAYNOW_FIELD
],
"payment_creem_apiKey" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
echo htmlspecialchars((string)($getVariables['apiKey'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MERCHANT_FIELD
    ],
    "payment_creem_productID" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
echo htmlspecialchars((string)($getVariables['productID'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MERCHANT_FIELD
    ],
    "payment_creem_webhookSecret" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
echo htmlspecialchars((string)($getVariables['webhookSecret'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MERCHANT_FIELD
    ],
    "payment_creem_testMode_1" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
if ((string)($getVariables['testMode'] ?? '1') === '1') echo 'selected';
ZONELY_MERCHANT_FIELD
    ],
    "payment_creem_testMode_0" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
if ((string)($getVariables['testMode'] ?? '1') === '0') echo 'selected';
ZONELY_MERCHANT_FIELD
    ],
    "payment_paddle_apiKey" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
echo htmlspecialchars((string)($getVariables['apiKey'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MERCHANT_FIELD
    ],
    "payment_paddle_productID" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
echo htmlspecialchars((string)($getVariables['productID'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MERCHANT_FIELD
    ],
    "payment_paddle_webhookSecret" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
echo htmlspecialchars((string)($getVariables['webhookSecret'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MERCHANT_FIELD
    ],
    "payment_paddle_clientToken" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
echo htmlspecialchars((string)($getVariables['clientToken'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MERCHANT_FIELD
    ],
    "payment_paddle_testMode_1" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
if ((string)($getVariables['testMode'] ?? '1') === '1') echo 'selected';
ZONELY_MERCHANT_FIELD
    ],
    "payment_paddle_testMode_0" => ['kind' => 'php', 'code' => <<<'ZONELY_MERCHANT_FIELD'
if ((string)($getVariables['testMode'] ?? '1') === '0') echo 'selected';
ZONELY_MERCHANT_FIELD
    ],

    'paypal_environment_true' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (string)($getVariables['sandboxMode'] ?? 'true') === 'true' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'paypal_environment_false' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (string)($getVariables['sandboxMode'] ?? 'true') === 'false' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'square_environment_sandbox' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (string)($getVariables['sandboxMode'] ?? 'sandbox') === 'sandbox' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'square_environment_production' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (string)($getVariables['sandboxMode'] ?? 'sandbox') === 'production' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],

    'payment_provider_logo' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ZonelyGlobalPayments::logo($slug);
ZONELY_MVC_CODE,
    ],

    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_payment' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$payment = $db->prepare("SELECT * FROM payment WHERE id = ?");
  $payment->execute([get("id")]);
  $getPayment = $payment->fetch();

  $paymentSettings = $db->prepare("
        SELECT PS.*, P.*, PS.slug AS pid
        FROM payment P
        INNER JOIN paymentsettings PS ON PS.id = COALESCE(P.settings_id, (SELECT MIN(PS0.id) FROM paymentsettings PS0 WHERE PS0.slug = P.apiID))
        WHERE P.id = ?
    ");
  $paymentSettings->execute([get("id")]);
  $getPaymentSettings = $paymentSettings->fetch();
  $getVariablesRaw = json_decode((string)($getPaymentSettings["variables"] ?? ''), true);
  if (!is_array($getVariablesRaw)) {
    $getVariablesRaw = [];
  }

  // Eski deneme sürümünde komisyon variables içine sarıldıysa ayarları kurtar.
  $legacyCommission = (
    isset($getVariablesRaw['commission']) && is_array($getVariablesRaw['commission'])
  ) ? $getVariablesRaw['commission'] : [];

  $getVariables = (
    isset($getVariablesRaw['data']) && is_array($getVariablesRaw['data'])
  ) ? $getVariablesRaw['data'] : $getVariablesRaw;

  $commissionStatusValue = (int) (
    $getPaymentSettings['commissionStatus']
    ?? (!empty($legacyCommission['reflect']) ? 1 : 0)
  );
  $commissionPercentValue = (float) (
    $getPaymentSettings['commissionPercent']
    ?? ($legacyCommission['percent'] ?? 0)
  );
  $commissionFixedValue = (float) (
    $getPaymentSettings['commissionFixed']
    ?? ($legacyCommission['fixed'] ?? 0)
  );

  $manualJsonValue = '';
  if (!empty($getVariables['manual_json'])) {
    $manualJsonValue = (string) $getVariables['manual_json'];
  } elseif (!empty($getVariables['manuel_json'])) {
    $manualJsonValue = (string) $getVariables['manuel_json'];
  } elseif (isset($getVariables['items']) && is_array($getVariables['items'])) {
    $manualJsonValue = json_encode(['items' => $getVariables['items']], JSON_UNESCAPED_UNICODE);
  }

  $currentApi  = $getPaymentSettings['pid'] ?? '';
  $currentType = $getPayment['type'] ?? '';
  $emailRequiredNoticeValue = !empty($getPaymentSettings['emailRequiredNotice']);

  $shopierVariables = (
    isset($getVariables['data']) && is_array($getVariables['data'])
  ) ? $getVariables['data'] : $getVariables;

  $shopierPATValue = (string) ($shopierVariables['shopierPAT'] ?? '');
  $shopierShopSlugValue = (string) ($shopierVariables['shopierShopSlug'] ?? '');
  $shopierImageURLValue = (string) ($shopierVariables['shopierImageURL'] ?? '');

  $shopinextVariables = (
    isset($getVariables['data']) && is_array($getVariables['data'])
  ) ? $getVariables['data'] : $getVariables;

  $shopinextClientIDValue = (string) (
    $shopinextVariables['shopinextClientID']
    ?? $shopinextVariables['clientID']
    ?? ''
  );

  $shopinextClientSecretValue = (string) (
    $shopinextVariables['shopinextClientSecret']
    ?? $shopinextVariables['clientSecret']
    ?? ''
  );
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_payment' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getPayment["title"] ?? '');
ZONELY_MVC_CODE,
    ],
    'prepare_enabled' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$labels = ZonelyGlobalPayments::adminProviders();
$enabled = array_keys($labels);
if (empty($currentApi)) $currentApi = 'manuel';
if (!isset($labels[$currentApi])) {
    $labels[''] = _('Removed provider; select a replacement');
    $currentApi = '';
}
$currentApiLabel = $labels[$currentApi];
ZONELY_MVC_CODE,
    ],
    'value_current_api' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentApi);
ZONELY_MVC_CODE,
    ],
    'value_current_api_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentApiLabel);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_labels_as_slug_label_disabled_in_array_slug_enabled_true' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($labels as $slug => $label):
                      $disabled = in_array($slug, $enabled, true) ? '' : 'disabled';
                      $active = ($slug === $currentApi) ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_active' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $active;
ZONELY_MVC_CODE,
    ],
    'value_slug' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($slug);
ZONELY_MVC_CODE,
    ],
    'value_disabled' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $disabled;
ZONELY_MVC_CODE,
    ],
    'value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($label);
ZONELY_MVC_CODE,
    ],
    'end_loop_pays_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['zonelypay_json'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['paytrID'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['paytrAPIKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['paytrAPISecretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['paytrID_eft'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['paytrAPIKey_eft'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['paytrAPISecretKey_eft'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_shopier_patvalue' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($shopierPATValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_shopier_shop_slug_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($shopierShopSlugValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_shopinext_client_idvalue' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($shopinextClientIDValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_shopinext_client_secret_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($shopinextClientSecretValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['paypalClientID'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['paypalSecret'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['shipyAPIKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['valletUser'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['valletPassword'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_variables_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['valletShopCode'] ?? '');
ZONELY_MVC_CODE,
    ],
    'additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['valletHash'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['weepayID'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['weepayAPIKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['weepayAPISecretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['publicKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['publicKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['apiKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['apiKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['apiKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['baseURL'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['apiKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['webhookKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['webhookKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['partnerCode'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['accessKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secretKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['appID'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['key1'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['key2'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['merchantID'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secret1'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secret2'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['apiKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['accessToken'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['locationID'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['merchantID'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secret1'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['secret2'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['apiKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['tebexUserName'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariables['tebexKey'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_manual_json_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($manualJsonValue);
ZONELY_MVC_CODE,
    ],
    'value_email_required_notice_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $emailRequiredNoticeValue ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_commission_status_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $commissionStatusValue === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_commission_percent_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$commissionPercentValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_commission_fixed_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$commissionFixedValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($getSettings["cashName"] ?? ''), ENT_QUOTES, 'UTF-8');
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
          echo $csrf->input('updatePays');
ZONELY_MVC_CODE,
    ],
    'end_if_pays_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    "payment_mercadopago_accessToken" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['accessToken'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_country_empty" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['country'] ?? '') === '') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_country_AR" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['country'] ?? '') === 'AR') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_country_BR" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['country'] ?? '') === 'BR') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_country_CL" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['country'] ?? '') === 'CL') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_country_CO" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['country'] ?? '') === 'CO') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_country_MX" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['country'] ?? '') === 'MX') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_country_PE" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['country'] ?? '') === 'PE') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_country_UY" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['country'] ?? '') === 'UY') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_mercadopago_webhookSecret" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['webhookSecret'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_paymentwall_projectKey" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['projectKey'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_paymentwall_secretKey" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['secretKey'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_paymentwall_widgetID" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['widgetID'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_cryptomus_merchantID" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['merchantID'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_cryptomus_paymentKey" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['paymentKey'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_mollie_apiKey" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['apiKey'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_payu_merchantKey" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['merchantKey'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_payu_merchantSalt" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
echo htmlspecialchars((string)($getVariables['merchantSalt'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_PAYMENT_FIELD
    ],
    "payment_payu_testMode_0" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['testMode'] ?? '') === '0') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
    "payment_payu_testMode_1" => ['kind' => 'php', 'code' => <<<'ZONELY_PAYMENT_FIELD'
if ((string)($getVariables['testMode'] ?? '') === '1') echo 'selected';
ZONELY_PAYMENT_FIELD
    ],
];
