<?php

namespace Zonely\MVC\Workspace\Services;

use Zonely\MVC\Workspace\Core\Runtime;

final class SftpBridge
{
    public function available()
    {
        if (!function_exists('zonely_demo_domain')) {
            $__p2Unit = '@boot';
            require dirname(__DIR__, 4) . '/Controllers/ControllersAll.php';
        }
        if (in_array(Runtime::domain(), [\zonely_demo_domain(), 'www.' . \zonely_demo_domain()], true))
            return false;
        try {
            if (!function_exists("p2_load_PremiumSftp")) {
                $__p2Unit = "@boot";
                require dirname(__DIR__, 4) . "/Controllers/ControllersAll.php";
            }
            \p2_load_PremiumSftp();
            return \PremiumSftp::state()['enabled'] === true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function status()
    {
        $enabled = $this->available();
        return ['available' => $enabled, 'message' => $enabled ? 'SFTP değişiklikleri site sahibinin onayıyla yayımlanır.' : ''];
    }

    public function workspace()
    {
        if (!$this->available() || (int) (Runtime::account()['id'] ?? 0) !== 1)
            throw new \DomainException('SFTP alanına erişim izniniz yok.');
        $files = new FileWorkspaceService();
        $theme = $files->roots()[0]['theme'];
        if (!preg_match('/^[a-zA-Z0-9._-]{1,128}$/D', $theme))
            throw new \DomainException('Aktif tema belirlenemedi.');
        return [$files, $theme];
    }

    public function push($relativePath, $theme = null)
    {
        return ['status' => 'skipped', 'reason' => 'explicit-share-required', 'synced' => 0];
    }

    public function pull($relativePath, $theme = null)
    {
        return ['status' => 'skipped', 'reason' => 'owner-review-required', 'synced' => 0];
    }
}
