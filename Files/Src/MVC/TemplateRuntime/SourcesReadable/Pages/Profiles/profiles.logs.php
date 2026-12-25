<?php

return [
    'prepare_currentsessionip_forwardedips' => [
        'kind' => 'php',
        'code' => '
if (!isset($getAccount["id"])) {
    load("/404");
}

$currentSessionIp = \'\';
if (!empty($_SERVER[\'HTTP_CF_CONNECTING_IP\'])) {
    $currentSessionIp = trim((string)$_SERVER[\'HTTP_CF_CONNECTING_IP\']);
} elseif (!empty($_SERVER[\'HTTP_X_FORWARDED_FOR\'])) {
    $forwardedIps = explode(\',\', (string)$_SERVER[\'HTTP_X_FORWARDED_FOR\']);
    $currentSessionIp = trim((string)($forwardedIps[0] ?? \'\'));
} else {
    $currentSessionIp = trim((string)($_SERVER[\'REMOTE_ADDR\'] ?? \'\'));
}
',
    ],
    'if_currentsessionip_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($currentSessionIp !== \'\'): ',
    ],
    'value_currentsessionip' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($currentSessionIp, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_currentsessionip_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
