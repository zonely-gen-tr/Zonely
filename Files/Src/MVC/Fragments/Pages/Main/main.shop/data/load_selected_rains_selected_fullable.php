<?php

$selectedRains = $db->prepare("SELECT * FROM updates WHERE productid = ?");
$selectedRains->execute(array($getProducts["urunID"]));
$selectedFullable = 0;
if ($selectedRains->rowCount() > 0) {
    foreach ($selectedRains as $getSelectedRains) {
        $geterFullable = $selectedFullable + $getSelectedRains["downloads"];
    }
}
