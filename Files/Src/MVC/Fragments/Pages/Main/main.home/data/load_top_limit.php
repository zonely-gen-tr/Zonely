<?php

require_once __ROOT__ . '/Files/Src/MVC/Services/SocialWidgetService.php';
$topLimit = \Zonely\MVC\Services\SocialWidgetService::displayedLimit($db, 'top_credit_loaders', (int) ($getSettings["maxKrediToplam"] ?? 10));
$homeCreditLeaderSnapshot = null;
$topCredits = $db->prepare("
                            SELECT CH.userid AS kullaniciID,
                                   MAX(CH.created_at) AS created_at,
                                   SUM(CH.price) AS totalPrice,
                                   COUNT(CH.id) AS totalProcess
                            FROM lastcredits CH
                            WHERE CH.status = '1'
                              AND CH.type IN ('1', '2')
                            GROUP BY CH.userid
                            HAVING totalProcess > 0
                            ORDER BY totalPrice DESC
                            LIMIT ?
                        ");
$topCredits->bindValue(1, $topLimit, PDO::PARAM_INT);
$topCreditsLoaded = $topCredits->execute();
$topCreditRows = $topCredits->fetchAll(PDO::FETCH_ASSOC);
if ($topCreditsLoaded && (!$topCreditRows ||
    ($topLimit > 1 && (!isset($topCreditRows[1]) ||
        $topCreditRows[0]['totalPrice'] != $topCreditRows[1]['totalPrice'])))) {
    $homeCreditLeaderSnapshot = [
        'db' => $db,
        'leader' => isset($topCreditRows[0]) ? array_diff_key($topCreditRows[0], ['created_at' => true]) : false,
    ];
}
