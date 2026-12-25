<?php

if (isset($_SESSION["login"])) {
    $deleteuserssesions = $db->prepare("DELETE FROM userssesions WHERE userid = ? AND loginToken = ? AND created_ip = ?");
    $deleteuserssesions->execute(array($getAccount["id"], $_SESSION["login"], getIP()));
    removeCookie("rememberMe");
    session_destroy();
}
