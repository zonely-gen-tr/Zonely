<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

use InvalidArgumentException;
use PDO;

final class WebsenderServerMode
{
    public static function normalize(array $input): array
    {
        $pluginId = (int) ($input['plugin_id'] ?? 0);
        if ($pluginId !== 1)
            return $input;
        unset($input['token']);

        $mode = trim((string) ($input['websender_mode'] ?? ''));
        if ($mode !== '' && !in_array($mode, ['port', 'portless'], true)) {
            throw new InvalidArgumentException(\mvc_i18n_label('ui_95969d8f9246115d'));
        }
        if ($mode === 'portless' || ($mode === '' && (string) ($input['port'] ?? '') === '0')) {
            $password = (string) ($input['password'] ?? '');
            if (strlen($password) < 12) {
                throw new InvalidArgumentException(\mvc_i18n_label('ui_bc130cef673eb1ec'));
            }
            $input['port'] = '0';
            $input['websender_mode'] = 'portless';
        } else {
            $port = filter_var($input['port'] ?? null, FILTER_VALIDATE_INT);
            if ($port === false || $port < 1 || $port > 65535) {
                throw new InvalidArgumentException(\mvc_i18n_label('ui_99157c7a3465f06b'));
            }
            $input['port'] = (string) $port;
            $input['websender_mode'] = 'port';
        }
        return $input;
    }

    public static function status(PDO $db, int $serverId): array
    {
        $statement = $db->prepare('SELECT plugin_id, port FROM plugin_servers WHERE id = ?');
        $statement->execute([$serverId]);
        $server = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$server || (int) $server['plugin_id'] !== 1 || (int) $server['port'] !== 0) {
            return ['supported' => false, 'online' => false];
        }
        require_once __DIR__ . '/WebsenderPortlessBridge.php';
        return ['supported' => true, 'online' => (new WebsenderPortlessBridge($db))->online($serverId)];
    }
}
