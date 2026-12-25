<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$viewUserId = (int) get("id");
    // Admin's role presentation helper may not be present in older deployments.
    // User details must still render with the role's stored name in that case.
    $rolePresentationHelper = rtrim((string)__ROOT__, '/\\') . '/Files/Src/MVC/Admin/Support/DashboardPresentation.php';
    if (!function_exists('zonely_admin_role_catalog') && is_file($rolePresentationHelper)) {
        require_once $rolePresentationHelper;
    }
    $userStmt = $db->prepare("SELECT * FROM userslist WHERE id = ? LIMIT 1");
    $userStmt->execute([$viewUserId]);
    $viewUser = $userStmt->fetch(PDO::FETCH_ASSOC);

    if (!$viewUser) {
        http_response_code(404);
        echo '<div class="alert alert-warning">' . _('Kullanıcı bulunamadı.') . '</div>';
        return;
    }

    $avatarUrl = '/Files/Assets/img/avatar.png';
    $frameUrl = '';
    foreach (['getUserAvatar' => 'avatarUrl', 'getUserAvatarFrameUrl' => 'frameUrl'] as $helper => $field) {
        if (!function_exists($helper)) continue;
        try { $candidate = trim((string)($helper($viewUserId) ?? '')); if ($candidate !== '') $$field = $candidate; }
        catch (Throwable $error) { error_log('[users_view] ' . $helper . ': ' . $error->getMessage()); }
    }

    $sumOrders = 0.0;
    try {
        $snapshotMatches = [];

        $purchaseOptionsExists = false;
        try {
            $tableStmt = $db->query("SHOW TABLES LIKE 'productpurchaseoptions'");
            $purchaseOptionsExists = (bool)($tableStmt && $tableStmt->fetchColumn());
        } catch (Throwable $e) {
            $purchaseOptionsExists = false;
        }

        if ($purchaseOptionsExists) {
            $snapshotStmt = $db->prepare("
                SELECT
                    PPO.options_json,
                    PL.productid,
                    PL.created_at
                FROM productpurchaseoptions PPO
                INNER JOIN productlicenses PL ON PL.id = PPO.productlicenses_id
                WHERE PL.userid = ?
                  AND PPO.id = (
                      SELECT MAX(PPO2.id)
                      FROM productpurchaseoptions PPO2
                      WHERE PPO2.productlicenses_id = PPO.productlicenses_id
                  )
                ORDER BY PPO.id ASC
            ");
            $snapshotStmt->execute([$viewUserId]);

            foreach ($snapshotStmt->fetchAll(PDO::FETCH_ASSOC) as $snapshotRow) {
                $snapshot = json_decode((string)($snapshotRow['options_json'] ?? ''), true);
                if (!is_array($snapshot)) {
                    continue;
                }

                $pricing = isset($snapshot['pricing']) && is_array($snapshot['pricing'])
                    ? $snapshot['pricing']
                    : [];

                $snapshotTotal = null;
                foreach (['unit_total', 'total_price', 'paid_total', 'final_total', 'line_total'] as $key) {
                    if (isset($pricing[$key]) && is_numeric($pricing[$key])) {
                        $snapshotTotal = max(0, (float)$pricing[$key]);
                        break;
                    }
                }

                if ($snapshotTotal === null) {
                    foreach (['unit_total', 'total_price', 'paid_total', 'final_total', 'line_total'] as $key) {
                        if (isset($snapshot[$key]) && is_numeric($snapshot[$key])) {
                            $snapshotTotal = max(0, (float)$snapshot[$key]);
                            break;
                        }
                    }
                }

                if ($snapshotTotal === null) {
                    continue;
                }

                $sumOrders += $snapshotTotal;
                $snapshotMatches[] = [
                    'productid' => (int)($snapshotRow['productid'] ?? 0),
                    'time' => strtotime((string)($snapshotRow['created_at'] ?? '')) ?: 0,
                ];
            }
        }

        $legacyStmt = $db->prepare("
            SELECT productid, price, created_at
            FROM lastedbuys
            WHERE userid = ?
              AND COALESCE(price, 0) > 0
            ORDER BY id ASC
        ");
        $legacyStmt->execute([$viewUserId]);

        foreach ($legacyStmt->fetchAll(PDO::FETCH_ASSOC) as $legacyRow) {
            $legacyProductId = (int)($legacyRow['productid'] ?? 0);
            $legacyTime = strtotime((string)($legacyRow['created_at'] ?? '')) ?: 0;
            $representedBySnapshot = false;

            foreach ($snapshotMatches as $snapshotMatch) {
                if (
                    $snapshotMatch['productid'] === $legacyProductId
                    && $snapshotMatch['time'] > 0
                    && $legacyTime > 0
                    && abs($snapshotMatch['time'] - $legacyTime) <= 300
                ) {
                    $representedBySnapshot = true;
                    break;
                }
            }

            if (!$representedBySnapshot) {
                $sumOrders += max(0, (float)($legacyRow['price'] ?? 0));
            }
        }

        if ($sumOrders <= 0) {
            $sumStmt = $db->prepare("SELECT COALESCE(SUM(total), 0) FROM orders WHERE userid = ?");
            $sumStmt->execute([$viewUserId]);
            $sumOrders = (float)$sumStmt->fetchColumn();
        }
    } catch (Throwable $e) {
        $sumOrders = 0.0;
    }

    $productCount = 0;
    $supportCount = 0;
    $appealCount = 0;
    try {
        $stmt = $db->prepare("SELECT COUNT(*) FROM productlicenses WHERE userid = ?");
        $stmt->execute([$viewUserId]);
        $productCount = (int)$stmt->fetchColumn();
    } catch (Throwable $e) {
    }
    try {
        $stmt = $db->prepare("SELECT COUNT(*) FROM supports WHERE userid = ?");
        $stmt->execute([$viewUserId]);
        $supportCount = (int)$stmt->fetchColumn();
    } catch (Throwable $e) {
    }
    try {
        $stmt = $db->prepare("SELECT COUNT(*) FROM (SELECT 1 FROM appeal_answers WHERE userid = ? GROUP BY appeal_id, userid) x");
        $stmt->execute([$viewUserId]);
        $appealCount = (int)$stmt->fetchColumn();
    } catch (Throwable $e) {
    }

    $permPlayer = null;
    $currentRoles = [];
    try {
        $stmt = $db->prepare("SELECT uuid, username, primary_group FROM zonely_perms_players WHERE userid = ? LIMIT 1");
        $stmt->execute([$viewUserId]);
        $permPlayer = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        if ($permPlayer) {
            $stmt = $db->prepare("
                SELECT
                    SUBSTRING(up.permission, 7) AS role_name,
                    up.expiry
                FROM zonely_perms_user_permissions up
                LEFT JOIN zonely_perms_groups g ON g.name = SUBSTRING(up.permission, 7)
                WHERE up.uuid = ?
                  AND up.permission LIKE 'group.%'
                  AND up.value = 1
                  AND (up.expiry = 0 OR up.expiry > UNIX_TIMESTAMP())
                  AND COALESCE(g.default_role, 0) = 0
                ORDER BY role_name ASC
            ");
            $stmt->execute([$permPlayer['uuid']]);
            $currentRoles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (Throwable $e) {
        $permPlayer = null;
        $currentRoles = [];
    }

    $availableRoles = [];
    $userRoleCatalog = [];
    try {
        if (function_exists('zonely_admin_role_catalog')) {
            $userRoleCatalog = zonely_admin_role_catalog($db);
        }
    } catch (Throwable $e) {
        $userRoleCatalog = [];
    }
    try {
        $stmt = $db->query("
            SELECT name
            FROM zonely_perms_groups
            WHERE COALESCE(default_role, 0) = 0
            ORDER BY row_order ASC, name ASC
        ");
        $availableRoles = $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN, 0) : [];
    } catch (Throwable $e) {
        $availableRoles = [];
    }

    $plainDisplayName = '';
    foreach (['nick', 'username', 'subname', 'name'] as $nameKey) {
        $candidate = trim((string)($viewUser[$nameKey] ?? ''));
        if ($candidate !== '') { $plainDisplayName = $candidate; break; }
    }
    $displayName = htmlspecialchars($plainDisplayName !== '' ? $plainDisplayName : ('#' . $viewUserId), ENT_QUOTES, 'UTF-8');
    $roleNameHtml = '';
    foreach (['getUserPermDisplayNameOppositeThree' => 'displayName', 'getUserPermDisplayNameOppositeTwo' => 'roleNameHtml'] as $helper => $field) {
        if (!function_exists($helper)) continue;
        try { $candidate = trim((string)$helper($viewUserId)); if (trim(strip_tags($candidate)) !== '') $$field = $candidate; }
        catch (Throwable $error) { error_log('[users_view] ' . $helper . ': ' . $error->getMessage()); }
    }
    $email = htmlspecialchars((string)($viewUser['email'] ?? '-'), ENT_QUOTES, 'UTF-8');
    $createdIp = htmlspecialchars((string)($viewUser['created_ip'] ?? '-'), ENT_QUOTES, 'UTF-8');
    $lastLogin = !empty($viewUser['lastlogin']) ? (function_exists('convertTime') ? convertTime($viewUser['lastlogin'], 2, true) : htmlspecialchars($viewUser['lastlogin'], ENT_QUOTES, 'UTF-8')) : '-';
    $createdAt = !empty($viewUser['created_at']) ? (function_exists('convertTime') ? convertTime($viewUser['created_at'], 2, true) : htmlspecialchars($viewUser['created_at'], ENT_QUOTES, 'UTF-8')) : '-';
ZONELY_MVC_CODE,
    ],
    'value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'prepare_sections' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$sections = [
                                ['products', _('Ürünleri'), _('Sahip olduğu ürünler ve lisans işlemleri'), true],
                                ['creditLoads', _('Kredi Yükleme Geçmişi'), _('Kredi yüklemeleri ve ürün satın alımlarında düşen bakiyeler'), false],
                                ['supports', _('Açılan Talepler'), _('Destek talepleri'), false],
                                ['creditMoves', _('Kredi Hareketleri'), _('Kredi kullanım ve hareketleri'), false],
                                ['redemptions', _('Kullanılan Çek Geçmişi'), _('Kullanılan kodlar'), false],
                                ['appeals', _('Açılan Müracaatlar'), _('Müracaat kayıtları'), false],
                                ['sessions', _('Giriş Geçmişi'), _('Oturum ve cihaz bilgileri'), false],
                            ];
                            foreach ($sections as $section) :
                                [$key, $title, $description, $open] = $section;
                                $collapseId = 'collapse_' . $key . '_' . $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key . '_' . $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_open' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $open ? '' : ' collapsed';
ZONELY_MVC_CODE,
    ],
    'value_collapse_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $collapseId;
ZONELY_MVC_CODE,
    ],
    'value_open_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $open ? 'true' : 'false';
ZONELY_MVC_CODE,
    ],
    'value_collapse_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $collapseId;
