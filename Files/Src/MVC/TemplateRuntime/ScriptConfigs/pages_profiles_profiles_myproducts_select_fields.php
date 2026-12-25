<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['products_productsmovecontroller_url'] = mvc_script_normalize((getControllers("Products", "ProductsMoveController")), false);
    $__config['auctions_auctionsminecrafttransfercontroller_url'] = mvc_script_normalize((getControllers("Auctions", "AuctionsMinecraftTransferController")), false);
    $__config['products_productsminecrafttransfercontroller_url'] = mvc_script_normalize((getControllers("Products", "ProductsMinecraftTransferController")), false);
    return $__config;
};
