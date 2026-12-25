<?php

$creatorIsLoggedIn = !empty($getAccount['id']);
require_once (__ROOT__ . '/Files/Middlewares/csrf/csrf.php');
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$creatorControllerUrl = getControllers('CreatorCenter', 'CreatorCenterController');
$creatorRolesControllerUrl = getControllers('Perms', 'PermsListController');
$creatorUiUid = substr(md5($__mvcViewFile . 'creator-center-public-v25'), 0, 10);

$creatorPublicRoleCatalog = [];
try {
    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.creatorcenter/prepare/role_columns_stmt', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    $roleColumns = $roleColumnsStmt ? ($roleColumnsStmt->fetchAll(PDO::FETCH_COLUMN) ?: []) : [];
    $rolePrefixColumn = null;
    foreach (['prefix_opts', 'prefix', 'prefix_options'] as $candidate) {
        if (in_array($candidate, $roleColumns, true)) {
            $rolePrefixColumn = $candidate;
            break;
        }
    }

    $roleSelectColumns = '`id`,`name`';
    if ($rolePrefixColumn !== null) {
        $roleSelectColumns .= ',`' . $rolePrefixColumn . '` AS `role_prefix_data`';
    }
    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.creatorcenter/prepare/role_catalog_stmt', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    foreach (($roleCatalogStmt ? ($roleCatalogStmt->fetchAll(PDO::FETCH_ASSOC) ?: []) : []) as $index => $roleRow) {
        $name = trim((string) ($roleRow['name'] ?? ''));
        if ($name === '') {
            continue;
        }

        $prefix = ['text' => $name, 'style' => 'soft', 'color' => '#94a3b8'];
        $rawPrefix = trim((string) ($roleRow['role_prefix_data'] ?? ''));
        if ($rawPrefix !== '') {
            $decodedPrefix = json_decode($rawPrefix, true);
            if (is_array($decodedPrefix)) {
                $prefix = array_merge($prefix, $decodedPrefix);
            } else {
                $prefix['text'] = $rawPrefix;
            }
        }

        $creatorPublicRoleCatalog[] = [
            'id' => (int) ($roleRow['id'] ?? ($index + 1)),
            'name' => $name,
            'prefix' => $prefix,
        ];
    }
} catch (Throwable $ignored) {
    $creatorPublicRoleCatalog = [];
}
