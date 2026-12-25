<div class="updates-widget" data-release-page>
    <div class="card show border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-body-tertiary text-body d-inline-flex align-items-center justify-content-center flex-shrink-0 p-4">
                    [% icon "admin_main_upgrades_icon" %]
                </div>
                <div>
                    <h4 class="h6 mb-0">[% text:updates %]</h4>
                    <div class="small za-muted mt-1" data-release-current></div>
                </div>
            </div>
            <button type="button" class="btn btn-primary btn-sm flex-shrink-0 d-none" data-release-install aria-haspopup="dialog">Yükselt</button>
        </div>
    </div>
    <div class="card show border-0 shadow-sm">
        <div class="card-body px-4 py-2">
            <div class="list-group list-group-flush" data-release-list aria-live="polite" aria-busy="true">
                <div class="py-3 text-center"><span class="spinner-border spinner-border-sm text-secondary" aria-hidden="true"></span></div>
            </div>
            <div class="py-3 text-secondary d-none" data-release-error role="status"></div>
        </div>
    </div>
</div>
