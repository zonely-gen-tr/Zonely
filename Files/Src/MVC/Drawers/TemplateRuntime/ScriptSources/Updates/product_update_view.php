<?php

return [
    'value_gremory_products_indirme_link' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getGremoryProducts['indirmeLink'];
ZONELY_DRAWER_CODE,
    ],
    'controller_url_downloads_downloads_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Downloads", "DownloadsUpdateController");
ZONELY_DRAWER_CODE,
    ],
];
