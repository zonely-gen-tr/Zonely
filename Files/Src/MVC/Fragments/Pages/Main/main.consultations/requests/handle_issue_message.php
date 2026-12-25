<?php

$veriablesNotFound = ('<div class="alert alert-secondary border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h4 class="text-white">' . _('Veri bulunamadı!') . '</h4> <span>' . _('Bu bölüme ait veri şu anda kayıtlı değil!') . '</span> </div> </div>');
$veriablesTrue = ('<div class="alert alert-primary border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Kaydedildi!') . '</h5> <span>' . _('Değişiklikler başarıyla kaydedildi.') . '</span> </div> </div>');
$veriablesNotBlock = ('<div class="alert alert-info border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Eksik bilgiler!') . '</h5> <span>' . _('Lütfen boş alan bırakmayınız.') . '</span> </div> </div>');
$veriablesMaintenanceForLogin = ('<div class="alert alert-warning border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Bakım modu aktif!') . '</h5> <span>' . _('Bakım modunda sadece siteye yetkililer erişim sağlayabilir.') . '</span> </div> </div>');
$veriablesSpam = ('<div class="alert alert-danger border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Spam işlemi tespit edildi!') . '</h5> <span>' . _('Ard arda çok işlem uygulandı. Lütfen tekrar deneyin.') . '</span> </div> </div>');
$veriablesBanned = ('<div class="alert alert-danger border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Hesabın yasaklanmış!') . '</h5> <span>' . _('Sitemizden bu hesap yasaklanmıştır.') . '</span> </div> </div>');
$veriablesNotTruePassword = ('<div class="alert alert-warning border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Şifre yanlış!') . '</h5> <span>' . _('Şifre yanlış girildi. Lütfen tekrar deneyin.') . '</span> </div> </div>');
$veriablesWarning = ('<div class="alert alert-danger border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Hata!') . '</h5> <span>' . _('İşleminizde bir hata oluştu daha sonra tekrar deneyin.') . '</span> </div> </div>');
$veriablesCaptcha = ('<div class="alert alert-info border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Sen yoksa robot musun') . '!</h5> <span>' . _('Lütfen robot olmadığınızı doğrulayın.') . '</span> </div> </div>');
$veriablesCheckAbalityCredit = ('<div class="alert alert-warning border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Bütçe Rakam Olmalı!') . '</h5> <span>' . _('Miktarın belirteci kelime dahili olmalıdır.') . '</span> </div> </div>');
$veriablesCheckAbalityCreditNotSend = ('<div class="alert alert-warning border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . $getSettings["cashName"] . _(' Gönderim Hatası!') . '</h5> <span>' . _('Kendinize ') . $getSettings["cashName"] . _(' gönderemezsiniz.') . '</span> </div> </div>');
$veriablesCheckAbalityCreditNotSendErrorCURL = ('<div class="alert alert-warning border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Yetersiz Bakiye') . '</h5> <span>' . _('Gönderim işlemi için ') . $getSettings["cashName"] . _(' kontrol ediniz.') . '</span> </div> </div>');
$veriablesCheckAbalityCreditNotSendErrorCURLCost = ('<div class="alert alert-danger border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Sayı Olmalı!') . '</h5> <span>' . _('Gönderilecek ') . $getSettings["cashName"] . _(' sayısını belirleyin.') . '</span> </div> </div>');

