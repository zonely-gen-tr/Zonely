[% style "Styles/Pages/main.selector-theme.php" %]
[% script "Scripts/Pages/main.selector-theme.php" bundle="data_table" attrs='data-zonely-dependency-mode="soft"' %]

<section class="theme-selector-card" id="themeManager" data-theme-ready="1">
    <div class="theme-selector-workspace-bar">
        <div class="theme-selector-workspace-title">
            <span class="theme-selector-workspace-icon"><i data-feather="layers" aria-hidden="true"></i></span>
            <strong>[% _("Temalar") %]</strong>
            <span class="badge" id="themeCountSummary">0</span>
        </div>
        <div class="theme-selector-list-toolbar">
            <div class="theme-selector-search">
                <input type="search" id="themeSearchInput" data-zonely-search-expand="true" placeholder="[% _("Arama Yap") %]" autocomplete="off">
            </div>
            <button type="button" class="btn btn-light" id="themeCreateOpen" data-bs-toggle="modal" data-bs-target="#themeCreateModal"><i data-feather="plus" aria-hidden="true"></i> [% _("Tema Oluştur") %]</button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#themeUploadModal"><i data-feather="upload" aria-hidden="true"></i> [% _("ZIP Yükle") %]</button>
        </div>
    </div>
    <div class="theme-selector-layout">
        <aside class="theme-selector-category-panel">
            <div class="theme-selector-category-title">[% _("Kategoriler") %]</div>
            <button type="button" class="theme-selector-category-btn is-active" data-theme-category="all"><i data-feather="grid" aria-hidden="true"></i><strong>[% _("Tümü") %]</strong><b id="themeCategoryCountAll">0</b></button>
            <button type="button" class="theme-selector-category-btn" data-theme-category="game"><i data-feather="play-circle" aria-hidden="true"></i><strong>[% _("Oyun") %]</strong><b id="themeCategoryCountGame">0</b></button>
            <button type="button" class="theme-selector-category-btn" data-theme-category="digital"><i data-feather="globe" aria-hidden="true"></i><strong>[% _("Dijital") %]</strong><b id="themeCategoryCountDigital">0</b></button>
            <button type="button" class="theme-selector-category-btn" data-theme-category="smm"><i data-feather="send" aria-hidden="true"></i><strong>[% _("SMM Panel") %]</strong><b id="themeCategoryCountSmm">0</b></button>
            <button type="button" class="theme-selector-category-btn" data-theme-category="admincp"><i data-feather="shield" aria-hidden="true"></i><strong>[% _("AdminCP") %]</strong><b id="themeCategoryCountAdmincp">0</b></button>
            <button type="button" class="theme-selector-category-btn" data-theme-category="other"><i data-feather="package" aria-hidden="true"></i><strong>[% _("Diğer") %]</strong><b id="themeCategoryCountOther">0</b></button>
        </aside>

        <div class="theme-selector-list-panel">
            <div class="theme-selector-list-head">
                <h2>[% _("Tema Listesi") %]</h2>
                <span id="themeListSummary">[% _("0 tema") %]</span>
            </div>
            <div class="theme-selector-table-wrap">
                <table class="theme-selector-table" id="themeTable">
                    <thead><tr><th>[% text:themes %]</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="theme-selector-empty d-none" id="themeEmpty">[% text:no_themes_found %]</div>
        </div>
    </div>
</section>

