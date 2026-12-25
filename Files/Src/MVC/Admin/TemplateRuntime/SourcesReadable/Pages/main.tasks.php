<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount['id'], 'users');
require_once(__ROOT__ . '/Files/Middlewares/csrf/csrf.php');

$csrf = new CSRF('csrf-sessions', 'csrf-token');
$tasksControllerUrl = getControllers('Tasks', 'TasksController');
try {
    $taskUiUid = 'ztm_' . bin2hex(random_bytes(6));
} catch (Throwable $taskUiUidError) {
    $taskUiUid = 'ztm_' . str_replace('.', '', uniqid('', true));
}
$taskUiUid = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$taskUiUid);

$taskUiText = [
    'loading' => _('Görevler yükleniyor...'),
    'empty' => _('Bu sütunda görev yok.'),
    'load_error' => _('Görevler yüklenemedi.'),
    'api_not_reached' => _('Görev API bloğuna ulaşılamadı. Tasks bloğunu ControllersAll.php içindeki son 404 yönlendirmesinden önce ekleyin.'),
    'save_success' => _('Görev kaydedildi.'),
    'delete_confirm' => _('Bu görev kalıcı olarak silinsin mi?'),
    'complete_confirm' => _('Bu görev tamamlandı olarak doğrulansın mı?'),
    'user_min' => _('Kullanıcı aramak için en az 2 karakter yazın.'),
    'user_none' => _('Kullanıcı bulunamadı.'),
    'select_user' => _('Bir kullanıcı seçin.'),
    'title_required' => _('Görev başlığını yazın.'),
    'request_failed' => _('İşlem tamamlanamadı.'),
];
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_waiting_bekliyor_in_progress_devam_ediyor_review_kontrol' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ([
                    'waiting' => _('Bekliyor'),
                    'in_progress' => _('Devam Ediyor'),
                    'review' => _('Kontrol Bekliyor'),
                    'completed' => _('Tamamlandı'),
                ] as $statusKey => $statusLabel):
ZONELY_MVC_CODE,
    ],
    'value_status_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $statusKey;
ZONELY_MVC_CODE,
    ],
    'value_status_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $statusLabel;
ZONELY_MVC_CODE,
    ],
    'value_status_key_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $statusKey;
ZONELY_MVC_CODE,
    ],
    'value_status_key_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $statusKey;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_tasks' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_task_ui_uid_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('tasksAction');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taskUiUid;
ZONELY_MVC_CODE,
    ],
];
