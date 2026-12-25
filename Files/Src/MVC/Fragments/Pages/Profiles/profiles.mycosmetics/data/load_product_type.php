<?php

$productType = $getLabellastedbuys["productType"];
if ($getLabellastedbuys["gametype"] == 3) {
    $skinData = json_decode($getLabellastedbuys["skin_data"], true);
    if (is_string($skinData)) {
        $skinData = json_decode($skinData, true);
    }

    $selectedProduct = null;

    if (is_array($skinData) && count($skinData) > 0) {
        $selectedProduct = $skinData[0];
    }
}
$expiryRestorerChech = $db->prepare("SELECT * FROM expiries WHERE licenseID = ? AND expiry_at > ? LIMIT 1");
$expiryRestorerChech->execute(array($getLabellastedbuys["lisansID"], date("Y-m-d H:i:s")));
$lastVersion = $db->prepare("SELECT * FROM updates WHERE productid = ? ORDER BY id DESC LIMIT 1");
$lastVersion->execute(array($getLabellastedbuys["urunumunmagazaID"]));
$listLastVersion = $lastVersion->fetch();
if (isset($getLabellastedbuys["totalStart"])) {
    $userTotalStarts = $getLabellastedbuys["totalStart"];
} else {
    $userTotalStarts = 0;
}
$imageStatus = null;
$bodyStatus = null;
$mainStatus = null;
$backgroundStatus = null;
$buttonExpirity = null;
$buttonSuspended = null;
$buttonUpdates = null;
$buttonLicenseSettings = null;

if (in_array($getLabellastedbuys["gametype"], [1, 2, 3])) {
    if ($selectedProduct) {
        if ($getLabellastedbuys["gametype"] == 3) {
            $imageStatus = '<div id="skin_container_' . $getLabellastedbuys["lisansID"] . '"
                                                                                        class="skin-container col-12 d-flex justify-content-center" data-w="320" data-h="360" data-spin="0"
                                                                                        data-skin-url="' . getControllers("Skin", "FullSkin") . '&productid=' . $getLabellastedbuys["urunumunmagazaID"] . '"
                                                                                        style="display:inline-block;">
                                                                                    </div>';
        }
    }
}
