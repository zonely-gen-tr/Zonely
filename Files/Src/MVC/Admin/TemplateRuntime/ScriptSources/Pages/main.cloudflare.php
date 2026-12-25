<?php

return [
    'value_cloudflare_endpoints_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cloudflareEndpointsJson ?: '{}';
ZONELY_MVC_CODE,
    ],
    'value_cloudflare_token_template_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cloudflareTokenTemplateJson ?: '""';
ZONELY_MVC_CODE,
    ],
    'value_cloudflare_current_host_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cloudflareCurrentHostJson ?: '""';
ZONELY_MVC_CODE,
    ],
];
