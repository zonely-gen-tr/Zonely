<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.appeals/headers/send_location\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_formid_userid_mvcfragmentvars_forms_formscount' => [
        'kind' => 'php',
        'code' => '                    $formId = get("id");
                    $userId = $getAccount["id"];

                    if (!$formId) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.appeals/data/load_appeal_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                        $stmt->execute();
                        $forms = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        $formsCount = $stmt->rowCount();
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.appeals/data/load_appeal_id_forms_formscount\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                        $stmt->execute([$userId, $userId]);
                        $userAppeals = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        $userAppealsCount = $stmt->rowCount();
                    ',
    ],
    'value_formscount' => [
        'kind' => 'echo',
        'code' => ' (int)$formsCount; ',
    ],
    'if_formscount' => [
        'kind' => 'php',
        'code' => 'if ($formsCount > 0): ',
    ],
    'loop_forms_as_form' => [
        'kind' => 'php',
        'code' => 'foreach ($forms as $form): ',
    ],
    'value_form_title' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($form["title"]); ',
    ],
    'value_form_description' => [
        'kind' => 'php',
        'code' => 'echo mvc_plain_description($form["description"]); ',
    ],
    'value_form_id_url' => [
        'kind' => 'php',
        'code' => 'echo (int)$form["id"]; ',
    ],
    'end_forms_as_form' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_formscount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'text_active_application_not_found' => [
        'kind' => 'php',
        'code' => 'echo alertError(_("Aktif müracaat bulunamadı.")); ',
    ],
    'end_formscount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_userappealscount' => [
        'kind' => 'echo',
        'code' => ' (int)$userAppealsCount; ',
    ],
    'if_userappealscount' => [
        'kind' => 'php',
        'code' => 'if ($userAppealsCount > 0): ',
    ],
    'loop_userappeals_as_app' => [
        'kind' => 'php',
        'code' => 'foreach ($userAppeals as $app): ',
    ],
    'prepare_badgeclass_badgetext' => [
        'kind' => 'php',
        'code' => '                                    $badgeClass = \'bg-warning text-dark\';
                                    $badgeText  = _(\'Onay Bekliyor\');

                                    if ($app["status"] === "approved") {
                                        $badgeClass = \'bg-success\';
                                        $badgeText  = _(\'Onaylandı\');
                                    } elseif ($app["status"] === "rejected") {
                                        $badgeClass = \'bg-danger\';
                                        $badgeText  = _(\'Reddedildi\');
                                    }

                                    $collapseId = \'reason_\' . (int)$app["id"];
                                    ',
    ],
    'value_app_title' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($app["title"]); ',
    ],
    'value_app_description' => [
        'kind' => 'php',
        'code' => 'echo mvc_plain_description($app["description"]); ',
    ],
    'value_badgeclass_css_class' => [
        'kind' => 'php',
        'code' => 'echo $badgeClass; ',
    ],
    'value_badgetext' => [
        'kind' => 'php',
        'code' => 'echo $badgeText; ',
    ],
    'if_not_empty_app_reason' => [
        'kind' => 'php',
        'code' => 'if (!empty($app["reason"])): ',
    ],
    'value_collapseid_target' => [
        'kind' => 'php',
        'code' => 'echo $collapseId; ',
    ],
    'value_collapseid_aria_controls' => [
        'kind' => 'php',
        'code' => 'echo $collapseId; ',
    ],
    'value_collapseid_element_id' => [
        'kind' => 'php',
        'code' => 'echo $collapseId; ',
    ],
    'value_app_reason' => [
        'kind' => 'php',
        'code' => 'echo mvc_plain_description($app["reason"]); ',
    ],
    'end_not_empty_app_reason' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_userappeals_as_app' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_userappealscount' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'text_your_application_not_found' => [
        'kind' => 'php',
        'code' => 'echo alertError(_("Başvurunuz bulunamadı.")); ',
    ],
    'end_userappealscount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_form_mvcfragmentvars_questions' => [
        'kind' => 'php',
        'code' => '                    } else {
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.appeals/data/load_appeal_prepare_form_questions\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                        $stmt->execute([$formId]);
                        $form = $stmt->fetch(PDO::FETCH_ASSOC);

                        if (!$form) {
                            echo alertError(_("Form bulunamadı."));
                        } else {
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.appeals/data/load_appeal_question\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                            $stmt->execute([$formId]);
                            $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    ',
    ],
    'value_form_title_primary' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($form["title"]); ',
    ],
    'value_form_description_primary' => [
        'kind' => 'php',
        'code' => 'echo mvc_plain_description($form["description"]); ',
    ],
    'value_form_id_field_value' => [
        'kind' => 'php',
        'code' => 'echo (int)$form["id"]; ',
    ],
    'loop_questions_as_q' => [
        'kind' => 'php',
        'code' => 'foreach ($questions as $q): ',
    ],
    'value_q_question' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($q["question"]); ',
    ],
    'if_q_type_equal_short' => [
        'kind' => 'php',
        'code' => 'if ($q["type"] === "short"): ',
    ],
    'value_q_id_field_name' => [
        'kind' => 'php',
        'code' => 'echo (int)$q["id"]; ',
    ],
    'elseif_q_type_equal_long' => [
        'kind' => 'php',
        'code' => 'elseif ($q["type"] === "long"): ',
    ],
    'value_q_id' => [
        'kind' => 'php',
        'code' => 'echo (int)$q["id"]; ',
    ],
    'elseif_q_type_equal_radio' => [
        'kind' => 'php',
        'code' => 'elseif ($q["type"] === "radio"): ',
    ],
    'loop_q_variables_as_option' => [
        'kind' => 'php',
        'code' => 'foreach (explode(\',\', (string)$q["variables"]) as $option): ',
    ],
    'prepare_opt' => [
        'kind' => 'php',
        'code' => '$opt = trim($option); if ($opt === \'\') continue; ',
    ],
    'prepare_optid' => [
        'kind' => 'php',
        'code' => '$optId = "q_" . (int)$q["id"] . "_" . md5($opt); ',
    ],
    'value_q_id_primary' => [
        'kind' => 'php',
        'code' => 'echo (int)$q["id"]; ',
    ],
    'value_opt_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($opt); ',
    ],
    'value_optid_element_id' => [
        'kind' => 'php',
        'code' => 'echo $optId; ',
    ],
    'value_optid' => [
        'kind' => 'php',
        'code' => 'echo $optId; ',
    ],
    'value_opt' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($opt); ',
    ],
    'end_q_variables_as_option' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'elseif_q_type_equal_checkbox' => [
        'kind' => 'php',
        'code' => 'elseif ($q["type"] === "checkbox"): ',
    ],
    'loop_q_variables_as_option_primary' => [
        'kind' => 'php',
        'code' => 'foreach (explode(\',\', (string)$q["variables"]) as $option): ',
    ],
    'prepare_opt_primary' => [
        'kind' => 'php',
        'code' => '$opt = trim($option); if ($opt === \'\') continue; ',
    ],
    'prepare_optid_primary' => [
        'kind' => 'php',
        'code' => '$optId = "q_" . (int)$q["id"] . "_" . md5($opt); ',
    ],
    'value_q_id_tertiary' => [
        'kind' => 'php',
        'code' => 'echo (int)$q["id"]; ',
    ],
    'value_opt_primary' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($opt); ',
    ],
    'value_optid_primary' => [
        'kind' => 'php',
        'code' => 'echo $optId; ',
    ],
    'value_optid_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $optId; ',
    ],
    'value_opt_tertiary' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($opt); ',
    ],
    'end_q_variables_as_option_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_q_type_equal_short' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_questions_as_q' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'server_logic' => [
        'kind' => 'php',
        'code' => '                        }
                    }
                    ',
    ],
];
