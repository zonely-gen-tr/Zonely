<?php

return [
    'value_form_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($formId);
ZONELY_MVC_CODE,
    ],
    'value_game_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($gameServers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_campaign_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($campaignProducts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$id;
ZONELY_MVC_CODE,
    ],
    'value_schedule_form_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $scheduleFormId;
ZONELY_MVC_CODE,
    ],
    'controller_url_schedules_schedules_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(getControllers('Schedules', 'SchedulesController'));
ZONELY_MVC_CODE,
    ],
    'value_schedules_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_('Zamanlayıcı güncellendi.'));
ZONELY_MVC_CODE,
    ],
    'value_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$id;
ZONELY_MVC_CODE,
    ],
    'value_schedules_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_('Zamanlayıcı güncellenemedi.'));
ZONELY_MVC_CODE,
    ],
    'value_schedules_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(_('Bir hata oluştu.'));
ZONELY_MVC_CODE,
    ],
];
