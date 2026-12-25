<?php

$categories = $db
    ->query("SELECT * FROM consultationssections ORDER BY id DESC")
    ->fetchAll(PDO::FETCH_ASSOC);

$grouped = [];
foreach ($categories as $cat) {
    $grouped[(int) $cat['parentID']][] = $cat;
}

$currentMonth = date('Y-m');

$topUsersStmt = $db->prepare("
            SELECT cm.userid, COUNT(*) AS totalMessages
            FROM consultationsmessages cm
            WHERE cm.created_at LIKE ?
            GROUP BY cm.userid
            ORDER BY totalMessages DESC
            LIMIT 3
        ");
$topUsersStmt->execute(["%{$currentMonth}%"]);
$topUsers = $topUsersStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

$latestTopicsStmt = $db->query("
            SELECT
                c.id AS issueId,
                c.name AS issueTitle,
                c.slug AS issueSlug,
                c.views AS issueViews,
                cs.name AS categoryName,
                cs.slug AS categorySlug,
                COALESCE(MAX(cm.created_at), c.created_at) AS lastActivity,
                COALESCE(
                    (
                        SELECT cm2.userid
                        FROM consultationsmessages cm2
                        WHERE cm2.consultationsid = c.id
                        ORDER BY cm2.created_at DESC, cm2.id DESC
                        LIMIT 1
                    ),
                    c.userid
                ) AS lastUserid,
                COUNT(cm.id) AS msgCount
            FROM consultations c
            JOIN consultationssections cs ON c.categoryid = cs.id
            LEFT JOIN consultationsmessages cm ON cm.consultationsid = c.id
            GROUP BY c.id
            ORDER BY lastActivity DESC, c.id DESC
            LIMIT 5
        ");
$latestTopics = $latestTopicsStmt ? ($latestTopicsStmt->fetchAll(PDO::FETCH_ASSOC) ?: []) : [];

$totalIssues = (int) $db->query("SELECT COUNT(*) FROM consultations")->fetchColumn();
$totalMsgs = (int) $db->query("SELECT COUNT(*) FROM consultationsmessages")->fetchColumn();
$totalViews = (int) $db->query("SELECT COALESCE(SUM(views), 0) FROM consultations")->fetchColumn();
