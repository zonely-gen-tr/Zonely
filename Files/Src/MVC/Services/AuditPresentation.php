<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/AuditSql.php';

final class AuditPresentation
{
    private array $columns = [],
        $actors = [],
        $targets = [],
        $userRows = [];

    private const USER_TABLES = ['lastcredits', 'orders', 'banneds', 'supports', 'supportanswers', 'appeals', 'appeal_answers', 'task_assignees', 'notifications', 'productlicenses', 'licenses', 'zonely_admin_credit_requests'];

    private const RESOURCES = [
        'seo_settings_v2' => ['SEO ayarları', 'SEO ayarı', 'search'],
        'status' => ['Hizmet durumları', 'hizmet', 'activity'],
        'tasks' => ['Görevler', 'görev', 'check-square'],
        'task_assignees' => ['Görev atamaları', 'görev ataması', 'user-check'],
        'task_checklists' => ['Görev kontrol listeleri', 'görev maddesi', 'check-square'],
        'scheduled_tasks' => ['Zamanlanmış görevler', 'zamanlanmış görev', 'clock'],
        'scheduled_task_logs' => ['Görev çalışma geçmişi', 'görev çalışması', 'clock'],
        'smm_service_providers' => ['Servis sağlayıcıları', 'servis sağlayıcısı', 'share-2'],
        'smm_provider_services' => ['SMM servisleri', 'SMM servisi', 'list'],
        'zonely_perms_groups' => ['Yetki grupları', 'yetki grubu', 'shield'],
        'zonely_perms_group_permissions' => ['Grup izinleri', 'grup izni', 'shield'],
        'appeals' => ['Başvurular', 'başvuru', 'file-text'],
        'appeal_questions' => ['Katılım soruları', 'katılım sorusu', 'help-circle'],
        'appeal_answers' => ['Başvuru yanıtları', 'başvuru yanıtı', 'message-circle'],
        'webhook' => ['Webhook bağlantıları', 'webhook', 'link'],
        'plugin_servers' => ['Eklenti sunucuları', 'eklenti sunucusu', 'server'],
        'productlicenses' => ['Ürün lisansları', 'ürün lisansı', 'key'],
        'licenses' => ['Lisanslar', 'lisans', 'key'],
        'expiries' => ['Süreli yetkiler', 'süreli yetki', 'clock'],
        'ips' => ['IP kayıtları', 'IP kaydı', 'globe'],
        'widgets' => ['Widgetler', 'widget', 'layout'],
        'notifications' => ['Bildirimler', 'bildirim', 'bell'],
        'helpcenter' => ['Yardım merkezi', 'yardım içeriği', 'help-circle'],
        'helptopics' => ['Yardım konuları', 'yardım konusu', 'help-circle'],
        'votepage' => ['Oy verme sayfaları', 'oy verme sayfası', 'thumbs-up'],
        'goals' => ['Hedefler', 'hedef', 'target'],
        'spinwin' => ['Çarkıfelek', 'çarkıfelek ayarı', 'disc'],
        'spinwinawards' => ['Çarkıfelek ödülleri', 'çarkıfelek ödülü', 'gift'],
        'punishments' => ['Cezalar', 'ceza', 'slash'],
        'banneds' => ['Yasaklamalar', 'yasaklama', 'slash'],
        'mutes' => ['Susturmalar', 'susturma', 'mic-off'],
        'userslist' => ['Kullanıcılar', 'kullanıcı', 'user'],
        'products' => ['Ürünler', 'ürün', 'package'],
        'productcategories' => ['Kategoriler', 'kategori', 'folder'],
        'productcoupons' => ['Ürün kuponları', 'kupon', 'tag'],
        'productpackets' => ['Paketler', 'paket', 'package'],
        'variants' => ['Varyantlar', 'varyant', 'git-branch'],
        'variant_options' => ['Varyant seçenekleri', 'varyant seçeneği', 'list'],
        'orders' => ['Siparişler', 'sipariş', 'shopping-bag'],
        'orderproducts' => ['Sipariş ürünleri', 'sipariş ürünü', 'shopping-bag'],
        'lastcredits' => ['Kredi hareketleri', 'kredi hareketi', 'dollar-sign'],
        'payment' => ['Ödeme altyapıları', 'ödeme altyapısı', 'credit-card'],
        'paymentlist' => ['Ödeme kayıtları', 'ödeme', 'credit-card'],
        'paymentsettings' => ['Ödeme yöntemleri', 'ödeme yöntemi', 'credit-card'],
        'currencies' => ['Para birimleri', 'para birimi', 'dollar-sign'],
        'credits' => ['Kredi ayarları', 'kredi ayarı', 'dollar-sign'],
        'redemptions' => ['Çekler', 'çek', 'gift'],
        'auction_items' => ['Mezatlar', 'mezat', 'award'],
        'campaings' => ['Kampanyalar', 'kampanya', 'percent'],
        'settings' => ['Site ayarları', 'site ayarı', 'settings'],
        'seo_settings' => ['SEO ayarları', 'SEO ayarı', 'search'],
        'servers' => ['Sunucular', 'sunucu', 'server'],
        'seasons' => ['Sezonlar', 'sezon', 'calendar'],
        'menus' => ['Menüler', 'menü', 'menu'],
        'footermenus' => ['Alt menüler', 'alt menü', 'menu'],
        'routefilters' => ['Rota filtreleri', 'rota filtresi', 'git-branch'],
        'specialpages' => ['Özel sayfalar', 'özel sayfa', 'file-text'],
        'pages' => ['Sayfalar', 'sayfa', 'file-text'],
        'broadcasts' => ['Duyurular', 'duyuru', 'bell'],
        'sliders' => ['Slaytlar', 'slayt', 'image'],
        'perms' => ['Roller ve yetkiler', 'rol', 'shield'],
        'games' => ['Oyunlar', 'oyun', 'play-circle'],
        'image' => ['Görseller', 'görsel', 'image'],
        'giveaway' => ['Çekilişler', 'çekiliş', 'gift'],
        'supports' => ['Destek talepleri', 'destek talebi', 'help-circle'],
        'supportanswers' => ['Destek yanıtları', 'destek yanıtı', 'message-circle'],
        'supportcategories' => ['Destek kategorileri', 'destek kategorisi', 'folder'],
        'banneds' => ['Yasaklamalar', 'yasaklama', 'slash'],
        'ipbans' => ['IP yasakları', 'IP yasağı', 'shield'],
        'webhooks' => ['Webhooklar', 'webhook', 'link'],
        'zonely_community_state' => ['Anketler ve sezonlar', 'anket ve sezon ayarı', 'layers'],
        'zonely_navigation_state' => ['Sayfa yaratıcısı', 'sayfa ve menü ayarı', 'layout'],
        'zonely_reward_games_state' => ['Kasalar ve ödüller', 'kasa ve ödül ayarı', 'gift'],
        'zonely_treas_hosting_state' => ['Barındırma ayarları', 'barındırma ayarı', 'server'],
        'zonely_admin_credit_requests' => ['Yönetim kredi işlemleri', 'kredi işlemi', 'dollar-sign'],
    ];

