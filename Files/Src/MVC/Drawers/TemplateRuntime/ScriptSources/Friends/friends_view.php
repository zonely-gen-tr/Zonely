<?php

return [
    'controller_url_friends_friends_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_requests_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsRequestsListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_outgoing_requests_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsOutgoingRequestsListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_conversation_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsConversationController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_send_request_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsSendRequestController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_respond_request_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsRespondRequestController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_remove_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsRemoveController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_message_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsMessageController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_global_chat_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsGlobalChatListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_friends_friends_global_chat_send_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Friends", "FriendsGlobalChatSendController");
ZONELY_DRAWER_CODE,
    ],
];
