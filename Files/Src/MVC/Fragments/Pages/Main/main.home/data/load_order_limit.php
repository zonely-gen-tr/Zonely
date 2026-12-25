<?php

require_once __ROOT__ . '/Files/Src/MVC/Services/SocialWidgetService.php';
$orderLimit = \Zonely\MVC\Services\SocialWidgetService::displayedLimit($db, 'last_orders', (int) ($getSettings['maxSiparis'] ?? 6));
$lastOrdersRows = (static function ($db, int $limit): array {
    $grouped = [];
    $previous = null;
    $cursorId = null;
    $cursorDate = null;
    $batchSize = min(256, max(16, $limit + 1));

    while (true) {
        $beforeCursor = $cursorId === null ? '' : '
            WHERE C.created_at < ? OR (C.created_at = ? AND C.id < ?)';
        $statement = $db->prepare("
            SELECT
                C.*,
                P.*,
                C.productid AS urunumunmagazaID,
                C.id AS urunID,
                C.created_at AS licenseCreatedAt,
                COALESCE(L.userid, C.userid) AS kullaniciID,
                PC.id AS categoryID,
                PC.name AS categoryName,
                PC.slug AS categorySlug,
                PCP.id AS parentCategoryID,
                PCP.name AS parentCategoryName,
                PCP.slug AS parentCategorySlug
            FROM (
                SELECT C.*
                FROM productlicenses C
                INNER JOIN products P ON P.id = C.productid
                $beforeCursor
                ORDER BY C.created_at DESC, C.id DESC
                LIMIT ?
            ) C
            INNER JOIN products P ON P.id = C.productid
            LEFT JOIN licenses L ON L.productlicenses_id = C.id
            LEFT JOIN productcategories PC ON PC.id = P.categoryID
            LEFT JOIN productcategories PCP ON PCP.id = PC.parentID
            ORDER BY C.created_at DESC, C.id DESC, L.id ASC
        ");
        $parameter = 1;
        if ($cursorId !== null) {
            $statement->bindValue($parameter++, $cursorDate, PDO::PARAM_STR);
            $statement->bindValue($parameter++, $cursorDate, PDO::PARAM_STR);
            $statement->bindValue($parameter++, $cursorId, PDO::PARAM_INT);
        }
        $statement->bindValue($parameter, $batchSize, PDO::PARAM_INT);
        $statement->execute();
        $seenRecipients = [];
        $purchases = 0;

        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $userId = (int) $row['kullaniciID'];
            $productId = (int) $row['urunumunmagazaID'];
            $orderId = (int) $row['urunID'];
            if ($cursorId !== $orderId) {
                $cursorId = $orderId;
                $cursorDate = $row['licenseCreatedAt'];
                $seenRecipients = [];
                ++$purchases;
            }
            if (isset($seenRecipients[$userId]))
                continue;
            $seenRecipients[$userId] = true;

            $key = $userId > 0 && $productId > 0
                ? [$userId, $productId, (int) ($row['minecraft'] ?? 0)]
                : null;
            if ($key !== null && $key === $previous) {
                ++$grouped[array_key_last($grouped)]['widgetRepeatCount'];
                continue;
            }

            if (count($grouped) === $limit)
                return $grouped;
            $row['widgetRepeatCount'] = 1;
            $grouped[] = $row;
            $previous = $key;
        }
        if ($purchases < $batchSize)
            return $grouped;
    }
})($db, $orderLimit);
