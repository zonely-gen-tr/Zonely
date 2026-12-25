<?php

return [
    'run_admin_main_faqs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "supportcenter");
ZONELY_MVC_CODE,
    ],
    'if_get_target_article' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'article') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll') :
ZONELY_MVC_CODE,
    ],
    'prepare_help_topics' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$helpTopics = $db->query("SELECT id, name FROM helptopics");
ZONELY_MVC_CODE,
    ],
    'value_help_topics' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($helpTopics->rowCount() == 0) ? "disabled" : null;
ZONELY_MVC_CODE,
    ],
    'if_help_topics_row_count_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($helpTopics->rowCount() > 0) :
ZONELY_MVC_CODE,
    ],
    'loop_foreach_help_topics_as_gethelptopics' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($helpTopics as $gethelptopics) :
ZONELY_MVC_CODE,
    ],
    'value_gethelptopics' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $gethelptopics["id"];
ZONELY_MVC_CODE,
    ],
    'value_gethelptopics_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $gethelptopics["name"];
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_faqs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_faqs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_faqs' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
            $csrf = new CSRF('csrf-sessions', 'csrf-token');
            echo $csrf->input('insertSupportCentersArticle');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_faqs_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_faqs_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