$veriablesSozlesme = ('<div class="alert alert-info border-0 rounded-3 d-flex flex-column flex-sm-row p-4 mb-4"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">' . _('Sözleşme Kabulünü Unutma') . '!</h5> <span>' . _('Lütfen sözleşmeleri kabul edin.') . '</span> </div> </div>');
if (isset($_POST["issueMessage"])) {
    if (!$csrf->validate('issueMessage')) {
        echo goDelay(('/consultations/' . get("categoryslug") . '/' . get("id") . '/' . get("slug")), 1);
    } else if (post("contentMessage") == null) {
        $broadcastingMessage = $veriablesNotBlock;
    } else {
        $insertIssueMessage = $db->prepare("INSERT INTO consultationsmessages (userid, consultationsid, message, created_at) VALUES (?, ?, ?, ?)");
        $insertIssueMessage->execute(array($getAccount["id"], get("id"), filteredContent($_POST["contentMessage"]), date("Y-m-d H:i:s")));
        $lastInsertIssueMessage = $db->lastInsertId();
        $broadcastingMessage = $veriablesTrue;
        $foreachedForable = $db->prepare("SELECT *, COUNT(userid) as loadPerform FROM consultationsmessages WHERE consultationsid = ?");
        $foreachedForable->execute(array(get("id")));
        if ($getAccount["id"] != $getCheckIssue["userid"]) {
            $insertNotifications = $db->prepare("INSERT INTO notifications (userid, sendID, title, baglanti, created_at) VALUES (?, ?, ?, ?, ?)");
            $insertNotifications->execute([
                1,
                $getCheckIssue["userid"],
                emoji(limitText(strip_tags($getCheckIssue["name"]), 10))
                    . ' ' . _('başlıklı konuya') . ' '
                    . (
                        !empty($getAccount['nick'])
                            ? $getAccount['nick']
                            : $getAccount['subname'] . ' ' . limitedSubNames(strip_tags($getAccount['lastname']), 1)
                    )
                    . ' ' . _('kullanıcı mesaj yazdı.') . '',
                '/consultations/' . get("categoryslug") . '/' . get("id") . '/' . get("slug"),
                date("Y-m-d H:i:s")
            ]);
        }
        if ($foreachedForable->rowCount() > 0) {
            foreach ($foreachedForable as $getForeachedForable) {
                if ($getAccount["id"] != $getForeachedForable["kullaniciID"]) {
                    $insertNotifications = $db->prepare("INSERT INTO notifications (userid, sendID, title, baglanti, created_at) VALUES (?, ?, ?, ?, ?)");
                    $insertNotifications->execute([
                        1,
                        $getForeachedForable["userid"],
                        emoji(limitText(strip_tags($getCheckIssue["name"]), 10))
                            . ' ' . _('başlıklı konuya') . ' '
                            . (
                                !empty($getAccount['nick'])
                                    ? $getAccount['nick']
                                    : $getAccount['subname'] . ' ' . limitedSubNames(strip_tags($getAccount['lastname']), 1)
                            )
                            . ' ' . _('kullanıcı mesaj yazdı.') . '',
                        '/consultations/' . get("categoryslug") . '/' . get("id") . '/' . get("slug"),
                        date("Y-m-d H:i:s")
                    ]);
                }
            }
        }
        $userListener = $db->prepare("SELECT * FROM userslist WHERE id = ?");
        $userListener->execute(array($getAccount["id"]));
        $getUserListener = $userListener->fetch();
        $avatarDisplay = getUserAvatar($getUserListener["id"]);
        $userFormatter = isset($getUserListener["discord_id"])
            ? '<@' . $getUserListener["discord_id"] . '>'
            : (
                !empty($getAccount["nick"])
                    ? $getAccount["nick"]
                    : '**'
                        . $getUserListener["subname"]
                        . ' '
                        . limitedSubNames(strip_tags($getUserListener["lastname"]), 1)
                        . '**'
            );
        $userDisplayName = !empty($getAccount['nick'])
            ? $getAccount['nick']
            : $getUserListener['subname']
                . ' '
                . limitedSubNames(strip_tags($getUserListener['lastname']), 1);
        if ($getSettings["webhookURL"] != '0') {
            $hookObject = json_encode([
                "username" => $userDisplayName,
                "avatar_url" => $avatarDisplay,
                "tts" => false,
                "embeds" => [
                    [
                        "title" => "```Posted in consultations!```",
                        "type" => "rich",
                        "description" => "\n**[User]** • **" . $userFormatter . "**\n\n```👔 [Title] • " . emoji(limitText(strip_tags($getCheckIssue["name"]), 30)) . " \n🎩 [Message] • " . emoji(limitText(strip_tags($_POST["contentMessage"]), 120)) . "```\n",
                        "color" => hexdec("FFE909"),
                        "footer" => [
                            "text" => getProtocol() . ('/consultations/' . get("categoryslug") . '/' . get("id") . '/' . get("slug"))
                        ],
                        "fields" => [
                            [
                                "name" => "**💼 | Link:**",
                                "value" => (getProtocol() . '/consultations/' . get("categoryslug") . '/' . get("id") . '/' . get("slug")),
                                "inline" => false
                            ]
                        ]
                    ]
                ]
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $getSettings["webhookURL"],
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $hookObject,
                CURLOPT_HTTPHEADER => [
                    "Content-Type: application/json"
                ]
            ]);
            $response = curl_exec($ch);
            curl_close($ch);
        }
        echo load('/consultations/' . get("categoryslug") . '/' . get("id") . '/' . get("slug"));
    }
}
