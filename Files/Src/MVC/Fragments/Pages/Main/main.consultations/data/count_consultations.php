<?php

$categoryId = (int) $child['id'];

$countStmt = $db->prepare("
                                            SELECT
                                                (SELECT COUNT(*) FROM consultations WHERE categoryid = ?) AS totalTopics,
                                                (
                                                    SELECT COUNT(*)
                                                    FROM consultationsmessages
                                                    WHERE consultationsid IN (
                                                        SELECT id FROM consultations WHERE categoryid = ?
                                                    )
                                                ) AS totalMessages
                                        ");
$countStmt->execute([$categoryId, $categoryId]);
$counts = $countStmt->fetch(PDO::FETCH_ASSOC) ?: [];
$totalTopics = (int) ($counts['totalTopics'] ?? 0);
$totalMessages = (int) ($counts['totalMessages'] ?? 0);

$lastMsgStmt = $db->prepare("
                                            SELECT
                                                cm.userid,
                                                cm.created_at,
                                                c.id AS cid,
                                                c.slug AS cslug,
                                                c.name AS cname
                                            FROM consultationsmessages cm
                                            JOIN consultations c ON cm.consultationsid = c.id
                                            WHERE c.categoryid = ?
                                            ORDER BY cm.created_at DESC, cm.id DESC
                                            LIMIT 1
                                        ");
$lastMsgStmt->execute([$categoryId]);
$lastMsg = $lastMsgStmt->fetch(PDO::FETCH_ASSOC);

$lastIssueStmt = $db->prepare("
                                            SELECT id, userid, slug, name, created_at
                                            FROM consultations
                                            WHERE categoryid = ?
                                            ORDER BY created_at DESC, id DESC
                                            LIMIT 1
                                        ");
$lastIssueStmt->execute([$categoryId]);
$lastIssue = $lastIssueStmt->fetch(PDO::FETCH_ASSOC);

$latest = null;
if ($lastMsg && $lastIssue) {
    $latest = strtotime($lastMsg['created_at']) >= strtotime($lastIssue['created_at'])
        ? [
            'userid' => $lastMsg['userid'],
            'id' => $lastMsg['cid'],
            'slug' => $lastMsg['cslug'],
            'name' => $lastMsg['cname'],
            'date' => $lastMsg['created_at'],
        ]
        : [
            'userid' => $lastIssue['userid'],
            'id' => $lastIssue['id'],
            'slug' => $lastIssue['slug'],
            'name' => $lastIssue['name'],
            'date' => $lastIssue['created_at'],
        ];
} elseif ($lastMsg) {
    $latest = [
        'userid' => $lastMsg['userid'],
        'id' => $lastMsg['cid'],
        'slug' => $lastMsg['cslug'],
        'name' => $lastMsg['cname'],
        'date' => $lastMsg['created_at'],
    ];
} elseif ($lastIssue) {
    $latest = [
        'userid' => $lastIssue['userid'],
        'id' => $lastIssue['id'],
        'slug' => $lastIssue['slug'],
        'name' => $lastIssue['name'],
        'date' => $lastIssue['created_at'],
    ];
}
