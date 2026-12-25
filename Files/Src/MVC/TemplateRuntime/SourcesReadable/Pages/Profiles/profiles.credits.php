<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';


return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.credits/helpers/define_zonely_credit_plain_number\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'run_if_get' => [
        'kind' => 'php',
        'code' => 'if (get("action") == \'send\') {
    echo \'<div class="page d-flex flex-row flex-column-fluid"><div class="wrapper d-flex flex-column flex-row-fluid" id="zonely_wrapper">\';
}
',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Profiles/profiles.credits.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'value_directpurchaseenabled_data_direct_enabled' => [
        'kind' => 'php',
        'code' => 'echo $directPurchaseEnabled ? \'1\' : \'0\'; ',
    ],
    'value_currentcreditbalance_data_current_balance' => [
        'kind' => 'php',
        'code' => 'echo number_format($currentCreditBalance, 2, \'.\', \'\'); ',
    ],
    'value_creditcashname_data_cash_name' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($creditCashName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_get_action_equal_charge_get_action_equal' => [
        'kind' => 'php',
        'code' => 'if (get("action") == \'charge\' || get("action") == \'pay\' || get("action") == \'alert\') : ',
    ],
    'prepare_action_result_step' => [
        'kind' => 'php',
        'code' => '                $action = (string)get("action");
                $result = (string)get("result");

                $step = 1;
                if ($action === \'pay\') $step = 2;
                if ($action === \'alert\') $step = 3;

                $step1Class = ($step > 1) ? \'bg-success\' : \'bg-primary\';
                $step2Class = ($step > 2) ? \'bg-success\' : (($step === 2) ? \'bg-primary\' : \'bg-secondary\');
                $step3Class = ($step === 3 && $result === \'success\') ? \'bg-success\' : (($step === 3) ? \'bg-primary\' : \'bg-secondary\');

                $progress = ($step === 1) ? 33 : (($step === 2) ? 66 : 100);
                ',
    ],
    'end_get_action_equal_charge_get_action_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_creditcashname' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($creditCashName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_currentcreditbalance' => [
        'kind' => 'php',
        'code' => 'echo zonelyCreditPlainNumber($currentCreditBalance); ',
    ],
    'value_creditcashname_primary' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($creditCashName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_get_target_equal_credit' => [
        'kind' => 'php',
        'code' => 'if (get("target") == \'credit\') : ',
    ],
    'if_get_action_equal_charge' => [
        'kind' => 'php',
        'code' => 'if (get("action") == \'charge\') : ',
    ],
    'if_getaccount_email_not_equal_your_email_com_getaccount' => [
        'kind' => 'php',
        'code' => 'if ($getAccount["email"] != "your@email.com" && $getAccount["email"] != "guncelle@gmail.com") : ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.credits/prepare/csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_currentcreditbalance_primary' => [
        'kind' => 'php',
        'code' => 'echo zonelyCreditPlainNumber($currentCreditBalance); ',
    ],
    'value_creditcashname_tertiary' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($creditCashName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'run_if_alerterror' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$creditNotices = [];
$creditNoticePrefix = trim(mvc_i18n_label('ui_9721ab3c238f1d11')) . ' ' . $creditCashName
    . ' ' . trim(mvc_i18n_label('ui_32ef2ef9e3483fb3'));

if ((int)($getSettings['cashback'] ?? 0) !== 0) {
    $creditNotices[] = $creditNoticePrefix . $getSettings['cashback'] . ' ' . $creditCashName . ' ' . _('iadesi.');
}
if ((int)($getSettings['creditbonus'] ?? 0) !== 0) {
    $creditNotices[] = $creditNoticePrefix . $getSettings['creditbonus'] . ' ' . _('ek') . ' ' . $creditCashName . ' ' . _('bonusu.');
}

if ($creditNotices !== []):
?>
<div class="credit-load-notices w-100">
    <div class="alert alert-info d-flex align-items-start gap-2 rounded-3 px-3 py-3 mb-2">
        <svg class="flex-shrink-0 mt-1" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/>
        </svg>
        <div class="text-break">
            <?php foreach ($creditNotices as $creditNotice): ?>
                <div><?= mvc_e($creditNotice) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif;
ZONELY_MVC_CODE,
    ],
    'if_retrypaymentid' => [
        'kind' => 'php',
        'code' => 'if ($retryPaymentId > 0): ',
    ],
    'value_retrypaymentid_field_value' => [
        'kind' => 'php',
        'code' => 'echo (int)$retryPaymentId; ',
    ],
    'end_retrypaymentid' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'text_upload' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["cashName"] . _(\' Yükle\'); ',
    ],
    'if_not_has_credit' => [
        'kind' => 'php',
        'code' => 'if (!isset($credit)) : ',
    ],
    'text_amount_to_load' => [
        'kind' => 'php',
        'code' => 'echo _(\'Yüklenecek \') . $getSettings["cashName"]; ',
    ],
    'value_credit_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)$credit, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_credit' => [
        'kind' => 'php',
        'code' => 'echo isset($credit) ? \'disabled\' : \'\'; ',
    ],
    'text_credit_amount_placeholder' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["cashName"] . _(\' girin\'); ',
    ],
    'value_creditminpay' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)$creditMinPay, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_creditmaxpay' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)$creditMaxPay, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'else_not_has_credit' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_credit_primary' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)$credit, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_has_credit' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_creditpresetamounts' => [
        'kind' => 'php',
        'code' => 'if (!empty($creditPresetAmounts)): ',
    ],
    'loop_creditpresetamounts_as_presetamount' => [
        'kind' => 'php',
        'code' => 'foreach ($creditPresetAmounts as $presetAmount): ',
    ],
    'value_presetamount_data_amount' => [
        'kind' => 'php',
        'code' => 'echo (int)$presetAmount; ',
    ],
    'value_presetamount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$presetLabel = class_exists('ZonelyDisplayCurrency')
    ? ZonelyDisplayCurrency::format($presetAmount, $creditCashName)
    : trim(zonelyCreditPlainNumber($presetAmount) . ' ' . $creditCashName);
echo htmlspecialchars($presetLabel, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    // Older theme templates still render this block after the complete preset label.
    'value_creditcashname_alternate' => [
        'kind' => 'php',
        'code' => '',
    ],
    'end_creditpresetamounts_as_presetamount' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_not_empty_creditpresetamounts' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_creditcashname_detail' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($creditCashName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_creditcashname_item' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($creditCashName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_creditcashname_state' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($creditCashName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_creditid' => [
        'kind' => 'php',
        'code' => 'if ((int)$creditid > 0) : ',
    ],
    'value_creditid_field_value' => [
        'kind' => 'php',
        'code' => 'echo (int)$creditid; ',
    ],
    'end_creditid' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.credits/data/load_payment\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                                                    foreach ($stmt as $opt) :
                                                        if (($opt[\'apiID\'] ?? \'\') === \'manuel\') {
                                                            $manualPaymentItemsForCredit[(int)$opt[\'id\']] = zonelyManualPaymentItemsForCredit($opt[\'variables\'] ?? \'\');
                                                        }
                                                    ',
    ],
    'value_opt_id_field_value' => [
        'kind' => 'php',
        'code' => 'echo (int)$opt[\'id\']; ',
    ],
    'value_opt_apiid_data_slug' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($opt[\'apiID\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_opt_emailrequirednotice_data_email_required_notice' => [
        'kind' => 'php',
        'code' => 'echo (int)($opt[\'emailRequiredNotice\'] ?? 0); ',
    ],
    'value_opt_title' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($opt[\'title\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_run_alerterror' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'prepare_subnamevalue' => [
        'kind' => 'php',
        'code' => '                                        $subnameValue = ($getAccount[\'realsubname\'] === \'0\') ? \'\' : $getAccount[\'realsubname\'];
                                        ',
    ],
    'if_billing_information_enabled' => [
        'kind' => 'php',
        'code' => 'if (class_exists("ZonelyBilling") && ZonelyBilling::enabled($getSettings ?? [])): echo ZonelyBilling::formFields("checkout", ZonelyBilling::accountValues($db, $getAccount, (array)($getUserInfo ?? [])));',
    ],
    'else_billing_information_enabled' => ['kind' => 'php', 'code' => 'else:'],
    'end_billing_information_enabled' => ['kind' => 'php', 'code' => 'endif;'],
    'render_paytr_contact_fields' => [
        'kind' => 'php',
        'code' => 'if (class_exists("ZonelyBilling") && !ZonelyBilling::enabled($getSettings ?? []) && array_intersect(["paytr", "paytr_eft"], array_column((array)$stmt, "apiID"))) echo ZonelyBilling::formFields("paytr-member", ZonelyBilling::accountValues($db, $getAccount, (array)($getUserInfo ?? [])));',
    ],
    'value_subnamevalue_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($subnameValue, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getaccount_lastname_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)$getAccount["lastname"], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getuserinfo_tcno_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'tcno\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getuserinfo_phone_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'phone\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getuserinfo_adress_getuserinfo_address' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'adress\'] ?? $getUserInfo[\'address\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getuserinfo_city_getuserinfo_district_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'city\'] ?? $getUserInfo[\'district\'] ?? $getUserInfo[\'ilce\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getuserinfo_state_getuserinfo_province_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'state\'] ?? $getUserInfo[\'province\'] ?? $getUserInfo[\'il\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getuserinfo_postal_cpay_getuserinfo_postcpay_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'postal_code\'] ?? $getUserInfo[\'postcode\'] ?? $getUserInfo[\'zip\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_getsettings_phonecheck_equal' => [
        'kind' => 'php',
        'code' => 'if (false): ',
    ],
    'value_getuserinfo_phone' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'phone\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_getsettings_phonecheck_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_dtcheck_equal' => [
        'kind' => 'php',
        'code' => 'if (false): ',
    ],
    'end_getsettings_dtcheck_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_addresscheck_equal' => [
        'kind' => 'php',
        'code' => 'if (false): ',
    ],
    'value_getuserinfo_adress' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'adress\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_getsettings_addresscheck_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_tccheck_equal' => [
        'kind' => 'php',
        'code' => 'if (false): ',
    ],
    'value_getuserinfo_tcno' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($getUserInfo[\'tcno\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_getsettings_tccheck_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'insertCredit\'); ',
    ],
    'else_getaccount_email_not_equal_your_email_com_getaccount' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'text_email_update_required_for_top_up' => [
        'kind' => 'php',
        'code' => 'echo alertError($getSettings["cashName"] . _(" yüklemek için e-posta adresinizi güncellemeniz gerekmektedir.")); ',
    ],
    'end_getaccount_email_not_equal_your_email_com_getaccount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_get_action_equal_alert' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == \'alert\') : ',
    ],
    'if_get_result_equal_success' => [
        'kind' => 'php',
        'code' => 'if (get("result") == \'success\') : ',
    ],
    'elseif_get_result_equal_unsuccess' => [
        'kind' => 'php',
        'code' => 'elseif (get("result") == \'unsuccess\') : ',
    ],
    'else_get_result_equal_success' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_get_result_equal_success' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_get_action_equal_pay' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == "pay") : ',
    ],
    'run_switch_get' => [
        'kind' => 'php',
        'code' => 'switch (get("api")):
                        case \'paytr\': ',
    ],
    'if_has_session_paytr_iframe_token' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["PAYTR_IFRAME_TOKEN"])) : ',
    ],
    'value_session_paytr_iframe_token_source' => [
        'kind' => 'php',
        'code' => 'echo $_SESSION["PAYTR_IFRAME_TOKEN"]; ',
    ],
    'run_unset' => [
        'kind' => 'php',
        'code' => 'unset($_SESSION["PAYTR_IFRAME_TOKEN"]); ',
    ],
    'else_has_session_paytr_iframe_token' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_primary' => [
        'kind' => 'php',
        'code' => 'load("/credit/load"); ',
    ],
    'end_has_session_paytr_iframe_token' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'server_logic' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_primary' => [
        'kind' => 'php',
        'code' => '                        case \'paytr_eft\': ',
    ],
    'if_has_session_paytr_iframe_token_primary' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["PAYTR_IFRAME_TOKEN"])) : ',
    ],
    'value_session_paytr_iframe_token' => [
        'kind' => 'php',
        'code' => 'echo $_SESSION["PAYTR_IFRAME_TOKEN"]; ',
    ],
    'run_unset_primary' => [
        'kind' => 'php',
        'code' => 'unset($_SESSION["PAYTR_IFRAME_TOKEN"]); ',
    ],
    'else_has_session_paytr_iframe_token_primary' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_tertiary' => [
        'kind' => 'php',
        'code' => 'load("/credit/load"); ',
    ],
    'end_has_session_paytr_iframe_token_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'server_logic_tertiary' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_alternate' => [
        'kind' => 'php',
        'code' => '                        case \'shopier\': ',
    ],
    'server_logic_detail' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_item' => [
        'kind' => 'php',
        'code' => '                        case \'shopinext\': ',
    ],
    'server_logic_state' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_content' => [
        'kind' => 'php',
        'code' => '                        case \'tebex\': ',
    ],
    'server_logic_label' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_action' => [
        'kind' => 'php',
        'code' => '                        case \'paypal\': ',
    ],
    'server_logic_result' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_fallback' => [
        'kind' => 'php',
        'code' => '                        case \'iyzico\': ',
    ],
    'server_logic_next' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_additional' => [
        'kind' => 'php',
        'code' => '                        case \'payui\': ',
    ],
    'server_logic_extended' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_final' => [
        'kind' => 'php',
        'code' => '                        case \'stripe\': ',
    ],
    'server_logic_current' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_active' => [
        'kind' => 'php',
        'code' => '                        case \'weepay\': ',
    ],
    'server_logic_default' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_header' => [
        'kind' => 'php',
        'code' => '                        case \'mercadopago\': ',
    ],
    'server_logic_body' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_footer' => [
        'kind' => 'php',
        'code' => '                        case \'paymentwall\': ',
    ],
    'server_logic_link' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_title' => [
        'kind' => 'php',
        'code' => '                        case \'mollie\': ',
    ],
    'server_logic_message' => [
        'kind' => 'php',
        'code' => 'break; ',
    ],
    'server_logic_status' => [
        'kind' => 'php',
        'code' => '                        default: ',
    ],
    'run_load_alternate' => [
        'kind' => 'php',
        'code' => 'load("/credit/load"); ',
    ],
    'server_logic_value' => [
        'kind' => 'php',
        'code' => 'endswitch; ',
    ],
    'else_get_action_equal_charge' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_detail' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_get_action_equal_charge' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_get_target_equal_credit' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_item' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_get_target_equal_credit' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_if_get_primary' => [
        'kind' => 'php',
        'code' => 'if (get("action") == \'send\') {
    echo \'</div></div>\';
}
',
    ],
];
