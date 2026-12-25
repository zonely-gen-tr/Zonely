<?php

return [
    'value_form_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $formId;
ZONELY_MVC_CODE,
    ],
    'value_drawer_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $drawerId;
ZONELY_MVC_CODE,
    ],
    'value_drawer_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $drawerId;
ZONELY_MVC_CODE,
    ],
    'value_drawer_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $drawerId;
ZONELY_MVC_CODE,
    ],
    'value_variant_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $variantId;
ZONELY_MVC_CODE,
    ],
    'value_variant_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $variantId;
ZONELY_MVC_CODE,
    ],
    'value_get_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariants['name'] ?? '', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_variant_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $variantId;
ZONELY_MVC_CODE,
    ],
    'value_variant_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $variantId;
ZONELY_MVC_CODE,
    ],
    'value_get_variants_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getVariants['identifier'] ?? '', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_type_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $typeName;
ZONELY_MVC_CODE,
    ],
    'value_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $type === 'dropdown' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_type_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $typeName;
ZONELY_MVC_CODE,
    ],
    'value_type_name_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $typeName;
ZONELY_MVC_CODE,
    ],
    'value_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $type === 'text' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_type_name_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $typeName;
ZONELY_MVC_CODE,
    ],
    'value_type_name_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $typeName;
ZONELY_MVC_CODE,
    ],
    'value_type_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $type === 'number' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_type_name_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $typeName;
ZONELY_MVC_CODE,
    ],
    'value_section_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sectionId;
ZONELY_MVC_CODE,
    ],
    'value_type_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $type === 'dropdown' ? '' : 'd-none';
ZONELY_MVC_CODE,
    ],
    'value_list_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $listId;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_variant_options_as_option' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($variantOptions as $option):
ZONELY_MVC_CODE,
    ],
    'value_option' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($option['option_name'] ?? '', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_option_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($option['option_value'] ?? '', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_option_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($option['option_price'] ?? '0.00', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_variants_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_variant_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $variantId;
ZONELY_MVC_CODE,
    ],
    'value_drawer_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $drawerId;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateVariants');
ZONELY_MVC_CODE,
    ],
];
