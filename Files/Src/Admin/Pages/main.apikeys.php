[% server:run_admin_main_apikeys %]
<div class="card p-5">
    <div class="d-flex align-items-center mb-4">
        <div class="form-check form-switch form-check-custom form-check-solid me-4">
            <input class="form-check-input" type="checkbox" id="api_status_toggle" />
        </div>
        <label class="form-label fw-bold fs-6 mb-0" for="api_status_toggle">[% text:api_variant %]</label>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold fs-6">[% text:api_key_secondary %]:</label>
        <div class="input-group">
            <input type="text" id="api_key_display" class="form-control" readonly>
            <button type="button" class="btn btn-danger" id="api_key_reset_btn">
                <i class="fas fa-sync-alt me-1"></i> [% text:reset %]
            </button>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.apikeys.php" bundle="runtime" %]
