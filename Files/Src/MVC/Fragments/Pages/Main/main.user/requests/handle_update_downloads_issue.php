<?php

require_once __DIR__ . '/../../../../../I18n/Runtime.php';

if (isset($_POST['updateDownloadsIssue'])) {
    $checkers = $db->prepare("UPDATE talk SET checkType = ? WHERE id = ?");
    $checkers->execute(array(1, $_GET["messageID"]));

    $userMailerChecker = $db->prepare("SELECT * FROM userslist WHERE id = ?");
    $userMailerChecker->execute(array($_GET["id"]));
    $getUserMailerChecker = $userMailerChecker->fetch();
    $insertNotifications = $db->prepare("INSERT INTO inbox (sendID, title, baglanti, created_at) VALUES (?, ?, ?, ?)");
    $insertNotifications->execute(array($getAccount["id"], (emoji(limitText(strip_tags($getCheckMessage["title"]), 10)) . ' ' . _("isimli konuşma") . \mvc_i18n_label('ui_1d5feeef01a3797c')), ('/view/profile/' . $_GET["id"] . '/chat/' . $_GET["messageID"]), date("Y-m-d H:i:s")));
    $insertNotifications = $db->prepare("INSERT INTO inbox (sendID, title, baglanti, created_at) VALUES (?, ?, ?, ?)");
    $insertNotifications->execute(array($_GET["id"], (emoji(limitText(strip_tags($getCheckMessage["title"]), 10)) . ' ' . _("isimli konuşma") . \mvc_i18n_label('ui_1d5feeef01a3797c')), ('/view/profile/' . $_GET["id"] . '/chat/' . $_GET["messageID"]), date("Y-m-d H:i:s")));
    load('/view/profile/' . $_GET["id"] . '/chat/' . $_GET["messageID"]);
}
