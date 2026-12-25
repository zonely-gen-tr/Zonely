<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_help' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$help = $db->prepare("SELECT * FROM helpcenter WHERE id = ?");
    $help->execute(array(get("id")));
    $getHelpArticle = $help->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_help_article' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getHelpArticle["title"];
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
    'value_get_help_article_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($getHelpArticle["issue"] == $gethelptopics["id"]) ? 'selected="selected"' : null);
ZONELY_MVC_CODE,
    ],
    'value_gethelptopics_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $gethelptopics["name"];
ZONELY_MVC_CODE,
    ],
    'end_loop_supportcenter_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_supportcenter_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_supportcenter_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_help_article_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getHelpArticle["content"];
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateSupportCenters');
ZONELY_MVC_CODE,
    ],
    'end_if_supportcenter_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
