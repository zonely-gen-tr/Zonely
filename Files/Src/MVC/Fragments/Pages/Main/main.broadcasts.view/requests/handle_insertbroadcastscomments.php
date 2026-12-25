<?php

$__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/set_utf8mb4_connection', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/load_broadcasts', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$broadcasts->execute([get("id")]);
$getBroadcasts = $broadcasts->fetch();

if (!$getBroadcasts || $broadcasts->rowCount() <= 0) {
    load("/404");
    exit;
}

$currentId = (int) $getBroadcasts["id"];

if (!isset($_COOKIE["broadcastsID"]) || (int) $_COOKIE["broadcastsID"] !== $currentId) {
    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/increment_broadcast_views', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    $updateBroadcasts->execute([$currentId]);
    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/cookies/update_cookie', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);
}
$__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/load_broadcastscomments', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$broadcastscomments->execute([$currentId, 1]);
$__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/count_broadcastscomments', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$commentsCountStmt->execute([$currentId, 1]);
$commentsCount = (int) ($commentsCountStmt->fetch(PDO::FETCH_ASSOC)["c"] ?? 0);

$uid = $getBroadcasts["userid"];
$avatarUrl = getUserAvatar($uid);
$frameUrl = getUserAvatarFrameUrl($uid) ?: '';

$broadcasting = '';

if (isset($_POST["insertbroadcastscomments"])) {
    require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
    $csrf = new CSRF('csrf-sessions', 'csrf-token');

    $veriablesTrue = '<div class="alert alert-dismissible bg-primary d-flex flex-column flex-sm-row p-5 mb-10"><div class="d-flex flex-column pe-0 pe-sm-10"><h5 class="mb-1 text-black">' . _('Mesajın Yetkili Onayında!') . '</h5><span>' . _('Yorumun en kısa sürede bir yetkili tarafından onaylanarak herkese açık hale getirilecektir.') . '</span></div></div>';
    $veriablesInner = '<div class="alert alert-dismissible bg-primary d-flex flex-column flex-sm-row p-5 mb-10"><div class="d-flex flex-column pe-0 pe-sm-10"><h5 class="mb-1 text-black">' . _('Mesaj Gönderildi!') . '</h5><span>' . _('Yorumun başarıyla gönderilmeye tabi tutulmuştur.') . '</span></div></div>';
    $veriablesNotBlock = '<div class="alert alert-dismissible bg-light-info d-flex flex-column flex-sm-row p-5 mb-10"><div class="d-flex flex-column pe-0 pe-sm-10"><h5 class="mb-1 text-black">' . _('Eksik bilgiler!') . '</h5><span>' . _('Lütfen boş alan bırakmayınız.') . '</span></div></div>';

    if (!$csrf->validate('insertbroadcastscomments')) {
        load('/broadcast/' . $getBroadcasts["id"] . '/' . $getBroadcasts["slug"]);
        exit;
    }

    if (post("message") == null) {
        $broadcasting = $veriablesNotBlock;
    } else {
        if (getMergedPermissionsCheck($getAccount["id"], "support") == true) {
            $status = 1;
            $broadcasting = $veriablesInner;
        } else {
            $status = 0;
            $broadcasting = $veriablesTrue;
        }
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/create_broadcastscomment', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/insert_broadcast_comment', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/load_stmt_webhook', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $stmtWebhook->execute(["broadcasts_message_send"]);
        $getStmtWebhook = $stmtWebhook->fetch();

        $title = $getBroadcasts["title"];
        if ($stmtWebhook->rowCount() > 0) {
            $dataJson = $getStmtWebhook["data"];
            $dataJson = preg_replace('/\x{FEFF}/u', '', $dataJson);
            $dataJson = html_entity_decode($dataJson, ENT_QUOTES | ENT_HTML5);
            $dataJson = stripslashes($dataJson);
            $dataJson = trim($dataJson);
            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/prepare/placeholders', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $processedJson = str_replace(array_keys($placeholders), array_values($placeholders), $dataJson);
            $payload = json_decode($processedJson, true);
            $payload["username"] = $getStmtWebhook["botName"];
            $payload["avatar_url"] = $getStmtWebhook["botAvatar"];
            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/prepare/ch', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/http/enable_webhook_post', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/http/set_webhook_json_headers', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/http/enable_webhook_response', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/http/set_webhook_payload', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/http/send_webhook_request', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/http/close_webhook_request', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);
        }

        echo goDelay(('/broadcast/' . $getBroadcasts["id"] . '/' . $getBroadcasts["slug"]), 2);
        exit;
    }
}
$__mvcFragmentVars = mvc_fragment('Pages/Main/main.broadcasts.view/data/load_other_bottom_stmt', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$otherBottomStmt->execute([$currentId]);
$otherBottom = $otherBottomStmt->fetchAll(PDO::FETCH_ASSOC);
