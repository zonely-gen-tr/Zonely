<?php

return [
    'if_empty_get_variables_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($currentType)):
ZONELY_MVC_CODE,
    ],
    'value_get_variables' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($currentType);
ZONELY_MVC_CODE,
    ],
    'end_if_pays_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'controller_url_pays_pays_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Pays", "PaysUpdateController");
ZONELY_MVC_CODE,
    ],
];
