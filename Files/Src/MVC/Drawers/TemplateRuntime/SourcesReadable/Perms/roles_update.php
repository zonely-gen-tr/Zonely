<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_permia' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$permia = $db->prepare("SELECT * FROM zonely_perms_groups WHERE id = ?");
    $permia->execute(array(get("id")));
    $getPermCheck = $permia->fetch();
    $permSettingsJson = json_encode($getPermCheck["web_perms"]);
    $permPagesStatusJSON = $getPermCheck["web_perms"];
    $permPagesStatus = json_decode($permPagesStatusJSON, true);
    $discordGuildOptions = [];
    $discordRoleOptions = [];
    $selectedDiscordGuildId = trim((string)($getPermCheck['discord_guild_id'] ?? ''));
    $selectedDiscordRoleId = trim((string)($getPermCheck['discord_role_id'] ?? ''));
    $selectedDiscordSyncNickname = (int)($getPermCheck['discord_sync_nickname'] ?? 0) === 1;
    $selectedDiscordOnlyLinked = (int)($getPermCheck['discord_only_linked'] ?? 0) === 1;
    $discordLinkedGuildId = '';
    $discordLinkedGuildName = '';
    $currentHost = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? '')));
    $currentHost = preg_replace('/:\d+$/', '', $currentHost);
    $extractHost = static function (string $url): string {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }
        $parts = @parse_url($url);
        if (!is_array($parts) || empty($parts['host'])) {
            return '';
        }
        return strtolower((string)$parts['host']);
    };
    $discordPermLog = static function (string $stage, array $ctx = []): void {
        $logFile = rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/\\') . '/zonely-discord-perm-debug.log';
        if ($logFile === '/zonely-discord-perm-debug.log') {
            return;
        }
        $entry = [
            'ts' => gmdate('c'),
            'stage' => $stage,
            'ctx' => $ctx,
        ];
        @file_put_contents(
            $logFile,
            json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    };
    $discordPermLog('roles.update.start', [
        'host' => $currentHost,
        'user_id' => (string)($getAccount['id'] ?? ''),
        'selected_role_id' => (string)$selectedDiscordRoleId,
        'selected_guild_id' => (string)$selectedDiscordGuildId,
    ]);
    $roleDb = ($db instanceof PDO) ? $db : (($loggedDb instanceof PDO) ? $loggedDb : null);
    try {
        // Discord role cache is written by API endpoints that use $db.
        // Prefer $db here to avoid reading from a different connection/database.
        if ($roleDb instanceof PDO) {
            $stmtGuild = $roleDb->prepare("
                SELECT guild_id, guild_name, site_url, user_id
                FROM discord_guild_registrations
                WHERE COALESCE(api_token, '') <> ''
                ORDER BY updated_at DESC, guild_name ASC
            ");
            $stmtGuild->execute();
            $guildRows = $stmtGuild->fetchAll(PDO::FETCH_ASSOC) ?: [];
            $discordPermLog('roles.update.local.guild_rows', [
                'count' => count($guildRows),
            ]);
            $siteMatched = [];
            $userMatched = [];
            $currentUserId = (string)($getAccount['id'] ?? '');
            foreach ($guildRows as $gr) {
                $gid = trim((string)($gr['guild_id'] ?? ''));
                if ($gid === '') continue;
                $gname = trim((string)($gr['guild_name'] ?? '')) ?: $gid;
                $discordGuildOptions[$gid] = $gname;

                $rowHost = $extractHost((string)($gr['site_url'] ?? ''));
                if ($currentHost !== '' && $rowHost !== '' && $rowHost === $currentHost) {
                    $siteMatched[] = ['guild_id' => $gid, 'guild_name' => $gname];
                }
                if ($currentUserId !== '' && (string)($gr['user_id'] ?? '') === $currentUserId) {
                    $userMatched[] = ['guild_id' => $gid, 'guild_name' => $gname];
                }
            }

            $picked = $siteMatched[0] ?? ($userMatched[0] ?? null);
            $discordPermLog('roles.update.local.pick', [
                'site_matched' => count($siteMatched),
                'user_matched' => count($userMatched),
                'picked_guild_id' => (string)($picked['guild_id'] ?? ''),
            ]);

            if (is_array($picked) && !empty($picked['guild_id'])) {
                $discordLinkedGuildId = (string)$picked['guild_id'];
                $discordLinkedGuildName = (string)$picked['guild_name'];
                $discordGuildOptions = [$discordLinkedGuildId => $discordLinkedGuildName];
                $selectedDiscordGuildId = $discordLinkedGuildId;
                $stmtRoles = $roleDb->prepare("
                    SELECT guild_id, role_id, role_name, role_color, role_position
                    FROM discord_guild_role_cache
                    WHERE guild_id = ?
                    ORDER BY role_position DESC, role_name ASC
                ");
                $stmtRoles->execute([$discordLinkedGuildId]);
                $discordRoleOptions = $stmtRoles->fetchAll(PDO::FETCH_ASSOC) ?: [];
                $discordPermLog('roles.update.local.roles', [
                    'guild_id' => $discordLinkedGuildId,
                    'roles_count' => count($discordRoleOptions),
                ]);
            }
        }
    } catch (Throwable $e) {
        $discordGuildOptions = [];
        $discordRoleOptions = [];
        $discordLinkedGuildId = '';
        $discordLinkedGuildName = '';
        $discordPermLog('roles.update.local.error', [
            'error' => $e->getMessage(),
        ]);
    }
    $discordLinkedGuildId=PremiumLocal::get('guild');
$discordLinkedGuildName=$discordLinkedGuildId!==''?'Discord':'';
$discordGuildOptions=$discordLinkedGuildId!==''?[$discordLinkedGuildId=>'Discord']:[];
$selectedDiscordGuildId=$discordLinkedGuildId;
$discordRoleOptions=[];
if($discordLinkedGuildId!=='' && $roleDb instanceof PDO){
    try{
        $localRoles=$roleDb->prepare('SELECT guild_id,role_id,role_name,role_color,role_position FROM discord_guild_role_cache WHERE guild_id=? AND managed=0 ORDER BY role_position DESC,role_name');
        $localRoles->execute([$discordLinkedGuildId]);
        $discordRoleOptions=$localRoles->fetchAll(PDO::FETCH_ASSOC);
    }catch(Throwable $err){$discordRoleOptions=[];}
}
$selectedRoleFound = false;
    if ($selectedDiscordRoleId !== '') {
        foreach ($discordRoleOptions as $roleRow) {
            if ((string)($roleRow['role_id'] ?? '') === $selectedDiscordRoleId) {
                $selectedRoleFound = true;
                break;
            }
        }
    }
    $discordPermLog('roles.update.final', [
        'guild_id' => $discordLinkedGuildId,
        'roles_count' => count($discordRoleOptions),
        'selected_role_id' => (string)$selectedDiscordRoleId,
        'selected_role_found' => $selectedRoleFound,
    ]);
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserAvatar($getAccount["id"]);
ZONELY_MVC_CODE,
    ],
    'value_get_account_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["nick"];
ZONELY_MVC_CODE,
    ],
    'value_get_account_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["nick"];
ZONELY_MVC_CODE,
    ],
    'value_get_account_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["nick"];
