[% server:prepare_csrf %]
<div id="ai-insights">
    <div class="card shadow-sm">
        <div class="card-header align-items-center">
            <h3 class="card-title">[% text:ai_alternate %]</h3>
        </div>
        <div class="card-body">
            <div id="dropzone"
                class="border card sq-ai-dropzone rounded-4 p-5 d-flex flex-column align-items-center justify-content-center position-relative"
                style="min-height:280px;">
                <div class="text-center">
                    <div class="mb-3 opacity-75 sq-ai-dropzone-icon">
                        <i data-feather="upload-cloud" width="80" height="80"></i>
                    </div>
                    <div class="opacity-75">[% text:here_or_select %]</div>
                    <div class="small opacity-50 mt-1">[% text:pdf_content %]</div>
                    <div class="col-12 mt-3">
                        <span class="badge badge-light-danger d-inline-block w-auto px-3 py-2" role="alert">
                            [% text:max_maximum %] <strong>4</strong> [% text:file_tertiary %]
                            <strong><span id="effLimit">20</span>[% _(" MB") %]</strong>.
                        </span>
                    </div>
                </div>

                <input id="fileInput" type="file" multiple
                    accept=".xml,.pdf,.doc,.docx,.txt,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/plain"
                    style="position:absolute; inset:0; opacity:0; cursor:pointer;">

                <div id="dz-progress" class="position-absolute bottom-0 start-0 end-0 px-4 pb-3 d-none">
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%"></div>
                    </div>
                    <div class="small opacity-75 mt-1" id="dz-progress-text"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-3">
        <div class="card-header align-items-center">
            <h3 class="card-title">[% text:ai_secondary %]</h3>
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <div class="d-flex align-items-center position-relative my-1 gap-3">
                    <div>
                        <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                            [% icon "drawer_supportcenter_categories_icon" %]
                        </span>
                        <input type="text" id="ai_search" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body py-2">
            <table class="table table-row-bordered align-middle" id="aiTable" style="width:100%">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th>[% text:admin_main_ai_insights_admin_main_ai_insights_admin_main_ai_insights_admin_main_ai_insights_admin_main_ai_insights_message %]</th>
                        <th>[% text:appeals_copy_message %]</th>
                        <th>[% text:status %]</th>
                        <th class="text-end">[% text:action %]</th>
                    </tr>
                </thead>
                <tbody class="fw-bold text-gray-600 align-middle"></tbody>
            </table>
        </div>
    </div>
</div>

[% style "Styles/Pages/main.ai.insights.php" %]

[% script "Scripts/Pages/main.ai.insights.php" bundle="data_table" %]
