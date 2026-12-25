<?php

return [
    'ajax_copy_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(getControllers("Appeals", "AppealsCopyController"), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_appeals' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$appeals = $db->prepare("SELECT * FROM appeals WHERE id = ?");
    $appeals->execute(array(get("id")));
    $getAppeals = $appeals->fetch(PDO::FETCH_ASSOC);

    $questions = $db->prepare("SELECT * FROM appeal_questions WHERE appeal_id = ? ORDER BY row_order ASC");
    $questions->execute(array(get("id")));
    $getQuestions = $questions->fetchAll(PDO::FETCH_ASSOC);
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_appeals' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getAppeals['title']);
ZONELY_MVC_CODE,
    ],
    'value_get_appeals_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getAppeals['description']);
ZONELY_MVC_CODE,
    ],
    'value_get_appeals_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAppeals['allow_reapply'] ? 'checked' : '';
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
                    echo $csrf->input('copyAppeals');
ZONELY_MVC_CODE,
    ],
    'end_if_appeals_copy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