ZONELY_MVC_CODE,
    ],
    'value_get_account_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["nick"];
ZONELY_MVC_CODE,
    ],
    'prepare_current_weight' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$currentWeight = 0;

                                    $groupName = $getPermCheck['name'] ?? '';
                                    if ($groupName !== '') {
                                        $q = $db->prepare("
        SELECT CAST(SUBSTRING_INDEX(permission, '.', -1) AS UNSIGNED) AS w
        FROM zonely_perms_group_permissions
        WHERE name = :n AND permission LIKE 'weight.%'
        ORDER BY id DESC
        LIMIT 1
    ");
                                        $q->execute([':n' => $groupName]);
                                        if ($row = $q->fetch(PDO::FETCH_ASSOC)) {
                                            $currentWeight = (int)($row['w'] ?? 0);
                                        }
                                    }
ZONELY_MVC_CODE,
    ],
    'prepare_current_frame' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$currentFrame = $getPermCheck['frame'] ?? ($themesArray['avatar_frame'] ?? '');
                                    $avatarBase   = "/Files/Assets/img/avatar";
                                    $absDir       = rtrim((string)__ROOT__, '/\\') . $avatarBase;
                                    $files        = glob($absDir . '/*.{webp,png,jpg,jpeg,gif,svg}', GLOB_BRACE) ?: [];

                                 
                                                    $nameMap = [
                                                        "Alevli.webp" => _("Alev Patlaması"),
                                                        "Asik.webp" => _("Kalp Köşeleri"),
                                                        "Bahar.webp" => _("Bahar Çiçekleri"),
                                                        "Bakir.webp" => _("Bakır Çerçeve"),
                                                        "Balcik.webp" => _("Çamur Sıçraması"),
                                                        "Benzin.webp" => _("Yağ"),
                                                        "Cam.webp" => _("Cam Panel"),
                                                        "Canavar.webp" => _("Bataklık Canavarı"),
                                                        "Discord.webp" => _("Neon Retro Arayüz"),
                                                        "Duman.webp" => _("Dumanlı Dalga"),
                                                        "Duz_Alev.webp" => _("Düz Alev"),
                                                        "Duz_Gradyan.webp" => _("Düz Gradyan"),
                                                        "Duz_Simsek.webp" => _("Düz Şimşek"),
                                                        "Elektrik.webp" => _("Elektrik Çarpması"),
                                                        "Gokkusagi.webp" => _("Gökkuşağı Çerçeve"),
                                                        "Gradyan.webp" => _("Gradyan"),
                                                        "Gradyan2.webp" => _("Gradyan 2"),
                                                        "Hucre.webp" => _("Hücre Izgarası"),
                                                        "iguana.webp" => _("İguana Desen"),
                                                        "Ince_Alev.gif" => _("İnce Alev"),
                                                        "Kalp.webp" => _("Minik Kalpler"),
                                                        "Kan.webp" => _("Kan Sıçraması"),
                                                        "Karanlik.webp" => _("Karanlık Aura"),
                                                        "Kedi.webp" => _("Kedi Tırmığı"),
                                                        "Ketcap.webp" => _("Ketçap Sıçraması"),
                                                        "Kripto.webp" => _("Kripto"),
                                                        "Lord.webp" => _("Lord Çerçevesi"),
                                                        "Mavi.webp" => _("Mavi Kenar"),
                                                        "Melek.webp" => _("Melek Işığı"),
                                                        "Mutant.webp" => _("Mutant Işıması"),
                                                        "Neon_Alev.webp" => _("Neon Alev"),
                                                        "Neon_Bakir.webp" => _("Neon Bakır"),
                                                        "Neon_Elektrik.webp" => _("Neon Elektrik"),
                                                        "Neon_Gradyan.webp" => _("Neon Gradyan"),
                                                        "Neon_Gradyan2.webp" => _("Neon Gradyan 2"),
                                                        "Neon_Kirmizi.webp" => _("Neon Kırmızı"),
                                                        "Neon_Mavi.webp" => _("Neon Mavi"),
                                                        "Neon_Orman.webp" => _("Neon Orman"),
                                                        "Neon_Palet.webp" => _("Neon Palet"),
                                                        "Neon_Palet2.webp" => _("Neon Palet 2"),
                                                        "Neon_Sari.webp" => _("Neon Sarı"),
                                                        "Neon_Yesil.webp" => _("Neon Yeşil"),
                                                        "Normal_Alev.webp" => _("Normal Alev"),
                                                        "Orman.webp" => _("Orman Çerçevesi"),
                                                        "Palet1.webp" => _("Renk Paleti"),
                                                        "Palet2.webp" => _("Renk Paleti 2"),
                                                        "Parilti.webp" => _("Parıltı"),
                                                        "Parilti2.webp" => _("Parıltı 2"),
                                                        "Pastel_Gokkusagi.webp" => _("Pastel Gökkuşağı"),
                                                        "Piramit.webp" => _("Piramitsel Kenar"),
                                                        "Pis.webp" => _("Pislik Sıçraması"),
                                                        "Pokemon.webp" => _("Kapsül Renk"),
                                                        "Profesor.webp" => _("Profesör Kenarı"),
                                                        "Renkli.webp" => _("Renkli Kenar"),
                                                        "Saten.webp" => _("Saten Parıltı"),
                                                        "Savasci.webp" => _("Savaşçı Çerçevesi"),
                                                        "Silecek.webp" => _("Silecek İzleri"),
                                                        "Simsek.webp" => _("Şimşek"),
                                                        "Simsek2.webp" => _("Şimşek 2"),
                                                        "Snap.gif" => _("Yıldız Tozu"),
                                                        "Suslu.webp" => _("Süslü Çerçeve"),
                                                        "Turk.webp" => _("Türk Deseni"),
                                                        "Yesil.webp" => _("Yeşil Kenar"),
                                                        "Yildiz.webp" => _("Yıldız Köşeleri"),
                                                        "ZamanAvcisi.webp" => _("Zaman Avcısı"),
                                                    ];

                                    function av_label($file)
                                    {
                                        $n = preg_replace('/\.(webp|png|jpe?g|gif|svg)$/i', '', basename($file));
                                        $n = str_replace(['_', '-'], ' ', $n);
                                        return mb_convert_case($n, MB_CASE_TITLE, "UTF-8");
                                    }

                                    $cfBase        = $currentFrame ? basename($currentFrame) : '';
                                    $currentLabel  = $currentFrame ? ($nameMap[$cfBase] ?? av_label($cfBase)) : 'Çerçeve seçin';
