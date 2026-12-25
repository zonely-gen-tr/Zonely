<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$advertisingListUrl = getControllers("Advertising", "AdvertisingPublicListController");
$advertisingPurchaseUrl = getControllers("Advertising", "AdvertisingPurchaseController");
$advertisingUpdateUrl = getControllers("Advertising", "AdvertisingUserCampaignUpdateController");
$advertisingLoggedIn = isset($getAccount['id']) && (int) $getAccount['id'] > 0;