<div class="modal fade" id="themeCreateModal" tabindex="-1" aria-labelledby="themeCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="themeCreateModalLabel">[% _("Tema Oluştur") %]</h5>
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% text:close %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="themeCreateName">[% _("Tema adı") %]</label>
                <input class="form-control" id="themeCreateName" type="text" maxlength="64" autocomplete="off">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% _("Vazgeç") %]</button>
                <button type="button" class="btn btn-primary" id="themeCreateSubmit">[% _("Oluştur") %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="themeUploadModal" tabindex="-1" aria-labelledby="themeUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="themeUploadModalLabel">[% _("ZIP Yükle") %]</h5>
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% text:close %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button>
            </div>
            <div class="modal-body">
                <label class="zn-addon-upload-dropzone theme-selector-upload-dropzone mb-0" id="themeUploadDropzone">
                    <span class="zn-addon-upload-icon theme-selector-upload-icon"><i data-feather="upload-cloud" aria-hidden="true"></i></span>
                    <span class="fw-bold fs-5">[% _("Tema ZIP dosyasını seç") %]</span>
                    <span class="text-muted fs-7">[% _("theme.json içeren ZIP") %]</span>
                    <input type="file" id="themeUploadFile" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" accept=".zip,application/zip">
                </label>
            </div>
        </div>
    </div>
</div>

<div id="themeMarketplaceEditDrawer" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#themeMarketplaceEditClose" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'420px', 'md': '1100px'}" data-ze-external-close="1">
    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary theme-selector-drawer-close" id="themeMarketplaceEditClose" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button>
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title"><div class="d-flex justify-content-center flex-column me-3"><a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% _("Tema Düzenle") %]</a></div></div>
        </div>
        <form id="themeMarketplaceEditForm" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1 min-h-0">
            <input type="hidden" name="theme" id="themeEditId">
            <div class="card-body hover-scroll-overlay-y flex-grow-1">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="border rounded p-5 mb-5">
                            <div class="row g-4">
                                <div class="col-md-6"><label class="form-label">[% _("Tema adı") %]</label><input class="form-control" name="name" id="themeEditName" maxlength="80"></div>
                                <div class="col-md-6"><label class="form-label">[% _("Yapımcı") %]</label><input class="form-control" name="author" id="themeEditAuthor" maxlength="80"></div>
                                <div class="col-12"><label class="form-label">[% _("Açıklama") %]</label><textarea class="form-control" name="description" id="themeEditDescription" rows="4" maxlength="1000"></textarea></div>
                                <div class="col-md-5"><label class="form-label">[% _("Sürüm") %]</label><input class="form-control" name="version" id="themeEditVersion" placeholder="1.0.0"></div>
                                <div class="col-md-7"><label class="form-label">[% _("Kategoriler") %]</label><select class="form-control" data-toggle="select" name="categories[]" id="themeEditCategories" multiple><option value="game">[% _("Oyun") %]</option><option value="digital">[% _("Dijital") %]</option><option value="smm">[% _("SMM Panel") %]</option><option value="admincp">[% _("AdminCP") %]</option><option value="other">[% _("Diğer") %]</option></select></div>
                            </div>
                        </div>

                        <div class="border rounded p-5">
                            <label class="form-label mb-3">[% _("Görünüm desteği") %]</label>
                            <div class="d-flex flex-wrap gap-5 mb-5">
                                <label class="form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="supports_light" id="themeEditLight" value="1"><span class="form-check-label ms-2">[% _("Light") %]</span></label>
                                <label class="form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="supports_dark" id="themeEditDark" value="1"><span class="form-check-label ms-2">[% _("Dark") %]</span></label>
                            </div>
                            <div class="row g-5">
                                <div class="col-md-6" id="themeLightUploadWrap">
                                    <label class="form-label">[% _("Light görsel") %]</label>
                                    <div class="image-input image-input-outline w-100" data-zonely-image-input="true">
                                        <div class="image-input-wrapper w-100 theme-market-preview-wrapper" id="themeEditLightPreview"></div>
                                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" title="[% _("Değiştir") %]"><i class="fa fa-edit"></i><input type="file" name="preview_light" id="themeEditLightFile" accept="image/*" hidden><input type="hidden" name="preview_light_remove"></label>
                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" title="[% _("İptal") %]"><i class="fa fa-trash"></i></span>
                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" title="[% _("Kaldır") %]"><i class="fa fa-remove"></i></span>
                                    </div>
                                </div>
                                <div class="col-md-6" id="themeDarkUploadWrap">
                                    <label class="form-label">[% _("Dark görsel") %]</label>
                                    <div class="image-input image-input-outline w-100" data-zonely-image-input="true">
                                        <div class="image-input-wrapper w-100 theme-market-preview-wrapper" id="themeEditDarkPreview"></div>
                                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" title="[% _("Değiştir") %]"><i class="fa fa-edit"></i><input type="file" name="preview_dark" id="themeEditDarkFile" accept="image/*" hidden><input type="hidden" name="preview_dark_remove"></label>
                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" title="[% _("İptal") %]"><i class="fa fa-trash"></i></span>
                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" title="[% _("Kaldır") %]"><i class="fa fa-remove"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="border rounded p-5">
                            <div class="d-flex align-items-center justify-content-between mb-5"><label class="form-label mb-0">[% _("Bu kurulumda herkese açık") %]</label><div class="form-check form-switch form-check-custom form-check-solid m-0"><input class="form-check-input" type="checkbox" name="public" id="themeEditPublic" value="1"></div></div>
                            <div id="themePublicOptions" class="d-none">
                                <div class="mb-5"><label class="form-label">[% _("Ücretlendirme") %]</label><select class="form-control" data-toggle="select" name="pricing" id="themeEditPricing"><option value="free">[% _("Ücretsiz") %]</option><option value="paid">[% _("Ücretli") %]</option></select></div>
                                <div id="themePaidOptions" class="row g-4 d-none mb-5"><div class="col-6"><label class="form-label">[% _("Fiyat") %]</label><input class="form-control" type="number" min="0" step="0.01" name="price" id="themeEditPrice"></div><div class="col-6"><label class="form-label">[% _("İndirimli fiyat") %]</label><input class="form-control" type="number" min="0" step="0.01" name="discount_price" id="themeEditDiscount"></div></div>
                                <div id="themeProtectionOptions" class="mb-5">
                                    <label class="form-label mb-3">[% _("Dağıtım yöntemleri") %]</label>
                                    <div class="d-flex flex-wrap gap-4">
                                        <label class="form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="protection_methods[]" id="themeProtectMinify" value="minify"><span class="form-check-label ms-2">[% _("Kod küçültme") %]</span></label>
                                        <label class="form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="protection_methods[]" id="themeProtectFingerprint" value="fingerprint"><span class="form-check-label ms-2">[% _("Lisans izi") %]</span></label>
                                    </div>
                                </div>
                                <div id="themeEncryptionWrap" class="d-none mb-5">
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div><label class="form-label mb-0">[% _("Şifreleme") %]</label><div class="text-muted fs-8 mt-1">[% _("Temanın CSS/JS teslimatını koru.") %]</div></div>
                                        <div class="form-check form-switch form-check-custom form-check-solid m-0"><input class="form-check-input" type="checkbox" name="encryption_enabled" id="themeEncryptionEnabled" value="1"></div>
                                    </div>
                                    <div id="themeEncryptionMethods" class="d-none border rounded p-4">
                                        <label class="form-label mb-3">[% _("Nasıl şifrelensin?") %]</label>
                                        <div class="d-flex flex-column gap-3">
                                            <label class="form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="protection_methods[]" id="themeProtectJs" value="js_obfuscate"><span class="form-check-label ms-2">[% _("JavaScript'i korumalı loader ile yükle") %]</span></label>
                                            <label class="form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="protection_methods[]" id="themeProtectCss" value="css_loader"><span class="form-check-label ms-2">[% _("CSS'yi korumalı JS loader ile yükle") %]</span></label>
                                        </div>
                                        <div class="mt-4">
                                            <label class="form-label">[% _("Şifreleme kapsamı") %]</label>
                                            <select class="form-control" name="protection_scope" id="themeProtectionScope">
                                                <option value="theme">[% _("Temanın tüm CSS / JS dosyaları") %]</option>
                                                <option value="creator">[% _("Sadece geliştiricinin değiştirdiği CSS / JS") %]</option>
                                            </select>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-5" id="themeLicenseDaysWrap"><label class="form-label">[% _("Lisans süresi") %]</label><div class="input-group"><input class="form-control" type="number" min="0" max="3650" name="license_days" id="themeEditLicenseDays" value="365"><span class="input-group-text">[% _("gün") %]</span></div><div class="text-muted fs-8 mt-1">[% _("0 = süresiz") %]</div></div>
                                <div class="d-flex align-items-center justify-content-between mb-5"><label class="form-label mb-0">[% _("Destek") %]</label><div class="form-check form-switch form-check-custom form-check-solid m-0"><input class="form-check-input" type="checkbox" name="support_enabled" id="themeEditSupport" value="1"></div></div>
                                <div id="themeSupportUrlWrap" class="mb-5 d-none"><label class="form-label">[% _("Destek adresi") %]</label><input class="form-control" name="support_url" id="themeEditSupportUrl" placeholder="https://..."></div>
                                <div id="themeTransferableWrap"><label class="form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="transferable" id="themeEditTransferable" value="1"><span class="form-check-label ms-2">[% _("Taşınabilir lisans") %]</span></label></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between"><button type="button" class="btn btn-light-danger" id="themeMarketplaceEditCancel" data-zonely-drawer-dismiss="true">[% _("Vazgeç") %]</button><button type="submit" class="btn btn-light-primary" id="themeEditSave">[% _("Kaydet") %]</button></div>
        </form>
    </div>
</div>

<div id="themeSalesDrawer" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#themeSalesClose" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'420px', 'md': '1000px'}" data-ze-external-close="1">
    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary theme-selector-drawer-close" id="themeSalesClose" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button>
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5"><div class="card-title"><div class="d-flex justify-content-center flex-column me-3"><a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% _("Satışlar") %]</a></div></div><div class="card-toolbar d-flex gap-2"><button type="button" class="btn btn-light-danger btn-sm d-none" id="themeSalesBulkDelete"><i data-feather="trash-2"></i> [% _("Seçilileri Sil") %]</button><button type="button" class="btn btn-light-primary btn-sm" id="themeGrantLicenseOpen"><i data-feather="plus"></i> [% _("Lisans Ver") %]</button></div></div>
        <div class="card-body hover-scroll-overlay-y"><div class="table-responsive"><table class="table align-middle table-row-dashed gy-5" id="themeSalesTable"><thead><tr class="text-start text-muted fw-bolder fs-7 text-uppercase"><th class="w-25px"><input class="form-check-input" type="checkbox" id="themeSalesCheckAll" aria-label="[% _("Tüm lisansları seç") %]"></th><th>[% _("Alan adı") %]</th><th>[% _("Başlangıç") %]</th><th>[% _("Bitiş") %]</th><th>[% _("Durum") %]</th><th>[% _("Taşıma") %]</th><th></th></tr></thead><tbody class="text-gray-600 fw-bold"></tbody></table></div></div>
    </div>
</div>

<div id="themeUpdatesDrawer" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#themeUpdatesClose" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'420px', 'md': '1000px'}" data-ze-external-close="1">
    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary theme-selector-drawer-close" id="themeUpdatesClose" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button>
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5"><div class="card-title"><div class="d-flex justify-content-center flex-column me-3"><a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% _("Güncellemeler") %]</a></div></div><div class="card-toolbar d-flex gap-2"><button type="button" class="btn btn-light-danger btn-sm d-none" id="themeReleaseBulkDelete"><i data-feather="trash-2"></i> [% _("Seçilileri Sil") %]</button><button type="button" class="btn btn-light-primary btn-sm d-none" id="themePublishUpdateOpen"><i data-feather="upload-cloud"></i> [% _("Yayınla") %]</button></div></div>
        <div class="card-body hover-scroll-overlay-y"><div class="table-responsive"><table class="table align-middle table-row-dashed gy-5" id="themeReleaseTable"><thead><tr class="text-start text-muted fw-bolder fs-7 text-uppercase"><th class="w-25px"><input class="form-check-input" type="checkbox" id="themeReleaseCheckAll" aria-label="[% _("Tüm güncellemeleri seç") %]"></th><th>[% _("Sürüm") %]</th><th>[% _("Başlık") %]</th><th>[% _("Kaynak") %]</th><th>[% _("Tarih") %]</th></tr></thead><tbody class="text-gray-600 fw-bold"></tbody></table></div></div>
    </div>
</div>

<div id="themeIntegrityDrawer" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#themeIntegrityClose" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'420px', 'md': '1100px'}" data-ze-external-close="1">
    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary theme-selector-drawer-close" id="themeIntegrityClose" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button>
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5"><div class="card-title"><div class="d-flex justify-content-center flex-column me-3"><a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% _("Engellemeler") %]</a></div></div><div class="card-toolbar d-flex gap-2"><button type="button" class="btn btn-light-primary btn-sm" id="themeBlockAddOpen"><i data-feather="shield"></i> [% _("Engel Ekle") %]</button><button type="button" class="btn btn-light-danger btn-sm d-none" id="themeIntegrityBulkDelete"><i data-feather="trash-2"></i> [% _("Kayıtları Sil") %]</button></div></div>
        <div class="card-body hover-scroll-overlay-y"><div class="table-responsive"><table class="table align-middle table-row-dashed gy-5" id="themeIntegrityTable"><thead><tr class="text-start text-muted fw-bolder fs-7 text-uppercase"><th class="w-25px"><input class="form-check-input" type="checkbox" id="themeIntegrityCheckAll" aria-label="[% _("Tüm kayıtları seç") %]"></th><th>[% _("Alan adı / IP") %]</th><th>[% _("Olay") %]</th><th>[% _("Detay") %]</th><th>[% _("Tarih") %]</th><th></th></tr></thead><tbody class="text-gray-600 fw-bold"></tbody></table></div><div class="separator my-7"></div><div class="d-flex align-items-center justify-content-between gap-3 mb-4"><h5 class="mb-0">[% _("Engellenenler") %]</h5><button type="button" class="btn btn-light-danger btn-sm d-none" id="themeBlockBulkRemove"><i data-feather="unlock"></i> [% _("Engeli Kaldır") %]</button></div><div class="table-responsive"><table class="table align-middle table-row-dashed gy-4" id="themeBlockTable"><thead><tr class="text-start text-muted fw-bolder fs-7 text-uppercase"><th class="w-25px"><input class="form-check-input" type="checkbox" id="themeBlockCheckAll" aria-label="[% _("Tüm engelleri seç") %]"></th><th>[% _("Alan adı / IP") %]</th><th>[% _("Neden") %]</th><th>[% _("Tarih") %]</th></tr></thead><tbody class="text-gray-600 fw-bold"></tbody></table></div></div>
    </div>
</div>

<div class="modal fade" id="themeBlockAddModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">[% _("Engel Ekle") %]</h5><button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button></div>
    <form id="themeBlockAddForm"><div class="modal-body"><input type="hidden" name="theme" id="themeBlockAddTheme"><div class="mb-5"><label class="form-label">[% _("Alan adı") %]</label><input class="form-control" name="domain" id="themeBlockAddDomain" placeholder="ornek.com"></div><div class="mb-5"><label class="form-label">[% _("IP adresi") %]</label><input class="form-control" name="ip" id="themeBlockAddIp" placeholder="203.0.113.10"></div><div><label class="form-label">[% _("Neden") %]</label><input class="form-control" name="reason" id="themeBlockAddReason" placeholder="[% _("İzinsiz kullanım") %]"></div><div class="text-muted fs-8 mt-3">[% _("Alan adı veya IP alanlarından en az biri yeterlidir.") %]</div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% _("Vazgeç") %]</button><button type="submit" class="btn btn-light-danger">[% _("Engelle") %]</button></div></form></div></div>
</div>

<div class="modal fade" id="themeGrantLicenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">[% _("Lisans Ver") %]</h5><button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button></div>
    <form id="themeGrantLicenseForm"><div class="modal-body"><input type="hidden" name="theme" id="themeGrantId"><div class="mb-5"><label class="form-label">[% _("Alan adı") %]</label><input class="form-control" name="domain" required placeholder="ornek.com"></div><div class="row g-4"><div class="col-6"><label class="form-label">[% _("Başlangıç") %]</label><input class="form-control form-control-solid" type="text" name="start_at" id="themeGrantStart" autocomplete="off" placeholder="[% _("Tarih seç") %]"></div><div class="col-6" id="themeGrantEndWrap"><label class="form-label">[% _("Bitiş") %]</label><input class="form-control form-control-solid" type="text" name="end_at" id="themeGrantEnd" autocomplete="off" placeholder="[% _("Tarih seç") %]"></div></div><div class="mt-5 form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="unlimited" id="themeGrantUnlimited" value="1"><label class="form-check-label ms-2" for="themeGrantUnlimited">[% _("Süresiz") %]</label></div><div class="mt-5"><label class="form-label">[% _("Not") %]</label><textarea class="form-control" name="note" rows="3"></textarea></div></div><div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">[% _("Vazgeç") %]</button><button class="btn btn-primary" type="submit">[% _("Lisans Ver") %]</button></div></form></div></div>
</div>

<div class="modal fade" id="themeLicenseEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">[% _("Lisans Düzenle") %]</h5><button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button></div>
    <form id="themeLicenseEditForm"><div class="modal-body"><input type="hidden" name="theme" id="themeLicenseEditTheme"><input type="hidden" name="license_id" id="themeLicenseEditId"><div class="mb-5"><label class="form-label">[% _("Alan adı") %]</label><input class="form-control" name="domain" id="themeLicenseEditDomain" required></div><div class="mb-5"><label class="form-label">[% _("Bitiş") %]</label><input class="form-control form-control-solid" type="text" name="end_at" id="themeLicenseEditEnd" autocomplete="off" placeholder="[% _("Tarih seç") %]"></div><div class="mb-5 form-check form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="unlimited" id="themeLicenseEditUnlimited" value="1"><label class="form-check-label ms-2" for="themeLicenseEditUnlimited">[% _("Süresiz") %]</label></div><div class="mb-5"><label class="form-label">[% _("Durum") %]</label><select class="form-control" data-toggle="select" name="status" id="themeLicenseEditStatus"><option value="active">[% _("Aktif") %]</option><option value="suspended">[% _("Askıda") %]</option><option value="revoked">[% _("İptal") %]</option><option value="blocked">[% _("Engelli") %]</option></select></div><div><label class="form-label">[% _("Not") %]</label><textarea class="form-control" name="note" id="themeLicenseEditNote" rows="3"></textarea></div></div><div class="modal-footer"><button class="btn btn-light-danger me-auto" type="button" id="themeLicenseDelete">[% _("Sil") %]</button><button class="btn btn-light" type="button" data-bs-dismiss="modal">[% _("Vazgeç") %]</button><button class="btn btn-primary" type="submit">[% _("Kaydet") %]</button></div></form></div></div>
</div>

<div class="modal fade" id="themePublishUpdateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">[% _("Güncelleme Yayınla") %]</h5><button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button></div>
    <form id="themePublishUpdateForm" enctype="multipart/form-data"><div class="modal-body"><input type="hidden" name="theme" id="themePublishUpdateTheme"><div class="form-check form-check-custom form-check-solid mb-5"><input class="form-check-input" type="checkbox" name="use_current" id="themeUpdateUseCurrent" value="1" checked><label class="form-check-label ms-2" for="themeUpdateUseCurrent">[% _("Mevcut güncellemeyi kullan") %]</label></div><div class="row g-4"><div class="col-md-4"><label class="form-label">[% _("Sürüm") %]</label><input class="form-control" name="version" required placeholder="1.1.0"></div><div class="col-md-8"><label class="form-label">[% _("Başlık") %]</label><input class="form-control" name="title" required></div><div class="col-12"><label class="form-label">[% _("Açıklama") %]</label><textarea class="form-control" name="description" rows="4"></textarea></div></div><div id="themeUpdateZipWrap" class="d-none mt-5"><div class="row g-4"><div class="col-md-6"><label class="form-label">[% _("ZIP") %]</label><label class="zn-addon-upload-dropzone theme-selector-upload-dropzone mb-0 w-100"><span class="zn-addon-upload-icon theme-selector-upload-icon"><i data-feather="upload-cloud"></i></span><span class="fw-bold">[% _("ZIP seç") %]</span><input class="position-absolute top-0 start-0 w-100 h-100 opacity-0" type="file" name="release_zip" accept=".zip,application/zip"></label></div><div class="col-md-6"><label class="form-label">[% _("JSON") %]</label><textarea class="form-control font-monospace" name="manifest_json" rows="5" placeholder='{"requires":"1.0.0"}'></textarea></div></div></div></div><div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">[% _("Vazgeç") %]</button><button class="btn btn-primary" type="submit">[% _("Yayınla") %]</button></div></form></div></div>
</div>

<div class="modal fade" id="themeCopyrightReportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">[% _("Telif Hakkı Bildir") %]</h5><button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button></div>
    <form id="themeCopyrightReportForm"><div class="modal-body"><input type="hidden" name="theme" id="themeCopyrightReportTheme"><div class="mb-5"><label class="form-label">[% _("Neden") %]</label><select class="form-control" data-toggle="select" name="reason" id="themeCopyrightReportReason" required><option value="copyright">[% _("Telif hakkı ihlali") %]</option><option value="unauthorized_share">[% _("İzinsiz paylaşım") %]</option><option value="copied_theme">[% _("Kopya tema") %]</option><option value="other">[% _("Diğer") %]</option></select></div><div><label class="form-label">[% _("Açıklama") %]</label><textarea class="form-control" name="detail" id="themeCopyrightReportDetail" rows="4" maxlength="1500" required></textarea></div></div><div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">[% _("Vazgeç") %]</button><button class="btn btn-light-danger" type="submit">[% _("Bildir") %]</button></div></form></div></div>
</div>

<div class="modal fade" id="themeTransferModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">[% _("Lisans Taşı") %]</h5><button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button></div><form id="themeTransferForm"><div class="modal-body"><input type="hidden" name="theme" id="themeTransferTheme"><label class="form-label">[% _("Yeni alan adı") %]</label><input class="form-control" name="new_domain" placeholder="yenisite.com" required></div><div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">[% _("Vazgeç") %]</button><button class="btn btn-primary" type="submit">[% _("Taşı") %]</button></div></form></div></div>
</div>