ZONELY_MVC_CODE,
    ],
    'value_current_frame' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentFrame ?: '');
ZONELY_MVC_CODE,
    ],
    'value_current_frame_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $currentFrame ? '' : 'display:none';
ZONELY_MVC_CODE,
    ],
    'value_current_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentLabel);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_files_as_abs_base_basename_abs_url_avatar_base_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($files as $abs): $base = basename($abs);
                                                            $url = $avatarBase . '/' . $base;
ZONELY_MVC_CODE,
    ],
    'value_current_frame_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($currentFrame === $url ? ' active' : '');
ZONELY_MVC_CODE,
    ],
    'value_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($url);
ZONELY_MVC_CODE,
    ],
    'value_url_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($url);
ZONELY_MVC_CODE,
    ],
    'value_name_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($nameMap[$base] ?? av_label($base));
ZONELY_MVC_CODE,
    ],
    'end_loop_roles_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_current_frame_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentFrame);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_files_as_abs_base_basename_abs_url_avatar_base_base_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($files as $abs): $base = basename($abs);
                                                        $url = $avatarBase . '/' . $base;
ZONELY_MVC_CODE,
    ],
    'value_url_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($url);
ZONELY_MVC_CODE,
    ],
    'value_current_frame_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $currentFrame === $url ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_name_map_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($nameMap[$base] ?? av_label($base));
