<?php
use Zonely\MVC\Services\SocialWidgetService;

require_once __ROOT__ . '/Files/Src/MVC/Services/SocialWidgetService.php';
$_SESSION['community_csrf'] ??= bin2hex(random_bytes(24));
$selectedWidgetType = (string) ($widgetType ?? '');
$widgetLimitSettings = $getSettings ?? [];
$widgetOwnLimit = SocialWidgetService::recordLimit($getWidget ?? []);
$widgetLimitDefaults = ['maxSiparis' => 6, 'maxKredi' => $widgetLimitSettings['maxSiparis'] ?? 6, 'maxKrediToplam' => 10];
$widgetCounts = [];
foreach (SocialWidgetService::RECORD_LIMIT_COLUMNS as $type => $column) {
    $widgetCounts[$type] = $type === $selectedWidgetType && $widgetOwnLimit !== null
        ? $widgetOwnLimit
        : ($column === null ? 8 : max(1, (int) ($widgetLimitSettings[$column] ?? $widgetLimitDefaults[$column])));
}
$widgetCountVisible = isset($widgetCounts[$selectedWidgetType]);
?>
<div class="form-group row mb-6<?= $widgetCountVisible ? '' : ' d-none' ?>" data-widget-count-row
    data-widget-counts="<?= htmlspecialchars(json_encode($widgetCounts, JSON_THROW_ON_ERROR), ENT_QUOTES, 'UTF-8') ?>"<?= $widgetCountVisible ? '' : ' hidden' ?>>
    <label class="col-sm-2 col-form-label" data-widget-limit-label><?= htmlspecialchars(_('Kayıt Sayısı'), ENT_QUOTES, 'UTF-8') ?></label>
    <div class="col-sm-10">
        <input class="form-control" name="widget_record_limit" type="number" min="1" max="99999"
            value="<?= $widgetCounts[$selectedWidgetType] ?? '' ?>"<?= $widgetCountVisible ? ' required' : ' disabled' ?>>
        <div class="form-text"><?= htmlspecialchars(_('Bu widget’ta gösterilecek en fazla kayıt sayısı.'), ENT_QUOTES, 'UTF-8') ?></div>
    </div>
</div>
<div class="form-group row mb-6" data-community-widget-editor data-csrf="<?= htmlspecialchars($_SESSION['community_csrf'], ENT_QUOTES, 'UTF-8') ?>" data-widget-id="<?= (int)($_GET['id']??0) ?>" data-api="/Files/Src/MVC/Http/Endpoints/community.php" hidden>
 <label class="col-sm-2 col-form-label" data-widget-account-label><?= htmlspecialchars(\mvc_i18n_label('ui_b2af98a4e0d299af'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></label>
 <div class="col-sm-10"><input class="form-control" name="social_account" data-widget-account placeholder="https://www.youtube.com/@kanal" disabled></div>
</div>
<style data-zonely-spa-style="community-widget-editor">[data-community-widget-editor][hidden],[data-widget-count-row][hidden]{display:none!important}</style>
<script data-zonely-spa-replay="1" data-zonely-source="CommunityWidgetEditor">
(() => {
 const initialized = window.zonelyWidgetEditorForms ??= new WeakSet();
 function mount() {
 document.querySelectorAll('[data-community-widget-editor]').forEach(root=>{
 if (initialized.has(root)) return;
 initialized.add(root);const form=root.closest('form'),type=form.querySelector('[name=widget_type]'),account=root.querySelector('[data-widget-account]'),label=root.querySelector('[data-widget-account-label]');const csrf=root.dataset.csrf;let busy=false;
 account.id='community-widget-account-'+form.id+'-'+root.dataset.widgetId;label.htmlFor=account.id;
 const notify=(kind,message)=>{if(window.toastr?.[kind])window.toastr[kind](message);else if(window.Swal?.fire)window.Swal.fire({toast:true,position:'top-end',icon:kind==='warning'?'warning':kind==='error'?'error':'success',text:message,timer:5000,showConfirmButton:false});else window.alert(message);};
 const countRow = form.querySelector('[data-widget-count-row]');
 const countInput = countRow.querySelector('input');
 const counts = JSON.parse(countRow.dataset.widgetCounts);
 let countType = '';
 countInput.id = form.id + '-record-limit';
 countRow.querySelector('label').htmlFor = countInput.id;
 countInput.addEventListener('input', () => { if (countType) counts[countType] = countInput.value; });
 let config={};try{config=JSON.parse(form.querySelector('[name=custom_html]')?.value||'{}');}catch{}account.value=config.account||config.social_account||'';
 function sync() {
    const selected = type.value.trim();
    root.hidden = !['youtube', 'x'].includes(selected);
    account.disabled = root.hidden;
    account.required = !root.hidden;
    label.textContent = selected === 'x'
        ? (window.ZonelyI18n?.t("ui_6ae09b4560c4ef7e") ?? "X Hesabı:")
        : (window.ZonelyI18n?.t("ui_b2af98a4e0d299af") ?? "YouTube Kanalı:");
    account.placeholder = selected === 'x' ? 'https://x.com/kullanici' : 'https://www.youtube.com/@kanal';
    const supportsCount = Object.hasOwn(counts, selected);
    countRow.hidden = !supportsCount;
    countRow.classList.toggle('d-none', !supportsCount);
    countInput.disabled = !supportsCount;
    countInput.required = supportsCount;
    if (countType !== selected) {
        countType = supportsCount ? selected : '';
        countInput.value = supportsCount ? counts[selected] : '';
    }
 }
 type.addEventListener('change', sync);
 if (window.jQuery) window.jQuery(type).on('select2:select.communityWidget select2:clear.communityWidget', sync);
 sync();
 form.addEventListener('submit', async event => {
    event.preventDefault();
    event.stopImmediatePropagation();
    if (busy) return;
    busy = true;
    const button = form.querySelector('[type=submit]');
    if (button) button.disabled = true;
    try {
        sync();
        const data = new FormData(form);
        data.set('widget_type', type.value.trim());
        const limit = form.querySelector('[name=widget_record_limit]:enabled');
        data.set('csrf', csrf);
        data.set('id', /copy/i.test(form.id) ? '0' : root.dataset.widgetId);
        const response = await fetch(root.dataset.api + '?action=widget-save', {
            method: 'POST', credentials: 'same-origin', body: data,
        });
        const result = await response.json();
        if (!response.ok || result.status !== 'success') throw Error(result.message || 'Widget kaydedilemedi.');
        if (limit) limit.defaultValue = limit.value;
        notify('success', result.message);
        form.querySelector('[data-zonely-drawer-dismiss]')?.click();
        if (window.jQuery?.fn?.DataTable && jQuery.fn.DataTable.isDataTable('#widgets_table')) {
            jQuery('#widgets_table').DataTable().ajax.reload(null, false);
        }
        if (!Number(root.dataset.widgetId)) form.reset();
        sync();
    } catch (error) {
        notify('error', error.message);
    } finally {
        busy = false;
        if (button) button.disabled = false;
    }
 }, true);
 });
 }
 if (!window.zonelyMountWidgetEditors) {
    window.zonelyMountWidgetEditors = mount;
    for (const event of ['spa:loaded', 'zonely:admin-ready', 'zonely:content-ready']) {
        document.addEventListener(event, mount);
    }
 }
 window.zonelyMountWidgetEditors();
})();
</script>
