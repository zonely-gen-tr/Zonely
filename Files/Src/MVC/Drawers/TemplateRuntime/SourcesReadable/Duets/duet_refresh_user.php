<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

if (!isset($getAccount["id"])) {
    load("/404");
}

if (!get("id")) {
    return;
}


$licenseStmt = $db->prepare("
    SELECT L.*, P.*, P.name AS parentProductName, P.id AS productRowId, L.id AS lisansID
    FROM licenses L
    INNER JOIN products P ON P.id = L.productid
    WHERE L.id = ? AND L.userid = ?
    LIMIT 1
");
$licenseStmt->execute([(int)get("id"), (int)$getAccount["id"]]);
$row = $licenseStmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    load("/404");
}

$order = (int)get("order");
$pluginData = json_decode((string)($row['plugin_data'] ?? '[]'), true);
$selectedProduct = null;
if (is_array($pluginData)) {
    foreach ($pluginData as $item) {
        if (is_array($item) && isset($item['order']) && (int)$item['order'] === $order) {
            $selectedProduct = $item;
            break;
        }
    }
}
if (!$selectedProduct) {
    echo '<div class="alert alert-danger">' . _('Ürün bulunamadı.') . '</div>';
    return;
}

$displayName = (string)($selectedProduct['name'] ?? $selectedProduct['title'] ?? _('Ürün'));
$expiryStmt = $db->prepare("SELECT expiry_at FROM expiries WHERE licenseID = ? ORDER BY expiry_at DESC LIMIT 1");
$expiryStmt->execute([(int)$row['lisansID']]);
$expiryAt = $expiryStmt->fetchColumn();


$isActive = !empty($expiryAt) && strtotime((string)$expiryAt) > time();
$remainingText = $isActive
    ? max(0, (int)ceil((strtotime((string)$expiryAt) - time()) / 86400)) . ' ' . _('gün')
    : _('Süre doldu');
ZONELY_DRAWER_CODE,
    ],
    'value_display_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($displayName, ENT_QUOTES, "UTF-8");
ZONELY_DRAWER_CODE,
    ],
    'value_is_active' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $isActive ? 'is-active' : 'is-expired';
ZONELY_DRAWER_CODE,
    ],
    'value_is_active_remaining_text' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $isActive ? htmlspecialchars($remainingText, ENT_QUOTES, 'UTF-8') : _("Süresi doldu");
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)get('id');
ZONELY_DRAWER_CODE,
    ],
    'value_order' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)$order;
ZONELY_DRAWER_CODE,
    ],
    'csrf_update_duets_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('updateDuets');
ZONELY_DRAWER_CODE,
    ],
];
