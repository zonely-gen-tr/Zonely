<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.giveaways/requests/handle_joined\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_zgtarget_equal_aways' => [
        'kind' => 'php',
        'code' => 'if ($zgTarget === \'aways\') : ',
    ],
    'if_zgaction_equal_getall' => [
        'kind' => 'php',
        'code' => 'if ($zgAction === \'getAll\') : ',
    ],
    'prepare_statitems' => [
        'kind' => 'php',
        'code' => '                        $statItems = [
                            [\'gift\', $zgStats[\'total_giveaways\'], _(\'Toplam Çekiliş\')],
                            [\'credit-card\', number_format((float)$zgStats[\'distributed_cost\'], 0, \',\', \'.\') . \' TL\', _(\'Dağıtılan Maliyet\')],
                            [\'users\', $zgStats[\'total_organizers\'], _(\'Toplam Düzenleyici\')],
                            [\'user-plus\', $zgStats[\'total_participants\'], _(\'Genel Katılımcı\')],
                            [\'package\', $zgStats[\'total_distributions\'], _(\'Ürün Dağıtımı\')]
                        ];
                        ',
    ],
    'loop_statitems_as_stat' => [
        'kind' => 'php',
        'code' => 'foreach ($statItems as $stat) : ',
    ],
    'value_stat_data_feather' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($stat[0]); ',
    ],
    'value_stat' => [
        'kind' => 'echo',
        'code' => ' (strcasecmp(basename(mvc_tpl_current_theme_root()), "Developer") === 0 && $stat[0] === "credit-card")
            ? ((float)$zgStats["distributed_cost"] > 0 ? znGiveawayEsc(formatPrice((float)$zgStats["distributed_cost"])) : "—")
            : znGiveawayEsc($stat[1]); ',
    ],
    'value_stat_primary' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($stat[2]); ',
    ],
    'end_statitems_as_stat' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'if_zggiveaways' => [
        'kind' => 'php',
        'code' => 'if ($zgGiveaways) : ',
    ],
    'loop_zggiveaways_as_giveaway' => [
        'kind' => 'php',
        'code' => 'foreach ($zgGiveaways as $giveaway) : ',
    ],
    'prepare_status_countdownenabled' => [
        'kind' => 'php',
        'code' => '                        $status = znGiveawayStatus($giveaway, $zgNow);
                        $countdownEnabled = (int)($giveaway[\'durationType\'] ?? 0) !== 2 &&
                            $status[\'countdown_target\'] !== \'\';
                        ',
    ],
    'value_giveaway_wazid_url' => [
        'kind' => 'echo',
        'code' => ' (int)$giveaway[\'wazID\']; ',
    ],
    'value_giveaway_image_data_src' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($giveaway[\'image\'] ?? \'\'); ',
    ],
    'value_giveaway_image_type_data_src' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($giveaway[\'image_type\'] ?? \'\'); ',
    ],
    'value_giveaway_name_alt_text' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($giveaway[\'name\'] ?? \'\'); ',
    ],
    'value_status_key_css_class' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($status[\'key\']); ',
    ],
    'value_status_label' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($status[\'label\']); ',
    ],
    'value_giveaway_participant_count' => [
        'kind' => 'echo',
        'code' => ' (int)($giveaway[\'participant_count\'] ?? 0); ',
    ],
    'value_giveaway_limitedusers' => [
        'kind' => 'echo',
        'code' => ' (int)($giveaway[\'limitedUsers\'] ?? 0); ',
    ],
    'value_giveaway_name' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($giveaway[\'name\'] ?? \'\'); ',
    ],
    'value_giveaway_description' => [
        'kind' => 'echo',
        'code' => ' emoji(limitText(strip_tags((string)($giveaway[\'description\'] ?? \'\')), 150)); ',
    ],
    'value_giveaway_winner_count' => [
        'kind' => 'echo',
        'code' => ' (int)($giveaway[\'winner_count\'] ?? 0); ',
    ],
    'if_countdownenabled' => [
        'kind' => 'php',
        'code' => 'if ($countdownEnabled) : ',
    ],
    'value_status_countdown_mpay_data_mpay' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($status[\'countdown_mode\']); ',
    ],
    'value_status_countdown_target_data_target' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($status[\'countdown_target\']); ',
    ],
    'value_status_countdown_target_status_countdown_mpay' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc(znGiveawayInitialCountdown($status[\'countdown_target\'], $status[\'countdown_mode\'])); ',
    ],
    'elseif_status_key_equal_ended' => [
        'kind' => 'php',
        'code' => 'elseif ($status[\'key\'] === \'ended\') : ',
    ],
    'end_countdownenabled' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_zggiveaways_as_giveaway' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_zggiveaways' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'text_giveaway_not_found' => [
        'kind' => 'echo',
        'code' => ' znGiveawayAlert(\'info\', _(\'Çekiliş Bulunamadı!\'), _(\'Şu anda aktif çekilişimiz bulunmamaktadır.\')); ',
    ],
    'end_zggiveaways' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_zgpastgiveaways' => [
        'kind' => 'php',
        'code' => 'if ($zgPastGiveaways) : ',
    ],
    'loop_zgpastgiveaways_as_giveaway' => [
        'kind' => 'php',
        'code' => 'foreach ($zgPastGiveaways as $giveaway) : ',
    ],
    'prepare_hookid_pastproducts_pastwinners_pasttotalvalue_meta' => [
        'kind' => 'php',
        'code' => '                        $hookId = (string)$giveaway[\'wazID\'];
                        $pastProducts = $zgPastProductsByHook[$hookId] ?? [];
                        $pastWinners = $zgPastWinnersByHook[$hookId] ?? [];
                        $pastTotalValue = 0;
                        foreach ($pastProducts as $productRow) {
                            $meta = znGiveawayPrizeMeta($productRow, $zgPastCatalog, $getSettings);
                            $pastTotalValue += (float)$meta[\'total_value\'];
                        }
                        ',
    ],
    'value_giveaway_image' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($giveaway[\'image\'] ?? \'\'); ',
    ],
    'value_giveaway_image_type' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($giveaway[\'image_type\'] ?? \'\'); ',
    ],
    'value_giveaway_name_primary' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($giveaway[\'name\'] ?? \'\'); ',
    ],
    'value_giveaway_name_tertiary' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($giveaway[\'name\'] ?? \'\'); ',
    ],
    'value_giveaway_description_primary' => [
        'kind' => 'echo',
        'code' => ' emoji(limitText(strip_tags((string)($giveaway[\'description\'] ?? \'\')), 120)); ',
    ],
    'value_giveaway_participant_count_primary' => [
        'kind' => 'echo',
        'code' => ' (int)($giveaway[\'participant_count\'] ?? 0); ',
    ],
    'value_giveaway_winner_count_primary' => [
        'kind' => 'echo',
        'code' => ' (int)($giveaway[\'winner_count\'] ?? 0); ',
    ],
    'value_pasttotalvalue' => [
        'kind' => 'echo',
        'code' => ' strcasecmp(basename(mvc_tpl_current_theme_root()), "Developer") === 0
            ? znGiveawayEsc(formatPrice((float)$pastTotalValue))
            : znGiveawayEsc(number_format($pastTotalValue, 0, \',\', \'.\')); ',
    ],
    'if_pastwinners' => [
        'kind' => 'php',
        'code' => 'if ($pastWinners) : ',
    ],
    'loop_pastwinners_as_winner' => [
        'kind' => 'php',
        'code' => 'foreach (array_slice($pastWinners, 0, 8) as $winner) : ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl' => [
        'kind' => 'php',
        'code' => '                                                        $uid = (int)$winner[\'userid\'];
                                                        $avatarDisplay = getUserAvatar($uid);
                                                        $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                                                        ',
    ],
    'value_uid_user_id' => [
        'kind' => 'echo',
        'code' => ' $uid; ',
    ],
    'value_avatardisplay_data_src' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($avatarDisplay); ',
    ],
    'if_avatarframeurl_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($avatarFrameUrl !== \'\') : ',
    ],
    'value_avatarframeurl_data_src' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($avatarFrameUrl); ',
    ],
    'end_avatarframeurl_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_pastwinners_as_winner' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_pastwinners' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_giveaway_wazid' => [
        'kind' => 'echo',
        'code' => ' (int)$giveaway[\'wazID\']; ',
    ],
    'end_zgpastgiveaways_as_giveaway' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_zgpastgiveaways' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'text_past_giveaway_not_found' => [
        'kind' => 'echo',
        'code' => ' znGiveawayAlert(\'info\', _(\'Geçmiş Çekiliş Bulunamadı!\'), _(\'Sonlanmış çekiliş bulunmamaktadır.\')); ',
    ],
    'end_zgpastgiveaways' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_zgaction_equal_listener_zgid_zgdetail' => [
        'kind' => 'php',
        'code' => 'elseif ($zgAction === \'listener\' && $zgId > 0 && $zgDetail) : ',
    ],
    'prepare_detailstatus_participantcount_chanceint_chancewinner' => [
        'kind' => 'php',
        'code' => '            $detailStatus = znGiveawayStatus($zgDetail, $zgNow);
            $participantCount = count($zgDetailParticipants);
            $chanceInt = $participantCount > 0
                ? ((int)($zgDetail[\'limitedUsers\'] ?? 0) / $participantCount)
                : 0;
            $chanceWinner = $chanceInt > 100 ? 50 : floor($chanceInt * 100) / 100;
            ',
    ],
    'value_zgdetail_image_data_src' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($zgDetail[\'image\'] ?? \'\'); ',
    ],
    'value_zgdetail_image_type_data_src' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($zgDetail[\'image_type\'] ?? \'\'); ',
    ],
    'value_zgdetail_name_alt_text' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($zgDetail[\'name\'] ?? \'\'); ',
    ],
    'value_detailstatus_key_css_class' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($detailStatus[\'key\']); ',
    ],
    'value_detailstatus_label' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($detailStatus[\'label\']); ',
    ],
    'value_participantcount' => [
        'kind' => 'echo',
        'code' => ' $participantCount; ',
    ],
    'value_zgdetail_limitedusers' => [
        'kind' => 'echo',
        'code' => ' (int)($zgDetail[\'limitedUsers\'] ?? 0); ',
    ],
    'value_zgdetail_name' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($zgDetail[\'name\'] ?? \'\'); ',
    ],
    'if_detailstatus_countdown_target_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($detailStatus[\'countdown_target\'] !== \'\') : ',
    ],
    'value_detailstatus_countdown_mpay_data_mpay' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($detailStatus[\'countdown_mode\']); ',
    ],
    'value_detailstatus_countdown_target_data_target' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($detailStatus[\'countdown_target\']); ',
    ],
    'value_detailstatus_countdown_target_detailstatus_countdown_mpay' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc(znGiveawayInitialCountdown($detailStatus[\'countdown_target\'], $detailStatus[\'countdown_mode\'])); ',
    ],
    'else_detailstatus_countdown_target_not_equal' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_detailstatus_countdown_target_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_zgbroadcasting' => [
        'kind' => 'echo',
        'code' => ' $zgBroadcasting; ',
    ],
    'value_zgjoined_css_class' => [
        'kind' => 'echo',
        'code' => ' strcasecmp(basename(mvc_tpl_current_theme_root()), "Developer") === 0
            ? ((!$zgJoined || $detailStatus["key"] === "ended") ? " active" : "")
            : ($zgJoined ? "" : "active"); ',
    ],
    'if_detailstatus_key_not_equal_ended' => [
        'kind' => 'php',
        'code' => 'if ($detailStatus[\'key\'] !== \'ended\') : ',
    ],
    'value_zgjoined' => [
        'kind' => 'echo',
        'code' => ' $zgJoined ? (strcasecmp(basename(mvc_tpl_current_theme_root()), "Developer") === 0 ? " active" : "active") : ""; ',
    ],
    'end_detailstatus_key_not_equal_ended' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_detailstatus_key_equal_active' => [
        'kind' => 'php',
        'code' => 'if ($detailStatus[\'key\'] === \'active\') : ',
    ],
    'end_detailstatus_key_equal_active' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_detailstatus_key_equal_ended' => [
        'kind' => 'php',
        'code' => 'if ($detailStatus[\'key\'] === \'ended\') : ',
    ],
    'end_detailstatus_key_equal_ended' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_zgjoined_primary' => [
        'kind' => 'echo',
        'code' => ' strcasecmp(basename(mvc_tpl_current_theme_root()), "Developer") === 0
            ? ((!$zgJoined || $detailStatus["key"] === "ended") ? " show active" : "")
            : ($zgJoined ? "" : "show active"); ',
    ],
    'value_zgdetail_description' => [
        'kind' => 'echo',
        'code' => ' $zgDetail[\'description\']; ',
    ],
    'if_zgdetailproducts' => [
        'kind' => 'php',
        'code' => 'if ($zgDetailProducts) : ',
    ],
    'loop_zgdetailproducts_as_productrow' => [
        'kind' => 'php',
        'code' => 'foreach ($zgDetailProducts as $productRow) : ',
    ],
    'prepare_meta_productwinners' => [
        'kind' => 'php',
        'code' => '                                        $meta = znGiveawayPrizeMeta($productRow, $zgDetailCatalog, $getSettings);
                                        $productWinners = $zgWinnersByProduct[(string)$productRow[\'id\']] ?? [];
                                        ',
    ],
    'if_meta_image_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($meta[\'image\'] !== \'\') : ',
    ],
    'value_meta_image_data_src' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($meta[\'image\']); ',
    ],
    'else_meta_image_not_equal' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_meta_icon_data_feather' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($meta[\'icon\']); ',
    ],
    'end_meta_image_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_meta_title' => [
        'kind' => 'echo',
        'code' => ' $meta[\'title\']; ',
    ],
    'value_meta_description' => [
        'kind' => 'echo',
        'code' => ' $meta[\'description\']; ',
    ],
    'value_meta_winners' => [
        'kind' => 'echo',
        'code' => ' (int)$meta[\'winners\']; ',
    ],
    'if_meta_show_value' => [
        'kind' => 'php',
        'code' => 'if ($meta[\'show_value\']) : ',
    ],
    'value_meta_total_value' => [
        'kind' => 'echo',
        'code' => ' strcasecmp(basename(mvc_tpl_current_theme_root()), "Developer") === 0
            ? znGiveawayEsc(formatPrice((float)$meta[\'total_value\']))
            : znGiveawayEsc(number_format((float)$meta[\'total_value\'], 0, \',\', \'.\')); ',
    ],
    'end_meta_show_value' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productwinners' => [
        'kind' => 'php',
        'code' => 'if ($productWinners) : ',
    ],
    'loop_productwinners_as_winner' => [
        'kind' => 'php',
        'code' => 'foreach ($productWinners as $winner) : ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl_primary' => [
        'kind' => 'php',
        'code' => '                                                                $uid = (int)$winner[\'user_id\'];
                                                                $avatarDisplay = getUserAvatar($uid);
                                                                $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                                                                ',
    ],
    'value_uid' => [
        'kind' => 'echo',
        'code' => ' $uid; ',
    ],
    'value_avatardisplay' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($avatarDisplay); ',
    ],
    'if_avatarframeurl_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($avatarFrameUrl !== \'\') : ',
    ],
    'value_avatarframeurl' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($avatarFrameUrl); ',
    ],
    'end_avatarframeurl_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_productwinners_as_winner' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_productwinners' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_productwinners' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_zgdetailproducts_as_productrow' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_zgdetailproducts' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'text_reward_not_found' => [
        'kind' => 'echo',
        'code' => ' znGiveawayAlert(\'info\', _(\'Ödül Bulunamadı!\'), _(\'Bu çekilişe henüz ödül eklenmemiş.\')); ',
    ],
    'end_zgdetailproducts' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_detailstatus_key_not_equal_ended_primary' => [
        'kind' => 'php',
        'code' => 'if ($detailStatus[\'key\'] !== \'ended\') : ',
    ],
    'value_zgjoined_tertiary' => [
        'kind' => 'echo',
        'code' => ' $zgJoined ? (strcasecmp(basename(mvc_tpl_current_theme_root()), "Developer") === 0 ? " show active" : "show active") : ""; ',
    ],
    'if_detailstatus_key_equal_upcoming' => [
        'kind' => 'php',
        'code' => 'if ($detailStatus[\'key\'] === \'upcoming\') : ',
    ],
    'text_giveaway_starts_soon' => [
        'kind' => 'echo',
        'code' => ' znGiveawayAlert(\'info\', _(\'Çekiliş Çok Yakında Başlayacak!\'), _(\'Başlangıç zamanını üst bölümden takip edebilirsiniz.\')); ',
    ],
    'elseif_not_zgloggedin' => [
        'kind' => 'php',
        'code' => 'elseif (!$zgLoggedIn) : ',
    ],
    'text_sign_in_required' => [
        'kind' => 'echo',
        'code' => ' znGiveawayAlert(\'danger\', _(\'Giriş Yapılmalı!\'), _(\'Çekilişe katılmak için hesabınıza giriş yapmalısınız.\')); ',
    ],
    'elseif_zgcurrentdiscordid_equal' => [
        'kind' => 'php',
        'code' => 'elseif ($zgCurrentDiscordId === \'\') : ',
    ],
    'text_discord_account_must_be_linked' => [
        'kind' => 'echo',
        'code' => ' znGiveawayAlert(\'warning\', _(\'Discord Hesabı Eşlenmeli!\'), _(\'Sunucu katılım şartlarını kontrol etmek için Discord hesabınızı eşleyin.\')); ',
    ],
    'else_detailstatus_key_equal_upcoming' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'if_zgjoined' => [
        'kind' => 'php',
        'code' => 'if ($zgJoined) : ',
    ],
    'text_giveaway_joined' => [
        'kind' => 'echo',
        'code' => ' znGiveawayAlert(\'success\', _(\'Çekilişe Katıldın!\'), _(\'Katılımınız kayıtlı. Sonuçlar açıklandığında kazananlar bölümünden kontrol edebilirsiniz.\')); ',
    ],
    'end_zgjoined' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_zgservers' => [
        'kind' => 'php',
        'code' => 'if ($zgServers) : ',
    ],
    'loop_zgservers_as_server' => [
        'kind' => 'php',
        'code' => 'foreach ($zgServers as $server) : ',
    ],
    'prepare_serverid_serverurl_serverjoined' => [
        'kind' => 'php',
        'code' => '                                                $serverId = trim((string)($server[\'discord_id\'] ?? \'\'));
                                                $serverUrl = trim((string)($server[\'discord_url\'] ?? \'\'));
                                                $serverJoined = $serverId !== \'\' && (int)($zgDiscordStates[$serverId] ?? 0) === 1;
                                                ',
    ],
    'value_serverid_data_guild_id' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($serverId); ',
    ],
    'if_serverjoined' => [
        'kind' => 'php',
        'code' => 'if ($serverJoined) : ',
    ],
    'elseif_serverurl_not_equal' => [
        'kind' => 'php',
        'code' => 'elseif ($serverUrl !== \'\') : ',
    ],
    'value_serverurl_url' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($serverUrl); ',
    ],
    'end_serverjoined' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_zgservers_as_server' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_zgservers' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_zgjoined' => [
        'kind' => 'php',
        'code' => 'if (!$zgJoined) : ',
    ],
    'if_has_recaptcha_is_object_recaptcha_method_exists_recaptcha' => [
        'kind' => 'php',
        'code' => 'if (isset($reCAPTCHA) && is_object($reCAPTCHA) && method_exists($reCAPTCHA, \'getHtml\')) : ',
    ],
    'value_recaptcha' => [
        'kind' => 'echo',
        'code' => ' $reCAPTCHA->getHtml(); ',
    ],
    'end_has_recaptcha_is_object_recaptcha_method_exists_recaptcha' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'echo',
        'code' => ' $csrf->input(\'joined\'); ',
    ],
    'end_not_zgjoined' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_detailstatus_key_equal_upcoming' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_detailstatus_key_not_equal_ended_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_detailstatus_key_equal_active_primary' => [
        'kind' => 'php',
        'code' => 'if ($detailStatus[\'key\'] === \'active\') : ',
    ],
    'loop_zgdetailparticipants_as_participant' => [
        'kind' => 'php',
        'code' => 'foreach ($zgDetailParticipants as $participant) : ',
    ],
    'prepare_uid' => [
        'kind' => 'php',
        'code' => '$uid = (int)$participant[\'user_id\']; ',
    ],
    'value_uid_primary' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkPermed($uid); ',
    ],
    'value_participant_joined_kick' => [
        'kind' => 'echo',
        'code' => ' convertTime($participant[\'joined_at\']); ',
    ],
    'end_zgdetailparticipants_as_participant' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_detailstatus_key_equal_active_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_detailstatus_key_equal_ended_primary' => [
        'kind' => 'php',
        'code' => 'if ($detailStatus[\'key\'] === \'ended\') : ',
    ],
    'if_zgdetailwinners' => [
        'kind' => 'php',
        'code' => 'if ($zgDetailWinners) : ',
    ],
    'loop_zgdetailwinners_as_winner' => [
        'kind' => 'php',
        'code' => 'foreach ($zgDetailWinners as $winner) : ',
    ],
    'prepare_uid_productid_winnerprize' => [
        'kind' => 'php',
        'code' => '                                                    $uid = (int)$winner[\'user_id\'];
                                                    $productId = (string)($winner[\'productDelivery\'] ?? \'\');
                                                    $winnerPrize = null;
                                                    foreach ($zgDetailProducts as $productRow) {
                                                        if ((string)$productRow[\'id\'] === $productId) {
                                                            $winnerPrize = znGiveawayPrizeMeta($productRow, $zgDetailCatalog, $getSettings);
                                                            break;
                                                        }
                                                    }
                                                    ',
    ],
    'value_uid_tertiary' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkPermed($uid); ',
    ],
    'value_winnerprize_title' => [
        'kind' => 'echo',
        'code' => ' $winnerPrize ? $winnerPrize[\'title\'] : \'-\'; ',
    ],
    'value_winner_joined_kick' => [
        'kind' => 'echo',
        'code' => ' convertTime($winner[\'joined_at\']); ',
    ],
    'end_zgdetailwinners_as_winner' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_zgdetailwinners' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'text_winner_not_found' => [
        'kind' => 'echo',
        'code' => ' znGiveawayAlert(\'info\', _(\'Kazanan Bulunamadı!\'), _(\'Bu çekiliş için kazanan kaydı bulunmuyor.\')); ',
    ],
    'end_zgdetailwinners' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_detailstatus_key_equal_ended_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_detailstatus_label_primary' => [
        'kind' => 'echo',
        'code' => ' znGiveawayEsc($detailStatus[\'label\']); ',
    ],
    'value_zgdetailwinnercount' => [
        'kind' => 'echo',
        'code' => ' (int)$zgDetailWinnerCount; ',
    ],
    'value_participantcount_primary' => [
        'kind' => 'echo',
        'code' => ' $participantCount; ',
    ],
    'value_zgdetail_limitedusers_primary' => [
        'kind' => 'echo',
        'code' => ' (int)($zgDetail[\'limitedUsers\'] ?? 0); ',
    ],
    'value_zgjoined_chancewinner' => [
        'kind' => 'echo',
        'code' => ' $zgJoined ? znGiveawayEsc($chanceWinner . \'%\') : \'-\'; ',
    ],
    'else_zgaction_equal_getall' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load(\'/404\'); ',
    ],
    'end_zgaction_equal_getall' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_zgtarget_equal_aways' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_primary' => [
        'kind' => 'php',
        'code' => 'load(\'/404\'); ',
    ],
    'end_zgtarget_equal_aways' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
