<?php

return [
    'controller_url_currencies_currencies_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Currencies', 'CurrenciesListController');
ZONELY_MVC_CODE,
    ],
    'controller_url_currencies_currencies_set_default_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Currencies', 'CurrenciesSetDefaultController');
ZONELY_MVC_CODE,
    ],
    'controller_url_currencies_currencies_toggle_status_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Currencies', 'CurrenciesToggleStatusController');
ZONELY_MVC_CODE,
    ],
    'controller_url_currencies_currencies_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Currencies", "CurrenciesReorderController");
ZONELY_MVC_CODE,
    ],
];
