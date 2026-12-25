<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.goldbanks/prepare/csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Profiles/profiles.goldbanks.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'prepare_decpayd_units_checked_i' => [
        'kind' => 'php',
        'code' => 'if (!isset($getAccount[\'id\'])) {
    load(\'/404\');
}

if (!function_exists(\'zonelyGoldEsc\')) {
    function zonelyGoldEsc($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, \'UTF-8\');
    }
}

if (!function_exists(\'zonelyGoldDecode\')) {
    function zonelyGoldDecode($value): array
    {
        if (is_array($value)) return $value;
        $decoded = json_decode((string)$value, true);
        if (is_string($decoded)) $decoded = json_decode($decoded, true);
        return is_array($decoded) ? $decoded : [];
    }
}

if (!function_exists(\'zonelyGoldDuration\')) {
    function zonelyGoldDuration(int $seconds): string
    {
        if ($seconds <= 0) return \'Loading...\';
        $units = [
            [29030400, _(\'yıl\')],
            [2419200, _(\'ay\')],
            [604800, _(\'hafta\')],
            [86400, _(\'gün\')],
            [3600, _(\'saat\')],
            [60, _(\'dakika\')],
            [1, _(\'saniye\')],
        ];
        foreach ($units as [$size, $label]) {
            if ($seconds >= $size) return (string)round($seconds / $size) . \' \' . $label;
        }
        return $seconds . \' \' . _(\'saniye\');
    }
}

if (!function_exists(\'zonelyGoldStarSvg\')) {
    function zonelyGoldStarSvg(): string
    {
        return \'<span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M11.1359 4.48359C11.5216 3.82132 12.4784 3.82132 12.8641 4.48359L15.011 8.16962C15.1523 8.41222 15.3891 8.58425 15.6635 8.64367L19.8326 9.54646C20.5816 9.70867 20.8773 10.6186 20.3666 11.1901L17.5244 14.371C17.3374 14.5803 17.2469 14.8587 17.2752 15.138L17.7049 19.382C17.7821 20.1445 17.0081 20.7069 16.3067 20.3978L12.4032 18.6777C12.1463 18.5645 11.8537 18.5645 11.5968 18.6777L7.69326 20.3978C6.99192 20.7069 6.21789 20.1445 6.2951 19.382L6.7248 15.138C6.75308 14.8587 6.66264 14.5803 6.47558 14.371L3.63339 11.1901C3.12273 10.6186 3.41838 9.70867 4.16744 9.54646L8.3365 8.64367C8.61089 8.58425 8.84767 8.41222 8.98897 8.16962L11.1359 4.48359Z" fill="currentColor"></path></svg></span>\';
    }
}

if (!function_exists(\'zonelyGoldRenderRating\')) {
    function zonelyGoldRenderRating(int $positive, int $negative): void
    {
        $checked = 0;
        if ($positive > 0 || $negative > 0) {
            $checked = $positive > $negative ? 5 : ($positive < $negative ? 1 : 0);
        }
        echo \'<div class="rating">\';
        for ($i = 1; $i <= 5; $i++) {
            echo \'<div class="rating-label\' . ($i <= $checked ? \' checked\' : \'\') . \'">\' . zonelyGoldStarSvg() . \'</div>\';
        }
        echo \'</div>\';
    }
}

if (!function_exists(\'zonelyGoldResolveProduct\')) {
    function zonelyGoldResolveProduct(array $product, array $item): ?array
    {
        $productId = (int)$product[\'idx\'];
        $base = [
            \'id\' => $productId,
            \'title\' => (string)$product[\'namex\'],
            \'description\' => (string)$product[\'details\'],
            \'images\' => [],
            \'view_url\' => \'/shop/gold/\' . rawurlencode((string)$product[\'categorySlug\']) . \'/\' . $productId . \'/\' . rawurlencode((string)$product[\'slugx\']),
            \'action_class\' => \'productGoldView\',
            \'action_attrs\' => \'data-id="\' . $productId . \'"\',
            \'show_view\' => true,
            \'multiple\' => false,
            \'versioned\' => $product[\'productType\'] === \'software\',
        ];

        if ($product[\'productType\'] !== \'minecraft\') {
            $base[\'images\'][] = \'/Files/Assets/img/store/products/\' . $product[\'image_idx\'] . \'.\' . $product[\'image_typex\'];
            return $base;
        }

        $base[\'view_url\'] = \'/shop/\' . rawurlencode((string)$product[\'categorySlug\']) . \'/\' . $productId . \'/\' . rawurlencode((string)$product[\'slugx\']);
        $gameType = (int)$product[\'gametype\'];
        if ($gameType === 1) {
            $entries = zonelyGoldDecode($product[\'plugin_data\'] ?? \'[]\');
            $order = isset($item[\'order\']) ? (int)$item[\'order\'] : null;
            $selected = null;
            foreach ($entries as $entry) {
                if (!is_array($entry)) continue;
                if ($order === null || (isset($entry[\'order\']) && (int)$entry[\'order\'] === $order)) {
                    $selected = $entry;
                    break;
                }
            }
            if (!$selected) return null;
            $base[\'title\'] = (string)($selected[\'name\'] ?? $product[\'namex\']);
            if (!empty($selected[\'image\'])) $base[\'images\'][] = (string)$selected[\'image\'];
            $base[\'view_url\'] = \'\';
            $base[\'show_view\'] = false;
            $base[\'action_class\'] = \'minecraftGoldView\';
            $base[\'action_attrs\'] = \'data-id="\' . $productId . \'" data-order="\' . (int)($selected[\'order\'] ?? $order ?? 0) . \'"\';
            return $base;
        }

        if ($gameType === 2 || $gameType === 3) {
            $entries = zonelyGoldDecode($product[\'skin_data\'] ?? \'[]\');
            if (!$entries) return null;
            $base[\'multiple\'] = count($entries) > 1;
            $names = [];
            foreach ($entries as $entry) {
                if (!is_array($entry)) continue;
                $names[] = (string)($entry[\'name\'] ?? $entry[\'mcname\'] ?? \'\');
                if (!empty($entry[\'image\']) && count($base[\'images\']) < 4) $base[\'images\'][] = (string)$entry[\'image\'];
            }
            $base[\'title\'] = implode(\', \', array_filter($names)) ?: (string)$product[\'namex\'];
            if ($gameType === 2) {
                $base[\'action_class\'] = \'skinAffiliationGoldView\';
                $base[\'show_view\'] = $base[\'multiple\'];
                if (!$base[\'multiple\']) $base[\'view_url\'] = \'\';
            } else {
                $first = is_array($entries[0] ?? null) ? $entries[0] : [];
                $base[\'title\'] = !empty($first[\'mcname\'])
                    ? (string)$first[\'mcname\']
                    : ($base[\'title\'] ?: (string)$product[\'namex\']);
                $base[\'action_class\'] = \'skinGoldView\';
                $base[\'show_view\'] = $base[\'multiple\'];
                if (!$base[\'multiple\']) $base[\'view_url\'] = \'\';
            }
            $base[\'action_attrs\'] = \'data-id="\' . $productId . \'"\';
            return $base;
        }

        if ($gameType === 4) {
            $entries = zonelyGoldDecode($product[\'cosmetic_data\'] ?? \'[]\');
            if (!$entries) return null;
            $names = [];
            foreach ($entries as $entry) {
                if (!is_array($entry)) continue;
                $names[] = (string)($entry[\'name\'] ?? \'\');
                if (!empty($entry[\'image\']) && count($base[\'images\']) < 4) $base[\'images\'][] = (string)$entry[\'image\'];
            }
            $base[\'title\'] = implode(\', \', array_filter($names)) ?: (string)$product[\'namex\'];
            $base[\'action_class\'] = \'cosmeticGoldView\';
            $base[\'action_attrs\'] = \'data-id="\' . $productId . \'"\';
            $base[\'multiple\'] = count($entries) > 1;
            $base[\'show_view\'] = $base[\'multiple\'];
            if (!$base[\'multiple\']) $base[\'view_url\'] = \'\';
            return $base;
        }

        return null;
    }
}

if (!function_exists(\'zonelyGoldRenderProductCard\')) {
    function zonelyGoldRenderProductCard(array $offer, array $product, array $item, array $stats, string $latestVersion = \'\'): void
    {
        $card = zonelyGoldResolveProduct($product, $item);
        if (!$card) return;

        $paidFree = (int)$product[\'paidFreeStatus\'];
        $isMultiple = !empty($card[\'multiple\']);
        $images = $card[\'images\'];
        $title = $card[\'title\'] . ($card[\'versioned\'] && $latestVersion !== \'\' ? \' \' . $latestVersion : \'\');
        $sold = (int)($stats[\'sold\'] ?? 0);
        $positive = (int)($stats[\'positive\'] ?? 0);
        $negative = (int)($stats[\'negative\'] ?? 0);
        ',
    ],
    'if_ismultiple' => [
        'kind' => 'php',
        'code' => 'if ($isMultiple): ',
    ],
    'loop_images_as_image' => [
        'kind' => 'php',
        'code' => 'foreach ($images as $image): ',
    ],
    'value_image_source' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($image); ',
    ],
    'end_images_as_image' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'elseif_not_empty_images' => [
        'kind' => 'php',
        'code' => 'elseif (!empty($images[0])): ',
    ],
    'value_images_data_src' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($images[0]); ',
    ],
    'end_ismultiple' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_card_show_view_card_view_url' => [
        'kind' => 'php',
        'code' => 'if (!empty($card[\'show_view\']) && $card[\'view_url\'] !== \'\'): ',
    ],
    'value_card_view_url' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($card[\'view_url\']); ',
    ],
    'end_not_empty_card_show_view_card_view_url' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_ismultiple_empty_card_show_view' => [
        'kind' => 'php',
        'code' => 'if (!$isMultiple || empty($card[\'show_view\'])): ',
    ],
    'value_card_action_class_css_class' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($card[\'action_class\']); ',
    ],
    'value_card_action_attrs' => [
        'kind' => 'echo',
        'code' => ' $card[\'action_attrs\']; ',
    ],
    'end_not_ismultiple_empty_card_show_view' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_paidfree_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($paidFree !== 1): ',
    ],
    'value_offer_gold' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($offer[\'gold\']); ',
    ],
    'end_paidfree_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_card_view_url_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($card[\'view_url\'] !== \'\'): ',
    ],
    'value_card_view_url_alternate' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($card[\'view_url\']); ',
    ],
    'value_title' => [
        'kind' => 'echo',
        'code' => ' filteredContent($title); ',
    ],
    'else_card_view_url_not_equal' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_card_action_class' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($card[\'action_class\']); ',
    ],
    'value_card_action_attrs_primary' => [
        'kind' => 'echo',
        'code' => ' $card[\'action_attrs\']; ',
    ],
    'value_title_primary' => [
        'kind' => 'echo',
        'code' => ' filteredContent($title); ',
    ],
    'end_card_view_url_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_card_description' => [
        'kind' => 'echo',
        'code' => ' emoji(_(limitText(strip_tags((string)$card[\'description\']), 60))); ',
    ],
    'text_price_or_sales_label' => [
        'kind' => 'echo',
        'code' => ' $paidFree === 1 ? _(\'Ücretsiz!\') : $sold . \' \' . _(\'adet satıldı.\'); ',
    ],
    'run_zonelygoldrenderrating' => [
        'kind' => 'php',
        'code' => 'zonelyGoldRenderRating($positive, $negative); ',
    ],
    'prepare_mvcfragmentvars_afksummary_today_date_getafkcoinsreader' => [
        'kind' => 'php',
        'code' => '    }
}
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.goldbanks/data/count_afks\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

$afkStmt->execute([(int)$getAccount[\'id\']]);
$afkSummary = $afkStmt->fetch(PDO::FETCH_ASSOC) ?: [\'row_count\' => 0, \'coin_total\' => 0];
$tarihBugun = zonelyGoldDuration((int)$afkSummary[\'row_count\'] * 30);
$getAfkCoinsReader = [\'coinim\' => (float)$afkSummary[\'coin_total\']];
',
    ],
    'if_addons_goldstatus_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["goldStatus"] == 1): ',
    ],
    'result_usergolds' => [
        'kind' => 'php',
        'code' => 'echo userGolds(); ',
    ],
    'value_getnavigationveriabletertiary_css_class' => [
        'kind' => 'php',
        'code' => 'echo $getNavigationVeriableSecondary; ',
    ],
    'value_today_date' => [
        'kind' => 'php',
        'code' => 'echo $tarihBugun; ',
    ],
    'value_getafkcoinsreader_coinim' => [
        'kind' => 'php',
        'code' => 'echo $getAfkCoinsReader["coinim"]; ',
    ],
    'if_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'if ($getAccount["discord_id"]) : ',
    ],
    'prepare_data' => [
        'kind' => 'php',
        'code' => '                                                            $data = zonelyGoldDecode($getSettings["golServers"] ?? "[]");
                                                            ',
    ],
    'loop_data_as_getgiveawayservers' => [
        'kind' => 'php',
        'code' => 'foreach ($data as $getGiveawayServers): ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.goldbanks/data/load_discord_server_checker_minenix\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getdiscordservercheckerminenix_status_equal' => [
        'kind' => 'php',
        'code' => 'if (($getDiscordServerCheckerMinenix["status"] ?? "") === \'1\') : ',
    ],
    'end_getdiscordservercheckerminenix_status_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getgiveawayservers_discord_id_element_id' => [
        'kind' => 'php',
        'code' => 'echo $getGiveawayServers[\'discord_id\']; ',
    ],
    'value_getgiveawayservers_discord_id' => [
        'kind' => 'php',
        'code' => 'echo $getGiveawayServers[\'discord_id\']; ',
    ],
    'value_getgiveawayservers_discord_id_primary' => [
        'kind' => 'php',
        'code' => 'echo $getGiveawayServers[\'discord_id\']; ',
    ],
    'value_getgiveawayservers_discord_id_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getGiveawayServers[\'discord_id\']; ',
    ],
    'if_getdiscordservercheckerminenix_status_not_equal' => [
        'kind' => 'php',
        'code' => 'if (($getDiscordServerCheckerMinenix["status"] ?? "") !== \'1\') : ',
    ],
    'value_getgiveawayservers_discord_url' => [
        'kind' => 'php',
        'code' => 'echo $getGiveawayServers[\'discord_url\']; ',
    ],
    'end_getdiscordservercheckerminenix_status_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_data_as_getgiveawayservers' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_data_as_getgiveawayservers' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.goldbanks/data/load_gold_offers\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'loop_goldoffers_as_offer' => [
        'kind' => 'php',
        'code' => 'foreach ($goldOffers as $offer): ',
    ],
    'if_offer_hooktype_equal' => [
        'kind' => 'php',
        'code' => 'if ((int)$offer[\'hookType\'] === 1): ',
    ],
    'value_offer_gold_primary' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($offer[\'gold\']); ',
    ],
    'value_offer_credit' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($offer[\'credit\']); ',
    ],
    'value_getsettings_cashname' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($getSettings[\'cashName\']); ',
    ],
    'value_getsettings_cashname_primary' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($getSettings[\'cashName\']); ',
    ],
    'value_offer_credit_data_credit' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($offer[\'credit\']); ',
    ],
    'value_offer_gold_data_gold' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($offer[\'gold\']); ',
    ],
    'elseif_offer_hooktype_equal' => [
        'kind' => 'php',
        'code' => 'elseif ((int)$offer[\'hookType\'] === 2): ',
    ],
    'prepare_offerproducts_productid' => [
        'kind' => 'php',
        'code' => '                                                $offerProducts = zonelyGoldDecode($offer[\'jsonProduct\'] ?? \'[]\');
                                                foreach ([\'normal\', \'plugin_data\', \'skin_data\', \'cosmetic_data\'] as $section) {
                                                    foreach (($offerProducts[$section] ?? []) as $entry) {
                                                        if (!is_array($entry) || empty($entry[\'product_id\'])) continue;
                                                        $productId = (int)$entry[\'product_id\'];
                                                        if (!isset($productsById[$productId])) continue;
                                                        zonelyGoldRenderProductCard(
                                                            $offer,
                                                            $productsById[$productId],
                                                            $entry,
                                                            $statsById[$productId] ?? [],
                                                            $versionsById[$productId] ?? \'\'
                                                        );
                                                    }
                                                }
                                                ',
    ],
    'else_offer_hooktype_equal' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'prepare_npay' => [
        'kind' => 'php',
        'code' => '$node = $nodesById[(int)$offer[\'hostID\']] ?? null; ',
    ],
    'if_npay' => [
        'kind' => 'php',
        'code' => 'if ($node): ',
    ],
    'prepare_slugcreate' => [
        'kind' => 'php',
        'code' => '$slugCreate = createSlug($node[\'title\']); ',
    ],
    'value_offer_gold_tertiary' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($offer[\'gold\']); ',
    ],
    'value_npay_npayid' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($node[\'nodeID\']); ',
    ],
    'value_npay_svg' => [
        'kind' => 'echo',
        'code' => ' $node[\'svg\']; ',
    ],
    'value_npay_title' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($node[\'title\']); ',
    ],
    'value_npay_npayid_primary' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($node[\'nodeID\']); ',
    ],
    'value_offer_id_url' => [
        'kind' => 'echo',
        'code' => ' (int)$offer[\'id\']; ',
    ],
    'value_npay_npayid_url' => [
        'kind' => 'echo',
        'code' => ' zonelyGoldEsc($slugCreate . $node[\'nodeID\']); ',
    ],
    'end_npay' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_offer_hooktype_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_goldoffers_as_offer' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'result_content' => [
        'kind' => 'php',
        'code' => 'echo _(\'Bağlantı oluşturmada reCaptcha seçeneğini atlamanız gerekmektedir aksi taktirde ip adresiniz sessionunuzla eşleşirse form içeriği de-aktif ve kazanılan gold durumu silinecektir.\'); ',
    ],
    'result_content_primary' => [
        'kind' => 'php',
        'code' => 'echo _(\'Sistem afk kalan kişilerin açık bıraktıkları ekrana göre algılamaktadır. Üzerinde işlem uygulamamış kişileri gold alma gibi faaliyetleri engellemektedir.\'); ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'giftGold\'); ',
    ],
    'result_content_tertiary' => [
        'kind' => 'php',
        'code' => 'echo _(\'Önemli: Oyunda kazandığınızda gold hesabınıza eklenmez sadece sayfada kaldığınızda süreye bağlı kazanırsınız ödüller kısmından ne kadar kazandığınızı görebilirsiniz.\'); ',
    ],
    'else_prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
