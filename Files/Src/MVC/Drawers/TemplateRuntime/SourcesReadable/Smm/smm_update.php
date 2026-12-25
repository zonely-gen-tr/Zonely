<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_provider_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$providerStmt = $db->prepare("SELECT * FROM smm_service_providers WHERE id = ? AND userid = ? LIMIT 1");
    $providerStmt->execute([get("id"), $getAccount["id"]]);
    $getProvider = $providerStmt->fetch();
ZONELY_MVC_CODE,
    ],
    'if_get_provider' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProvider) :
ZONELY_MVC_CODE,
    ],
    'value_get_provider' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getProvider["name"], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_get_provider_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getProvider["api_url"], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_get_provider_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getProvider["api_key"], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int) get('id');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateProvider');
ZONELY_MVC_CODE,
    ],
    'else_smm_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_smm_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_smm_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
