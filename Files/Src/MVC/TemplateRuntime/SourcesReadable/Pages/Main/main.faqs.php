<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';


return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/requests/handle_issue_help\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_fedelol_field_value' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($fedelol ?? \'\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'issueHelp\'); ',
    ],
    'request_action_css_class' => [
        'kind' => 'php',
        'code' => 'echo ((get("action") != "getTopic") && (get("category") != null)) ? \'container-xxl\' : \'\'; ',
    ],
    'request_action' => [
        'kind' => 'php',
        'code' => 'echo ((get("action") == "getAll")) ? \'px-0 px-lg-10\' : \'\'; ',
    ],
    'if_mvc_posted_issuehelp_decide' => [
        'kind' => 'php',
        'code' => 'if (mvc_posted("issueHelp") && $decide > 0): ',
    ],
    'value_broadcasting' => [
        'kind' => 'php',
        'code' => 'echo $broadcasting; ',
    ],
    'prepare_somearray_depthreplace_depthhook_verticalcolor_verticalheader' => [
        'kind' => 'php',
        'code' => '          $someArray = json_decode(str_replace(\'&quot;\', \'"\', (string)$fedelol), true);
          $someArray = is_array($someArray) ? $someArray : [];

          $depth2Replace = [];
          foreach ($someArray as $value) {
            if (!empty($value["addtitle"])) $depth2Replace[] = $value["addtitle"];
          }
          $depth2Hook = implode(", ", $depth2Replace);

          $verticalColor  = "info";
          $verticalHeader = _(\'"\' . $depth2Hook . \\mvc_i18n_label(\'ui_7f733400f93cc2d3\'));
          echo \'<div class="alert zn-help-search-alert d-flex flex-column flex-sm-row p-4 mt-4 mb-5">
                  <div class="d-flex flex-column pe-0 pe-sm-10">
                    <h5 class="mb-1">\' . $verticalHeader . \'</h5>
                  </div>
                </div>\';
        ',
    ],
    'loop_somearray_as_value' => [
        'kind' => 'php',
        'code' => 'foreach ($someArray as $value): ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/load_needle\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_help_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($help->rowCount() > 0): ',
    ],
    'loop_help_as_gettophelpcenter' => [
        'kind' => 'php',
        'code' => 'foreach ($help as $getTophelpcenter): ',
    ],
    'value_gettophelpcenter_id_gettophelpcenter_slug' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["id"] . "/" . $getTophelpcenter["slug"]; ',
    ],
    'value_gettophelpcenter_title' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["title"]; ',
    ],
    'end_help_as_gettophelpcenter' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_help_rowcount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'prepare_verticalcolor_verticalheader_verticalbody' => [
        'kind' => 'php',
        'code' => '                  $verticalColor  = "info";
                  $verticalHeader = _("Aradığın Bulunamadı!");
                  $verticalBody   = _("Sonuçları gözden geçirdiğimizde alakalı metin bulunamadı.");
                  echo \'<div class="alert zn-help-search-alert d-flex flex-column flex-sm-row p-4 mb-2">
                          <div class="d-flex flex-column pe-0 pe-sm-10">
                            <h5 class="mb-1">\' . $verticalHeader . \'</h5>
                            <span class="text-body-secondary">\' . $verticalBody . \'</span>
                          </div>
                        </div>\';
                ',
    ],
    'end_help_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'elseif_mvc_posted_issuehelp_decide_equal' => [
        'kind' => 'php',
        'code' => 'elseif (mvc_posted("issueHelp") && $decide == 0): ',
    ],
    'prepare_verticalcolor_verticalheader_verticalbody_primary' => [
        'kind' => 'php',
        'code' => '        $verticalColor  = "info";
        $verticalHeader = _("Aradığın Bulunamadı!");
        $verticalBody   = _("Sonuçları gözden geçirdiğimizde alakalı metin bulunamadı.");
        echo \'<div class="alert zn-help-search-alert d-flex flex-column flex-sm-row p-4 mt-4 mb-5">
                <div class="d-flex flex-column pe-0 pe-sm-10">
                  <h5 class="mb-1">\' . $verticalHeader . \'</h5>
                  <span class="text-body-secondary">\' . $verticalBody . \'</span>
                </div>
              </div>\';
      ',
    ],
    'else_somearray_as_value' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'if_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'if ((get("action") == "getAll")): ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/load_besthelpcenter\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_besthelpcenter_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($besthelpcenter->rowCount() > 0): ',
    ],
    'loop_besthelpcenter_as_gettophelpcenter' => [
        'kind' => 'php',
        'code' => 'foreach ($besthelpcenter as $getTophelpcenter): ',
    ],
    'value_gettophelpcenter_id_gettophelpcenter_slug_primary' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["id"] . "/" . $getTophelpcenter["slug"]; ',
    ],
    'value_gettophelpcenter_title_primary' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["title"]; ',
    ],
    'end_besthelpcenter_as_gettophelpcenter' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_besthelpcenter_rowcount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'text_no_faqs' => [
        'kind' => 'php',
        'code' => 'echo noDataAlert(
                      _("Sıkça sorulan sorular yok!"),
                      _("Şu anda hiç bir sss yayımlanmamış."),
                      "bg-body-tertiary"
                    ); ',
    ],
    'end_besthelpcenter_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/load_help_topics_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_helptopics_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($helpTopics->rowCount() > 0): ',
    ],
    'loop_helptopics_as_gettophelpcenter' => [
        'kind' => 'php',
        'code' => 'foreach ($helpTopics as $getTophelpcenter): ',
    ],
    'value_gettophelpcenter_slug' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["slug"]; ',
    ],
    'value_gettophelpcenter_image_id_gettophelpcenter_image_type_data_src' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["image_id"] . "." . $getTophelpcenter["image_type"]; ',
    ],
    'value_gettophelpcenter_color' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["color"]; ',
    ],
    'value_gettophelpcenter_name' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["name"]; ',
    ],
    'value_gettophelpcenter_description' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getTophelpcenter["description"]), 250)); ',
    ],
    'end_helptopics_as_gettophelpcenter' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_helptopics_rowcount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'text_no_faq_categories' => [
        'kind' => 'php',
        'code' => 'echo noDataAlert(
                    _("Sıkça sorulan sorular kategorisi yok!"),
                    _("Şu anda hiç bir sss kategorisi yayımlanmamış."),
                    "bg-body-tertiary"
                  ); ',
    ],
    'end_helptopics_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_get_action_equal_gettopic_get_category' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == "getTopic" && get("category")): ',
    ],
    'prepare_mvcfragmentvars_detail' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/load_help_topic\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_gethelptopic_color' => [
        'kind' => 'php',
        'code' => 'echo $getHelpTopic["color"]; ',
    ],
    'value_gethelptopic_name' => [
        'kind' => 'php',
        'code' => 'echo $getHelpTopic["name"]; ',
    ],
    'value_gethelptopic_description' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getHelpTopic["description"]), 250)); ',
    ],
    'prepare_mvcfragmentvars_item' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/load_help_topics_primary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_helptopics_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'if ($helpTopics->rowCount() > 0): ',
    ],
    'loop_helptopics_as_topicitem' => [
        'kind' => 'php',
        'code' => 'foreach ($helpTopics as $topicItem): ',
    ],
    'value_topicitem_slug_url' => [
        'kind' => 'php',
        'code' => 'echo $topicItem["slug"]; ',
    ],
    'value_gethelptopic_name_topicitem_name_css_class' => [
        'kind' => 'php',
        'code' => 'echo ($getHelpTopic["name"] == $topicItem["name"]) ? \'active\' : \'\'; ',
    ],
    'value_topicitem_name' => [
        'kind' => 'php',
        'code' => 'echo $topicItem["name"]; ',
    ],
    'end_helptopics_as_topicitem' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_helptopics_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_state' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/load_help_tertiary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_help_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'if ($help->rowCount() > 0): ',
    ],
    'loop_help_as_gettophelpcenter_primary' => [
        'kind' => 'php',
        'code' => 'foreach ($help as $getTophelpcenter): ',
    ],
    'prepare_views_total_entryfunction' => [
        'kind' => 'php',
        'code' => '                    $views = isset($getTophelpcenter["views"]) ? (int)$getTophelpcenter["views"] : 0;
                    $views = max($views, 1);
                    $total = max($help->rowCount(), 1);
                    $entryFunction = floor(($views * 100) / $total);
                  ',
    ],
    'value_gettophelpcenter_id_gettophelpcenter_slug_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["id"] . "/" . $getTophelpcenter["slug"]; ',
    ],
    'value_gettophelpcenter_title_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getTophelpcenter["title"]; ',
    ],
    'value_gethelptopic_description_primary' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getHelpTopic["description"]), 250)); ',
    ],
    'value_entryfunction' => [
        'kind' => 'echo',
        'code' => ' (int)$entryFunction; ',
    ],
    'value_views' => [
        'kind' => 'echo',
        'code' => ' (int)$views; ',
    ],
    'end_help_as_gettophelpcenter_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_help_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_get_action_equal_checkarticle_get_id' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == "checkArticle" && get("id")): ',
    ],
    'prepare_mvcfragmentvars_content' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/load_help_get_help_article\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_help_rowcount_tertiary' => [
        'kind' => 'php',
        'code' => 'if ($help->rowCount() > 0): ',
    ],
    'if_not_has_cookie_helparticleid' => [
        'kind' => 'php',
        'code' => 'if (!isset($_COOKIE["helpArticleID"])): ',
    ],
    'prepare_mvcfragmentvars_label' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/increment_helpcenter_views\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'end_prepare_mvcfragmentvars_label' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_gethelparticle_topicslug_url' => [
        'kind' => 'php',
        'code' => 'echo $getHelpArticle["topicSlug"]; ',
    ],
    'value_gethelparticle_topiccolor' => [
        'kind' => 'php',
        'code' => 'echo $getHelpArticle["topicColor"]; ',
    ],
    'value_gethelparticle_topicname' => [
        'kind' => 'php',
        'code' => 'echo $getHelpArticle["topicName"]; ',
    ],
    'prepare_mvcfragmentvars_action' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.faqs/data/load_help_other\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_helpother_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($helpOther->rowCount() > 0): ',
    ],
    'loop_helpother_as_other' => [
        'kind' => 'php',
        'code' => 'foreach ($helpOther as $other): ',
    ],
    'value_other_siteid_url' => [
        'kind' => 'php',
        'code' => 'echo $other["siteID"]; ',
    ],
    'value_other_sluging_url' => [
        'kind' => 'php',
        'code' => 'echo $other["sluging"]; ',
    ],
    'value_other_grande' => [
        'kind' => 'php',
        'code' => 'echo $other["grande"]; ',
    ],
    'end_helpother_as_other' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_helpother_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_gethelparticle_topicslug' => [
        'kind' => 'php',
        'code' => 'echo $getHelpArticle["topicSlug"]; ',
    ],
    'value_gethelparticle_topicname_primary' => [
        'kind' => 'php',
        'code' => 'echo $getHelpArticle["topicName"]; ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl' => [
        'kind' => 'php',
        'code' => '                        $uid            = $getHelpArticle[\'userID\'];
                        $avatarDisplay  = getUserAvatar($uid);
                        $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                      ',
    ],
    'value_avatardisplay_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarDisplay) ',
    ],
    'if_not_empty_avatarframeurl' => [
        'kind' => 'php',
        'code' => 'if (!empty($avatarFrameUrl)): ',
    ],
    'value_avatarframeurl_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarFrameUrl) ',
    ],
    'end_not_empty_avatarframeurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_gethelparticle_userid' => [
        'kind' => 'php',
        'code' => 'echo getUserProfileLinkPermed($getHelpArticle["userID"]); ',
    ],
    'value_gethelparticle_updated_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getHelpArticle["updated_at"]); ',
    ],
    'value_gethelparticle_title' => [
        'kind' => 'php',
        'code' => 'echo $getHelpArticle["title"]; ',
    ],
    'value_gethelparticle_content' => [
        'kind' => 'php',
        'code' => 'echo $getHelpArticle["content"]; ',
    ],
    'value_gethelparticle_updated_kick_primary' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getHelpArticle["updated_at"], 2, true); ',
    ],
    'prepare_helpvotes' => [
        'kind' => 'php',
        'code' => '$helpVotes = isset($_COOKIE["helpVotes"]) ? explode(",", $_COOKIE["helpVotes"]) : array(); ',
    ],
    'if_not_has_cookie_helpvotes_not_in_array_gethelparticle' => [
        'kind' => 'php',
        'code' => 'if (!isset($_COOKIE["helpVotes"]) || !in_array($getHelpArticle["id"], $helpVotes)): ',
    ],
    'value_gethelparticle_id_data_id' => [
        'kind' => 'php',
        'code' => 'echo $getHelpArticle["id"]; ',
    ],
    'end_not_has_cookie_helpvotes_not_in_array_gethelparticle' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_action' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_prepare_mvcfragmentvars_action' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_not_has_cookie_helparticleid' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'run_load_primary' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_not_has_cookie_helparticleid' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_help_rowcount_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getsettings_discord_url' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["discord"]; ',
    ],
];
