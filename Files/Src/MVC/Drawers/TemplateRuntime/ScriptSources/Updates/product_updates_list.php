<?php

return [
    'controller_url_updates_updates_product_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Updates", "UpdatesProductListController");
ZONELY_DRAWER_CODE,
    ],
    'value_labellastedbuys_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getLabellastedbuys["id"];
ZONELY_DRAWER_CODE,
    ],
];
