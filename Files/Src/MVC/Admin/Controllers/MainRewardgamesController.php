<?php

namespace Zonely\MVC\Admin\Controllers;

require_once __DIR__ . '/../../I18n/Runtime.php';

class MainRewardgamesController extends \Zonely\MVC\Admin\Core\BaseAdminController
{
    protected $view = 'Pages/main.rewardgames.php';

    public function prepare(array $scope = [])
    {
        $id = (int) ($scope['getAdmin']['id'] ?? $scope['getAccount']['id'] ?? 0);
        $permissions = $id > 0 && function_exists('getMergedPermissions') ? getMergedPermissions($id) : [];
        if (is_string($permissions))
            $permissions = json_decode($permissions, true);
        $allowed = is_array($permissions) && (in_array('games', $permissions, true) || in_array('addons', $permissions, true));
        if (!$allowed) {
            if (function_exists('getMergedPermissionsSelected'))
                getMergedPermissionsSelected($id, 'games');
            throw new \RuntimeException(\mvc_i18n_label('ui_d43e1c7786f4cd25'));
        }
        return $scope;
    }
}
