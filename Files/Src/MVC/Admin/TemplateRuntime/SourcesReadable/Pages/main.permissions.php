<?php

return [
    'prepare_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "perms");
$account = $db->prepare("SELECT * FROM userslist WHERE id = ?");
$account->execute(array($getAdmin["id"]));
$getAccount = $account->fetch();
$discordGuildOptions = [];
$discordRoleOptions = [];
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
$discordPermLog('main.permissions.start', [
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
        $discordPermLog('main.permissions.local.guild_rows', [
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
        $discordPermLog('main.permissions.local.pick', [
            'site_matched' => count($siteMatched),
            'user_matched' => count($userMatched),
            'picked_guild_id' => (string)($picked['guild_id'] ?? ''),
        ]);
        if (is_array($picked) && !empty($picked['guild_id'])) {
            $discordLinkedGuildId = (string)$picked['guild_id'];
            $discordLinkedGuildName = (string)$picked['guild_name'];
            $discordGuildOptions = [$discordLinkedGuildId => $discordLinkedGuildName];

            $stmtRoles = $roleDb->prepare("
                SELECT guild_id, role_id, role_name, role_color, role_position
                FROM discord_guild_role_cache
                WHERE guild_id = ?
                ORDER BY role_position DESC, role_name ASC
            ");
            $stmtRoles->execute([$discordLinkedGuildId]);
            $discordRoleOptions = $stmtRoles->fetchAll(PDO::FETCH_ASSOC) ?: [];
            $discordPermLog('main.permissions.local.roles', [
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
    $discordPermLog('main.permissions.local.error', [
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
$discordPermLog('main.permissions.final', [
    'guild_id' => $discordLinkedGuildId,
    'roles_count' => count($discordRoleOptions),
    'selected_role_id' => (string)$selectedDiscordRoleId,
    'selected_role_found' => $selectedRoleFound,
]);
ZONELY_MVC_CODE,
    ],
    'if_get_target_permissions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'permissions') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll') :
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                        $csrf = new CSRF('csrf-sessions', 'csrf-token');
                        echo $csrf->input('insertPerms');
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
    'prepare_avatar_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$avatarBase = "/Files/Assets/img/avatar";
                                                    $absDir = rtrim((string)__ROOT__, '/\\') . $avatarBase;
                                                    $files = glob($absDir . '/*.{webp,png,jpg,jpeg,gif,svg}', GLOB_BRACE) ?: [];

                                                    $currentFrame = $themesArray['avatar_frame'] ?? '';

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

                                                    $frames = [];
                                                    foreach ($files as $abs) {
                                                        $base = basename($abs);
                                                        $url  = $avatarBase . '/' . $base;
                                                        $frames[] = [
                                                            'url'   => $url,
                                                            'label' => $nameMap[$base] ?? av_label($base),
                                                            'active' => ($currentFrame === $url),
                                                        ];
                                                    }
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
    'value_current_frame_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $currentFrame ? "Seçili" : "Çerçeve seçin";
ZONELY_MVC_CODE,
    ],
    'loop_foreach_frames_as_f' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($frames as $f):
ZONELY_MVC_CODE,
    ],
    'value_f' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $f['active'] ? ' active' : '';
ZONELY_MVC_CODE,
    ],
    'value_f_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($f['url']);
ZONELY_MVC_CODE,
    ],
    'value_f_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($f['url']);
ZONELY_MVC_CODE,
    ],
    'value_f_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($f['label']);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_permissions' => [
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
    'loop_foreach_frames_as_f_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($frames as $f):
ZONELY_MVC_CODE,
    ],
    'value_f_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($f['url']);
ZONELY_MVC_CODE,
    ],
    'value_f_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $f['active'] ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_f_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($f['label']);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_permissions_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_options' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$options = [
                                                'support'        => _('Canlı Destek'),
                                                'supportcenter'  => _('Destek Merkezi'),
                                                'consultations'  => zonely_community_label('İstişare'),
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
                                                'traffic'        => _('Ziyaretçiler'),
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
                                                'appeals'        => zonely_community_label('Müracaatlar'),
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
    'value_value_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo in_array($value, $selected) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_value_alternate' => [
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
    'end_loop_admin_main_permissions_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_discord_linked_guild_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$discordLinkedGuildId, ENT_QUOTES, 'UTF-8');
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
    'value_rname' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($rname, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_permissions_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_get_account_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserAvatar($getAccount["id"]);
ZONELY_MVC_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                        $csrf = new CSRF('csrf-sessions', 'csrf-token');
                        echo $csrf->input('insertPerms');
ZONELY_MVC_CODE,
    ],
    'else_admin_main_permissions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_permissions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_permissions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_permissions_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_permissions_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_permissions_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
