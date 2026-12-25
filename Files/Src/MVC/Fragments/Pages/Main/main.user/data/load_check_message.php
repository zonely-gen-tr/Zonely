<?php

$checkMessage = $db->prepare("SELECT * FROM talk WHERE id = ?");
$checkMessage->execute(array($_GET["messageID"]));
$getCheckMessage = $checkMessage->fetch();
$checkCreator = $db->prepare("SELECT * FROM userslist WHERE id = ?");
$checkCreator->execute(array($getCheckMessage["senderID"]));
$getCheckCreator = $checkCreator->fetch();
if ($getCheckMessage["goatID"] != $_GET["id"]) {
    load('/view/profile/' . $_GET["id"]);
}
if ($getAccount["id"] === $getCheckMessage["senderID"]) {
} else if ($getAccount["id"] === $getCheckMessage["goatID"]) {
} else {
    load('/view/profile/' . $_GET["id"]);
}
