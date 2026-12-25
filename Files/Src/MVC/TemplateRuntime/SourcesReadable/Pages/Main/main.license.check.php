<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.license.check/requests/handle_check_licenses\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_broadcasting' => [
        'kind' => 'php',
        'code' => 'echo $broadcasting; ',
    ],
    'if_not_empty_getsettings_uptimeurl' => [
        'kind' => 'php',
        'code' => 'if (!empty($getSettings["uptimeURL"])): ',
    ],
    'value_getsettings_uptimeurl_url' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($getSettings["uptimeURL"], ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'end_not_empty_getsettings_uptimeurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_searchedlicenseip_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($searchedLicenseIP, ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'if_getsettings_turnstilestatus_equal' => [
        'kind' => 'php',
        'code' => '\\p2_load_ZonelyPrivacy(); if (\\ZonelyPrivacy::turnstileKey($getSettings) !== ""): ',
    ],
    'value_getsettings_turnstilesitekey_data_sitekey' => [
        'kind' => 'php',
        'code' => 'echo \\ZonelyPrivacy::h(\\ZonelyPrivacy::turnstileKey($getSettings)); ',
    ],
    'end_getsettings_turnstilestatus_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'checkLicenses\'); ',
    ],
    'if_licenseresults' => [
        'kind' => 'php',
        'code' => 'if ($licenseResults): ',
    ],
    'loop_licenseresults_as_license' => [
        'kind' => 'php',
        'code' => 'foreach ($licenseResults as $license): ',
    ],
    'prepare_accountid_avatardisplay_displayname_isactive_latestversion' => [
        'kind' => 'php',
        'code' => '                                            $accountID = null;
                                            $avatarDisplay = \'\';
                                            $displayName = \'\';
                                            $isActive = (string)$license["suspendStatus"] === \'0\';
                                            $latestVersion = trim((string)($license["latestVersion"] ?? \'\'));
                                            ',
    ],
    'text_active_data_license_search_text' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars(
                                                    mb_strtolower(
                                                        $displayName . \' \' .
                                                        (string)$license["productName"] . \' \' .
                                                        $latestVersion . \' \' .
                                                        ($isActive ? _(\'Aktif\') : _(\'Askıda\'))
                                                    ),
                                                    ENT_QUOTES | ENT_SUBSTITUTE,
                                                    \'UTF-8\'
                                                ); ',
    ],
    'value_avatardisplay_data_src' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($avatarDisplay, ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'value_displayname_alt_text' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($displayName, ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'value_displayname' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($displayName, ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'value_license_license_id' => [
        'kind' => 'php',
        'code' => 'echo 0; ',
    ],
    'value_license_productname' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($license["productName"] ?? \'\', ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'if_latestversion_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($latestVersion !== \'\'): ',
    ],
    'value_latestversion' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($latestVersion, ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'end_latestversion_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_isactive_css_class' => [
        'kind' => 'php',
        'code' => 'echo $isActive ? \'is-active\' : \'is-suspended\'; ',
    ],
    'value_isactive_data_feather' => [
        'kind' => 'php',
        'code' => 'echo $isActive ? \'check-circle\' : \'pause-circle\'; ',
    ],
    'text_active' => [
        'kind' => 'php',
        'code' => 'echo $isActive ? _(\'Aktif\') : _(\'Askıda\'); ',
    ],
    'value_license_created_at' => [
        'kind' => 'php',
        'code' => 'echo \'\'; ',
    ],
    'end_licenseresults_as_license' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_licenseresults' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
