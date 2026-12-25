<?php

return [
    'if_package' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$package):
ZONELY_MVC_CODE,
    ],
    'else_advertising_package_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_package' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$package['id'];
ZONELY_MVC_CODE,
    ],
    'value_package_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($package['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_categories_as_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($categories as $category):
ZONELY_MVC_CODE,
    ],
    'value_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$category['id'];
ZONELY_MVC_CODE,
    ],
    'value_package_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($package['category_id'] ?? 0) === (int)$category['id'] ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_category_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$category['name'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_advertising_package_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_package_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($package['description'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_pricing_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $pricingType === 'FREE' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_pricing_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $pricingType === 'PAID' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_pricing_type_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $pricingType === 'PAID' ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_package_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($package['price_amount'] ?? '0'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_package_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($package['is_active'] ?? 0) === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'loop_foreach_slots_as_slot' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($slots as $slot):
ZONELY_MVC_CODE,
    ],
    'prepare_slot_placement' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$slotPlacement = strtoupper((string)($slot['placement'] ?? 'BANNER'));
                      $slotWidth = (int)($slot['width'] ?? 0);
                      $slotHeight = (int)($slot['height'] ?? 0);
                      $slotSize = ($slotWidth > 0 ? $slotWidth . 'px' : _('Esnek')) . ' x ' . ($slotHeight > 0 ? $slotHeight . 'px' : _('Esnek'));
ZONELY_MVC_CODE,
    ],
    'value_slot' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$slot['id'];
ZONELY_MVC_CODE,
    ],
    'value_slot_placement' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($slotPlacement, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_slot_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slot['requires_logo'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slot['requires_text'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slot['allow_background_image'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slot['allow_color'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($slot['closable_default'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_slot_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($slot['background_color'] ?? '#111827'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_slot_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($slot['text_color'] ?? '#ffffff'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_package_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($package['slot_id'] ?? 0) === (int)$slot['id'] ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_slot_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($slot['name'] ?? '-'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_placements' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($placements[$slotPlacement] ?? $slotPlacement), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_slot_size' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$slotSize, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_advertising_package_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_package_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(strtoupper((string)($package['placement'] ?? 'BANNER')), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_duration_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $durationType === 'LIMITED' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_duration_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $durationType === 'UNLIMITED' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_duration_type_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $durationType === 'UNLIMITED' ? ' d-none' : '';
ZONELY_MVC_CODE,
    ],
    'value_package_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($package['duration_days'] ?? '7'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_package_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($package['max_queue'] ?? '0'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_package_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($package['display_limit'] ?? '0'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_package_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($package['requires_logo'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_package_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($package['requires_text'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'additional_value_package' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($package['allow_background_image'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_package' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($package['allow_color'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_package' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($package['closable'] ?? 0);
ZONELY_MVC_CODE,
    ],
    'value_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($settings['preview_note'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_package' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($package['html_template'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateAdvertisingPackage');
ZONELY_MVC_CODE,
    ],
    'end_if_advertising_package_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_package_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($package):
ZONELY_MVC_CODE,
    ],
    'end_if_advertising_package_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_package_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($package):
ZONELY_MVC_CODE,
    ],
    'end_if_advertising_package_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
