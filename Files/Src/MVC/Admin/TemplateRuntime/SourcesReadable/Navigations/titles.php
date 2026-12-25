<?php

return [
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["team"];
ZONELY_MVC_CODE,
    ],
    'value_seo_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($seoTitle);
ZONELY_MVC_CODE,
    ],
    'value_seo_description' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($seoDescription);
ZONELY_MVC_CODE,
    ],
    'value_seo_title_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($seoTitle);
ZONELY_MVC_CODE,
    ],
    'value_seo_description_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($seoDescription);
ZONELY_MVC_CODE,
    ],
    'value_seo_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($seoImage);
ZONELY_MVC_CODE,
    ],
    'value_seo_title_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($seoTitle);
ZONELY_MVC_CODE,
    ],
    'value_seo_description_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($seoDescription);
ZONELY_MVC_CODE,
    ],
    'value_seo_image_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($seoImage);
ZONELY_MVC_CODE,
    ],
];
