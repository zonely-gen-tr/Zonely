<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once __ROOT__ . '/Files/Src/MVC/Services/AuctionText.php';
$product = $db->prepare("SELECT * FROM auction_items WHERE id = ?");
    $product->execute(array(get("id")));
    $getNotifications = $product->fetch();
    if (!$getNotifications) { http_response_code(404); throw new \RuntimeException('Mezat bulunamadı.'); }
    $modalTitle       = zonelyAuctionMc2Html($getNotifications['custom_title']);
    $modalDescription = !empty($getNotifications['description'])
        ? zonelyAuctionMc2Html($getNotifications['description'])
        : '';


    $enchantmentNames = [
        'PROTECTION'           => _('Koruma'),
        'FIRE_PROTECTION'      => _('Ateş Koruması'),
        'FEATHER_FALLING'      => _('Yumuşak İniş'),
        'BLAST_PROTECTION'     => _('Patlama Koruması'),
        'PROJECTILE_PROTECTION' => _('Fırlatma Koruması'),
        'RESPIRATION'          => _('Solungaç'),
        'AQUA_AFFINITY'        => _('Su İştahı'),
        'THORNS'               => _('Dikenler'),
        'DEPTH_STRIDER'        => _('Derin Adım'),
        'FROST_WALKER'         => _('Buz Yürüyüşü'),
        'SHARPNESS'            => _('Keskinlik'),
        'SMITE'                => _('Elem'),
        'BANE_OF_ARTHROPODS'   => _('Eklem Bacaklı Avcısı'),
        'KNOCKBACK'            => _('Geri Tepme'),
        'FIRE_ASPECT'          => _('Alevden Çehre'),
        'LOOTING'              => _('Yağma'),
        'SWEEPING_EDGE'        => _('Süpürücü Kenar'),
        'EFFICIENCY'           => _('Verimlilik'),
        'SILK_TOUCH'           => _('İpeksi Dokunuş'),
        'UNBREAKING'           => _('Dayanıklılık'),
        'FORTUNE'              => _('Talih'),
        'POWER'                => _('Güç'),
        'PUNCH'                => _('Darbe'),
        'FLAME'                => _('Alev'),
        'INFINITY'             => _('Sonsuzluk'),
        'LURE'                 => _('Çekim'),
        'LUCK_OF_THE_SEA'      => _('Deniz Şansı'),
        'MENDING'              => _('Onarım'),
        'PIERCING'             => _('Delici'),
        'QUICK_CHARGE'         => _('Hızlı Şarj'),
        'MULTISHOT'            => _('Çoklu Atış'),
        'CHANNELING'           => _('Yönlendirme'),
        'IMPALING'             => _('Saplama'),
        'RIPTIDE'              => _('Akıntı'),
        'LOYALTY'              => _('Sadakat'),
        'VANISHING_CURSE'      => _('Kaybolma Laneti'),
        'BINDING_CURSE'        => _('Bağlanma Laneti'),
    ];
    $enchants = [];
    if (!empty($getNotifications['enchantments'])) {
        foreach (explode(',', $getNotifications['enchantments']) as $p) {
            if (strpos($p, ':') !== false) {
                list($k, $l) = explode(':', $p);
                $enchants[] = ['key' => strtoupper($k), 'lvl' => intval($l)];
            }
        }
    }
    $categories = $db->prepare("SELECT * FROM auctionservers WHERE id = ?");
    $categories->execute(array($getNotifications["server_id"]));
    $readCategories = $categories->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications['material'];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getNotifications['custom_title'], ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'if_empty_get_notifications_quantity' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($getNotifications['quantity'])):
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo intval($getNotifications['quantity']);
ZONELY_MVC_CODE,
    ],
    'else_auctions_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_auctions_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["durability_current"];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["durability_max"];
ZONELY_MVC_CODE,
    ],
    'if_enchants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($enchants):
ZONELY_MVC_CODE,
    ],
    'loop_foreach_enchants_as_e_name_enchantment_names_e_key_ucwords_strtol' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($enchants as $e):
                                                            $name = $enchantmentNames[$e['key']]
                                                                ?? ucwords(strtolower(str_replace('_', ' ', $e['key'])));
ZONELY_MVC_CODE,
    ],
    'value_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($name);
ZONELY_MVC_CODE,
    ],
    'value_e' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $e['lvl'];
ZONELY_MVC_CODE,
    ],
    'end_loop_auctions_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_auctions_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_auctions_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_read_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $readCategories["name"];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserDisplayName($getNotifications["user_id"]);
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["user_id"];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserDisplayName($getNotifications["user_id"]);
ZONELY_MVC_CODE,
    ],
    'if_get_notifications_material_echo_option_value_get_notifications_ma' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getNotifications['material']) {
                                            echo '<option value="' . $getNotifications['material'] . '">' . $getNotifications['material'] . '</option>';
                                        } else {
                                            echo '<option value="">' . _('Bir eşya seçin...') . '</option>';
                                        }
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["custom_title"];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["description"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["credit_cost"];
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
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
                    echo $csrf->input('updateAuctions');
ZONELY_MVC_CODE,
    ],
    'end_if_auctions_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
