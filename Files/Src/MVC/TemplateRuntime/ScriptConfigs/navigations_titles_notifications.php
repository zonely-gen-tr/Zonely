<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_seotitle'] = mvc_script_normalize((json_encode($seoTitle, JSON_UNESCAPED_UNICODE)), true);
    $__config['marqueeenabled'] = mvc_script_normalize(($marqueeEnabled ? 'true' : 'false'), true);
    $__config['globalcontrolsrow_title_notification_enabled'] = mvc_script_normalize((zseo_bool($globalControlsRow['title_notification_enabled'] ?? false) ? 'true' : 'false'), true);
    $__config['globalcontrolsrow_favicon_badge_enabled'] = mvc_script_normalize((zseo_bool($globalControlsRow['favicon_badge_enabled'] ?? false) ? 'true' : 'false'), true);
    $__config['globalcontrolsrow_favicon_badge_poll'] = mvc_script_normalize((zseo_bool($globalControlsRow['favicon_badge_poll'] ?? false) ? 'true' : 'false'), true);
    $__config['globalcontrolsrow_title_marquee_speed'] = mvc_script_normalize((max(200, min(3000, (int)($globalControlsRow['title_marquee_speed'] ?? 900)))), true);
    $__config['json_output_content'] = mvc_script_normalize((json_encode((string)($globalControlsRow['title_marquee_separator'] ?? ' • '), JSON_UNESCAPED_UNICODE)), true);
    $__config['json_faviconabs'] = mvc_script_normalize((json_encode($faviconAbs, JSON_UNESCAPED_UNICODE)), true);
    return $__config;
};
