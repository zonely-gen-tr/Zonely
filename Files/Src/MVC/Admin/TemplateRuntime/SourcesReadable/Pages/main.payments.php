<?php

return [
    'payment_provider_options' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (ZonelyGlobalPayments::adminProviders() as $slug => $label) {
    echo '<option value="' . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') . '" data-logo="' . ZonelyGlobalPayments::logo($slug) . '"' . ($slug === 'manuel' ? ' selected' : '') . '>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</option>';
}
ZONELY_MVC_CODE,
    ],

    'run_admin_main_payments' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "pays");
ZONELY_MVC_CODE,
    ],
    'if_get_target_payment' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'payment'):
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll'):
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($getSettings["cashName"] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
            $csrf = new CSRF('csrf-sessions', 'csrf-token');
            echo $csrf->input('insertPays');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_payments' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_payments' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'run_admin_main_payments_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_payments_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
