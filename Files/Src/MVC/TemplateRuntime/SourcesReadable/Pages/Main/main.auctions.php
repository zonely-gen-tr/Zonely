<?php

return [
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Main/main.auctions.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.auctions/helpers/define_zonely_auction_mc2_html\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

if (!function_exists(\'zonelyAuctionFormatCurrencyCredit\')) {
    function zonelyAuctionFormatCurrencyCredit($amount): string
    {
        global $db, $getSettings;

        $creditAmount = max(0.0, (float)$amount);
        $creditName = trim((string)($getSettings[\'cashName\'] ?? _(\'Kredi\')));
        if ($creditName === \'\') {
            $creditName = _(\'Kredi\');
        }

        $activeCode = strtoupper(trim((string)($_COOKIE[\'active_currency\'] ?? \'TRY\')));
        $activeCode = preg_replace(\'/[^A-Z0-9_-]/\', \'\', $activeCode);
        if ($activeCode === \'\') {
            $activeCode = \'TRY\';
        }

        static $currencyCache = [];
        if (!array_key_exists($activeCode, $currencyCache)) {
            $currencyCache[$activeCode] = null;
            if (isset($db) && is_object($db)) {
                try {
                    $stmt = $db->prepare(\'SELECT code, rate, symbol FROM currencies WHERE code = ? AND is_active = 1 LIMIT 1\');
                    $stmt->execute([$activeCode]);
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (is_array($row)) {
                        $currencyCache[$activeCode] = $row;
                    }
                } catch (Throwable $e) {
                    $currencyCache[$activeCode] = null;
                }
            }
        }

        $currency = $currencyCache[$activeCode];
        $rate = is_array($currency) ? (float)($currency[\'rate\'] ?? 1) : 1.0;
        if ($rate <= 0) {
            $rate = 1.0;
        }

        $code = is_array($currency)
            ? strtoupper(trim((string)($currency[\'code\'] ?? $activeCode)))
            : $activeCode;
        if ($code === \'\') {
            $code = \'TRY\';
        }

        $symbol = mvc_currency_symbol(
            $code,
            is_array($currency) ? ($currency[\'symbol\'] ?? \'\') : \'\'
        );

        $moneyAmount = number_format($creditAmount * $rate, zonelyPriceDisplayDecimals(), \',\', \'.\');
        if (zonelyHideCurrencySymbol()) {
            return trim($moneyAmount . \' \' . htmlspecialchars($creditName, ENT_QUOTES, \'UTF-8\'));
        }
        $safeSymbol = htmlspecialchars($symbol, ENT_QUOTES, \'UTF-8\');
        $moneyText = $code === \'TRY\'
            ? $moneyAmount . \' \' . $safeSymbol
            : $safeSymbol . \' \' . $moneyAmount;

        return trim($moneyText . \' \' . htmlspecialchars($creditName, ENT_QUOTES, \'UTF-8\'));
    }
}
',
    ],
    'if_serverid' => [
        'kind' => 'php',
        'code' => 'if ($serverId <= 0): ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.auctions/data/load_servers\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_servers' => [
        'kind' => 'php',
        'code' => 'if ($servers): ',
    ],
    'loop_servers_as_serveritem' => [
        'kind' => 'php',
        'code' => 'foreach ($servers as $serverItem): ',
    ],
    'value_serveritem_id_url' => [
        'kind' => 'echo',
        'code' => ' (int)$serverItem[\'id\']; ',
    ],
    'value_serveritem_image_id_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$serverItem[\'image_id\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_serveritem_image_type_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$serverItem[\'image_type\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_serveritem_name_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$serverItem[\'name\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_serveritem_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$serverItem[\'name\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_servers_as_serveritem' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_servers' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_servers' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.auctions/data/load_server_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_not_server' => [
        'kind' => 'php',
        'code' => 'if (!$server): ',
    ],
    'else_not_server' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.auctions/data/count_auction_items\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_server_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$server[\'name\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_items' => [
        'kind' => 'php',
        'code' => 'if ($items): ',
    ],
    'loop_items_as_item' => [
        'kind' => 'php',
        'code' => 'foreach ($items as $item): ',
    ],
    'prepare_id_userid_pricedata_titlehtml_avatarurl_frameurl' => [
        'kind' => 'php',
        'code' => '                        $id = (int)$item[\'id\'];
                        $userId = (int)$item[\'creator_id\'];
                        $priceData = zonelyAuctionPrice((float)$item[\'credit_cost\'], $getSettings);
                        $titleHtml = zonelyAuctionMc2Html((string)$item[\'custom_title\']);
                        $avatarUrl = getUserAvatar($userId);
                        $frameUrl = getUserAvatarFrameUrl($userId) ?: \'\';
                        $enchantments = array_filter(array_map(\'trim\', explode(\',\', (string)($item[\'enchantments\'] ?? \'\'))));
                        ',
    ],
    'value_id_field_value' => [
        'kind' => 'echo',
        'code' => ' $id; ',
    ],
    'value_id_data_id' => [
        'kind' => 'echo',
        'code' => ' $id; ',
    ],
    'value_item_material_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$item[\'material\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_item_custom_title_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$item[\'custom_title\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_titlehtml' => [
        'kind' => 'echo',
        'code' => ' $titleHtml; ',
    ],
    'value_avatarurl_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$avatarUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_frameurl' => [
        'kind' => 'php',
        'code' => 'if ($frameUrl): ',
    ],
    'value_frameurl_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$frameUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_frameurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_userid' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo($userId); ',
    ],
    'if_enchantments' => [
        'kind' => 'php',
        'code' => 'if ($enchantments): ',
    ],
    'loop_enchantments_as_enchantment' => [
        'kind' => 'php',
        'code' => 'foreach ($enchantments as $enchantment): ',
    ],
    'prepare_parts_key_level_name' => [
        'kind' => 'php',
        'code' => '                                                        $parts = explode(\':\', $enchantment, 2);
                                                        $key = strtoupper(trim($parts[0] ?? \'\'));
                                                        $level = max(0, (int)($parts[1] ?? 0));
                                                        $name = $enchantmentNames[$key] ?? ucwords(strtolower(str_replace(\'_\', \' \', $key)));
                                                        ',
    ],
    'value_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$name, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_level' => [
        'kind' => 'echo',
        'code' => ' $level; ',
    ],
    'end_enchantments_as_enchantment' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_enchantments' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_enchantments' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_item_quantity' => [
        'kind' => 'echo',
        'code' => ' max(1, (int)($item[\'quantity\'] ?? 1)); ',
    ],
    'value_pricedata_total' => [
        'kind' => 'echo',
        'code' => ' zonelyAuctionFormatCurrencyCredit((float)$priceData[\'total\']); ',
    ],
    'value_id' => [
        'kind' => 'echo',
        'code' => ' $id; ',
    ],
    'end_items_as_item' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'if_pages' => [
        'kind' => 'php',
        'code' => 'if ($pages > 1): ',
    ],
    'value_page_css_class' => [
        'kind' => 'echo',
        'code' => ' $page <= 1 ? \'disabled\' : \'\'; ',
    ],
    'value_serverid_url' => [
        'kind' => 'echo',
        'code' => ' $serverId; ',
    ],
    'value_page_url' => [
        'kind' => 'echo',
        'code' => ' max(1, $page - 1); ',
    ],
    'loop_for_items' => [
        'kind' => 'php',
        'code' => 'for ($pageNumber = 1; $pageNumber <= $pages; $pageNumber++): ',
    ],
    'value_pagenumber_page_css_class' => [
        'kind' => 'echo',
        'code' => ' $pageNumber === $page ? \'active\' : \'\'; ',
    ],
    'value_serverid' => [
        'kind' => 'echo',
        'code' => ' $serverId; ',
    ],
    'value_pagenumber_url' => [
        'kind' => 'echo',
        'code' => ' $pageNumber; ',
    ],
    'value_pagenumber' => [
        'kind' => 'echo',
        'code' => ' $pageNumber; ',
    ],
    'end_for_items' => [
        'kind' => 'php',
        'code' => 'endfor; ',
    ],
    'value_page_pages_css_class' => [
        'kind' => 'echo',
        'code' => ' $page >= $pages ? \'disabled\' : \'\'; ',
    ],
    'value_serverid_primary' => [
        'kind' => 'echo',
        'code' => ' $serverId; ',
    ],
    'value_pages_page_url' => [
        'kind' => 'echo',
        'code' => ' min($pages, $page + 1); ',
    ],
    'end_pages' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_items' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_items' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_not_server' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
