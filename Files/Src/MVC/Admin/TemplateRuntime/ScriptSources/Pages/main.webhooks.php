<?php

return [
    'controller_url_webhooks_webhooks_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_webhooks_webhooks_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_webhooks_webhooks_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_webhooks_webhooks_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksAddController");
ZONELY_MVC_CODE,
    ],
    'controller_url_webhooks_webhooks_test_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksTestController");
ZONELY_MVC_CODE,
    ],
    'controller_url_webhooks_webhooks_test_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksTestController");
ZONELY_MVC_CODE,
    ],
    'controller_url_webhooks_webhooks_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_webhooks_webhooks_test_controller_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksTestController");
ZONELY_MVC_CODE,
    ],
    'controller_url_webhooks_webhooks_copy_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Webhooks", "WebhooksCopyController");
ZONELY_MVC_CODE,
    ],
];
