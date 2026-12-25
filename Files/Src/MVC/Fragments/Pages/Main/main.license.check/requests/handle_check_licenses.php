<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");

$csrf = new CSRF('csrf-sessions', 'csrf-token');
$broadcasting = '';
$licenseResults = [];
$__mvcFragmentVars = mvc_fragment('Pages/Main/main.license.check/requests/handle_license_ip', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$licenseAlert = static function ($tone, $title, $body) {
    $allowed = ['primary', 'success', 'warning', 'danger', 'info'];
    $tone = in_array($tone, $allowed, true) ? $tone : 'info';

    return '<div class="alert zn-license-alert alert-' . $tone . ' mb-4">'
        . '<div class="d-flex flex-column">'
        . '<strong class="mb-1">' . $title . '</strong>'
        . '<span>' . $body . '</span>'
        . '</div>'
        . '</div>';
};

if (isset($_POST["checkLicenses"])) {
    if (!$csrf->validate('checkLicenses')) {
        load("/license");
    } else {
        $verificationPassed = true;

        if ((int) $getSettings["turnstileStatus"] === 1) {
            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.license.check/prepare/response_token', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            if ($responseToken === '') {
                $verificationPassed = false;
                $broadcasting = $licenseAlert(
                    'danger',
                    _('Doğrulama Gerekli'),
                    _('Lütfen güvenlik doğrulamasını tamamlayın.')
                );
            } elseif (!verifyTurnstile($responseToken, $getSettings)) {
                $verificationPassed = false;
                $broadcasting = $licenseAlert(
                    'danger',
                    _('Doğrulama Başarısız'),
                    _('Lütfen tekrar deneyin.')
                );
            }
        }

        if ($verificationPassed) {
            if ($searchedLicenseIP === '') {
                $broadcasting = $licenseAlert(
                    'warning',
                    _('Eksik bilgiler!'),
                    _('Lütfen boş alan bırakmayınız.')
                );
            } else {
                $__mvcFragmentVars = mvc_fragment('Pages/Main/main.license.check/data/load_license_stmt', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $licenseStmt->execute([$searchedLicenseIP]);
                $licenseResults = $licenseStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

                if (!$licenseResults) {
                    $broadcasting = $licenseAlert(
                        'info',
                        htmlspecialchars($searchedLicenseIP, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ' ' . _('Sorgusu Bulunamadı!'),
                        _('Görünüşe göre kayıtlarımızda sabit veri bulunamadı.')
                    );
                }
            }
        }
    }
}