    private const FIELDS = ['title' => 'Başlık', 'name' => 'Ad', 'nick' => 'Kullanıcı adı', 'username' => 'Kullanıcı adı', 'credit' => 'Bakiye', 'price' => 'Fiyat', 'amount' => 'Tutar', 'status' => 'Durum', 'enabled' => 'Etkinlik', 'active' => 'Etkinlik', 'visible' => 'Görünürlük', 'description' => 'Açıklama', 'stock' => 'Stok', 'discount' => 'İndirim', 'expiry_at' => 'Bitiş tarihi', 'expires_at' => 'Bitiş tarihi', 'created_at' => 'Tarih', 'server_id' => 'Sunucu', 'userid' => 'Kullanıcı', 'user_id' => 'Kullanıcı', 'image' => 'Görsel', 'avatar' => 'Avatar', 'link' => 'Bağlantı', 'parent_id' => 'Üst menü', 'sort_order' => 'Sıra', 'row_order' => 'Sıra', 'payload' => 'İçerik'];

    public function __construct(
        private $db
    ) {}

    public static function known(string $table): bool
    {
        return isset(\mvc_i18n_literals(self::RESOURCES)[strtolower($table)]);
    }

    public static function resource(string $table): array
    {
        return \mvc_i18n_literals(self::RESOURCES)[strtolower($table)] ?? [\mvc_i18n_label('ui_70d2cbaf2af9f021'), \mvc_i18n_label('ui_77d18b3a7a463de5'), 'database'];
    }

