<?php

return [
    'value_schedule_form_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($scheduleFormId, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
];