ZONELY_MVC_CODE,
    ],
    'value_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $title;
ZONELY_MVC_CODE,
    ],
    'value_collapse_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $collapseId;
ZONELY_MVC_CODE,
    ],
    'value_open_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $open ? ' show' : '';
ZONELY_MVC_CODE,
    ],
    'value_key_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key . '_' . $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'if_key_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($key === 'products') :
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_key_credit_loads' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($key === 'creditLoads') :
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_key_supports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($key === 'supports') :
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_key_credit_moves' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($key === 'creditMoves') :
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_key_redemptions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($key === 'redemptions') :
ZONELY_MVC_CODE,
    ],
    'value_view_user_id_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_key_appeals' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($key === 'appeals') :
ZONELY_MVC_CODE,
    ],
    'additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_key_sessions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($key === 'sessions') :
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'end_if_users_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_users_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_avatar_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'if_frame_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($frameUrl !== '') :
ZONELY_MVC_CODE,
    ],
    'value_frame_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($frameUrl, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_users_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_display_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $displayName;
ZONELY_MVC_CODE,
    ],
    'value_email' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $email;
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $roleNameHtml;
ZONELY_MVC_CODE,
    ],
    'value_sum_orders' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo function_exists('formatPriceAdmin') ? formatPriceAdmin($sumOrders) : number_format((float)$sumOrders, 2, ',', '.');
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($getSettings['cashName'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_view_user' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo function_exists('formatPriceAdmin') ? formatPriceAdmin($viewUser["credit"] ?? 0) : number_format((float)($viewUser['credit'] ?? 0), 2, ',', '.');
ZONELY_MVC_CODE,
    ],
    'value_last_login' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $lastLogin;
ZONELY_MVC_CODE,
    ],
    'value_created_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $createdAt;
