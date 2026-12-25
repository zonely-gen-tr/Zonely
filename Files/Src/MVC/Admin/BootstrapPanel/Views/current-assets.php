<?php
$adminRoot = __ROOT__ . '/Files/Src/Admin';
$scriptScope = $GLOBALS + [
    'getAccount' => $account,
    'getAdmin' => $account,
    'getSettings' => $settings,
    'db' => $db,
];
$publicDrawers = [];
foreach (require __ROOT__ . '/Files/Src/MVC/Config/endpoints.php' as $entry) {
    if (!empty($entry['drawer']) && !empty($entry['public'])) $publicDrawers[] = $entry['public'];
}
?>
<link rel="stylesheet" href="/Files/Assets/vendor/select2-4.0.13/select2.min.css">
<link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-current-pages.css?v=65">
<script src="/Files/Assets/vendor/feather-icons-4.29.2/feather.min.js"></script>
<script src="/Files/Assets/vendor/bootstrap-5.3.3/bootstrap.bundle.min.js"></script>
<script id="zonely-admin-drawer-endpoints" type="application/json"><?= json_encode($publicDrawers, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?php
echo \mvc_i18n_js_runtime();

\Zonely\MVC\TemplateRuntime\RuntimeContext::queue($adminRoot . '/Navigations/header.php', $adminRoot);
\Zonely\MVC\TemplateRuntime\RuntimeContext::enterPending();
try {
    echo \mvc_theme_plain_script_tag('Scripts/Global/jquery.php', 'default', '', $scriptScope);
    echo '<script src="/Files/Assets/vendor/select2-4.0.13/select2.full.min.js"></script>';
    echo '<script src="/Files/Assets/theme-editor/vendor/sortable.min.js"></script>';
    echo '<script src="/Files/Assets/vendor/lozad-1.14.0/lozad.min.js"></script>';
    echo \mvc_theme_plain_script_tag('Scripts/Navigations/head.php', 'runtime_primary', '', $scriptScope);
    echo \mvc_theme_plain_script_tag('Scripts/Navigations/head.php', 'admin_core_compat', '', $scriptScope);
    echo \mvc_theme_plain_script_tag('Scripts/Navigations/head.php', 'search_primary', '', $scriptScope);
    echo \mvc_theme_plain_script_tag('Scripts/Navigations/scripts.php', 'bootstrap_editor_experience_config', '', $scriptScope);
    foreach ([
        'zonely_native_color_picker', 'zonely_native_datepicker', 'zonely_native_code_editor',
        'zonely_native_calendar', 'admin_vendors', 'admin_table', 'admin_lifecycle', 'admin_drawer',
    ] as $bundle) {
        echo \mvc_theme_plain_script_tag('Scripts/Navigations/header.php', $bundle, '', $scriptScope);
    }
    echo \mvc_theme_plain_script_tag('Scripts/Navigations/scripts.php', 'search_final', '', $scriptScope);
    echo \mvc_theme_plain_script_tag('Scripts/Navigations/scripts.php', 'initialize_detail', '', $scriptScope);
    echo \mvc_theme_plain_script_tag('Scripts/admin-ux.php', 'runtime', '', $scriptScope);
    echo \mvc_theme_plain_script_tag('Scripts/Navigations/scripts.php', 'mvc_spa_runtime', '', $scriptScope);
} finally {
    \Zonely\MVC\TemplateRuntime\RuntimeContext::leave();
}
