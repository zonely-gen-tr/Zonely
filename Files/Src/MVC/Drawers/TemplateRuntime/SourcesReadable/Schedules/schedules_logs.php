<?php

return [
    'value_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $id;
ZONELY_MVC_CODE,
    ],
    'value_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $id;
ZONELY_MVC_CODE,
    ],
    'value_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $id;
ZONELY_MVC_CODE,
    ],
    'value_task' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$task['name'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $id;
ZONELY_MVC_CODE,
    ],
    'if_logs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$logs):
ZONELY_MVC_CODE,
    ],
    'else_schedules_logs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'loop_foreach_logs_as_log' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($logs as $log):
ZONELY_MVC_CODE,
    ],
    'prepare_success' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$success = $log['status'] === 'success';
ZONELY_MVC_CODE,
    ],
    'value_log' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$log['executed_at'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_success' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $success ? 'fa-check-circle text-success' : 'fa-times-circle text-danger';
ZONELY_MVC_CODE,
    ],
    'if_int_log_executed_task_id_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ((int)$log['executed_task_id'] !== $id):
ZONELY_MVC_CODE,
    ],
    'end_if_schedules_logs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_success_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $success ? 'badge-light-success' : 'badge-light-danger';
ZONELY_MVC_CODE,
    ],
    'value_success_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $success ? _('Başarılı') : _('Hatalı');
ZONELY_MVC_CODE,
    ],
    'if_int_log_is_manual_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ((int)$log['is_manual'] === 1):
ZONELY_MVC_CODE,
    ],
    'end_if_schedules_logs_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_log_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$log['duration_ms'];
ZONELY_MVC_CODE,
    ],
    'if_int_log_executed_task_id_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ((int)$log['executed_task_id'] !== $id):
ZONELY_MVC_CODE,
    ],
    'value_log_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$log['executed_task_name'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_schedules_logs_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_empty_log_message' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($log['message'])):
ZONELY_MVC_CODE,
    ],
    'value_log_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$log['message'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_schedules_logs_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_empty_log_error_message' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($log['error_message'])):
ZONELY_MVC_CODE,
    ],
    'value_log_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$log['error_message'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_schedules_logs_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_schedules_logs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_if_schedules_logs_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
