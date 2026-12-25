<?php

$listedMain = $db->prepare("SELECT R.*, R.created_at as yazisTarihi, R.userid as kullaniciID, P.*, A.subname, A.lastname, A.discord_id, A.avatar, A.avatar_background_type, A.avatar_background, A.google_avatar FROM reviews R INNER JOIN userslist A ON A.id = R.userid INNER JOIN products P ON P.id = R.productid WHERE P.id = ? ORDER BY R.created_at DESC");
$listedMain->execute(array($getProducts["urunID"]));
