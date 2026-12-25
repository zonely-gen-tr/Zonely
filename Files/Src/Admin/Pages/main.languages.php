[% style "Styles/Pages/main.languages.php" %]
[% script "Scripts/Pages/main.languages.php" bundle="runtime" %]

<div class="language-manager card shadow-sm" id="languageManager">
    <div class="card-header language-card-header">
        <div class="card-title"><h3 class="mb-0">[% text:languages %]</h3></div>
        <div class="card-toolbar language-toolbar">
            <button type="button" class="btn btn-light-danger d-none" id="languageRemoveChecked">[% _("Seçilenleri sil") %] <span id="languageSelectedCount"></span></button>
            <a class="btn btn-light" href="/admin/templates?root=languages">[% text:workspace_language_files %]</a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#languageCreateModal">[% text:add_language %]</button>
            <input type="search" class="form-control language-search" id="languageSearch" placeholder="[% text:search %]" aria-label="[% _("Dil ara") %]">
        </div>
    </div>
    <div class="card-body py-2 language-card-body">
        <div class="table-responsive ze-dt-wrapper language-table-wrap">
            <table class="table table-row-bordered ze-dt-table" id="languagesTable">
                <thead><tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th class="language-drag-cell ze-dt-control-cell ze-dt-drag-cell" aria-label="[% _("Sıralama") %]"></th>
                    <th class="language-check-cell ze-dt-control-cell ze-dt-select-cell"><div class="form-check form-check-sm form-check-custom form-check-solid"><input type="checkbox" class="form-check-input" id="languageSelectAll" aria-label="[% _("Görünen dilleri seç") %]"></div></th>
                    <th>[% _("Dil / Bayrak") %]</th><th>[% _("Çeviri") %]</th><th>[% _("Durum") %]</th><th>[% _("Varsayılan") %]</th>
                    <th class="text-end">[% text:actions %]</th>
                </tr></thead>
                <tbody class="fw-bold text-gray-600 align-middle" id="languageList"></tbody>
            </table>
        </div>
        <div class="language-empty d-none" id="languageEmpty">[% text:no_languages_found %]</div>
    </div>
</div>
<div class="modal fade" id="languageCreateModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h3>[% text:add_language %]</h3><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"></button></div>
    <div class="modal-body"><label class="form-label" for="languageName">[% text:language_code %]</label><input class="form-control mb-4" id="languageName" list="languageCodeSuggestions" placeholder="fr_FR" autocomplete="off"><datalist id="languageCodeSuggestions"><option value="en_US" label="[% _("İngilizce") %]"></option><option value="de_DE" label="[% _("Almanca") %]"></option><option value="fr_FR" label="[% _("Fransızca") %]"></option><option value="es_ES" label="[% _("İspanyolca") %]"></option><option value="it_IT" label="[% _("İtalyanca") %]"></option><option value="pt_BR" label="[% _("Portekizce") %]"></option><option value="nl_NL" label="[% _("Felemenkçe") %]"></option><option value="ru_RU" label="[% _("Rusça") %]"></option><option value="ar_SA" label="[% _("Arapça") %]"></option><option value="ja_JP" label="[% _("Japonca") %]"></option><option value="ko_KR" label="[% _("Korece") %]"></option><option value="zh_CN" label="[% _("Çince") %]"></option><option value="pl_PL" label="[% _("Lehçe") %]"></option><option value="uk_UA" label="[% _("Ukraynaca") %]"></option><option value="hi_IN" label="[% _("Hintçe") %]"></option><option value="id_ID" label="[% _("Endonezce") %]"></option><option value="sv_SE" label="[% _("İsveççe") %]"></option><option value="el_GR" label="[% _("Yunanca") %]"></option><option value="cs_CZ" label="[% _("Çekçe") %]"></option><option value="da_DK" label="[% _("Danca") %]"></option><option value="fi_FI" label="[% _("Fince") %]"></option><option value="th_TH" label="[% _("Tayca") %]"></option><option value="vi_VN" label="[% _("Vietnamca") %]"></option></datalist><label class="form-label" for="languageFlag">[% text:flag_code %]</label><input class="form-control" id="languageFlag" placeholder="fr"></div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel %]</button><button type="button" class="btn btn-primary" id="languageCreateSubmit">[% text:create %]</button></div>
</div></div></div>
<div class="modal fade" id="languageDeleteModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h3>[% _("Dil silme onayı") %]</h3><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"></button></div>
    <div class="modal-body" id="languageDeleteMessage">[% _("Seçilen diller silinsin mi?") %]</div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% _("Vazgeç") %]</button><button type="button" class="btn btn-light-danger" id="languageConfirmDelete">[% _("Dilleri sil") %]</button></div>
</div></div></div>
