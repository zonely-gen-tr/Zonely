<?php

require_once __DIR__ . '/../../../../../I18n/Runtime.php';

if (!function_exists('znGiveawayEsc')) {
    function znGiveawayEsc($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
if (!function_exists('znGiveawayFetchOne')) {
    function znGiveawayFetchOne($db, $sql, array $params = [])
    {
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.giveaways/data/prepare_giveaway_query', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return is_array($row) ? $row : null;
    }
}
if (!function_exists('znGiveawayFetchAll')) {
    function znGiveawayFetchAll($db, $sql, array $params = [])
    {
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.giveaways/data/prepare_giveaway_query_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return is_array($rows) ? $rows : [];
    }
}
if (!function_exists('znGiveawayAlert')) {
    function znGiveawayAlert($tone, $title, $body = '')
    {
        $allowed = ['primary', 'success', 'warning', 'danger', 'info', 'secondary'];
        $tone = in_array($tone, $allowed, true) ? $tone : 'secondary';
        $html = '<div class="alert zn-giveaway-alert is-' . znGiveawayEsc($tone) . ' mb-4">';
        $html .= '<div class="fw-bold mb-1">' . znGiveawayEsc($title) . '</div>';
        if ((string) $body !== '') {
            $html .= '<div class="small">' . znGiveawayEsc($body) . '</div>';
        }
        $html .= '</div>';
        return $html;
    }
}
if (!function_exists('znGiveawayStatus')) {
    function znGiveawayStatus(array $giveaway, $now = null)
    {
        $now = $now ?: date('Y-m-d H:i:s');
        $ended = (int) ($giveaway['endedType'] ?? 0) === 1;
        $expiry = (string) ($giveaway['expiry_at'] ?? '');
        $start = (string) ($giveaway['startDate'] ?? '');
        if ($ended || ($expiry !== '' && $expiry <= $now)) {
            return [
                'key' => 'ended',
                'label' => _('Açıklandı!'),
                'countdown_mode' => '',
                'countdown_target' => ''
            ];
        }
        if ($start !== '' && $start > $now) {
            return [
                'key' => 'upcoming',
                'label' => _('Yakında!'),
                'countdown_mode' => 'start',
                'countdown_target' => $start
            ];
        }
        return [
            'key' => 'active',
            'label' => _('Başladı!'),
            'countdown_mode' => 'end',
            'countdown_target' => $expiry
        ];
    }
}
if (!function_exists('znGiveawayInitialCountdown')) {
    function znGiveawayInitialCountdown($target, $mode)
    {
        $targetTs = strtotime((string) $target);
        if (!$targetTs) {
            return '-';
        }
        $seconds = max(0, $targetTs - time());
        $days = (int) floor($seconds / 86400);
        $hours = (int) floor(($seconds % 86400) / 3600);
        $minutes = (int) floor(($seconds % 3600) / 60);
        $seconds = (int) ($seconds % 60);
        $prefix = $mode === 'start' ? _('Başlamasına') : _('Bitmesine');
        return $prefix . ' '
            . $days . ' ' . _('gün') . ' '
            . $hours . ' ' . _('saat') . ' '
            . $minutes . ' ' . _('dakika') . ' '
            . $seconds . ' ' . _('saniye kaldı.');
    }
}
if (!function_exists('znGiveawayProductIds')) {
    function znGiveawayProductIds(array $prizeRows)
    {
        $ids = [];
        foreach ($prizeRows as $row) {
            if ((int) ($row['hookType'] ?? 0) !== 1) {
                continue;
            }
            $license = trim((string) ($row['licenseID'] ?? ''));
            if ($license !== '' && ctype_digit($license)) {
                $ids[(int) $license] = true;
                continue;
            }
            $decoded = json_decode($license, true);
            if (!is_array($decoded)) {
                continue;
            }
            foreach (['normal', 'plugin_data', 'skin_data', 'cosmetic_data'] as $type) {
                if (empty($decoded[$type]) || !is_array($decoded[$type])) {
                    continue;
                }
                foreach ($decoded[$type] as $item) {
                    $productId = isset($item['product_id']) ? (int) $item['product_id'] : 0;
                    if ($productId > 0) {
                        $ids[$productId] = true;
                    }
                }
            }
        }
        return array_keys($ids);
    }
}
if (!function_exists('znGiveawayProductCatalog')) {
    function znGiveawayProductCatalog($db, array $prizeRows)
    {
        $ids = znGiveawayProductIds($prizeRows);
        if (!$ids) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = znGiveawayFetchAll(
            $db,
            "SELECT id, name, details, price, image_id, image_type, productType, gametype, plugin_data, skin_data, cosmetic_data
             FROM products
             WHERE id IN ($placeholders)",
            $ids
        );
        $catalog = [];
        foreach ($rows as $row) {
            $catalog[(int) $row['id']] = $row;
        }
        return $catalog;
    }
}
if (!function_exists('znGiveawayFirstSelection')) {
    function znGiveawayFirstSelection($license)
    {
        $decoded = json_decode((string) $license, true);
        if (!is_array($decoded)) {
            return null;
        }
        foreach (['normal', 'plugin_data', 'skin_data', 'cosmetic_data'] as $type) {
            if (empty($decoded[$type]) || !is_array($decoded[$type])) {
                continue;
            }
            foreach ($decoded[$type] as $item) {
                if (is_array($item)) {
                    return $item;
                }
            }
        }
        return null;
    }
}
if (!function_exists('znGiveawayPrizeMeta')) {
    function znGiveawayPrizeMeta(array $row, array $catalog, array $settings)
    {
        $type = (int) ($row['hookType'] ?? 0);
        $winners = max(0, (int) ($row['winners'] ?? 0));
        $cashName = (string) ($settings['cashName'] ?? \mvc_i18n_label('ui_fe9db77b0dca2052'));
        $meta = [
            'type' => $type,
            'title' => (string) ($row['name'] ?? _('Ödül')),
            'description' => (string) ($row['description'] ?? ''),
            'image' => trim((string) ($row['imageURL'] ?? '')),
            'icon' => 'gift',
            'unit_value' => (float) ($row['otherPrice'] ?? 0),
            'total_value' => 0,
            'winners' => $winners,
            'show_value' => true,
            'extra' => ''
        ];
        if ($type === 1) {
            $license = trim((string) ($row['licenseID'] ?? ''));
            $selection = znGiveawayFirstSelection($license);
            $productId = ctype_digit($license) ? (int) $license : (int) ($selection['product_id'] ?? 0);
            $product = $productId > 0 && isset($catalog[$productId]) ? $catalog[$productId] : null;
            if ($selection) {
                if (!empty($selection['name'])) {
                    $meta['title'] = (string) $selection['name'];
                }
                if (!empty($selection['description'])) {
                    $meta['description'] = (string) $selection['description'];
                }
                if (!empty($selection['image'])) {
                    $meta['image'] = (string) $selection['image'];
                }
                if (isset($selection['price']) && is_numeric($selection['price'])) {
                    $meta['unit_value'] = (float) $selection['price'];
                }
            }
            if ($product) {
                if ($meta['title'] === '' || $meta['title'] === _('Ödül')) {
                    $meta['title'] = (string) ($product['name'] ?? _('Ürün'));
                }
                if ($meta['description'] === '') {
                    $meta['description'] = (string) ($product['details'] ?? '');
                }
                if ($meta['unit_value'] <= 0) {
                    $meta['unit_value'] = (float) ($product['price'] ?? 0);
                }
            }
            $meta['icon'] = 'package';
        } elseif ($type === 2) {
            $meta['title'] = formatGigabytes($row['ram'] ?? 0, 'GB') . _(' Makine');
            $meta['description'] = formatGigabytes($row['disk'] ?? 0, 'GB') . _(' Disk');
            $meta['image'] = 'https://admin.snapcraft.io/site_media/appmedia/2019/05/mc-server-logo_69U7bCm.png';
            $meta['icon'] = 'server';
        } elseif ($type === 3) {
            $meta['title'] = (string) ($row['gold'] ?? 0) . _(' Gold');
            $meta['description'] = _('Gold ile gold mağazasından ürün veya yükseltme yapabilirsin.');
            $meta['image'] = 'https://pics.clipartpng.com/Gold_Coins_PNG_Clipart-664.png';
            $meta['icon'] = 'award';
            $meta['show_value'] = false;
        } elseif ($type === 5) {
            $meta['unit_value'] = (float) ($row['zonelyCredit'] ?? 0);
            $meta['title'] = (string) ($row['zonelyCredit'] ?? 0) . ' ' . $cashName;
            $meta['description'] = $cashName . ' ' . _('ile istediğiniz ürünü satın alabilirsiniz.');
            $meta['image'] = '/Files/Assets/img/diamond_png.png';
            $meta['icon'] = 'credit-card';
        }
        $meta['total_value'] = round($meta['unit_value'] * $winners, 2);
        return $meta;
    }
}
if (!function_exists('znGiveawayGroupBy')) {
    function znGiveawayGroupBy(array $rows, $key)
    {
        $grouped = [];
        foreach ($rows as $row) {
            $value = isset($row[$key]) ? (string) $row[$key] : '';
            if (!isset($grouped[$value])) {
                $grouped[$value] = [];
            }
            $grouped[$value][] = $row;
        }
        return $grouped;
    }
}
$zgTarget = (string) (get('target') ?? '');
$zgAction = (string) (get('action') ?? 'getAll');
$zgId = (int) (get('id') ?? 0);
$zgNow = date('Y-m-d H:i:s');
$zgLoggedIn = isset($_SESSION['login'], $getAccount['id']) && (int) $getAccount['id'] > 0;
$zgCurrentUserId = $zgLoggedIn ? (int) $getAccount['id'] : 0;
$zgCurrentDiscordId = $zgLoggedIn ? trim((string) ($getAccount['discord_id'] ?? '')) : '';
$zgBroadcasting = '';
$zgDetail = null;
$zgDetailProducts = [];
$zgDetailCatalog = [];
$zgDetailParticipants = [];
$zgDetailWinners = [];
$zgWinnersByProduct = [];
$zgJoined = false;
$zgDiscordStates = [];
$zgServers = [];
$zgDetailTotalValue = 0;
$zgDetailWinnerCount = 0;
if ($zgTarget === 'aways' && $zgAction === 'listener' && $zgId > 0) {
    $zgDetail = znGiveawayFetchOne(
        $db,
        "SELECT GP.*, GP.id AS wazID, GP.expiry_at AS olustur,
                GP.userid AS owner_user_id,
                A.nick AS owner_nick,
                A.subname AS owner_subname,
                A.lastname AS owner_lastname
         FROM giveaway GP
         INNER JOIN userslist A ON A.id = GP.userid
         WHERE GP.id = ?
         LIMIT 1",
        [$zgId]
    );
    if ($zgDetail) {
        $zgDetailProducts = znGiveawayFetchAll(
            $db,
            "SELECT *
             FROM giveawayproducts
             WHERE hookID = ?
             ORDER BY id ASC",
            [$zgId]
        );
        $zgDetailCatalog = znGiveawayProductCatalog($db, $zgDetailProducts);
        $zgDetailParticipants = znGiveawayFetchAll(
            $db,
            "SELECT GU.id AS entry_id, GU.userid AS user_id, GU.created_at AS joined_at,
                    GU.statusWinner, GU.productDelivery
             FROM giveawayusers GU
             WHERE GU.hookID = ?
             ORDER BY GU.id DESC",
            [$zgId]
        );
        $zgDetailWinners = [];
        foreach ($zgDetailParticipants as $participant) {
            if ((int) ($participant['statusWinner'] ?? 0) === 1) {
                $zgDetailWinners[] = $participant;
                $productKey = (string) ($participant['productDelivery'] ?? '');
                if (!isset($zgWinnersByProduct[$productKey])) {
                    $zgWinnersByProduct[$productKey] = [];
                }
                $zgWinnersByProduct[$productKey][] = $participant;
            }
            if ($zgCurrentUserId > 0 && (int) $participant['user_id'] === $zgCurrentUserId) {
                $zgJoined = true;
            }
        }
        foreach ($zgDetailProducts as $productRow) {
            $meta = znGiveawayPrizeMeta($productRow, $zgDetailCatalog, $getSettings);
            $zgDetailTotalValue += (float) $meta['total_value'];
            $zgDetailWinnerCount += (int) $meta['winners'];
        }
        $decodedServers = json_decode((string) ($zgDetail['servers'] ?? '[]'), true);
        $zgServers = is_array($decodedServers) ? $decodedServers : [];
        if ($zgCurrentDiscordId !== '' && $zgServers) {
            $serverIds = [];
            foreach ($zgServers as $server) {
                $serverId = trim((string) ($server['discord_id'] ?? ''));
                if ($serverId !== '') {
                    $serverIds[$serverId] = true;
                }
            }
            if ($serverIds) {
                $serverIdList = array_keys($serverIds);
                $placeholders = implode(',', array_fill(0, count($serverIdList), '?'));
                $params = array_merge([$zgCurrentDiscordId], $serverIdList);
                $rows = znGiveawayFetchAll(
                    $db,
                    "SELECT serverID, status
                     FROM discordlogged
                     WHERE userID = ?
                       AND serverID IN ($placeholders)",
                    $params
                );
                foreach ($rows as $row) {
                    $zgDiscordStates[(string) $row['serverID']] = (int) $row['status'];
                }
            }
        }
        require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        if (isset($_POST['joined'])) {
            if (!$csrf->validate('joined')) {
                load('/giveaway/' . $zgId);
                return;
            }
            $status = znGiveawayStatus($zgDetail, $zgNow);
            if (!$zgLoggedIn) {
                $zgBroadcasting = znGiveawayAlert(
                    'danger',
                    _('Giriş Yapılmalı!'),
                    _('Çekilişe katılmak için hesabınıza giriş yapmalısınız.')
                );
            } elseif ($zgJoined) {
                $zgBroadcasting = znGiveawayAlert(
                    'success',
                    _('Çekilişe Zaten Katıldın!'),
                    _('Bu çekiliş için katılımınız daha önce kaydedilmiş.')
                );
            } elseif ($status['key'] !== 'active') {
                $zgBroadcasting = znGiveawayAlert(
                    'warning',
                    _('Çekiliş Şu Anda Katılıma Açık Değil!'),
                    _('Çekiliş başladığında veya aktif olduğunda katılım sağlayabilirsiniz.')
                );
            } elseif ($zgCurrentDiscordId === '') {
                $zgBroadcasting = znGiveawayAlert(
                    'warning',
                    _('Discord Hesabı Eşlenmeli!'),
                    _('Çekilişe katılabilmek için Discord hesabınızı eşlemeniz gerekmektedir.')
                );
            } else {
                $allServersJoined = true;
                foreach ($zgServers as $server) {
                    $serverId = trim((string) ($server['discord_id'] ?? ''));
                    if ($serverId !== '' && (int) ($zgDiscordStates[$serverId] ?? 0) !== 1) {
                        $allServersJoined = false;
                        break;
                    }
                }
                if (!$allServersJoined) {
                    $zgBroadcasting = znGiveawayAlert(
                        'warning',
                        _('Lütfen Discord Sunucularına Katılınız!'),
                        _('Çekilişlere katılabilmek için belirtilen Discord sunucularında olmanız gerekmektedir.')
                    );
                } elseif (count($zgDetailParticipants) >= (int) ($zgDetail['limitedUsers'] ?? 0)) {
                    $zgBroadcasting = znGiveawayAlert(
                        'warning',
                        _('Çekilişe Katılım Limiti Doldu!'),
                        _('Daha fazla üye bu çekilişe katılamaz.')
                    );
                } else {
                    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.giveaways/data/create_giveawayuser', get_defined_vars());
                    if (is_array($__mvcFragmentVars)) {
                        extract($__mvcFragmentVars, EXTR_OVERWRITE);
                    }
                    unset($__mvcFragmentVars);

                    $insert->execute([
                        $zgCurrentUserId,
                        $zgId,
                        30,
                        date('Y-m-d H:i:s')
                    ]);
                    $zgJoined = true;
                    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.giveaways/prepare/append_participant_details', get_defined_vars());
                    if (is_array($__mvcFragmentVars)) {
                        extract($__mvcFragmentVars, EXTR_OVERWRITE);
                    }
                    unset($__mvcFragmentVars);

                    $zgBroadcasting = znGiveawayAlert(
                        'success',
                        _('Çekilişe Başarıyla Katıldın!'),
                        _('Çekilişe katılımınız başarıyla kaydedildi.')
                    );
                    if (!empty($getSettings['webhookURL']) && $getSettings['webhookURL'] !== '0') {
                        $currentUser = znGiveawayFetchOne(
                            $db,
                            "SELECT id, userid, nick, subname, lastname
                             FROM userslist
                             WHERE id = ?
                             LIMIT 1",
                            [$zgCurrentUserId]
                        );
                        if ($currentUser) {
                            $displayName = !empty($currentUser['nick'])
                                ? (string) $currentUser['nick']
                                : trim((string) $currentUser['subname'] . ' ' . limitedSubNames(strip_tags((string) $currentUser['lastname']), 1));
                            $avatarDisplay = getUserAvatar($currentUser['userid'] ?? $zgCurrentUserId);
                            $participantCount = max(1, count($zgDetailParticipants));
                            $chanceInt = ((int) ($zgDetail['limitedUsers'] ?? 0) / $participantCount);
                            $chanceWinner = $chanceInt > 100 ? 50 : floor($chanceInt * 100) / 100;
                            $hookObject = json_encode([
                                'username' => $displayName,
                                'avatar_url' => $avatarDisplay,
                                'tts' => false,
                                'embeds' => [[
                                    'title' => $displayName . \mvc_i18n_label('ui_a8078a9301a6931a') . (string) $zgDetail['name'] . \mvc_i18n_label('ui_f740daf068fb4b2e'),
                                    'description' =>
                                        (string) $zgDetail['description']
                                        . \mvc_i18n_label('ui_ec67dfce0554ae99') . $participantCount . '/' . (int) $zgDetail['limitedUsers']
                                        . \mvc_i18n_label('ui_d797cb59aa4a4c3f') . $chanceWinner . '%'
                                        . "\nTarih: " . date('Y-m-d H:i:s'),
                                    'color' => hexdec('12138D'),
                                    'timestamp' => date('c'),
                                    'thumbnail' => ['url' => $avatarDisplay]
                                ]],
                                'content' => '<@' . $zgCurrentDiscordId . '>'
                            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.giveaways/prepare/ch', get_defined_vars());
                            if (is_array($__mvcFragmentVars)) {
                                extract($__mvcFragmentVars, EXTR_OVERWRITE);
                            }
                            unset($__mvcFragmentVars);

                            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.giveaways/http/configure_webhook_request', get_defined_vars());
                            if (is_array($__mvcFragmentVars)) {
                                extract($__mvcFragmentVars, EXTR_OVERWRITE);
                            }
                            unset($__mvcFragmentVars);

                            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.giveaways/http/send_webhook_request', get_defined_vars());
                            if (is_array($__mvcFragmentVars)) {
                                extract($__mvcFragmentVars, EXTR_OVERWRITE);
                            }
                            unset($__mvcFragmentVars);

                            $__mvcFragmentVars = mvc_fragment('Pages/Main/main.giveaways/http/close_webhook_request', get_defined_vars());
                            if (is_array($__mvcFragmentVars)) {
                                extract($__mvcFragmentVars, EXTR_OVERWRITE);
                            }
                            unset($__mvcFragmentVars);
                        }
                    }
                }
            }
        }
    }
}
$zgStats = [
    'total_giveaways' => 0,
    'total_participants' => 0,
    'total_organizers' => 0,
    'total_distributions' => 0,
    'distributed_cost' => 0
];
$zgGiveaways = [];
$zgPastGiveaways = [];
$zgPastProductsByHook = [];
$zgPastCatalog = [];
$zgPastWinnersByHook = [];
if ($zgTarget === 'aways' && $zgAction === 'getAll') {
    $statsRow = znGiveawayFetchOne(
        $db,
        "SELECT
            (SELECT COUNT(*) FROM giveaway) AS total_giveaways,
            (SELECT COUNT(*) FROM giveawayusers) AS total_participants,
            (SELECT COUNT(DISTINCT userid) FROM giveawayproducts) AS total_organizers,
            (SELECT COUNT(*) FROM giveawayusers WHERE statusWinner = 1) AS total_distributions,
            (
                SELECT COALESCE(SUM(
                    CASE
                        WHEN GPP.hookType = 1 THEN COALESCE(P.price, 0)
                        WHEN GPP.hookType = 5 THEN COALESCE(GPP.zonelyCredit, 0)
                        ELSE COALESCE(GPP.otherPrice, 0)
                    END
                ), 0)
                FROM giveawayusers GU
                INNER JOIN giveawayproducts GPP
                    ON GPP.id = GU.productDelivery
                   AND GPP.hookID = GU.hookID
                LEFT JOIN products P
                    ON GPP.hookType = 1
                   AND P.id = GPP.licenseID
                WHERE GU.statusWinner = 1
            ) AS distributed_cost"
    );
    if ($statsRow) {
        $zgStats = array_merge($zgStats, $statsRow);
    }
    $zgGiveaways = znGiveawayFetchAll(
        $db,
        "SELECT GP.*, GP.id AS wazID, GP.expiry_at AS olustur,
                (SELECT COUNT(*) FROM giveawayusers GU WHERE GU.hookID = GP.id) AS participant_count,
                (SELECT COALESCE(SUM(GPP.winners), 0) FROM giveawayproducts GPP WHERE GPP.hookID = GP.id) AS winner_count
         FROM giveaway GP
         ORDER BY
            CASE WHEN GP.row_order IS NULL THEN 1 ELSE 0 END,
            GP.row_order ASC,
            GP.id DESC
         LIMIT 20"
    );
    $zgPastGiveaways = znGiveawayFetchAll(
        $db,
        "SELECT GP.*, GP.id AS wazID, GP.created_at AS olustur,
                (SELECT COUNT(*) FROM giveawayusers GU WHERE GU.hookID = GP.id) AS participant_count,
                (SELECT COALESCE(SUM(GPP.winners), 0) FROM giveawayproducts GPP WHERE GPP.hookID = GP.id) AS winner_count
         FROM giveaway GP
         WHERE GP.endedType = 1
         ORDER BY GP.id DESC
         LIMIT 4"
    );
    if ($zgPastGiveaways) {
        $pastIds = [];
        foreach ($zgPastGiveaways as $row) {
            $pastIds[] = (int) $row['wazID'];
        }
        $placeholders = implode(',', array_fill(0, count($pastIds), '?'));
        $pastProducts = znGiveawayFetchAll(
            $db,
            "SELECT *
             FROM giveawayproducts
             WHERE hookID IN ($placeholders)
             ORDER BY id ASC",
            $pastIds
        );
        $zgPastProductsByHook = znGiveawayGroupBy($pastProducts, 'hookID');
        $zgPastCatalog = znGiveawayProductCatalog($db, $pastProducts);
        $pastWinners = znGiveawayFetchAll(
            $db,
            "SELECT hookID, userid, productDelivery, created_at
             FROM giveawayusers
             WHERE statusWinner = 1
               AND hookID IN ($placeholders)
             ORDER BY id ASC",
            $pastIds
        );
        $zgPastWinnersByHook = znGiveawayGroupBy($pastWinners, 'hookID');
    }
}