ZONELY_MVC_CODE,
    ],
    'end_loop_roles_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_current_weight' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$currentWeight, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_is_reapply' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$isReapply = filter_var($getPermCheck['re_applied'] ?? 0, FILTER_VALIDATE_BOOLEAN);
                                        $isDefault = filter_var($getPermCheck['default_role'] ?? 0, FILTER_VALIDATE_BOOLEAN);
                                        $isBanned = filter_var($getPermCheck['banned_role'] ?? 0, FILTER_VALIDATE_BOOLEAN);
                                        $isMuted = filter_var($getPermCheck['muted_role'] ?? 0, FILTER_VALIDATE_BOOLEAN);
ZONELY_MVC_CODE,
    ],
    'value_is_reapply' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isReapply ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_default' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isDefault ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_banned' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isBanned ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_muted' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isMuted ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'prepare_grp' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$grp = $loggedDb->prepare("SELECT id, name FROM zonely_perms_groups WHERE id = ?");
                            $grp->execute([get('id')]);
                            $grpRow = $grp->fetch(PDO::FETCH_ASSOC);
                            $groupName = $grpRow['name'] ?? '';

                            $permStmt = $loggedDb->prepare("
    SELECT permission, server
    FROM zonely_perms_group_permissions
    WHERE name = ?
    ORDER BY row_order ASC
");
                            $permStmt->execute([$groupName]);
                            $existingPerms = $permStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_current_perms' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$currentPerms = json_decode($getPermCheck["web_perms"], true) ?: [];

                                        $options = [
                                            'support'        => _('Canlı Destek'),
                                            'supportcenter'  => _('Destek Merkezi'),
                                            'consultations'  => _('İstişare'),
                                            'comments'       => _('Duyuru Yorumları'),
                                            'reports'        => _('Raporlar'),
                                            'domains'        => _('DNS Yönetimi'),
                                            'broadcasts'     => _('Duyurular'),
                                            'notifications'  => _('Bildirimler'),
                                            'giveaways'      => _('Çekilişler'),
                                            'introductions'  => _('Tanıtımlar'),
                                            'products'       => _('Ürünler'),
                                            'golds'          => _('Altın Bankası'),
                                            'hosting'        => _('Hosting'),
                                            'licenses'       => _('Siparişler'),
                                            'updates'        => _('Güncellemeler'),
                                            'pays'           => _('Ödeme'),
                                            'users'          => _('Kullanıcılar'),
                                            'perms'          => _('Roller'),
                                            'roleperms'          => _('Yetkililer'),
                                            'engellemeler'   => _('Cezalar'),
                                            'references'     => _('Referanslar'),
                                            'reviews'        => _('Müşteri Yorumları'),
                                            'settings'       => _('Sistem Ayarları'),
                                            'generalsettings'       => _('Genel Ayarlar'),
                                            'shopsettings'      => _('Mağaza Ayarları'),
                                            'webhooks'      => _('Webhook Ayarları'),
                                            'supportsettings'      => _('Destek Ayarları'),
                                            'mail'      => _('Mail Ayarları'),
                                            'maileditor'      => _('Mail Şablonları'),
                                            'pages'          => _('Tema Editorü'),
                                            'routefilters'   => _('Rota Filtreleri'),
                                            'themeeditor'    => _('Tema Düzenleyici'),
                                            'themesettings'  => _('Tema Ayarları'),
                                            'upgrades'       => _('Yükseltmeler'),
                                            'addons'         => _('Eklentiler'),
                                            'logs'           => _('Loglar'),
                                            'backups'        => _('Yedeklemeler'),
                                            'currencies'     => _('Para Birimleri'),
                                            'roadmaps'       => _('Yol Haritası'),
                                            'menus'          => _('Menüler'),
                                            'apikeys'        => _('API Anahtarları'),
                                            'seo'            => _('SEO Ayarları'),
                                            'packets'        => _('Paketler'),
                                            'question'       => _('Sorular'),
                                            'servers'        => _('Sunucular'),
                                            'specialpages'   => _('Özel Sayfalar'),
                                            'games'          => _('Oyunlar'),
                                            'seasons'        => _('Sezonlar'),
                                            'areas'          => _('Alanlar'),
                                            'appeals'        => _('Müracaatlar'),
                                            'redemptions'    => _('Çekler'),
                                            'histories'      => _('Geçmişler'),
                                            'goals'          => _('Hedefler'),
                                            'votes'          => _('Oylamalar'),
                                            'sliders'        => _('Kaydırıcılar'),
                                            'languages'      => _('Diller'),
                                            'variants'      => _('Varyantlar'),
                                            'auctions'      => _('Mezatlar'),
                                            'footer'      => 'Footer',
                                            'css'      => 'CSS',
                                            'status'      => _('Durumlar'),
                                            'creditdisplay'      => _('Kredi Ekranı'),
                                            'campaing'      => _('Kampanyalar'),
                                            'suggestions'      => _('Öneriler'),
                                            'convert'      => _('Dönüştürme'),
                                            'ai'      => _('AI Asistanı'),
                                            'popups'      => _('Popuplar'),
                  'templates'      => _('Şablonlar'),
                  'templatechanges'      => _('Şablon Değişiklikleri'),
                  'meetings'      => _('Toplantı'),
                                        ];
                                        $selected = $_POST['perms_web'] ?? [];
                                        foreach ($options as $value => $label):
                                            $isChecked = in_array($value, $currentPerms, true);
ZONELY_MVC_CODE,
    ],
    'value_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $value;
