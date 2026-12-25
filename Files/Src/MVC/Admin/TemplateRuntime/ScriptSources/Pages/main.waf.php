<?php

return [
    'value_waf_endpoints' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($wafEndpoints, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_waf_csrf_token' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($wafCsrfToken, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_waf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Lütfen tekrar kullanmak için biraz bekleyin."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_waf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_("Yükleniyor.."), JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_domain' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($domain, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
];
