<?php

return [
    'prepare_addons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
session_start();
$addons = json_decode($getSettings["addons"], true);
if (isset($_SESSION["login"])) {
    load("/profile");
}
if ($addons["tfa_status"] == 0) {
    load("/login");
}

require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$id    = get('id');
$token = get('token');
$showVerifyForm = false;
$showEmailForm  = false;

if ($id && $token) {
    $check = $db->prepare("
      SELECT * FROM tfarecovers
       WHERE userid=? AND token=?
         AND created_ip=? AND expiry_at>?
    ");
    $check->execute([$id, $token, getIP(), date("Y-m-d H:i:s")]);
    if ($check->rowCount()) {
        $showVerifyForm = true;
        $acct = $db->prepare("SELECT * FROM userslist WHERE id=?");
        $acct->execute([$id]);
        $zoneUser = $acct->fetch();
        require_once(__ROOT__ . "/Files/Middlewares/tfa/tfa.php");
        $tfa = new GoogleAuthenticator();
        if (!headers_sent()) header('Cache-Control: no-store');
        if (empty($_SESSION['tfa-recover']['secretKey']) || ($_SESSION['tfa-recover']['expiry_at']??'')<=date('Y-m-d H:i:s')
            || (int)($_SESSION['tfa-recover']['userid']??0)!==(int)$id) {
            $_SESSION['tfa-recover']=['userid'=>(int)$id];
            $_SESSION["tfa-recover"]["secretKey"] = $tfa->createSecret();
            $_SESSION["tfa-recover"]["expiry_at"] = createTime(0.00347222222);
        }
        $qrCode = $tfa->getQRCodeGoogleUrl(
            $zoneUser["nick"],
            $_SESSION["tfa-recover"]["secretKey"],
            $serverName
        );
    } else {
        $showEmailForm = true;
    }
} else {
    $showEmailForm = true;
    if (!isset($_SESSION["tfa"]) || $_SESSION["tfa"]["ipAddress"] !== getIP()) {
        load("/login");
    }
    $acct = $db->prepare("SELECT * FROM userslist WHERE id=?");
    $acct->execute([$_SESSION["tfa"]["userid"]]);
    $zoneUser = $acct->fetch();
}
ZONELY_DRAWER_CODE,
    ],
    'if_show_verify_form' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showVerifyForm):
ZONELY_DRAWER_CODE,
    ],
    'value_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($id);
ZONELY_DRAWER_CODE,
    ],
    'value_token' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($token);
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
echo htmlspecialchars($_SESSION['tfa-recover']['secretKey']);
ZONELY_DRAWER_CODE,
    ],
    'csrf_verify_tfarecover_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('verifyTFARecover');
ZONELY_DRAWER_CODE,
    ],
    'elseif_show_email_form' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
elseif ($showEmailForm):
ZONELY_DRAWER_CODE,
    ],
    'csrf_send_tfaemail_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('sendTFAEmail');
ZONELY_DRAWER_CODE,
    ],
    'else_two_factor_recover' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'end_two_factor_recover' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
