<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");

$csrf = new CSRF('csrf-sessions', 'csrf-token');
$decide = 0;
$fedelol = '';
$broadcasting = '';

if (isset($_POST["issueHelp"])) {
    if (!$csrf->validate('issueHelp')) {
        echo load("/help");
        exit;
    }

    $fedelol = (string) post("search");

    if ($fedelol === '' || $fedelol === null) {
        $verticalColor = "info";
        $verticalHeader = _("Aradığın Bulunamadı!");
        $verticalBody = _("Sonuçları gözden geçirdiğimizde alakalı metin bulunamadı.");
        $broadcasting = '<div class="alert alert-dismissible zn-help-search-alert d-flex flex-column flex-sm-row p-4 mt-4 mb-5">
        <div class="d-flex flex-column pe-0 pe-sm-10">
          <h5 class="mb-1">' . $verticalHeader . '</h5>
          <span class="text-body-secondary">' . $verticalBody . '</span>
        </div>
      </div>';
        echo load("/help");
        exit;
    }

    $decoded = json_decode(str_replace('&quot;', '"', $fedelol), true);
    $someArray = is_array($decoded) ? $decoded : [];

    foreach ($someArray as $value) {
        $needle = isset($value["addtitle"]) ? trim((string) $value["addtitle"]) : '';
        if ($needle === '')
            continue;
        $__mvcFragmentVars = mvc_fragment('Pages/Main/main.faqs/data/load_help_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $like = "%" . $needle . "%";
        $help->execute([$like, $like]);

        if ($help->rowCount() > 0) {
            $decide++;
        }
    }
}
