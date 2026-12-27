<?php

if (function_exists('p2_load_ZonelyAdminPageContext')) {
    return \p2_load_ZonelyAdminPageContext();
}

$__p2Unit = 'Files/Src/MVC/Admin/Core/AdminPageContext.php';
return require dirname(__DIR__, 5) . '/Files/Controllers/ControllersAll.php';
