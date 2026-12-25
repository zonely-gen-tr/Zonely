<?php

$showSourceTracker = false;
$showHunt = false;

if (isset($db) && $db instanceof PDO) {
    try {
        $sourceTrackerEnabled = (int) $db->query(
            "SELECT COALESCE(
                (SELECT `setting_value`
                 FROM `source_tracker_settings`
                 WHERE `setting_key` = 'is_enabled'
                 LIMIT 1),
                '1'
            )"
        )->fetchColumn() === 1;

        $sourceTrackerRulesEnabled = (int) $db->query(
            "SELECT COALESCE(
                (SELECT `setting_value`
                 FROM `source_tracker_settings`
                 WHERE `setting_key` = 'rules_enabled'
                 LIMIT 1),
                '0'
            )"
        )->fetchColumn() === 1;

        $sourceTrackerHasQuestion = (int) $db->query(
            "SELECT COUNT(*)
             FROM `source_tracker_sources` s
             WHERE s.`is_enabled` = 1
               AND EXISTS (
                   SELECT 1
                   FROM `source_tracker_source_options` o
                   WHERE o.`question_id` = s.`id`
                     AND o.`is_enabled` = 1
               )"
        )->fetchColumn() > 0;

        $showSourceTracker = $sourceTrackerEnabled && ($sourceTrackerRulesEnabled || $sourceTrackerHasQuestion);

        $showHunt = (int) $db->query(
            "SELECT COUNT(*)
             FROM `hunts`
             WHERE `is_active` = 1
               AND (`start_at` IS NULL OR `start_at` <= NOW())
               AND (`end_at` IS NULL OR `end_at` >= NOW())"
        )->fetchColumn() > 0;
    } catch (Throwable $e) {
        $showSourceTracker = false;
        $showHunt = false;
    }
}
