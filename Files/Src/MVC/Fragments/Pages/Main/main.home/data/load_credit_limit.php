<?php

require_once __ROOT__ . '/Files/Src/MVC/Services/SocialWidgetService.php';
$creditLimit = \Zonely\MVC\Services\SocialWidgetService::displayedLimit($db, 'last_credit_loaders', (int) ($getSettings['maxKredi'] ?? $getSettings['maxSiparis'] ?? 6));
$lastCreditRows = (static function ($db, int $limit): array {
    $grouped = [];
    $previousUserId = null;
    $cursorId = null;
    $batchSize = min(256, max(16, $limit + 1));

    while (true) {
        $beforeCursor = $cursorId === null ? '' : 'AND CH.id < ?';
        $statement = $db->prepare("
            SELECT CH.*, CH.userid AS kullaniciID, CH.created_at AS olusturulmaTarihsel
            FROM lastcredits CH
            WHERE CH.status = '1'
              AND CH.type IN ('1', '2')
              $beforeCursor
            ORDER BY CH.id DESC
            LIMIT ?
        ");
        $parameter = 1;
        if ($cursorId !== null)
            $statement->bindValue($parameter++, $cursorId, PDO::PARAM_INT);
        $statement->bindValue($parameter, $batchSize, PDO::PARAM_INT);
        $statement->execute();
        $payments = 0;

        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $cursorId = (int) $row['id'];
            $userId = (int) $row['kullaniciID'];
            ++$payments;

            if ($userId > 0 && $userId === $previousUserId) {
                $index = array_key_last($grouped);
                $grouped[$index]['price'] += (float) $row['price'];
                ++$grouped[$index]['widgetRepeatCount'];
                continue;
            }

            if (count($grouped) === $limit)
                return $grouped;
            $row['widgetRepeatCount'] = 1;
            $grouped[] = $row;
            $previousUserId = $userId;
        }
        if ($payments < $batchSize)
            return $grouped;
    }
})($db, $creditLimit);

$creditLeader = false;
