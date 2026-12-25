<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['supports_supportspresenceavatarsfetch_url'] = mvc_script_normalize((getControllers("Supports", "SupportsPresenceAvatarsFetch")), false);
    $__config['supports_supportscurrentforguest_url'] = mvc_script_normalize((getControllers("Supports", "SupportsCurrentForGuest")), false);
    $__config['supports_supportspresencebeaconguest_url'] = mvc_script_normalize((getControllers("Supports", "SupportsPresenceBeaconGuest")), false);
    $__config['supports_supportspresencebeaconguest_url_primary'] = mvc_script_normalize((getControllers("Supports", "SupportsPresenceBeaconGuest")), false);
    $__config['supports_supportspresencefetch_url'] = mvc_script_normalize((getControllers("Supports", "SupportsPresenceFetch")), false);
    $__config['supports_supportspresencebeaconguest_url_tertiary'] = mvc_script_normalize((getControllers("Supports", "SupportsPresenceBeaconGuest")), false);
    $__config['supports_supportstypingpingguest_url'] = mvc_script_normalize((getControllers("Supports", "SupportsTypingPingGuest")), false);
    $__config['supports_supportspresalesnemessagesfetch_url'] = mvc_script_normalize((getControllers("Supports", "SupportsPreSalesNemessagesFetch")), false);
    $__config['supports_supportsunlockcontroller_url'] = mvc_script_normalize((getControllers("Supports", "SupportsUnlockController")), false);
    $__config['supports_supportsstatuspresalesnemessagesfetch_url'] = mvc_script_normalize((getControllers("Supports", "SupportsStatusPreSalesNemessagesFetch")), false);
    $__config['supports_supportsaddmessagecontroller_url'] = mvc_script_normalize((getControllers("Supports", "SupportsAddMessageController")), false);
    $__config['supports_supportsaddcontroller_url'] = mvc_script_normalize((getControllers("Supports", "SupportsAddController")), false);
    return $__config;
};
