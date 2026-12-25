<?php

$player = isset($_GET['player']) && is_string($_GET['player']) ? trim($_GET['player']) : '';
if (!preg_match('/\A[A-Za-z0-9_]{1,16}\z/D', $player)) {
    http_response_code(400);
    exit;
}

$upstream = 'https://minotar.net/skin/' . rawurlencode($player);
$png = false;
if (function_exists('curl_init')) {
    $curl = curl_init($upstream);
    if ($curl) {
        curl_setopt_array($curl, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 7,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT => 'Zonely-Skin-Preview/1.0',
            CURLOPT_HTTPHEADER => array('Accept: image/png'),
        ));
        $response = curl_exec($curl);
        if (curl_getinfo($curl, CURLINFO_HTTP_CODE) === 200 && is_string($response)) {
            $png = $response;
        }
        curl_close($curl);
    }
} else {
    $context = stream_context_create(array('http' => array('timeout' => 7, 'follow_location' => 0), 'ssl' => array('verify_peer' => true, 'verify_peer_name' => true)));
    $png = @file_get_contents($upstream, false, $context);
}

if (!is_string($png) || strlen($png) > 1048576 || substr($png, 0, 8) !== "\x89PNG\r\n\x1a\n") {
    http_response_code(502);
    exit;
}
$info = @getimagesizefromstring($png);
if (!$info || (int) $info[0] < 64 || (int) $info[0] > 1024 || (int) $info[1] < 32 || (int) $info[1] > 1024 || (int) $info[0] !== 2 * (int) $info[1] && (int) $info[0] !== (int) $info[1]) {
    http_response_code(502);
    exit;
}

header('Content-Type: image/png');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=300');
header('Content-Length: ' . strlen($png));
echo $png;
