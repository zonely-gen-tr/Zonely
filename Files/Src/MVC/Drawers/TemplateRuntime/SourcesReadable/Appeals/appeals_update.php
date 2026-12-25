<?php

return [
    'ajax_update_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(getControllers("Appeals", "AppealsUpdateController"), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'if_applicants_only' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($_GET['applicants_only']) && (string) $_GET['applicants_only'] === '1') :
ZONELY_MVC_CODE,
    ],
    'else_applicants_only' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_applicants_only' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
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
    'render_appeal_applicants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$appealApplicantsStmt = $db->prepare("
    SELECT aa.*, u.nick, u.subname, u.lastname
    FROM appeal_answers aa
    INNER JOIN (
        SELECT userid, MAX(id) AS answer_id
        FROM appeal_answers
        WHERE appeal_id = :appeal_id
        GROUP BY userid
    ) latest ON latest.answer_id = aa.id
    LEFT JOIN userslist u ON u.id = aa.userid
    ORDER BY aa.id DESC
    LIMIT :page_size OFFSET :page_offset
");
$appealId = (int) get('id');
$applicantCountStmt = $db->prepare('SELECT COUNT(*) FROM (SELECT userid FROM appeal_answers WHERE appeal_id = ? GROUP BY userid) applicant_groups');
$applicantCountStmt->execute(array($appealId));
$applicantCount = (int) $applicantCountStmt->fetchColumn();
$applicantPageSize = 10;
$applicantPages = max(1, (int) ceil($applicantCount / $applicantPageSize));
$applicantPage = min($applicantPages, max(1, (int) ($_GET['page'] ?? 1)));
$appealApplicantsStmt->bindValue(':appeal_id', $appealId, PDO::PARAM_INT);
$appealApplicantsStmt->bindValue(':page_size', $applicantPageSize, PDO::PARAM_INT);
$appealApplicantsStmt->bindValue(':page_offset', ($applicantPage - 1) * $applicantPageSize, PDO::PARAM_INT);
$appealApplicantsStmt->execute();
$appealApplicants = $appealApplicantsStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
echo '<span hidden data-ze-sublist-meta data-page="' . $applicantPage . '" data-pages="' . $applicantPages . '" data-total="' . $applicantCount . '"></span>';

if (!$appealApplicants) {
    echo '<div class="ze-appeal-applicant-empty"><i data-feather="inbox"></i><strong>Henüz müracaat yok</strong><small>Bu forma gönderilmiş bir başvuru bulunmuyor.</small></div>';
} else {
    echo '<div class="ze-appeal-applicant-list">';
    foreach ($appealApplicants as $appealApplicant) {
        $answerId = (int)($appealApplicant['id'] ?? 0);
        $userName = trim((string)($appealApplicant['nick'] ?? ''));
        if ($userName === '') {
            $userName = trim((string)($appealApplicant['subname'] ?? '') . ' ' . (string)($appealApplicant['lastname'] ?? ''));
        }
        if ($userName === '') $userName = 'Kullanıcı #' . (int)($appealApplicant['userid'] ?? 0);
        $safeName = htmlspecialchars($userName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $createdAt = htmlspecialchars((string)($appealApplicant['created_at'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $status = (string)($appealApplicant['status'] ?? 'pending');
        if ($status === 'approved') $statusHtml = '<span class="badge badge-light-success">Onaylandı</span>';
        elseif ($status === 'rejected') $statusHtml = '<span class="badge badge-light-danger">Reddedildi</span>';
        else $statusHtml = '<span class="badge badge-light-warning">Onay Bekliyor</span>';
        echo '<article class="ze-appeal-applicant-card" data-answer-id="' . $answerId . '">';
        echo '<div class="ze-appeal-applicant-main"><div class="ze-appeal-applicant-head"><strong>' . $safeName . '</strong>' . $statusHtml . '</div><small>' . $createdAt . '</small></div>';
        echo '<button type="button" class="btn btn-sm btn-light ze-appeal-applicant-review" data-id="' . $answerId . '"><i data-feather="eye"></i><span>Görüntüle</span></button>';
        echo '</article>';
    }
    echo '</div>';
}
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
                    echo $csrf->input('updateAppeals');
ZONELY_MVC_CODE,
    ],
    'end_if_appeals_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
