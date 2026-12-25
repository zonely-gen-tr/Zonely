<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$veriablesNotFound = ('<div class="alert alert-dismissible d-flex flex-column flex-sm-row p-2 mb-10" style="background:#363636;"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h4 class="text-white">' . _('Veri bulunamadı!') . '</h4> <span>' . _('Bu bölüme ait veri şu anda kayıtlı değil!') . '</span> </div> </div>');
$veriablesTrue = ('<div class="alert alert-dismissible bg-primary d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Kaydedildi!') . '</h5> <span>' . _('Değişiklikler başarıyla kaydedildi.') . '</span> </div> </div>');
$veriablesInner = ('<div class="alert alert-dismissible bg-primary d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Konuşma başlatıldı!') . '</h5> <span>' . _('Kullanıcıdan mesaj bekleniyor...') . '</span> </div> </div>');
$veriablesMaintenanceForLogin = ('<div class="alert alert-dismissible bg-warning d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Bakım modu aktif!') . '</h5> <span>' . _('Bakım modunda sadece siteye yetkililer erişim sağlayabilir.') . '</span> </div> </div>');
$veriablesSpam = ('<div class="alert alert-dismissible bg-danger d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Spam işlemi tespit edildi!') . '</h5> <span>' . _('Ard arda çok işlem uygulandı. Lütfen tekrar deneyin.') . '</span> </div> </div>');
$veriablesBanned = ('<div class="alert alert-dismissible bg-danger d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Hesabın yasaklanmış!') . '</h5> <span>' . _('Sitemizden bu hesap yasaklanmıştır.') . '</span> </div> </div>');
$veriablesNotTruePassword = ('<div class="alert alert-dismissible bg-warning d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Şifre yanlış!') . '</h5> <span>' . _('Şifre yanlış girildi. Lütfen tekrar deneyin.') . '</span> </div> </div>');
$veriablesWarning = ('<div class="alert alert-dismissible bg-danger d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Hata!') . '</h5> <span>' . _('İşleminizde bir hata oluştu daha sonra tekrar deneyin.') . '</span> </div> </div>');
$veriablesCaptcha = ('<div class="alert alert-dismissible bg-info d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Sen yoksa robot musun') . '!</h5> <span>' . _('Lütfen robot olmadığınızı doğrulayın.') . '</span> </div> </div>');
$veriablesCheckAbalityCredit = ('<div class="alert alert-dismissible bg-warning d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Bütçe Rakam Olmalı!') . '</h5> <span>' . _('Miktarın belirteci kelime dahili olmalıdır.') . '</span> </div> </div>');
$veriablesCheckAbalityCreditNotSend = ('<div class="alert alert-dismissible bg-warning d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-black">' . $getSettings["cashName"] . _(' Gönderim Hatası!') . '</h5> <span>' . _('Kendinize ') . $getSettings["cashName"] . _(' gönderemezsiniz.') . '</span> </div> </div>');
$veriablesCheckAbalityCreditNotSendErrorCURL = ('<div class="alert alert-dismissible bg-warning d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-black">' . _('Yetersiz Bakiye') . '</h5> <span>' . _('Gönderim işlemi için ') . $getSettings["cashName"] . _(' kontrol ediniz.') . '</span> </div> </div>');
$veriablesCheckAbalityCreditNotSendErrorCURLCost = ('<div class="alert alert-dismissible bg-danger d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-black">' . _('Sayı Olmalı!') . '</h5> <span>' . _('Gönderilecek ') . $getSettings["cashName"] . _(' sayısını belirleyin.') . '</span> </div> </div>');

$veriablesSozlesme = ('<div class="alert alert-dismissible bg-info d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Sözleşme Kabulünü Unutma') . '!</h5> <span>' . _('Lütfen sözleşmeleri kabul edin.') . '</span> </div> </div>');

if (isset($_POST["insertMessage"])) {
    if (!$csrf->validate('insertMessage')) {
        load('/view/profile/' . $_GET["id"] . '/chat/open');
    } else if (post("titleMessage") == null || post("contentMessage") == null) {
        $broadcasting = $veriablesNotBlock;
    } else {
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.user/data/create_talk', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.user/data/insert_conversation_message', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.user/prepare/last_talked', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $broadcasting = $veriablesInner;
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.user/data/load_user_mailer_checker', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $userMailerChecker->execute(array($_GET["id"]));
        $getUserMailerChecker = $userMailerChecker->fetch();
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.user/data/create_inbox_primary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $insertNotifications->execute([
            $getAccount["id"],
            emoji(limitText(strip_tags(post("titleMessage")), 10))
                . ' ' . _("konuşması başarıyla") . ' '
                . (
                    !empty($getUserMailerChecker['nick'])
                        ? $getUserMailerChecker['nick']
                        : $getUserMailerChecker['subname'] . ' ' . limitedSubNames(strip_tags($getUserMailerChecker['lastname']), 1)
                )
                . ' ' . _("kullanıcıyla açıldı.") . '',
            '/view/profile/' . $_GET["id"] . '/chat/' . $lastTalked,
            date("Y-m-d H:i:s")
        ]);
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.user/data/create_inbox_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $insertNotifications->execute([
            $_GET["id"],
            emoji(limitText(strip_tags(post("titleMessage")), 10))
                . ' ' . _("isimli konuşma") . ' '
                . (
                    !empty($getAccount['nick'])
                        ? $getAccount['nick']
                        : $getAccount['subname'] . ' ' . limitedSubNames(strip_tags($getAccount['lastname']), 1)
                )
                . ' ' . _("tarafından görüşülmek isteniyor.") . '',
            '/view/profile/' . $_GET["id"] . '/chat/' . $lastTalked,
            date("Y-m-d H:i:s")
        ]);
        echo goDelay(('/view/profile/' . $_GET["id"] . '/chat/' . $lastTalked), 1);
    }
}
