<?php

return [
    'if_question' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$question):
ZONELY_MVC_CODE,
    ],
    'else_sourcetracker_source_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_question' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$question['id'];
ZONELY_MVC_CODE,
    ],
    'value_question_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($question['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_question_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($question['selection_mode'] ?? 'single') === 'single') ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_question_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($question['selection_mode'] ?? 'single') === 'multiple') ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_question_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($question['is_enabled'] ?? 1) === 1 ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_question_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($question['is_enabled'] ?? 1) !== 1 ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_question_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($question['description'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateSourceTrackerSource');
ZONELY_MVC_CODE,
    ],
    'end_if_sourcetracker_source_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_question_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($question):
ZONELY_MVC_CODE,
    ],
    'end_if_sourcetracker_source_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_question_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($question):
ZONELY_MVC_CODE,
    ],
    'end_if_sourcetracker_source_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
