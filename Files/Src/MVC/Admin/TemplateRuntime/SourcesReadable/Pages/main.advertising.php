<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "routefilters");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$advCategoryRows = [];
try {
    $stmt = $db->query('SELECT `id`, `name`, `is_active` FROM `advertising_categories` ORDER BY `row_order` ASC, `name` ASC');
    $advCategoryRows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}

$advSlotRows = [];
try {
    $stmt = $db->query('SELECT `id`, `code`, `name`, `placement`, `width`, `height`, `requires_logo`, `requires_text`, `allow_background_image`, `allow_color`, `closable_default`, `background_color`, `text_color`, `is_active` FROM `advertising_slots` ORDER BY `row_order` ASC, `id` ASC');
    $advSlotRows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}

$advPackageRows = [];
try {
    $stmt = $db->query('SELECT `id`, `name`, `pricing_type`, `price_amount`, `duration_type`, `duration_days`, `slot_id`, `placement`, `requires_logo`, `requires_text`, `allow_background_image`, `allow_color`, `closable`, `is_active` FROM `advertising_packages` ORDER BY `row_order` ASC, `id` ASC');
    $advPackageRows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}

$advUserRows = [];
try {
    $stmt = $db->query('SELECT * FROM `userslist` ORDER BY `id` DESC LIMIT 300');
    $advUserRows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}

if (!function_exists('adv_admin_user_label')) {
    function adv_admin_user_label(array $row): string
    {
        $id = (int)($row['id'] ?? 0);
        foreach (['nick', 'username', 'userName', 'name', 'email', 'subname'] as $key) {
            $value = trim((string)($row[$key] ?? ''));
            if ($value !== '') {
                return $value . ' (#' . $id . ')';
            }
        }
        return '#' . $id;
    }
}

$advPlacementOptions = [
    'HEADER_TOP' => _('En üst çubuk'),
    'BELOW_HEADER' => _('Header altı'),
    'POPUP' => _('Popup'),
    'LEFT_RAIL' => _('Sol kısım'),
    'RIGHT_RAIL' => _('Sağ kısım'),
    'CARD_HEADER' => _('Kart başlığı reklamı'),
    'CONTENT_TOP' => _('İçerik üstü'),
    'CONTENT_BOTTOM' => _('İçerik altı'),
    'FOOTER_TOP' => _('Footer üstü'),
    'FOOTER_BOTTOM' => _('Site en altı'),
    'BANNER' => _('Devasa banner'),
    'CUSTOM_HTML' => _('Özel alan'),
];
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('deleteAdvertisingPackage');
ZONELY_MVC_CODE,
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('deleteAdvertisingCategory');
ZONELY_MVC_CODE,
    ],
    'value_csrf_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('deleteAdvertisingSlot');
ZONELY_MVC_CODE,
    ],
    'value_csrf_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('restoreAdvertisingSlots');
ZONELY_MVC_CODE,
    ],
    'value_csrf_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('advertisingCampaignAction');
ZONELY_MVC_CODE,
    ],
    'value_csrf_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('createAdvertisingCampaign');
ZONELY_MVC_CODE,
    ],
    'value_csrf_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateAdvertisingCampaign');
ZONELY_MVC_CODE,
    ],
    'value_csrf_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('advertisingSettings');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_adv_category_rows_as_category_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($advCategoryRows as $categoryRow):
ZONELY_MVC_CODE,
    ],
    'value_category_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$categoryRow['id'];
ZONELY_MVC_CODE,
    ],
    'value_category_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$categoryRow['name'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_advertising' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_adv_slot_rows_as_slot_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($advSlotRows as $slotRow):
ZONELY_MVC_CODE,
    ],
    'prepare_slot_placement' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$slotPlacement = (string)($slotRow['placement'] ?? 'BANNER');
ZONELY_MVC_CODE,
    ],
    'value_slot_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$slotRow['id'];
ZONELY_MVC_CODE,
    ],
    'value_slot_placement' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($slotPlacement, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_slot_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slotRow['requires_logo'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_row_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slotRow['requires_text'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_row_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slotRow['allow_background_image'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_row_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slotRow['allow_color'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_row_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slotRow['closable_default'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_row_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($slotRow['background_color'] ?? '#111827'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_slot_row_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($slotRow['text_color'] ?? '#ffffff'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_slot_row_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($slotRow['name'] ?? '-'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_adv_placement_options' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($advPlacementOptions[$slotPlacement] ?? $slotPlacement), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_advertising_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_csrf_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertAdvertisingPackage');
ZONELY_MVC_CODE,
    ],
    'value_csrf_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('advertisingCategory');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_adv_placement_options_as_placement_key_placement_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($advPlacementOptions as $placementKey => $placementLabel):
ZONELY_MVC_CODE,
    ],
    'value_placement_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($placementKey, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_placement_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$placementLabel, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_advertising_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_slot_switches' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$slotSwitches = [
                  'requires_logo' => _('Logo iste'),
                  'requires_text' => _('Reklam yazısı iste'),
                  'allow_background_image' => _('Banner iste'),
                  'allow_color' => _('Renk seçimi'),
              ];
              foreach ($slotSwitches as $switchName => $switchLabel):
ZONELY_MVC_CODE,
    ],
    'value_switch_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($switchName, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_switch_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($switchName, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_switch_name_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo in_array($switchName, ['allow_background_image'], true) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_switch_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $switchLabel;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_advertising_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_csrf_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('advertisingSlot');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_adv_user_rows_as_user_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($advUserRows as $userRow):
ZONELY_MVC_CODE,
    ],
    'value_user_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($userRow['id'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_user_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(adv_admin_user_label($userRow), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_advertising_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_adv_package_rows_as_package_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($advPackageRows as $packageRow):
ZONELY_MVC_CODE,
    ],
    'prepare_package_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$packageName = (string)($packageRow['name'] ?? '-');
                    $pricingLabel = strtoupper((string)($packageRow['pricing_type'] ?? 'FREE')) === 'PAID'
                        ? (function_exists('formatPrice') ? html_entity_decode(strip_tags((string)formatPrice((float)($packageRow['price_amount'] ?? 0))), ENT_QUOTES | ENT_HTML5, 'UTF-8') : number_format((float)($packageRow['price_amount'] ?? 0), 2, ',', '.') . ' ₺')
                        : _('Ücretsiz');
                    $durationLabel = strtoupper((string)($packageRow['duration_type'] ?? 'LIMITED')) === 'UNLIMITED'
                        ? _('Süresiz')
                        : ((int)($packageRow['duration_days'] ?? 0) . ' ' . _('gün'));
ZONELY_MVC_CODE,
    ],
    'value_package_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$packageRow['id'];
ZONELY_MVC_CODE,
    ],
    'value_package_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(strtoupper((string)($packageRow['placement'] ?? 'BANNER')), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_package_row_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($packageRow['requires_logo'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_package_row_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($packageRow['requires_text'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_package_row_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($packageRow['allow_background_image'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_package_row_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($packageRow['allow_color'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_package_row_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($packageRow['closable'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_package_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($packageName . ' - ' . $pricingLabel . ' / ' . $durationLabel, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_advertising_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
];