    public static function filterOptions(): array
    {
        $options = ['all' => \mvc_i18n_label('ui_9db22aa3fe8c7d3f'), 'finance' => 'Kredi hareketleri'];
        foreach (\mvc_i18n_literals(self::RESOURCES) as $table => $r)
            if ($table !== 'lastcredits')
                $options['table:' . $table] = $r[0];
        $options['other'] = \mvc_i18n_label('ui_a32b0bd1b2d7cdb2');
        return $options;
    }

    public static function tablesForGroup(string $group): array
    {
        if ($group === 'other')
            return array_keys(\mvc_i18n_literals(self::RESOURCES));
        $out = [];
        foreach (\mvc_i18n_literals(self::RESOURCES) as $table => $r) {
            $info = AuditSql::inspect('UPDATE ' . $table . ' SET id=1');
            if ($info['category'] === $group)
                $out[] = $table;
        }
        return $out;
    }

    private function q(string $sql, array $p = [])
    {
        $s = $this->db->prepare($sql);
        $s->execute($p);
        return $s;
    }

    public function columns(string $table): array
    {
        if (isset($this->columns[$table]))
            return $this->columns[$table];
        if (!preg_match('/^[A-Za-z0-9_]+$/D', $table))
            return [];
        try {
            $rows = $this->q('SHOW FULL COLUMNS FROM `' . $table . '`')->fetchAll(\PDO::FETCH_ASSOC);
            $out = [];
            foreach ($rows as $r)
                $out[(string) $r['Field']] = $r;
            return $this->columns[$table] = $out;
        } catch (\Throwable $e) {
            return $this->columns[$table] = [];
        }
    }

    private static function image(string $value): string
    {
        if (str_starts_with($value, '/') && !str_starts_with($value, '//') && !str_contains($value, '\\'))
            return $value;
        return filter_var($value, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['https', 'http'], true) ? $value : '/Files/Assets/img/visitors/user.svg';
    }

