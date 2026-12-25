<?php

return [
    'value_addon_initial_states' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($addonInitialStates, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_addon_meta_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($addonMetaMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "AddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'value_zn_addon_module_current_user' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($znAddonModuleCurrentUser, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_giveaway_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "GiveawayAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_gold_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "GoldAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_domain_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "DomainAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_a_invoice_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "BirFaturaAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_parasut_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "ParasutAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_google_analytics_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "GoogleAnalyticsAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_cloudflare_turnstiles_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "CloudflareTurnstilesAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'value_afk_bot_settings_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($afkBotSettingsUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_afk_bot_settings_save_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($afkBotSettingsSaveUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_afk_bot_service_test_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($afkBotServiceTestUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_tebex_store_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "TebexStoreAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_shopier_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "ShopierAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_discord_webhook_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "DiscordWebhookAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_discord_widget_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "DiscordWidgetAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_roblox_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "RobloxAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_addons_update_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "AddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_google_login_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "GoogleLoginAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_discord_role_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "DiscordRoleAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_license_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "LicenseAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_hosting_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "HostingAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_videos_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "VideosAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_addons_files_addons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Addons", "FilesAddonsUpdateController");
ZONELY_MVC_CODE,
    ],
];
