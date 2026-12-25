<?php

return [
    'controller_url_launcher_launcher_config_save_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Launcher", "LauncherConfigSaveController");
ZONELY_MVC_CODE,
    ],
    'value_admin_main_launcher' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo '/Files/Api/launchercontrollers.php?endpoint=LauncherVersionsAPI&zone=VersionListController';
ZONELY_MVC_CODE,
    ],
];
