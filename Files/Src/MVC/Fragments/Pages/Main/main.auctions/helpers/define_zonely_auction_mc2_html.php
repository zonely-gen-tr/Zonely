<?php

if (!function_exists('zonelyAuctionMc2Html')) {
    function zonelyAuctionMc2Html(string $text): string
    {
        $colors = [
            '0' => '#000000',
            '1' => '#0000AA',
            '2' => '#00AA00',
            '3' => '#00AAAA',
            '4' => '#AA0000',
            '5' => '#AA00AA',
            '6' => '#FFAA00',
            '7' => '#AAAAAA',
            '8' => '#555555',
            '9' => '#5555FF',
            'a' => '#55FF55',
            'b' => '#55FFFF',
            'c' => '#FF5555',
            'd' => '#FF55FF',
            'e' => '#FFFF55',
            'f' => '#FFFFFF',
        ];

        $opened = ['color' => 0, 'bold' => 0, 'strike' => 0, 'underline' => 0, 'italic' => 0];
        $text = nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8'));

        $text = preg_replace_callback('/§([0-9a-fknlmor])/i', function ($match) use (&$opened, $colors) {
            $code = strtolower($match[1]);

            if ($code === 'r') {
                $close = str_repeat('</i>', $opened['italic'])
                    . str_repeat('</u>', $opened['underline'])
                    . str_repeat('</s>', $opened['strike'])
                    . str_repeat('</b>', $opened['bold'])
                    . str_repeat('</span>', $opened['color']);
                $opened = ['color' => 0, 'bold' => 0, 'strike' => 0, 'underline' => 0, 'italic' => 0];
                return $close;
            }

            $tags = [
                'l' => ['bold', '<b>'],
                'm' => ['strike', '<s>'],
                'n' => ['underline', '<u>'],
                'o' => ['italic', '<i>'],
            ];

            if (isset($tags[$code])) {
                $opened[$tags[$code][0]]++;
                return $tags[$code][1];
            }

            if (isset($colors[$code])) {
                $opened['color']++;
                return '<span style="color:' . $colors[$code] . '">';
            }

            return '';
        }, $text);

        return $text
            . str_repeat('</i>', $opened['italic'])
            . str_repeat('</u>', $opened['underline'])
            . str_repeat('</s>', $opened['strike'])
            . str_repeat('</b>', $opened['bold'])
            . str_repeat('</span>', $opened['color']);
    }
}

if (!function_exists('zonelyAuctionPrice')) {
    function zonelyAuctionPrice(float $basePrice, array $settings): array
    {
        $basePrice = max(0, $basePrice);
        $commissionPercent = max(0, (float) ($settings['commission'] ?? 0));
        $commissionAmount = round($basePrice * $commissionPercent / 100, 2);

        return [
            'base' => round($basePrice, 2),
            'commission' => $commissionAmount,
            'total' => round($basePrice + $commissionAmount, 2),
        ];
    }
}

if (!function_exists('zonelyAuctionEnchantments')) {
    function zonelyAuctionEnchantments(): array
    {
        return [
            'PROTECTION' => _('Koruma'),
            'FIRE_PROTECTION' => _('Ateş Koruması'),
            'FEATHER_FALLING' => _('Yumuşak İniş'),
            'BLAST_PROTECTION' => _('Patlama Koruması'),
            'PROJECTILE_PROTECTION' => _('Fırlatma Koruması'),
            'RESPIRATION' => _('Solungaç'),
            'AQUA_AFFINITY' => _('Su İştahı'),
            'THORNS' => _('Dikenler'),
            'DEPTH_STRIDER' => _('Derin Adım'),
            'FROST_WALKER' => _('Buz Yürüyüşü'),
            'SHARPNESS' => _('Keskinlik'),
            'SMITE' => _('Elem'),
            'BANE_OF_ARTHROPODS' => _('Eklem Bacaklı Avcısı'),
            'KNOCKBACK' => _('Geri Tepme'),
            'FIRE_ASPECT' => _('Alevden Çehre'),
            'LOOTING' => _('Yağma'),
            'SWEEPING_EDGE' => _('Süpürücü Kenar'),
            'EFFICIENCY' => _('Verimlilik'),
            'SILK_TOUCH' => _('İpeksi Dokunuş'),
            'UNBREAKING' => _('Dayanıklılık'),
            'FORTUNE' => _('Talih'),
            'POWER' => _('Güç'),
            'PUNCH' => _('Darbe'),
            'FLAME' => _('Alev'),
            'INFINITY' => _('Sonsuzluk'),
            'LURE' => _('Çekim'),
            'LUCK_OF_THE_SEA' => _('Deniz Şansı'),
            'MENDING' => _('Onarım'),
            'PIERCING' => _('Delici'),
            'QUICK_CHARGE' => _('Hızlı Şarj'),
            'MULTISHOT' => _('Çoklu Atış'),
            'CHANNELING' => _('Yönlendirme'),
            'IMPALING' => _('Saplama'),
            'RIPTIDE' => _('Akıntı'),
            'LOYALTY' => _('Sadakat'),
            'VANISHING_CURSE' => _('Kaybolma Laneti'),
            'BINDING_CURSE' => _('Bağlanma Laneti'),
        ];
    }
}

$serverId = isset($_GET['id']) ? max(0, (int) $_GET['id']) : 0;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$pageSize = 12;
$enchantmentNames = zonelyAuctionEnchantments();
