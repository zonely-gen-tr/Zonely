<?php

return [
    'prepare_addons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!headers_sent()) header('Cache-Control: no-store');
$addons = json_decode($getSettings["addons"], true);

if (isset($_SESSION["login"])) {
    load("/profile");
}
if (isset($_SESSION["tfa"]) && $_SESSION["tfa"]["expiry_at"] <= date("Y-m-d H:i:s")) {
    unset($_SESSION["tfa"]);
}
if (!isset($_SESSION["tfa"]) || $addons["tfa_status"] == 0) {
    load("/login");
}

if ($_SESSION["tfa"]["ipAddress"] !== getIP()) {
    unset($_SESSION["tfa"]);
    echo alertError("IP adresi geçersiz!");
    exit;
}

$account = $db->prepare("SELECT * FROM userslist WHERE id = ?");
$account->execute([$_SESSION["tfa"]["userid"]]);
$zoneUser = $account->fetch();
if ($account->rowCount() === 0) {
    unset($_SESSION["tfa"]);
    echo alertError("Kullanıcı bulunamadı!");
    exit;
}

require_once(__ROOT__ . "/Files/Middlewares/tfa/tfa.php");
$tfa = new GoogleAuthenticator();

$accountAuth = $db->prepare("SELECT * FROM userskey WHERE userid = ?");
$accountAuth->execute([$zoneUser["id"]]);
$zoneUserAuth = $accountAuth->fetch();

if ($accountAuth->rowCount() > 0 && $zoneUser["tfa_status"] == 1) {
    unset($_SESSION['tfa']['enrolling']);
    if (!isset($_SESSION["tfa"]["secretKey"])) {
        $_SESSION["tfa"]["secretKey"] = $zoneUserAuth["secretKey"];
    }
} else {
    if (!isset($_SESSION["tfa"]["secretKey"])) {
        $_SESSION["tfa"]["secretKey"] = $tfa->createSecret();
    }
    $_SESSION['tfa']['enrolling']=true;
    $qrCode = $tfa->getQRCodeGoogleUrl(
        $zoneUser["nick"],
        $_SESSION["tfa"]["secretKey"],
        $getSettings["team"]
    );
}
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
ZONELY_DRAWER_CODE,
    ],
    'if_account_auth_row_count_0_zone_user_tfa_status_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($accountAuth->rowCount() == 0 || $zoneUser["tfa_status"] == 0):
ZONELY_DRAWER_CODE,
    ],
    'value_qr_code' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($qrCode);
ZONELY_DRAWER_CODE,
    ],
    'value_session_tfa' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($_SESSION['tfa']['secretKey']);
ZONELY_DRAWER_CODE,
    ],
    'end_two_factor_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_account_auth_row_count_0_zone_user_tfa_status_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($accountAuth->rowCount() > 0 && $zoneUser["tfa_status"] == 1):
ZONELY_DRAWER_CODE,
    ],
    'end_two_factor_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'csrf_verify_tfa_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('verifyTFA');
ZONELY_DRAWER_CODE,
    ],
];
