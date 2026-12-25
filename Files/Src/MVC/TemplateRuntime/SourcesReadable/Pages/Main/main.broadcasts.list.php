<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.broadcasts.list/data/load_broadcasts\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_broadcasts_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($broadcasts->rowCount() > 0) : ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.broadcasts.list/data/load_cat_rows\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'loop_broadcasts_as_getbroadcasts' => [
        'kind' => 'php',
        'code' => 'foreach ($broadcasts as $getBroadcasts) : ',
    ],
    'prepare_rawtimeout_isscheduled_timeoutts_mvcfragmentvars_catid' => [
        'kind' => 'php',
        'code' => '                    $rawTimeout  = isset($getBroadcasts[\'date_timeout\']) ? trim((string)$getBroadcasts[\'date_timeout\']) : \'\';
                    $isScheduled = ($rawTimeout !== \'\' && $rawTimeout !== \'0000-00-00\' && $rawTimeout !== \'0000-00-00 00:00:00\');

                    if ($isScheduled) {
                      $timeoutTs = strtotime($rawTimeout);
                      if ($timeoutTs !== false && $timeoutTs > time()) {
                        continue;
                      }
                    }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.broadcasts.list/data/load_broadcasts_comments\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $broadcastsComments->execute([(int)$getBroadcasts["id"], 1]);
                    $getBroadcasts["comments_count"] = $broadcastsComments->rowCount();

                    $catId = (int)($getBroadcasts["category"] ?? 0);
                    $cat   = $catId && isset($catMap[$catId]) ? $catMap[$catId] : null;
                    ',
    ],
    'value_getbroadcasts_image_id_getbroadcasts_image_type_data_src' => [
        'kind' => 'echo',
        'code' => ' $getBroadcasts[\'image_id\'] . \'.\' . htmlspecialchars($getBroadcasts[\'image_type\']) ',
    ],
    'value_getbroadcasts_title_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getBroadcasts[\'title\']) ',
    ],
    'if_cat' => [
        'kind' => 'php',
        'code' => 'if ($cat): ',
    ],
    'value_cat_color' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cat[\'color\'] ?: \'#9b42c2\') ',
    ],
    'value_cat_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cat[\'name\']) ',
    ],
    'end_cat' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getbroadcasts_views' => [
        'kind' => 'echo',
        'code' => ' (int)$getBroadcasts["views"]; ',
    ],
    'value_getbroadcasts_created_kick' => [
        'kind' => 'echo',
        'code' => ' convertTime($getBroadcasts["created_at"], 2); ',
    ],
    'value_getbroadcasts_title' => [
        'kind' => 'echo',
        'code' => ' _($getBroadcasts["title"]); ',
    ],
    'value_getbroadcasts_content' => [
        'kind' => 'echo',
        'code' => ' emoji(limitText(strip_tags($getBroadcasts["content"]), 60)); ',
    ],
    'value_veyra_broadcast_excerpt' => [
        'kind' => 'echo',
        'code' => ' mvc_e(mb_strimwidth(trim(html_entity_decode(strip_tags((string)$getBroadcasts["content"]), ENT_QUOTES | ENT_HTML5, "UTF-8")), 0, 145, "…", "UTF-8")); ',
    ],
    'value_getbroadcasts_id_url' => [
        'kind' => 'echo',
        'code' => ' (int)$getBroadcasts["id"]; ',
    ],
    'value_getbroadcasts_slug_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getBroadcasts["slug"]) ',
    ],
    'end_broadcasts_as_getbroadcasts' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'text_no_announcements' => [
        'kind' => 'php',
        'code' => 'echo noDataAlert(
                    _("Duyuru yok!"),
                    _("Şu anda hiç bir duyuru yayımlanmamış."),
                    "bg-light-danger"
                  ); ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
