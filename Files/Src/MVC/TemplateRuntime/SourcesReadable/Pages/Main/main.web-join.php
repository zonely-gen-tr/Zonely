<?php

return [
    'prepare_host' => [
        'kind' => 'php',
        'code' => <<<'PHP'
require __ROOT__.'/Files/Src/MVC/Views/WebJoin/client.php';
return;
PHP
    ],
    'value_zewebclientsrc_data_redirect_url' => [
        'kind' => 'echo',
        'code' => ' "https://beaconlauncher.r0binh00d.online/mc/chromium-client/"; ',
    ],
    'value_zewebclientlogo_source' => [
        'kind' => 'echo',
        'code' => ' ""; ',
    ],
    'server_logic' => [
        'kind' => 'php',
        'code' => 'exit;',
    ],
];
