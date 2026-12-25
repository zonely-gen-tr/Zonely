<?php

declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

final class OrderActions
{
    public const ACTIONS = [
        'toggle_suspend' => ['AdminOrders', 'AdminOrdersActionController', 'Askıya Al'],
        'reset_duration' => ['AdminOrders', 'AdminOrdersActionController', 'Süreyi Sıfırla'],
        'renew' => ['AdminOrders', 'AdminOrdersActionController', 'Yenile'],
        'process' => ['AdminOrders', 'AdminOrdersActionController', 'İşleme Al'],
        'transfer' => ['AdminOrders', 'ProductsMinecraftTransferController', 'Oyuna Aktar'],
        'move' => ['Products', 'ProductsMoveController', 'Ürünü Taşı'],
        'delete' => ['AdminOrders', 'LicensesDeleteSelectedController', 'Seçilenleri Sil'],
        'reorder' => ['AdminOrders', 'LicensesReorderController', 'Sıralamayı Kaydet'],
    ];

    public static function id($value): int
    {
        return (int) filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    }

    public static function ids($value): array
    {
        if (!is_string($value) || $value === '')
            return [];
        $parts = explode(',', $value, 101);
        if (count($parts) > 100)
            return [];
        $ids = array_map([self::class, 'id'], $parts);
        return in_array(0, $ids, true) ? [] : array_values(array_unique($ids));
    }
}
