<?php

declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

final class ProductEditor
{
    public const ACTIONS = [
        'ekle' => ['ProductsAddController', 'insertProducts', 'Ürün Ekle'],
        'duzenle' => ['ProductsUpdateController', 'updateProducts', 'Ürünü Düzenle'],
        'kopyala' => ['ProductsCopyController', 'copyProducts', 'Ürünü Kopyala'],
    ];

    public const CATEGORY_ACTIONS = [
        'kategori-ekle' => ['CategoriesAddController', 'insertProductCategories', 'Kategori Ekle'],
        'kategori-duzenle' => ['CategoriesUpdateController', 'updateProductCategories', 'Kategoriyi Düzenle'],
        'kategori-kopyala' => ['CategoriesCopyController', 'copyProductCategories', 'Kategoriyi Kopyala'],
    ];

    public static function load($db, string $action, int $id, array $settings): array
    {
        $demo = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']);
        $tables = $GLOBALS['demoData'] ?? [];
        $product = null;
        $images = [];
        if ($action !== 'ekle' && $id > 0) {
            if ($demo) {
                $products = array_column($tables['products'] ?? [], null, 'id');
                $product = $_SESSION['bootstrap_products_rows'][$id] ?? $products[$id] ?? null;
                if (in_array($id, $_SESSION['bootstrap_products_removed'] ?? [], true)) {
                    $product = null;
                }
                if ($product) {
                    foreach ($tables['image'] ?? [] as $image) {
                        if ((int) $image['productid'] === $id)
                            $images[] = (string) $image['imageName'];
                    }
                    $images = $_SESSION['bootstrap_products_images'][$id] ?? $images;
                }
            } else {
                $query = $db->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
                $query->execute([$id]);
                $product = $query->fetch(\PDO::FETCH_ASSOC) ?: null;
                if ($product) {
                    $query = $db->prepare('SELECT imageName FROM image WHERE productid = ? ORDER BY id');
                    $query->execute([$id]);
                    $images = $query->fetchAll(\PDO::FETCH_COLUMN);
                }
            }
        }

        $options = [
            'categories' => self::categoryRows($db),
            'variants' => $demo
                ? ($tables['variants'] ?? [])
                : self::optionalRows($db, 'SELECT id, name FROM variants ORDER BY name'),
            'roles' => $demo
                ? ($tables['perms'] ?? [])
                : self::optionalRows($db, 'SELECT id, permName FROM perms ORDER BY permName'),
            'servers' => $demo
                ? ($tables['plugin_servers'] ?? [])
                : self::optionalRows($db, 'SELECT id, name FROM plugin_servers ORDER BY name'),
        ];
        $addons = self::json($settings['addons'] ?? '');
        return [
            'product' => $product,
            'images' => $images,
            'options' => $options,
            'digital' => (int) ($settings['licenseStatus'] ?? 0) === 1,
            'game' => (int) ($addons['ingame'] ?? 0) === 1,
            'smm' => (int) ($addons['smmPanel'] ?? 0) === 1,
        ];
    }

    public static function categoryRows($db): array
    {
        if (empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])) {
            return $db->query('SELECT id, parentID, name FROM productcategories ORDER BY name')->fetchAll(\PDO::FETCH_ASSOC);
        }
        return array_values(self::demoCategories());
    }

    private static function demoCategories(): array
    {
        $original = array_column($GLOBALS['demoData']['productcategories'] ?? [], null, 'id');
        $rows = array_replace($original, $_SESSION['bootstrap_categories_rows'] ?? []);
        return array_diff_key($rows, array_flip($_SESSION['bootstrap_categories_removed'] ?? []));
    }

    public static function loadCategory($db, int $id): ?array
    {
        if ($id < 1)
            return null;
        if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']))
            return self::demoCategories()[$id] ?? null;
        $query = $db->prepare('SELECT * FROM productcategories WHERE id = ? LIMIT 1');
        $query->execute([$id]);
        return $query->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    public static function json($value): array
    {
        if (is_array($value))
            return $value;
        if (!is_string($value) || $value === '')
            return [];
        $decoded = json_decode($value, true);
        if (!is_array($decoded)) {
            $decoded = json_decode(html_entity_decode($value, ENT_QUOTES, 'UTF-8'), true);
        }
        return is_array($decoded) ? $decoded : [];
    }

    public static function date($value): string
    {
        $date = (string) $value;
        return preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}/', $date) && $date >= '1970'
            ? str_replace(' ', 'T', substr($date, 0, 16))
            : '';
    }

    public static function categories(array $rows, int $excluded = 0): array
    {
        $labels = [];
        $children = [];
        foreach ($rows as $row)
            $labels[(int) $row['id']] = (string) $row['name'];
        foreach ($rows as $row) {
            $parent = (int) ($row['parentID'] ?? 0);
            $children[isset($labels[$parent]) ? $parent : 0][] = (int) $row['id'];
        }
        $blocked = [];
        $pending = $excluded > 0 ? [$excluded] : [];
        while ($pending) {
            $id = array_pop($pending);
            if (isset($blocked[$id]))
                continue;
            $blocked[$id] = true;
            array_push($pending, ...($children[$id] ?? []));
        }
        $options = [];
        $append = static function (int $id, int $depth) use (&$append, &$options, $children, $labels, $blocked): void {
            if (isset($blocked[$id]))
                return;
            if (isset($options[$id]))
                return;
            $options[$id] = str_repeat('– ', $depth) . $labels[$id];
            foreach ($children[$id] ?? [] as $child)
                $append($child, $depth + 1);
        };
        foreach ($children[0] ?? [] as $id)
            $append($id, 0);
        foreach (array_keys($labels) as $id)
            $append($id, 0);
        return $options;
    }

    private static function optionalRows($db, string $query): array
    {
        try {
            return $db->query($query)->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $error) {
            if ((string) $error->getCode() !== '42S02')
                throw $error;
            return [];
        }
    }
}
