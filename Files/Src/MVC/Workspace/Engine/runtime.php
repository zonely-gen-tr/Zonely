<?php

if (!function_exists('zonely_runtime_config_value')) {
    function zonely_runtime_config_value($name, $default = '')
    {
        $name = trim((string) $name);
        if ($name === '')
            return (string) $default;
        if (defined($name))
            return (string) constant($name);
        $pools = array('ZONELY_GATEWAY_CONFIG', 'ZONELY_SFTP_CONFIG', 'ZONELY_MODULES_CONFIG', 'zonelyGatewayConfig', 'zonelySftpConfig', 'zonelyModulesConfig');
        foreach ($pools as $poolKey) {
            if (!isset($GLOBALS[$poolKey]) || !is_array($GLOBALS[$poolKey]))
                continue;
            foreach ($GLOBALS[$poolKey] as $key => $value) {
                if (strcasecmp((string) $key, $name) === 0)
                    return (string) $value;
            }
        }
        if (isset($_SERVER[$name]))
            return (string) $_SERVER[$name];
        if (isset($_ENV[$name]))
            return (string) $_ENV[$name];
        if (function_exists('getenv')) {
            $value = getenv($name);
            if ($value !== false && $value !== '')
                return (string) $value;
        }
        return (string) $default;
    }
}
if (!function_exists('zonely_template_log_paths')) {
    function zonely_template_log_paths($fileName = 'templates.log')
    {
        $base = defined('__ROOT__') ? __ROOT__ . '/Files/Logs' : sys_get_temp_dir();
        if (!is_dir($base))
            @mkdir($base, 0770, true);
        return array(rtrim($base, '/\\') . '/' . basename((string) $fileName));
    }
}
if (!function_exists('zonely_template_controller_log')) {
    function zonely_template_controller_log($event, array $context = array(), $pathHint = '')
    {
        $line = json_encode(array('time' => date('c'), 'event' => (string) $event, 'context' => $context, 'path' => (string) $pathHint), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        foreach (zonely_template_log_paths('templates.log') as $path)
            @file_put_contents($path, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}
