<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "mail");
getMergedPermissionsSelected($getAccount["id"], "maileditor");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

if (!function_exists('googlemail_admin_controller_url')) {
    function googlemail_admin_controller_url(string $container): string
    {
        if (function_exists('getControllers')) {
            return (string)getControllers('GoogleMail', $container);
        }

        return '/Files/Controllers/ControllersAll.php?' . http_build_query([
            'main' => 'GoogleMail',
            'container' => $container,
        ]);
    }
}

$googleMailEndpoints = [
    'status' => googlemail_admin_controller_url('google_mail_status'),
    'connect' => googlemail_admin_controller_url('google_mail_connect'),
    'disconnect' => googlemail_admin_controller_url('google_mail_disconnect'),
    'inbox' => googlemail_admin_controller_url('google_mail_inbox'),
    'sent' => googlemail_admin_controller_url('google_mail_sent'),
    'message' => googlemail_admin_controller_url('google_mail_message'),
    'send' => googlemail_admin_controller_url('google_mail_send'),
    'reply' => googlemail_admin_controller_url('google_mail_reply'),
    'userEmail' => googlemail_admin_controller_url('google_mail_user_email'),
    'bulkPrepare' => googlemail_admin_controller_url('google_mail_bulk_prepare'),
    'bulkSend' => googlemail_admin_controller_url('google_mail_bulk_send'),
    'action' => googlemail_admin_controller_url('google_mail_action'),
    'settings' => googlemail_admin_controller_url('google_mail_settings'),
    'settingsUpdate' => googlemail_admin_controller_url('google_mail_settings_update'),
];
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('googleMailAction');
ZONELY_MVC_CODE,
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateMailSettings');
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["passwdtemplate"] ?? '';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["tfatemplate"] ?? '';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["verifytemplate"] ?? '';
ZONELY_MVC_CODE,
    ],
    'render_transaction_mail_tabs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!function_exists("p2_load_ZonelyTransactionMail")) { $__p2Unit = "@boot"; require __ROOT__."/Files/Controllers/ControllersAll.php"; } \p2_load_ZonelyTransactionMail();
$transactionTemplates = ZonelyTransactionMail::templates($db);
foreach ($transactionTemplates as $event => [$label]) {
    $pane = 'googleMailTransaction-' . $event;
    echo '<li class="nav-item" role="presentation"><button type="button" class="nav-link btn btn-active-light" data-bs-toggle="tab" data-bs-target="#'
        . $pane . '" role="tab" aria-controls="' . $pane . '">'
        . htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button></li>';
}
ZONELY_MVC_CODE,
    ],
    'render_transaction_mail_templates' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$escape = static fn ($text): string => htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
foreach ($transactionTemplates as $event => [$label, $subject, $body]) {
    $pane = 'googleMailTransaction-' . $event;
    $field = 'transaction_mail[' . $event . ']';
    $tokens = str_starts_with($event, 'ticket_')
        ? '%username% %title% %id% %url%'
        : ($event === 'purchase' ? '%username% %title% %amount% %url%' : '%username% %amount% %url%');
    echo '<div class="tab-pane fade" id="' . $pane . '" role="tabpanel">';
    echo '<label class="d-block mb-3">' . $escape(_('Konu')) . '<input class="form-control" name="' . $field . '[subject]" maxlength="160" value="' . $escape($subject) . '"></label>';
    echo '<label class="form-label" for="' . $pane . '-body">' . $escape(_('Mesaj')) . '</label>';
    echo '<textarea class="form-control form-control-solid" id="' . $pane . '-body" data-toggle="textEditor" name="' . $field . '[body]">' . $escape(ZonelyTransactionMail::editorBody($body)) . '</textarea>';
    echo '<div class="gm-template-tokens text-muted fs-7"><code>' . $escape($tokens) . '</code></div></div>';
}
ZONELY_MVC_CODE,
    ],
    'value_csrf_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateMailEditorSettings');
ZONELY_MVC_CODE,
    ],
];
