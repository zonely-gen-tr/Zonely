<?php

if (isset($_POST['updateDownloadsIssue-' . $getListenerForksForeached["forkID"]])) {
    if (!isset($_COOKIE['forkDownload-' . $getListenerForksForeached["forkID"]])) {
        $downloadViews = $db->prepare("UPDATE forks SET downloadList = downloadList + 1 WHERE id = ?");
        $downloadViews->execute(array($getListenerForksForeached["forkID"]));
        setcookie(('forkDownload-' . $getListenerForksForeached["forkID"]), $getListenerForksForeached["forkID"]);
    }

    load($getListenerForksForeached["forkURL"]);
}
