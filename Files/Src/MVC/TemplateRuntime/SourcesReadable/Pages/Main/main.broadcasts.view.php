<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.broadcasts.view/requests/handle_insertbroadcastscomments\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_getbroadcasts_title' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars(_($getBroadcasts["title"] ?? ""), ENT_QUOTES, "UTF-8"); ',
    ],
    'value_avatarurl_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($avatarUrl, ENT_QUOTES, "UTF-8"); ',
    ],
    'value_getbroadcasts_userid_alt_text' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars(getUserName($getBroadcasts["userid"]), ENT_QUOTES, "UTF-8"); ',
    ],
    'if_frameurl' => [
        'kind' => 'php',
        'code' => 'if ($frameUrl): ',
    ],
    'value_frameurl_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($frameUrl, ENT_QUOTES, "UTF-8"); ',
    ],
    'end_frameurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getbroadcasts_userid' => [
        'kind' => 'php',
        'code' => 'echo getUserProfileLinkPermed($getBroadcasts["userid"]); ',
    ],
    'value_getbroadcasts_created_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getBroadcasts["created_at"], 2, true); ',
    ],
    'value_getbroadcasts_views' => [
        'kind' => 'php',
        'code' => 'echo (int)($getBroadcasts["views"] ?? 0); ',
    ],
    'value_commentscount' => [
        'kind' => 'php',
        'code' => 'echo (int)$commentsCount; ',
    ],
    'value_getbroadcasts_image_id_getbroadcasts_image_type_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($getBroadcasts[\'image_id\'] . \'.\' . $getBroadcasts[\'image_type\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getbroadcasts_title_alt_text' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars(_($getBroadcasts["title"] ?? ""), ENT_QUOTES, "UTF-8"); ',
    ],
    'value_otherbottom_css_class' => [
        'kind' => 'php',
        'code' => 'echo !empty($otherBottom) ? \'col-xl-8\' : \'col-xl-12\'; ',
    ],
    'value_getbroadcasts_content' => [
        'kind' => 'php',
        'code' => 'echo $getBroadcasts["content"]; ',
    ],
    'prepare_mvcfragmentvars_showntags_tagname_tagslug_tagname' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.broadcasts.view/data/load_broadcaststags\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

              $broadcaststags->execute([$getBroadcasts["id"]]);

              if ($broadcaststags->rowCount() > 0) {
                $shownTags = [];

                foreach ($broadcaststags as $getBroadcastsTags) {
                  $tagName = trim($getBroadcastsTags["name"] ?? \'\');
                  $tagSlug = trim($getBroadcastsTags["slug"] ?? \'\');

                  if ($tagName === \'\' || in_array($tagName, $shownTags, true)) {
                    continue;
                  }

                  $shownTags[] = $tagName;
                  $safeTagName = htmlspecialchars($tagName, ENT_QUOTES, \'UTF-8\');
                  $safeTagSlug = htmlspecialchars($tagSlug, ENT_QUOTES, \'UTF-8\');

                  if ($safeTagSlug !== \'\') {
                    echo \'<a class="btn btn-sm btn-outline-primary rounded-pill px-3" href="/tag/\' . $safeTagSlug . \'">#\' . $safeTagName . \'</a>\';
                  } else {
                    echo \'<span class="btn btn-sm btn-outline-primary rounded-pill px-3 disabled">#\' . $safeTagName . \'</span>\';
                  }
                }

                if (empty($shownTags)) {
                  echo \'<span class="text-body-secondary">\' . _(\'Etiket belirtilmemiş\') . \'</span>\';
                }
              } else {
                echo \'<span class="text-body-secondary">\' . _(\'Etiket belirtilmemiş\') . \'</span>\';
              }
            ',
    ],
    'value_commentscount_primary' => [
        'kind' => 'php',
        'code' => 'echo (int)$commentsCount; ',
    ],
    'if_getsettings_commentscheck_equal_getbroadcasts_commentscheck_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["commentscheck"] == 1 && $getBroadcasts["commentscheck"] == 1): ',
    ],
    'if_broadcastscomments_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($broadcastscomments->rowCount() > 0): ',
    ],
    'loop_broadcastscomments_as_getbroadcastscomments' => [
        'kind' => 'php',
        'code' => 'foreach ($broadcastscomments as $getBroadcastsComments): ',
    ],
    'prepare_cuid_avatardisplay_avatarframeurl' => [
        'kind' => 'php',
        'code' => '                    $cuid            = $getBroadcastsComments["userid"];
                    $avatarDisplay  = getUserAvatar($cuid);
                    $avatarFrameUrl = getUserAvatarFrameUrl($cuid) ?? \'\';
                  ',
    ],
    'value_avatardisplay_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($avatarDisplay, ENT_QUOTES, "UTF-8"); ',
    ],
    'if_not_empty_avatarframeurl' => [
        'kind' => 'php',
        'code' => 'if (!empty($avatarFrameUrl)): ',
    ],
    'value_avatarframeurl_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($avatarFrameUrl, ENT_QUOTES, "UTF-8"); ',
    ],
    'end_not_empty_avatarframeurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getbroadcastscomments_userid' => [
        'kind' => 'php',
        'code' => 'echo getUserProfileLinkPermed($getBroadcastsComments["userid"]); ',
    ],
    'value_getbroadcastscomments_created_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getBroadcastsComments["created_at"]); ',
    ],
    'value_getbroadcastscomments_message' => [
        'kind' => 'php',
        'code' => 'echo $getBroadcastsComments["message"]; ',
    ],
    'end_broadcastscomments_as_getbroadcastscomments' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_broadcastscomments_rowcount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_broadcastscomments_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])): ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.broadcasts.view/prepare/csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_getcheckissue_contentissue' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["contentIssue"] ?? \'\'; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'insertbroadcastscomments\'); ',
    ],
    'else_has_session_login' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_has_session_login' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_getsettings_commentscheck_equal_getbroadcasts_commentscheck_equal' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_getsettings_commentscheck_equal_getbroadcasts_commentscheck_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_otherbottom' => [
        'kind' => 'php',
        'code' => 'if (!empty($otherBottom)): ',
    ],
    'value_otherbottom' => [
        'kind' => 'php',
        'code' => 'echo count($otherBottom); ',
    ],
    'loop_otherbottom_as_row' => [
        'kind' => 'php',
        'code' => 'foreach ($otherBottom as $row): ',
    ],
    'value_row_id_url' => [
        'kind' => 'php',
        'code' => 'echo (int)$row["id"]; ',
    ],
    'value_row_slug_url' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($row["slug"] ?? "", ENT_QUOTES, "UTF-8"); ',
    ],
    'value_row_image_id_row_image_type_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars(($row[\'image_id\'] ?? \'\') . \'.\' . ($row[\'image_type\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_row_title_alt_text' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars(_($row["title"] ?? ""), ENT_QUOTES, "UTF-8"); ',
    ],
    'value_row_created_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($row["created_at"], 2, true); ',
    ],
    'value_row_title' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars(_($row["title"] ?? ""), ENT_QUOTES, "UTF-8"); ',
    ],
    'end_otherbottom_as_row' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_not_empty_otherbottom' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
