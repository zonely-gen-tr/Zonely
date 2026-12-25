<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "mail");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

// Sandbox demo alan adında gerçek veritabanı bağlantı bilgilerini arayüzden gizle.
$databaseManagerRequestHost = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '')));
$databaseManagerRequestHost = preg_replace('/:\d+$/', '', $databaseManagerRequestHost);
$isDatabaseManagerDemo = (function_exists('zonely_demo_domain') && $databaseManagerRequestHost === \zonely_demo_domain());

if (!function_exists('database_manager_admin_controller_url')) {
    function database_manager_admin_controller_url(string $container): string
    {
        if (function_exists('getControllers')) {
            return (string)getControllers('DatabaseManager', $container);
        }

        return '/Files/Controllers/ControllersAll.php?' . http_build_query([
            'main' => 'DatabaseManager',
            'container' => $container,
        ]);
    }
}

$databaseManagerEndpoints = [
    'overview' => database_manager_admin_controller_url('overview'),
    'structure' => database_manager_admin_controller_url('structure'),
    'rows' => database_manager_admin_controller_url('rows'),
    'rowSave' => database_manager_admin_controller_url('row_save'),
    'rowDelete' => database_manager_admin_controller_url('row_delete'),
    'tableAction' => database_manager_admin_controller_url('table_action'),
    'backupExport' => database_manager_admin_controller_url('backup_export'),
    'backupRestore' => database_manager_admin_controller_url('backup_restore'),
    'logs' => database_manager_admin_controller_url('logs'),
];

if (!function_exists('database_manager_runtime_read_rows')) {
    function database_manager_runtime_read_rows($connection, string $sql): array
    {
        $rows = [];

        try {
            if ($connection instanceof PDO) {
                $statement = $connection->query($sql);
                if ($statement) {
                    while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
                        $rows[] = $row;
                    }
                }
                return $rows;
            }

            if (class_exists('mysqli') && $connection instanceof mysqli) {
                $result = $connection->query($sql);
                if ($result instanceof mysqli_result) {
                    while ($row = $result->fetch_assoc()) {
                        $rows[] = $row;
                    }
                    $result->free();
                }
                return $rows;
            }
        } catch (Throwable $exception) {
            return [];
        }

        return [];
    }
}

if (!function_exists('database_manager_runtime_key_values')) {
    function database_manager_runtime_key_values($connection, string $sql): array
    {
        $values = [];
        foreach (database_manager_runtime_read_rows($connection, $sql) as $row) {
            $name = $row['Variable_name'] ?? $row['VARIABLE_NAME'] ?? $row['variable_name'] ?? null;
            $value = $row['Value'] ?? $row['VALUE'] ?? $row['value'] ?? null;
            if ($name !== null) {
                $values[strtolower((string)$name)] = $value;
            }
        }
        return $values;
    }
}

if (!function_exists('database_manager_runtime_scalar')) {
    function database_manager_runtime_scalar($connection, string $sql)
    {
        $rows = database_manager_runtime_read_rows($connection, $sql);
        if (!$rows) {
            return null;
        }
        $row = reset($rows);
        if (!is_array($row) || !$row) {
            return null;
        }
        $value = reset($row);
        return $value === false ? null : $value;
    }
}

if (!function_exists('database_manager_runtime_connection_candidates')) {
    function database_manager_runtime_connection_candidates(): array
    {
        $candidates = [];
        foreach (['db', 'pdo', 'conn', 'mysqli', 'mysql'] as $name) {
            if (isset($GLOBALS[$name]) && is_object($GLOBALS[$name])) {
                $candidates[] = $GLOBALS[$name];
            }
        }
        return $candidates;
    }
}

if (!function_exists('database_manager_runtime_info')) {
    function database_manager_runtime_info(): array
    {
        $variableNames = [
            'max_connections',
            'max_user_connections',
            'wait_timeout',
            'interactive_timeout',
            'connect_timeout',
            'max_allowed_packet',
            'character_set_server',
            'collation_server',
            'time_zone',
            'sql_mode',
            'version_comment',
        ];
        $statusNames = [
            'Threads_connected',
            'Threads_running',
            'Max_used_connections',
            'Connections',
            'Aborted_connects',
            'Slow_queries',
            'Questions',
        ];

        $variableList = "'" . implode("','", array_map('addslashes', $variableNames)) . "'";
        $statusList = "'" . implode("','", array_map('addslashes', $statusNames)) . "'";

        foreach (database_manager_runtime_connection_candidates() as $connection) {
            $variables = database_manager_runtime_key_values($connection, "SHOW VARIABLES WHERE Variable_name IN ($variableList)");
            $status = database_manager_runtime_key_values($connection, "SHOW GLOBAL STATUS WHERE Variable_name IN ($statusList)");
            if (!$status) {
                $status = database_manager_runtime_key_values($connection, "SHOW STATUS WHERE Variable_name IN ($statusList)");
            }

            if (!isset($variables['max_connections']) || $variables['max_connections'] === '') {
                $maxConnectionsFallback = database_manager_runtime_scalar($connection, 'SELECT @@GLOBAL.max_connections');
                if ($maxConnectionsFallback !== null && $maxConnectionsFallback !== '') {
                    $variables['max_connections'] = $maxConnectionsFallback;
                }
            }

            if ($variables || $status) {
                return [
                    'variables' => $variables,
                    'status' => $status,
                    'collected_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        return [
            'variables' => [],
            'status' => [],
            'collected_at' => date('Y-m-d H:i:s'),
        ];
    }
}

$databaseManagerRuntimeInfo = $isDatabaseManagerDemo
    ? [
        'variables' => [],
        'status' => [],
        'collected_at' => date('Y-m-d H:i:s'),
    ]
    : database_manager_runtime_info();
$databaseManagerRuntimeInfoJson = json_encode($databaseManagerRuntimeInfo, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$databaseManagerEndpointsJson = json_encode($databaseManagerEndpoints, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$databaseManagerDemoModeJson = $isDatabaseManagerDemo ? 'true' : 'false';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('databaseManagerAction');
ZONELY_MVC_CODE,
    ],
    'if_is_database_manager_demo' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$isDatabaseManagerDemo):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_database' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_is_database_manager_demo_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$isDatabaseManagerDemo):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_database_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_is_database_manager_demo_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$isDatabaseManagerDemo):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_database_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