ZONELY_MVC_CODE,
    ],
    'prepare_ip_version' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$ipVersion = filter_var((string)($viewUser['created_ip'] ?? ''), FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) ? 'IPv6' : (filter_var((string)($viewUser['created_ip'] ?? ''), FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? 'IPv4' : '-');
                                    $ipLocation = trim((string)($viewUser['location'] ?? $viewUser['country'] ?? $viewUser['city'] ?? ''));
ZONELY_MVC_CODE,
    ],
    'value_created_ip' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $createdIp;
ZONELY_MVC_CODE,
    ],
    'value_ip_version' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($ipVersion, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'if_ip_location' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($ipLocation !== '') :
ZONELY_MVC_CODE,
    ],
    'value_ip_location' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($ipLocation, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_users_view_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'if_empty_current_roles' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($currentRoles)) :
ZONELY_MVC_CODE,
    ],
    'loop_foreach_current_roles_as_role' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($currentRoles as $role) :
ZONELY_MVC_CODE,
    ],
    'value_role' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$role['role_name'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_role_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($userRoleCatalog[$role['role_name']]['prefix']['text'] ?? $role['role_name']), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'if_perm_player' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($permPlayer) :
ZONELY_MVC_CODE,
    ],
    'value_perm_player' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($permPlayer['uuid'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_role_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$role['role_name'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_users_view_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_users_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_users_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_users_view_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_display_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $displayName;
ZONELY_MVC_CODE,
    ],
    'value_email_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $email;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_available_roles_as_role_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($availableRoles as $roleName) :
ZONELY_MVC_CODE,
    ],
    'value_role_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$roleName, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_role_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($userRoleCatalog[$roleName]['prefix']['text'] ?? $roleName), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_users_view_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertPerms');
ZONELY_MVC_CODE,
    ],
    'end_if_users_view_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
