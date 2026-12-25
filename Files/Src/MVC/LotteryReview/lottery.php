<?php

declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/lottery-admin-data.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, private, max-age=0');
header('X-Robots-Tag: noindex, nofollow, noarchive');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    header('Allow: GET, POST');
    exit;
}
$now = new DateTimeImmutable('now', new DateTimeZone('Europe/Istanbul'));
date_default_timezone_set($now->getTimezone()->getName());
$shared = zonelyLotterySharedDb();
$draw = zonelyDemoLotterySettings($now);
$state = zonelyDemoLotteryState($now);
$sharedRound = $draw['sharedId'] ?? null;
$account = (int) ($GLOBALS['getAccount']['id'] ?? 0);
if ($shared && ($state['sharedId'] ?? null) !== ($draw['sharedId'] ?? null)) {
    $state['tickets'] = [];
    $state['claimDay'] = null;
    $state['sharedId'] = $draw['sharedId'] ?? null;
    $state['token'] = bin2hex(random_bytes(24));
    $_SESSION['demo_lottery'] = $state;
}
if ($shared)
    $state = zonelyLotterySharedViewer($shared, $sharedRound, zonelyDemoLotteryLoggedIn() ? $account : 0, $state, $now);
$snapshot = zonelyDemoLotterySnapshot($state, $now);
if ($shared)
    $snapshot = array_replace($snapshot, zonelyLotterySharedFeed($shared, $now), ['total' => zonelyLotterySharedTotal($shared, $sharedRound)]);
if (!empty($lotteryPublicFeed)) {
    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        exit;
    }
    echo json_encode(array_intersect_key($snapshot, ['results' => true, 'recentBuyers' => true]), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}
if ($method === 'POST') {
    if (!$snapshot['loggedIn']) {
        http_response_code(401);
        echo json_encode(['message' => zonelyLotteryText('Bilet almak için giriş yap.')], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (!hash_equals($state['token'], (string) ($_SERVER['HTTP_X_LOTTERY_TOKEN'] ?? ''))) {
        http_response_code(403);
        echo json_encode(['message' => zonelyLotteryText('Oturum yenilendi. Sayfayı yeniden yükle.')], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $mode = $_POST['mode'] ?? 'free';
    if (!in_array($mode, ['free', 'paid'], true)) {
        http_response_code(400);
        echo json_encode(['message' => zonelyLotteryText('Bilet türü geçersiz.')], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $error = match (true) {
        !$snapshot['open'] => zonelyLotteryText('Bilet alımı kapandı.'),
        count($state['tickets']) >= $snapshot['ticketLimit'] => zonelyLotteryText('Bu turun bilet limitine ulaştın.'),
        $mode === 'paid' && !$snapshot['paidEnabled'] => zonelyLotteryText('Ücretli biletler kapalı.'),
        $mode === 'free' && !$snapshot['freeEnabled'] => zonelyLotteryText('Ücretsiz biletler kapalı.'),
        $mode === 'paid' && !$snapshot['paidAvailable'] => zonelyLotteryText('Demo bakiyen yetersiz.'),
        $mode === 'free' && !$snapshot['claimAvailable'] => zonelyLotteryText('Bugünkü ücretsiz biletini aldın.'),
        default => null,
    };
    if ($error !== null) {
        http_response_code(409);
        echo json_encode(['message' => $error, 'state' => $snapshot], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $state['token'] = bin2hex(random_bytes(24));
    $ticket = $snapshot['total'] + 1;
    if ($shared) {
        try {
            $ticket = zonelyLotterySharedTicket($shared, $sharedRound ?? 0, $account,
                (string) ($GLOBALS['getAccount']['username'] ?? 'Zonely'), $mode, $now);
        } catch (InvalidArgumentException $failure) {
            http_response_code(409);
            echo json_encode(['message' => zonelyLotteryText($failure->getMessage()), 'state' => $snapshot], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
    $state['tickets'][] = ['number' => $ticket, 'claimedAt' => $now->format(DATE_ATOM), 'mode' => $mode];
    if ($mode === 'paid') {
        $state['balance'] -= $snapshot['paidPrice'];
    } else {
        $state['claimDay'] = $now->format('Y-m-d');
    }
    $snapshot = zonelyDemoLotterySnapshot($state, $now);
    $_SESSION['demo_lottery'] = $state;
    if ($shared)
        $snapshot = array_replace($snapshot, zonelyLotterySharedFeed($shared, $now), ['total' => zonelyLotterySharedTotal($shared, $sharedRound)]);
    else
        zonelyLotteryDiscordQueuePreview($draw, 'participant', [
            '{player}' => (string) ($GLOBALS['getAccount']['username'] ?? $snapshot['recentBuyers'][0]['name']),
            '{ticket}' => sprintf('#%04d', $ticket),
            '{servers}' => zonelyLotteryServerLabel($draw['servers'] ?? []),
            '{date}' => convertTime($now->format(DATE_ATOM), 1, true),
        ]);
}
echo json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
