<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "webhooks");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$domain = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
ZONELY_MVC_CODE,
    ],
    'if_get_target_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'all'):
ZONELY_MVC_CODE,
    ],
    'value_domain' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $domain;
ZONELY_MVC_CODE,
    ],
    'value_domain_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $domain;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertWebhooks');
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_target_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif (get("target") == 'update'):
ZONELY_MVC_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_webhook' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$webhook = $db->prepare("SELECT * FROM webhooks WHERE id = ?");
    $webhook->execute(array(get("id")));
    $getWebhooks = $webhook->fetch();
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["botName"];
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["botAvatar"];
ZONELY_MVC_CODE,
    ],
    'value_domain_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $domain;
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["data"];
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["webhook"];
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["webhookurl"];
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'buy' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'credit_load' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'support_on' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'support_message_send' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'support_off' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'support_ban' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'broadcasts_on' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_webhooks_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'broadcasts_message_send' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'appeals_on' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'consultations_add' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'license_start' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'license_suspend' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'introductions_add' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'admin_login' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'register' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'login' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
          $csrf = new CSRF('csrf-sessions', 'csrf-token');
          echo $csrf->input('updateWebhooks');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_target_copy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif (get("target") == 'copy'):
ZONELY_MVC_CODE,
    ],
    'if_get_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_webhook_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$webhook = $db->prepare("SELECT * FROM webhooks WHERE id = ?");
    $webhook->execute(array(get("id")));
    $getWebhooks = $webhook->fetch();
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["botName"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["botAvatar"];
ZONELY_MVC_CODE,
    ],
    'value_domain_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $domain;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["data"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["webhook"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks["webhookurl"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'buy' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'credit_load' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'support_on' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'support_message_send' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'support_off' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'support_ban' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'broadcasts_on' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'broadcasts_message_send' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'appeals_on' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'consultations_add' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'license_start' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'license_suspend' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'introductions_add' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'admin_login' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'register' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getWebhooks['type'] === 'login' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
          $csrf = new CSRF('csrf-sessions', 'csrf-token');
          echo $csrf->input('copyWebhooks');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_webhooks_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'run_admin_main_webhooks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load("/404");
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_webhooks_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
