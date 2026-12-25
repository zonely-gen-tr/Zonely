[% style "Styles/Pages/main.templates.php" %]
[% style "Styles/Pages/main.templates-operations.php" %]
[% style "Styles/Pages/main.templates-selection.php" %]
[% style "Styles/Pages/main.templates-ui-fixes.php" %]
[% script "Scripts/Pages/main.templates.php" bundle="runtime" %]

<section class="workspace-manager" id="workspaceManager" data-workspace-ready="1" data-unsaved-label="[% _("Kaydedilmemiş değişiklikler var.") %]" data-discard-label="[% _("Değişiklikleri at") %]">
    <div class="workspace-layout">
        <aside class="workspace-sidebar">
            <nav class="workspace-roots" id="workspaceRoots" aria-label="[% text:workspace_template_roots %]"></nav>
        </aside>
        <main class="workspace-content">
            <div class="workspace-toolbar">
                <div class="workspace-breadcrumbs" id="workspaceBreadcrumbs"></div>
                <div class="workspace-toolbar-actions">
                    <label class="workspace-search"><i data-feather="search" aria-hidden="true"></i><input id="workspaceSearch" type="search" placeholder="[% text:workspace_search_directory %]"></label>
                    <button type="button" class="btn btn-sm btn-light-primary flex-shrink-0" data-bs-toggle="modal" data-bs-target="#p2Connectsftp" aria-haspopup="dialog">SFTPGo</button>
<button class="btn btn-sm btn-light" id="workspaceZipCurrent" type="button">[% text:workspace_download_zip %]</button>
                </div>
            </div>
            <div class="workspace-table-head"><span class="workspace-name-head">[% text:workspace_name %]</span><span>[% text:workspace_size_source %]</span><span>[% text:workspace_modified %]</span><span></span></div>
            <div class="workspace-list" id="workspaceList"></div>
            <div class="workspace-empty d-none" id="workspaceEmpty"><strong>[% text:folder_is_empty %]</strong><span>[% text:create_your_first_file_or_folder %]</span></div>
            <span id="workspaceStatus" class="d-none" aria-live="polite"></span>
        </main>
    </div>
</section>

<div class="workspace-drawer-backdrop" id="workspaceEditorBackdrop"></div>
<aside class="workspace-editor-drawer" id="workspaceEditorDrawer" aria-hidden="true">
    <header class="workspace-editor-head">
        <div class="workspace-editor-heading">
            <button class="btn btn-icon btn-light" id="workspaceEditorClose" type="button" title="[% text:back %]" aria-label="[% text:back %]"><i data-feather="arrow-left" aria-hidden="true"></i></button>
            <div>
                <h2 id="workspaceEditorTitle">[% text:file_editor %]</h2>
                <span id="workspaceEditorCount">[% text:workspace_zero_lines %]</span>
            </div>
        </div>
        <div class="workspace-editor-head-actions">
            <button class="btn btn-icon btn-light" id="workspaceFormatCode" type="button" title="[% _("Kod biçimlendir") %]" aria-label="[% _("Kod biçimlendir") %]"><i data-feather="align-left" aria-hidden="true"></i></button>
            <button class="btn btn-icon btn-light" id="workspaceEditorFullscreen" type="button" title="[% _("Tam ekran") %]" aria-label="[% _("Tam ekran") %]" aria-pressed="false"><i data-feather="maximize-2" aria-hidden="true"></i></button>
        </div>
    </header>
    <div class="workspace-browser-translate d-none" id="workspaceBrowserTranslate">
        <div class="workspace-browser-translate-controls">
            <span id="workspaceTranslateTarget" class="workspace-translate-target"></span>
            <label for="workspaceTranslateSource">[% _("Kaynak dil") %]</label>
            <select id="workspaceTranslateSource" class="form-select form-select-sm" aria-label="[% _("Çevirilecek metinlerin dili") %]"><option value="en">[% _("İngilizce") %]</option><option value="tr">[% _("Türkçe") %]</option></select>
            <label class="workspace-translate-overwrite" for="workspaceTranslateOverwrite"><input type="checkbox" class="form-check-input" id="workspaceTranslateOverwrite" checked> [% _("Dolu çevirilerin üzerine yaz") %]</label>
            <button type="button" class="btn btn-sm btn-light-info" id="workspaceAutoTranslate">[% _("Tarayıcıda otomatik çevir") %]</button>
            <button type="button" class="btn btn-sm btn-light-danger d-none" id="workspaceStopTranslate">[% _("Durdur") %]</button>
        </div>
        <div id="workspaceTranslateStatus" class="workspace-translate-status" role="status" aria-live="polite"></div>
        <div class="workspace-translate-meter" role="progressbar" aria-label="[% _("Çeviri ilerlemesi") %]" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="workspaceTranslateMeter"><div id="workspaceTranslateBar"></div></div>
    </div>
    <div class="za-workspace-editor-grid">
        <aside id="workspaceEditorFiles" class="za-workspace-files" aria-label="[% text:workspace_template_roots %]"></aside>
        <div class="za-workspace-code">
            <textarea data-zonely-editor="plain" data-no-persist="1" class="workspace-code-editor" id="workspaceEditorCode" spellcheck="false" autocomplete="off" aria-label="[% text:workspace_template_code %]"></textarea>
        </div>
    </div>
    <footer class="workspace-editor-actions">
        <div class="workspace-editor-actions-right"><button class="btn btn-sm btn-primary" id="workspaceSave" type="button">[% text:save %]</button></div>
    </footer>
</aside>


<div class="modal fade" id="p2Connectsftp" tabindex="-1" aria-labelledby="p2Titlesftp" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content">
    <div class="modal-header"><h3 class="modal-title" id="p2Titlesftp">SFTPGo</h3>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button></div>
    <div class="modal-body" data-service-panel="sftp">
      <div data-panel-body><div class="d-flex justify-content-center py-4" aria-hidden="true"><span class="spinner-border spinner-border-sm text-muted"></span></div></div>
      <div data-panel-status role="status" hidden></div>
    </div>
  </div></div>
</div>
