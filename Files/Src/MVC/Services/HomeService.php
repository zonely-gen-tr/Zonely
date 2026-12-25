<?php

namespace Zonely\MVC\Services;

class HomeService
{
    public function prepare($request)
    {
        $db = null;
        foreach (array('db', 'loggedDB', 'pdo', 'database', 'conn') as $runtimeDbName) {
            if (isset($GLOBALS[$runtimeDbName]) && is_object($GLOBALS[$runtimeDbName])) {
                $db = $GLOBALS[$runtimeDbName];
                break;
            }
        }
        $widgetsByType = array();
        $sliders = array();
        $broadcastRows = array();
        $catRows = array();
        $homePriorityImage = '';

        if (!$db) {
            return compact('widgetsByType', 'sliders', 'broadcastRows', 'catRows', 'homePriorityImage');
        }

        try {
            $widgetRows = $db->query("SELECT widget_type, is_passive FROM widgets ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC");
            if ($widgetRows) {
                foreach ($widgetRows as $row) {
                    if ((int) ($row['is_passive'] ?? 0) === 1)
                        continue;
                    $type = trim((string) ($row['widget_type'] ?? ''));
                    if ($type !== '')
                        $widgetsByType[$type] = true;
                }
            }
        } catch (\Throwable $e) {
        }

        try {
            if (isset($GLOBALS['__ZONELY_HOME_SLIDERS__']) && is_array($GLOBALS['__ZONELY_HOME_SLIDERS__'])) {
                $sliders = $GLOBALS['__ZONELY_HOME_SLIDERS__'];
            } else {
                $sliders = $db->query("SELECT * FROM sliders ORDER BY row_order IS NULL, row_order ASC, id DESC")->fetchAll(\PDO::FETCH_ASSOC);
            }
        } catch (\Throwable $e) {
            $sliders = array();
        }

        try {
            $broadcastSql = "SELECT N.* FROM broadcasts N INNER JOIN userslist A ON N.userid = A.id";
            $broadcastParams = array();
            $category = $request->get('category');
            $tag = $request->get('tag');

            if ($category) {
                $broadcastSql .= " WHERE N.slug = ? ";
                $broadcastParams[] = $category;
            } elseif ($tag) {
                $broadcastSql = "SELECT N.* FROM broadcasts N INNER JOIN broadcaststags NT ON N.id = NT.broadcastsID INNER JOIN userslist A ON N.userid = A.id WHERE NT.slug = ?";
                $broadcastParams[] = $tag;
            }

            $broadcastSql .= " ORDER BY CASE WHEN N.row_order IS NULL THEN 1 ELSE 0 END, N.row_order ASC, N.id DESC LIMIT 24";
            $stmt = $db->prepare($broadcastSql);
            $stmt->execute($broadcastParams);
            $broadcastRows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $broadcastRows = array();
        }

        try {
            $catRows = $db->query("SELECT id, name, color FROM broadcastscategories")->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $catRows = array();
        }

        if (!empty($sliders)) {
            $firstSlider = $sliders[0];
            $sliderImageId = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($firstSlider['image'] ?? ''));
            $sliderImageType = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($firstSlider['image_type'] ?? ''));
            if ($sliderImageId !== '' && $sliderImageType !== '') {
                $homePriorityImage = '/Files/Assets/img/home/sliders/' . $sliderImageId . '.' . $sliderImageType;
            }
        }

        if ($homePriorityImage !== '' && !headers_sent()) {
            header('Link: <' . $homePriorityImage . '>; rel=preload; as=image; fetchpriority=high', false);
        }

        return compact('widgetsByType', 'sliders', 'broadcastRows', 'catRows', 'homePriorityImage');
    }
}