    public function people(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));
        $missing = array_values(array_diff($ids, array_keys($this->actors)));
        if (!$missing)
            return $this->actors;
        $cols = $this->columns('userslist');
        $names = array_values(array_intersect(['nick', 'username', 'subname', 'lastname'], array_keys($cols)));
        $users = [];
        $online = [];
        $presence = false;
        if ($names)
            try {
                $users = $this->q('SELECT id,`' . implode('`,`', $names) . '` FROM userslist WHERE id IN (' . implode(',', array_fill(0, count($missing), '?')) . ')', $missing)->fetchAll(\PDO::FETCH_ASSOC);
            } catch (\Throwable $e) {
            }
        if ($this->columns('onlineuserslist'))
            try {
                $active = $this->q('SELECT DISTINCT userid FROM onlineuserslist WHERE userid IN (' . implode(',', array_fill(0, count($missing), '?')) . ') AND expiry_at>NOW()', $missing)->fetchAll(\PDO::FETCH_ASSOC);
                $online = array_map('intval', array_column($active, 'userid'));
                $presence = true;
            } catch (\Throwable $e) {
            }
        foreach ($missing as $id)
            $this->actors[$id] = ['id' => $id, 'name' => \mvc_i18n_label('ui_b9ae526d3d183bd9'), 'avatar' => '/Files/Assets/img/visitors/user.svg', 'online' => null, 'exists' => false];
        foreach ($users as $u) {
            $id = (int) $u['id'];
            $name = trim((string) ($u['nick'] ?? $u['username'] ?? ''));
            if ($name === '' || $name === '0')
                $name = trim(($u['subname'] ?? '') . ' ' . ($u['lastname'] ?? ''));
            $avatar = '/Files/Assets/img/visitors/user.svg';
            if (function_exists('getUserAvatar'))
                try {
                    $avatar = self::image((string) \getUserAvatar($id));
                } catch (\Throwable $e) {
                }
            $this->actors[$id] = ['id' => $id, 'name' => $name !== '' ? $name : \mvc_i18n_label('ui_f67d72c7a7e405b1'), 'avatar' => $avatar, 'online' => $presence ? in_array($id, $online, true) : null, 'exists' => true];
        }
        return $this->actors;
    }

    public function person(int $id, string $snapshot = ''): array
    {
        if ($id === 0)
            return ['id' => 0, 'name' => \mvc_i18n_label('ui_984694b133785493'), 'avatar' => '/Files/Assets/img/visitors/robot.svg', 'online' => null, 'exists' => true];
        $this->people([$id]);
        $p = $this->actors[$id];
        if ($snapshot !== '' && !str_starts_with($snapshot, 'Hesap #'))
            $p['name'] = $snapshot;
        return $p;
    }

    public function namesCondition(): string
    {
        $cols = array_intersect(['nick', 'username', 'subname', 'lastname'], array_keys($this->columns('userslist')));
        return $cols ? "CONCAT_WS(' '," . implode(',', array_map(fn($c) => '`' . $c . '`', $cols)) . ')' : "''";
    }

    public function prefetch(array $rows): void
    {
        $refs = [];
        $groups = [];
        $people = array_column($rows, 'executed_by');
        foreach ($rows as $row) {
            $ref = AuditSql::userReference((string) $row['executed_sql']);
            if (!$ref)
                continue;
            $refs[] = $ref;
            if ($ref['action'] === 'UPDATE' && in_array($ref['table'], self::USER_TABLES, true) && isset($ref['keys']['id']) && !isset($ref['keys']['userid']) && !isset($ref['keys']['user_id']))
                $groups[$ref['table']][$ref['keys']['id']] = $ref['keys']['id'];
        }
        foreach ($groups as $table => $ids) {
            $cols = $this->columns($table);
            $field = array_values(array_intersect(['userid', 'user_id'], array_keys($cols)))[0] ?? null;
            if (!$field || !isset($cols['id']))
                continue;
            foreach ($ids as $id)
                $this->userRows[$table . ':' . $id] = 0;
            try {
                $records = $this->q('SELECT id,`' . $field . '` AS user_id FROM `' . $table . '` WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')', array_values($ids))->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($records as $record)
                    $this->userRows[$table . ':' . $record['id']] = (int) $record['user_id'];
            } catch (\Throwable $e) {
            }
        }
        foreach ($refs as $ref)
            if ($id = $this->subjectId($ref))
                $people[] = $id;
        $this->people($people);
        $groups = [];
        foreach ($rows as $row) {
            $info = AuditSql::inspect((string) $row['executed_sql']);
            if ($info['target'] !== '' && $info['action'] !== 'DELETE' && self::known($info['table']) && !isset($info['fields']['title']) && !isset($info['fields']['name']))
                $groups[$info['table']][$info['target']] = $info['target'];
        }
        foreach ($groups as $table => $ids) {
            if (in_array($table, ['userslist', 'settings', 'zonely_community_state', 'zonely_navigation_state', 'zonely_reward_games_state'], true))
                continue;
            $cols = $this->columns($table);
            $field = array_values(array_intersect(['title', 'name'], array_keys($cols)))[0] ?? null;
            if (!$field || !isset($cols['id']))
                continue;
            foreach ($ids as $id)
                $this->targets[$table . ':' . $id] = false;
            try {
                $records = $this->q('SELECT id,`' . $field . '` AS label FROM `' . $table . '` WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')', array_values($ids))->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($records as $record)
                    $this->targets[$table . ':' . $record['id']] = $record['label'];
            } catch (\Throwable $e) {
            }
        }
    }

    private function subjectId(array $ref): int
    {
        if (!$ref)
            return 0;
        $table = $ref['table'];
        $keys = $ref['keys'];
        if ($table === 'userslist')
            return (int) ($keys['id'] ?? 0);
        if (!in_array($table, self::USER_TABLES, true))
            return 0;
        $cols = $this->columns($table);
        foreach (['userid', 'user_id'] as $field)
            if (isset($cols[$field], $keys[$field]))
                return (int) $keys[$field];
        if ($ref['action'] !== 'UPDATE' || !isset($keys['id']))
            return 0;
        $key = $table . ':' . $keys['id'];
        if (!array_key_exists($key, $this->userRows)) {
            $this->userRows[$key] = 0;
            $field = array_values(array_intersect(['userid', 'user_id'], array_keys($cols)))[0] ?? null;
            if ($field && isset($cols['id']))
                try {
                    $this->userRows[$key] = (int) $this->q('SELECT `' . $field . '` FROM `' . $table . '` WHERE id=? LIMIT 1', [$keys['id']])->fetchColumn();
                } catch (\Throwable $e) {
                }
        }
        return $this->userRows[$key];
    }

    public function enrich(array $r): array
    {
        $subjectId = $this->subjectId($r['_user_reference'] ?? AuditSql::userReference($r['sql']));
        unset($r['_user_reference']);
        $r['target_user'] = $subjectId ? $this->person($subjectId) : null;
        $r['actor'] = $this->person((int) $r['actor_id'], (string) $r['actor_name']);
        $r['actor_name'] = $r['actor']['name'];
        [$label, $noun, $icon] = self::resource($r['table']);
        $r['table_label'] = $label;
        $r['icon'] = $icon;
        $info = AuditSql::inspect($r['sql']);
        $title = '';
        $titleSource = '';
        foreach (['title', 'name', 'nick', 'username'] as $field)
            if (isset($info['fields'][$field]) && preg_match('/^\x27((?:\\\\.|[^\x27])*)\x27$/Ds', $info['fields'][$field], $m) && !in_array($m[1], ['[GIZLENDI]', '[GİZLENDİ]'], true)) {
                $title = mb_substr(str_replace(["\\'", '\\\\'], ["'", '\\'], $m[1]), 0, 100);
                $titleSource = 'record';
                break;
            }
        if ($title === '' && $r['action'] !== 'DELETE' && $r['target'] !== '' && self::known($r['table']) && !in_array($r['table'], ['userslist', 'settings', 'zonely_community_state', 'zonely_navigation_state', 'zonely_reward_games_state'], true)) {
            $cols = $this->columns($r['table']);
            $field = array_values(array_intersect(['title', 'name'], array_keys($cols)))[0] ?? null;
            $key = $r['table'] . ':' . $r['target'];
            if ($field && isset($cols['id'])) {
                if (!array_key_exists($key, $this->targets))
                    try {
                        $this->targets[$key] = $this->q('SELECT `' . $field . '` FROM `' . $r['table'] . '` WHERE id=? LIMIT 1', [$r['target']])->fetchColumn();
                    } catch (\Throwable $e) {
                        $this->targets[$key] = false;
                    }
                $title = mb_substr((string) ($this->targets[$key] ?? ''), 0, 100);
                if ($title !== '')
                    $titleSource = 'current';
            }
        }
        $object = $title !== '' ? '“' . $title . \mvc_i18n_label('ui_1eb94f7423f01fd0') . $noun . \mvc_i18n_label('ui_41e3faaa1abd3cc0') : ($r['target'] !== '' ? '#' . $r['target'] . \mvc_i18n_label('ui_38c63123813eda02') . $noun . \mvc_i18n_label('ui_41e3faaa1abd3cc0') : 'bir ' . $noun . \mvc_i18n_label('ui_41e3faaa1abd3cc0'));
        if ($noun === 'kayıt')
            $object = $title !== '' ? '“' . $title . \mvc_i18n_label('ui_be48384b5dd90468') : ($r['target'] !== '' ? '#' . $r['target'] . \mvc_i18n_label('ui_d7cd4c708e178e9a') : \mvc_i18n_label('ui_8e707933e92d0a89'));
        $verbs = ['INSERT' => \mvc_i18n_label('ui_9dd048b3dfcb4e13'), 'UPDATE' => \mvc_i18n_label('ui_44593fb2c5104fb9'), 'DELETE' => 'sildi', 'REPLACE' => 'yeniledi', 'CREATE' => \mvc_i18n_label('ui_9dd048b3dfcb4e13'), 'ALTER' => \mvc_i18n_label('ui_8639908ed3865632'), 'DROP' => \mvc_i18n_label('ui_89385a234336a906'), 'TRUNCATE' => \mvc_i18n_label('ui_410e185924847182'), 'RENAME' => \mvc_i18n_label('ui_f791724d5b6cc3d4')];
        $sentence = $object . ' ' . ($verbs[$r['action']] ?? \mvc_i18n_label('ui_3c5344d634166152')) . '.';
        if ($r['table'] === 'settings')
            $sentence = \mvc_i18n_label('ui_78ae41ab5957bfa8');
        $stateLabels = ['zonely_community_state' => \mvc_i18n_label('ui_d440c8b2a0d6bed0'), 'zonely_navigation_state' => \mvc_i18n_label('ui_2fa339effc3cdef3'), 'zonely_reward_games_state' => \mvc_i18n_label('ui_9f18a97e8243f894')];
        if (isset($stateLabels[$r['table']]) && in_array($r['action'], ['INSERT', 'UPDATE', 'REPLACE'], true))
            $sentence = $stateLabels[$r['table']];
        if ($r['table'] === 'seo_settings_v2' && in_array($r['action'], ['INSERT', 'UPDATE', 'REPLACE'], true))
            $sentence = ($title !== '' ? '“' . $title . \mvc_i18n_label('ui_3046723a11057856') : '') . \mvc_i18n_label('ui_f2747cfd8eab5141');
        if ($r['table'] === 'userslist' && $r['amount'] !== '')
            $sentence = $r['amount_kind'] === 'Yeni bakiye' ? \mvc_i18n_label('ui_1f2405f8860e395b') . $r['amount'] . ' olarak belirledi.' : (str_starts_with($r['amount'], '-') ? \mvc_i18n_label('ui_64d213a5d616a6a3') . ltrim($r['amount'], '-') . \mvc_i18n_label('ui_b57e670e5e0e9d23') : \mvc_i18n_label('ui_a9d20af97365d303') . ltrim($r['amount'], '+') . ' ekledi.');
        $toggleTables = ['products', 'productcategories', 'productcoupons', 'paymentsettings', 'servers', 'seasons', 'menus', 'footermenus', 'routefilters', 'giveaway', 'sliders'];
        foreach (['status', 'enabled', 'active', 'is_active', 'visible'] as $field)
            if ($r['action'] === 'UPDATE' && in_array($r['table'], $toggleTables, true) && isset($info['fields'][$field])) {
                $v = strtolower(trim($info['fields'][$field], "'\" "));
                if (in_array($v, ['0', '1', 'true', 'false', 'on', 'off'], true)) {
                    $yes = in_array($v, ['1', 'true', 'on'], true);
                    $sentence = $object . ' ' . ($field === 'visible' ? ($yes ? \mvc_i18n_label('ui_681b42268c8984f1') : 'gizledi') : ($yes ? \mvc_i18n_label('ui_5f497636862a0811') : \mvc_i18n_label('ui_9e61f518d3c84726'))) . '.';
                    break;
                }
            }
        if (($r['affected_rows'] ?? 0) > 1)
            $sentence .= ' ' . $r['affected_rows'] . \mvc_i18n_label('ui_a4bae08afa820057');
        $r['description_suffix'] = '';
        if ($r['target_user']) {
            $name = $r['target_user']['name'];
            if (!$r['target_user']['exists']) {
                $name .= ' #' . $subjectId;
                $r['target_user']['name'] = $name;
            }
            if ($r['table'] === 'userslist') {
                $suffix = $r['amount'] !== '' ? \mvc_i18n_label('ui_863c626601e3a06c') . mb_substr($sentence, mb_strlen(\mvc_i18n_label('ui_d2ae4020a17311d3'))) : \mvc_i18n_label('ui_a1e6f9b1fc9fdef3') . ($verbs[$r['action']] ?? \mvc_i18n_label('ui_44593fb2c5104fb9')) . '.';
            } else {
                $suffix = \mvc_i18n_label('ui_863c626601e3a06c') . mb_strtolower(mb_substr($sentence, 0, 1)) . mb_substr($sentence, 1);
            }
            $r['description_suffix'] = $suffix;
            $sentence = $name . $suffix;
        }
        $r['description'] = $sentence;
        $r['target_name'] = $title;
        $r['target_name_source'] = $titleSource;
        if ($r['table'] === 'seo_settings_v2')
            $r['fields'] = array_values(array_filter($r['fields'], fn($f) => !in_array($f['field'], ['source', 'detected'], true)));
        $schema = self::known($r['table']) ? $this->columns($r['table']) : [];
        foreach ($r['fields'] as &$f) {
            $comment = trim(strip_tags((string) ($schema[$f['field']]['Comment'] ?? '')));
            $f['label'] = \mvc_i18n_literals(self::FIELDS)[$f['field']] ?? ($comment !== '' ? mb_substr($comment, 0, 80) : $f['field']);
            if ((in_array($f['field'], ['enabled', 'active', 'is_active', 'visible'], true) || ($f['field'] === 'status' && in_array($r['table'], $toggleTables, true))) && in_array(trim($f['value'], "'"), ['0', '1'], true))
                $f['value'] = trim($f['value'], "'") === '1' ? \mvc_i18n_label('ui_e6d7c0b4b5f9b965') : \mvc_i18n_label('ui_5614b703d067a8f9');
            if ($f['field'] === 'credit' && $r['amount'] !== '') {
                $f['label'] = $r['amount_kind'];
                $f['value'] = $r['amount'];
            }
        }
        unset($f);
        return $r;
    }
}
