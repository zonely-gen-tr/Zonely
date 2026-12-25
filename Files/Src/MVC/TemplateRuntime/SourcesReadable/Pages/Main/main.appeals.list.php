<?php

return [
    'prepare_mvcfragmentvars_forms_formscount_appealesc' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.appeals.list/data/load_appeal\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);


$stmt->execute();

$forms = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
$formsCount = count($forms);

$appealEsc = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        \'UTF-8\'
    );
};
',
    ],
    'if_formscount' => [
        'kind' => 'php',
        'code' => 'if ($formsCount > 0): ',
    ],
    'value_formscount' => [
        'kind' => 'echo',
        'code' => ' $formsCount; ',
    ],
    'end_formscount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_formscount_primary' => [
        'kind' => 'php',
        'code' => 'if ($formsCount > 0): ',
    ],
    'loop_forms_as_form' => [
        'kind' => 'php',
        'code' => 'foreach ($forms as $form): ',
    ],
    'prepare_formid_applicationcount' => [
        'kind' => 'php',
        'code' => '                        $formId = (int) ($form[\'id\'] ?? 0);
                        $applicationCount = (int) ($form[\'application_count\'] ?? 0);
                        ',
    ],
    'value_form_title' => [
        'kind' => 'echo',
        'code' => ' $appealEsc($form[\'title\'] ?? \'\'); ',
    ],
    'value_applicationcount' => [
        'kind' => 'echo',
        'code' => ' $applicationCount; ',
    ],
    'if_not_empty_form_description' => [
        'kind' => 'php',
        'code' => 'if (!empty($form[\'description\'])): ',
    ],
    'value_form_description' => [
        'kind' => 'echo',
        'code' => ' mvc_plain_description($form[\'description\']); ',
    ],
    'end_not_empty_form_description' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_formid_url' => [
        'kind' => 'echo',
        'code' => ' $formId; ',
    ],
    'end_forms_as_form' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_formscount_primary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_formscount_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
