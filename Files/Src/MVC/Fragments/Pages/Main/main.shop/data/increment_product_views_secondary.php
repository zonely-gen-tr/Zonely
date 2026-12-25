<?php

if (!isset($_COOKIE['forkDownloasd-' . $getProducts["urunID"]])) {
    $downloadViews = $db->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
    $downloadViews->execute(array($getProducts["urunID"]));
    setcookie(('forkDownloasd-' . $getProducts["urunID"]), $getProducts["urunID"]);
}
