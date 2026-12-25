<?php

namespace Zonely\MVC\Services;

final class AccountStatusBadge
{
    private const COLORS = [
        'success' => ['#123d2a', '#b7f7d1', '#28794c'],
        'danger' => ['#4f1e27', '#ffd6df', '#aa4c62'],
        'warning' => ['#4a3310', '#ffe7a3', '#9d751c'],
        'info' => ['#16395d', '#d0eaff', '#487eb1'],
        'neutral' => ['#353941', '#edf0f4', '#707781'],
    ];

    public static function support(int $status, bool $banned = false): string
    {
        [$label, $tone] = match ($status) {
            1 => [_('Cevaplanmadı'), 'warning'],
            2 => [_('Cevaplandı'), 'success'],
            3 => [_('Kullanıcı Yanıtı'), 'info'],
            4 => $banned ? [_('Yasaklandı!'), 'danger'] : [_('Kapatıldı'), 'neutral'],
            default => [_('Hata!'), 'danger'],
        };
        return self::render($label, $tone);
    }

    public static function render(string $label, string $tone): string
    {
        [$background, $foreground, $border] = self::COLORS[$tone];
        return '<span class="zn-account-status" data-status-tone="' . $tone . '" style="display:inline-block;'
            . 'padding:.30em .65em;border:1px solid ' . $border . ';border-radius:999px;'
            . 'background-color:' . $background . ';color:' . $foreground . ';font-size:.8em;'
            . 'font-weight:650;line-height:1.2;white-space:nowrap">'
            . htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>';
    }

    public static function legacyStyles(): string
    {
        $scope = 'html body :is([data-developer-view^="profiles."],[data-developer-view="main.auctions"],'
            . '#profile-view-drawer-container,#auctionsweb-container)';
        $tones = [
            'success' => 'success',
            'danger' => 'danger',
            'warning' => 'warning',
            'info' => 'info',
            'primary' => 'info',
            'secondary' => 'neutral',
            'dark' => 'neutral',
        ];
        $styles = '';
        foreach ($tones as $suffix => $tone) {
            [$background, $foreground, $border] = self::COLORS[$tone];
            $classes = array_map(static fn($prefix) => '.' . $prefix . $suffix, [
                'badge-light-',
                'badge-',
                'bg-light-',
                'bg-',
                'text-bg-',
            ]);
            $styles .= $scope . ' .badge:is(' . implode(',', $classes) . '){'
                . 'background-color:' . $background . '!important;color:' . $foreground . '!important;'
                . 'border-color:' . $border . '!important}';
        }
        return $styles;
    }
}
