<?php

return [
    'if_get_settings_header_bg' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSettings["headerBg"]):
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["headerBg"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["headerBgType"];
ZONELY_MVC_CODE,
    ],
    'end_if_admin_head' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_themes_array_header_settings_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($themesArray["headerSettings"] == 1):
ZONELY_MVC_CODE,
    ],
    'if_themes_array_user_header_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($themesArray["userHeader"] == 1):
ZONELY_MVC_CODE,
    ],
    'else_admin_head' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_admin_head_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_head_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'if_themes_array_user_header_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($themesArray["userHeader"] == 0):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_head_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_head_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_empty_get_settings_lightthemes_bg_empty_get_settings_lightthemes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($getSettings["lightthemesBg"]) && !empty($getSettings["lightthemesBgType"])):
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["lightthemesBg"]);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["lightthemesBgType"]);
ZONELY_MVC_CODE,
    ],
    'end_if_admin_head_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_empty_get_settings_themes_bg_empty_get_settings_themes_bg_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($getSettings["themesBg"]) && !empty($getSettings["themesBgType"])):
ZONELY_MVC_CODE,
    ],
    'value_get_settings_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["themesBg"]);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSettings["themesBgType"]);
ZONELY_MVC_CODE,
    ],
    'end_if_admin_head_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_ingame' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$ingame = isset($addons['ingame']) ? (int)$addons['ingame'] : 0;
  $game   = strtolower(trim((string)($addons['game'] ?? '')));

  $ctaGames = ['csgo', 'rust', 'arksurvival', 'garrysmod', 'unturned'];

  if ($ingame === 1 && in_array($game, $ctaGames, true)) :
ZONELY_MVC_CODE,
    ],
    'end_if_admin_head_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["css"];
ZONELY_MVC_CODE,
    ],
];