ZONELY_MVC_CODE,
    ],
    'value_value_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $value;
ZONELY_MVC_CODE,
    ],
    'value_is_checked' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isChecked ? 'checked="checked"' : '';
ZONELY_MVC_CODE,
    ],
    'value_value_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $value;
ZONELY_MVC_CODE,
    ],
    'value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $label;
ZONELY_MVC_CODE,
    ],
    'end_loop_roles_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_get_perm_check' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getPermCheck["duration"] == null) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_perm_check_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getPermCheck["duration"] != null) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_perm_check_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getPermCheck["duration"] != null) ? null : 'style="display: none;"';
ZONELY_MVC_CODE,
    ],
    'value_get_perm_check_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPermCheck["duration"];
ZONELY_MVC_CODE,
    ],
    'value_selected_discord_guild_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$selectedDiscordGuildId, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_discord_role_options_as_role_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($discordRoleOptions as $roleRow):
ZONELY_MVC_CODE,
    ],
    'prepare_rgid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rgid = trim((string)($roleRow['guild_id'] ?? ''));
                                                $rid = trim((string)($roleRow['role_id'] ?? ''));
                                                $rname = trim((string)($roleRow['role_name'] ?? ''));
                                                $rcolor = trim((string)($roleRow['role_color'] ?? ''));
                                                if ($rgid === '' || $rid === '' || $rname === '') continue;
                                                $guildLabel = $discordGuildOptions[$rgid] ?? $rgid;
ZONELY_MVC_CODE,
    ],
    'value_rid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($rid, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_rgid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($rgid, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_rcolor' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($rcolor, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_selected_discord_role_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedDiscordRoleId === $rid) ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_rname' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($rname, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_roles_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_selected_discord_sync_nickname' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedDiscordSyncNickname ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_discord_only_linked' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedDiscordOnlyLinked ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_account_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserAvatar($getAccount["id"]);
ZONELY_MVC_CODE,
    ],
    'value_get_perm_check_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPermCheck["html"];
ZONELY_MVC_CODE,
    ],
    'request_id_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updatePerms');
ZONELY_MVC_CODE,
    ],
    'end_if_roles_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
