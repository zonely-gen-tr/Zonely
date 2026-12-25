(function () {
    'use strict';
    const root = document.getElementById('zonelyTreasApp');
    if (!root) return;
    window.zonelyTreasBinding?.abort();
    const binding = new AbortController();
    window.zonelyTreasBinding = binding;
    const signal = binding.signal;
    // Native drawers are portaled to document.body on show; keep their actual nodes.
    const ownedDrawers = Array.from(root.querySelectorAll('[data-zonely-drawer="true"]'));
    const surfaces = [root,...ownedDrawers];
    const one = selector => surfaces.map(surface => surface.querySelector(selector)).find(Boolean) || null;
    const all = selector => [...new Set(surfaces.flatMap(surface => Array.from(surface.querySelectorAll(selector))))];
    ownedDrawers.forEach(element => {
        element.dataset.treasOwned = '1';
        if (root.dataset.demoState) element.dataset.treasDemo = '1';
    });
    const escape = value => String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
    const demo = root.dataset.demoState ? JSON.parse(root.dataset.demoState) : null;
    const demoServers = new Map((demo?.services || []).map((service, index) => [service.id, {
        serviceId:service.id, serviceName:service.name, serviceStatus:'ACTIVE', ipAddress:service.ipAddress,
        renewalDate:service.renewalDate, rdns:'server-' + (index + 1) + '.example.test', osType:'LINUX', sshPort:22,
        vmInfo:{powerState:'POWERED_ON',cpuCount:[4,8,16][index],memorySizeMB:[8192,16384,65536][index],totalDiskGB:[80,160,1000][index],osTemplateName:'Ubuntu 24.04'},
        stats:{cpuUsagePercent:[18,26,12][index],memoryUsagePercent:[35,42,28][index],uptimeSeconds:86400,networkInKBps:128,networkOutKBps:256},operation:null
    }]));
    let state = {connected: false, services: []}, table = null, busy = false;
    let selectedServer = null, serverData = null, managementBusy = false, serverReady = false, serverSequence = 0;
    const requestKeys = new Map();
    const drawerRequests = new Map();
    let csrf = root.dataset.csrf;
    const locale = document.documentElement.lang || 'tr-TR';
    const types = {
        VM: window.ZonelyI18n?.t('ui_35aefe706b5635af') || 'Sanal Sunucu',
        VPS: 'VPS', VDS: 'VDS', PLESK: 'Plesk Hosting',
        PHYSICAL_SERVER: window.ZonelyI18n?.t('ui_4ebb0d62eaa43365') || 'Fiziksel Sunucu',
        HOSTING: 'Web Hosting'
    };
    function date(value) {
        if (!value) return '—';
        if (/^\d{2}\/\d{2}\/\d{4}$/.test(value)) return value.replaceAll('/', '.');
        const parsed = new Date(value);
        return Number.isNaN(parsed.getTime()) ? String(value) : new Intl.DateTimeFormat(locale).format(parsed);
    }
    function notice(message, success = false, inForm = false) {
        const node = one(inForm ? '[data-tr-form-notice]' : '[data-tr-notice]');
        node.className = 'ztr-notice' + (success ? ' is-success' : '');
        node.textContent = message;
        node.hidden = !message;
    }
    async function api(action, body, refresh = false, params = {}) {
        // Local preview fixtures are isolated from credentials, persistence and provider requests.
        if (demo) {
            if (action === 'status') return {...demo};
            if (action === 'services') return {...demo, syncedAt:new Date().toISOString()};
            if (action === 'server') {
                const server = demoServers.get(params.id);
                if (!server) throw Error((""+(window.ZonelyI18n?.t("ui_c974fe5f0fa5c5ca")??"Sunucu bulunamadı.")+""));
                return JSON.parse(JSON.stringify(server));
            }
            if (action === 'manage') {
                const server = demoServers.get(body.id);
                if (!server) throw Error((""+(window.ZonelyI18n?.t("ui_c974fe5f0fa5c5ca")??"Sunucu bulunamadı.")+""));
                if (body.operation === 'power') {
                    server.vmInfo.powerState = body.power === 'shutdown' ? 'POWERED_OFF' : 'POWERED_ON';
                    server.stats = body.power === 'shutdown' ? null : {cpuUsagePercent:12,memoryUsagePercent:30,uptimeSeconds:0,networkInKBps:0,networkOutKBps:0};
                } else if (body.operation === 'rename') {
                    server.serviceName = body.name;
                    demo.services.find(service => service.id === body.id).name = body.name;
                } else if (body.operation === 'hostname') server.hostname = body.hostname;
                else if (body.operation === 'rdns') server.rdns = body.hostname;
                return {status:'succeeded'};
            }
            throw Error((""+(window.ZonelyI18n?.t("ui_4bac172c5bd14515")??"Demo görünümünde bağlantı ayarları değiştirilemez.")+""));
        }
        const url = root.dataset.api + '?' + new URLSearchParams({action,...params,...(refresh ? {refresh:'1'} : {})});
        const response = await fetch(url, {method: body ? 'POST' : 'GET', credentials:'same-origin', cache:'no-store', signal,
            headers: body ? {'Content-Type':'application/json','Accept':'application/json'} : {'Accept':'application/json'},
            body: body ? JSON.stringify({...body, csrf}) : undefined});
        let payload;
        try { payload = await response.json(); } catch (_) { throw Error((""+(window.ZonelyI18n?.t("ui_9b91825f153e1e4a")??"Bağlantı yanıtı okunamadı. Sayfayı yenileyip tekrar deneyin.")+"")); }
        if (!response.ok || !payload.success) {
            throw Error((payload.message || (""+(window.ZonelyI18n?.t("ui_6d81ffe1bb279800")??"İşlem tamamlanamadı.")+"")) + (payload.clientIp ? (" "+(window.ZonelyI18n?.t("ui_507fd29ec64ec777")??"İzin verilecek IP:")+" ") + payload.clientIp : ''));
        }
        if (payload.csrf) csrf = payload.csrf;
        return payload.data;
    }
    function tab(name) {
        all('[data-tr-tab]').forEach(button => { const active = button.dataset.trTab === name; button.classList.toggle('active', active); button.setAttribute('aria-selected', String(active)); button.tabIndex = active ? 0 : -1; });
        all('[data-tr-panel]').forEach(panel => panel.hidden = panel.dataset.trPanel !== name);
    }
    function drawer(id, show = true) {
        const request = (drawerRequests.get(id) || 0) + 1;
        drawerRequests.set(id,request);
        function apply(attempt) {
            if (!root.isConnected || signal.aborted || drawerRequests.get(id) !== request) return;
            window.zonelyCreateDrawerInstances?.();
            const instance = window.KTDrawer?.getInstance(document.getElementById(id));
            if (instance) { show ? instance.show() : instance.hide(); return; }
            // A direct demo may load before the shared drawer runtime.
            if (show && attempt < 30) setTimeout(() => apply(attempt + 1),100);
        }
        apply(0);
    }
    function connection() {
        const connected = !!state.connected;
        const badge = one('[data-tr-status]');
        badge.classList.toggle('is-connected', connected);
        badge.innerHTML = '<span></span>' + (connected ? (""+(window.ZonelyI18n?.t("ui_15a2b540a5655e76")??"API Bağlı")+"") : (""+(window.ZonelyI18n?.t("ui_cca5c9fcf9341f37")??"API Bağlı Değil")+""));
        one('[data-tr-connect]').textContent = (""+(window.ZonelyI18n?.t("ui_e2f59c059bfbac2e")??"Bağlantı Ayarları")+"");
        one('[data-tr-unlinked]').hidden = connected;
        one('[data-tr-linked]').hidden = !connected;
        one('[data-tr-saved]').hidden = !connected;
        one('[data-tr-api-setup]').hidden = !!demo;
        one('[data-tr-disconnect]').hidden = !!demo;
        one('[data-tr-webhook-status]').hidden = !state.webhookConnected;
        one('[data-tr-webhook-summary]').hidden = !state.webhookConnected;
        one('[data-tr-webhook-event]').textContent = state.webhookLastEventAt ? 'Son bildirim: ' + new Date(state.webhookLastEventAt).toLocaleString(locale) : '';
        one('[data-tr-key-hint]').textContent = connected ? (state.keyHint || (""+(window.ZonelyI18n?.t("ui_a40cd2e38dfb7068")??"Anahtar kayıtlı")+"")) + (state.connectedAt ? ' · ' + date(state.connectedAt) : '') : '';
        one('[data-tr-save]').textContent = connected ? (""+(window.ZonelyI18n?.t("ui_eebf1fbaeccbf102")??"Anahtarı Güncelle")+"") : (""+(window.ZonelyI18n?.t("ui_1d89b0382c7ad911")??"Bağlantıyı Kur")+"");
        all('[data-tr-open-connect]').forEach(button => button.textContent = connected ? (""+(window.ZonelyI18n?.t("ui_e2f59c059bfbac2e")??"Bağlantı Ayarları")+"") : (button.closest('.ztr-hero') ? (""+(window.ZonelyI18n?.t("ui_8c8fb88ea643a4dd")??"Hesabımı Bağla")+"") : (""+(window.ZonelyI18n?.t("ui_f0b3418b20a89e11")??"API Bağla")+"")));
    }
    function columns(service) {
        const name = service.name || service.productName || 'Treas Hizmeti';
        return [
            '<span class="ztr-service-name">' + escape(name) + '</span><span class="ztr-service-product">' + escape(service.productName && service.productName !== name ? service.productName : '') + '</span>',
            escape(types[service.type] || service.type || '—'),
            '<span class="font-monospace">' + escape(service.ipAddress || '—') + '</span>',
            '<span class="badge badge-light-success">' + escape(service.status === 'ACTIVE' ? (""+(window.ZonelyI18n?.t("ui_cdbc1ca42faa1700")??"Aktif")+"") : service.status || '—') + '</span>',
            escape(date(service.renewalDate)),
            '<button type="button" class="btn btn-sm btn-light-primary" data-tr-detail-id="' + escape(service.id) + (("\" title=\""+(window.ZonelyI18n?.h("ui_e16bc162e5471f48")??"Yönet")+"\" aria-label=\""+(window.ZonelyI18n?.h("ui_e16bc162e5471f48")??"Yönet")+"\">")+(window.ZonelyI18n?.h("ui_e16bc162e5471f48")??"Yönet")+"</button>")
        ];
    }
    function renderTable() {
        const services = state.services || [];
        const rows = services.map(columns);
        const count = one('[data-tr-count]');
        count.textContent = services.length;
        count.hidden = !state.connected;
        if (table) { table.clear().rows.add(rows).draw(false); return; }
        const jq = window.jQuery;
        if (jq?.fn?.DataTable) {
            table = jq(one('#treasServicesTable')).DataTable({data:rows, pageLength:10, order:[], searching:true,
                columns:[{title:'Hizmet'},{title:(""+(window.ZonelyI18n?.t("ui_c3f90ee1ff0f5293")??"Tür")+"")},{title:(""+(window.ZonelyI18n?.t("ui_f70f033babae612d")??"IP Adresi")+"")},{title:(""+(window.ZonelyI18n?.t("ui_1a6c32306196cf8a")??"Durum")+"")},{title:(""+(window.ZonelyI18n?.t("ui_0f144197b8302ca7")??"Yenileme Tarihi")+"")},{title:(""+(window.ZonelyI18n?.t("ui_26086b20c3027bdd")??"İşlemler")+""),orderable:false,searchable:false,className:'text-end'}],
                language:{emptyTable:(""+(window.ZonelyI18n?.t("ui_df465e6a1ff10e17")??"Aktif hizmet bulunamadı.")+""),zeroRecords:(""+(window.ZonelyI18n?.t("ui_ac7fd3985319bc67")??"Aramanıza uygun hizmet bulunamadı.")+""),search:(""+(window.ZonelyI18n?.t("ui_bc2b545460508d22")??"Ara:")+""),lengthMenu:(""+(window.ZonelyI18n?.t("ui_e65ac6e826c03343")??"_MENU_ kayıt")+""),info:'_TOTAL_ hizmetten _START_–_END_',infoEmpty:'Hizmet yok',paginate:{previous:(""+(window.ZonelyI18n?.t("ui_baa3148270af3c2c")??"Önceki")+""),next:(""+(window.ZonelyI18n?.t("ui_0188f578254538f1")??"Sonraki")+"")}}});
        } else {
            one('[data-tr-rows]').innerHTML = rows.length ? rows.map(row => '<tr>' + row.map(value => '<td>' + value + '</td>').join('') + '</tr>').join('') : ("<tr><td colspan=\"6\" class=\"text-center py-10 text-muted\">"+(window.ZonelyI18n?.h("ui_df465e6a1ff10e17")??"Aktif hizmet bulunamadı.")+"</td></tr>");
        }
    }
    async function loadServices(refresh = false) {
        const result = await api('services', null, refresh);
        if (!root.isConnected) return;
        state = {...state,...result}; connection(); renderTable();
    }
    function manageNotice(message, success = false) {
        const node = one('[data-tr-manage-notice]');
        node.className = 'ztr-notice' + (success ? ' is-success' : '');
        node.textContent = message;
        node.hidden = !message;
    }
    function managementTab(name) {
        all('[data-tr-manage-tab]').forEach(button => { const active = button.dataset.trManageTab === name; button.classList.toggle('active',active); button.setAttribute('aria-selected',String(active)); button.tabIndex = active ? 0 : -1; });
        all('[data-tr-manage-panel]').forEach(panel => panel.hidden = panel.dataset.trManagePanel !== name);
    }
    function renderServer() {
        const server = serverData, vm = server.vmInfo || {}, stats = server.stats || {};
        const power = vm.powerState;
        one('[data-tr-server-name]').textContent = server.serviceName || (""+(window.ZonelyI18n?.t("ui_d8105fe54ebeb5e2")??"Sunucu")+"");
        const powerNode = one('[data-tr-power-state]');
        powerNode.textContent = ({POWERED_ON:(""+(window.ZonelyI18n?.t("ui_20745738ff63705d")??"Çalışıyor")+""),POWERED_OFF:(""+(window.ZonelyI18n?.t("ui_5614b703d067a8f9")??"Kapalı")+""),SUSPENDED:(""+(window.ZonelyI18n?.t("ui_77008be2d67979ac")??"Askıda")+"")})[power] || 'Durum bilinmiyor';
        powerNode.dataset.state = power || '';
        all('[data-tr-power]').forEach(button => button.disabled = !serverReady || !server.vmInfo || !!server.operation || managementBusy || (button.dataset.trPower === 'on' ? power === 'POWERED_ON' : power !== 'POWERED_ON'));
        const amount = (value, unit) => typeof value === 'number' && Number.isFinite(value) ? value.toLocaleString('tr-TR',{maximumFractionDigits:1}) + unit : '—';
        const metrics = [['CPU',amount(stats.cpuUsagePercent,' %')],['RAM',amount(stats.memoryUsagePercent,' %')],['Disk',amount(vm.totalDiskGB,' GB')],['Gelen Trafik',amount(stats.networkInKBps,' KB/sn')],['Giden Trafik',amount(stats.networkOutKBps,' KB/sn')]];
        one('[data-tr-server-metrics]').innerHTML = metrics.map(([label,value]) => '<div><span>' + escape(label) + '</span><strong>' + escape(value) + '</strong></div>').join('');
        const fields = [[(""+(window.ZonelyI18n?.t("ui_f70f033babae612d")??"IP Adresi")+""),server.ipAddress],[(""+(window.ZonelyI18n?.t("ui_0aada5e692b52f2a")??"İşletim Sistemi")+""),vm.osTemplateName || server.osType],[(""+(window.ZonelyI18n?.t("ui_fd797defa9073545")??"İşlemci")+""),amount(vm.cpuCount,(" "+(window.ZonelyI18n?.t("ui_60fa8f1be8b27916")??"çekirdek")+""))],['Bellek',amount(vm.memorySizeMB,' MB')],[(""+(window.ZonelyI18n?.t("ui_69b437207feac6f3")??"Bağlantı Portu")+""),server.osType === 'WINDOWS' ? server.rdpPort : server.sshPort],[(""+(window.ZonelyI18n?.t("ui_0f144197b8302ca7")??"Yenileme Tarihi")+""),date(server.renewalDate)]];
        one('[data-tr-detail]').innerHTML = '<dl class="ztr-detail-list ztr-server-info">' + fields.map(([label,value]) => '<div><dt>' + escape(label) + '</dt><dd>' + escape(value ?? '—') + '</dd></div>').join('') + '</dl>';
        const operation = one('[data-tr-operation]');
        operation.hidden = !server.operation;
        operation.textContent = server.operation ? (""+(window.ZonelyI18n?.t("ui_c7e1bfa9d4cf4d52")??"Devam eden işlem:")+" ") + (({hostname:(""+(window.ZonelyI18n?.t("ui_79e24e38f5f5419f")??"Hostname güncelleme")+""),ssh_keys:(""+(window.ZonelyI18n?.t("ui_8f61ebeb2bd02160")??"SSH anahtarı güncelleme")+""),reinstall:'Yeniden kurulum',disk_resize:(""+(window.ZonelyI18n?.t("ui_2436cead8df93523")??"Disk genişletme")+""),password_change:(""+(window.ZonelyI18n?.t("ui_de493f067085f0eb")??"Şifre değiştirme")+""),upgrade:(""+(window.ZonelyI18n?.t("ui_6dc7e16395efb1c4")??"Yükseltme")+""),maintenance:(""+(window.ZonelyI18n?.t("ui_567b2113d15387ce")??"Bakım")+"")})[server.operation.type] || (""+(window.ZonelyI18n?.t("ui_a0cc2a49b31ae18b")??"Sunucu işlemi")+"")) : '';
        one('#treasServiceName').value = server.serviceName || '';
        one('#treasHostname').value = server.hostname || server.requestedHostname || '';
        one('#treasRdns').value = server.rdns || '';
        all('[data-tr-setting]').forEach(form => {
            const blocked = !serverReady || managementBusy || (form.dataset.trSetting === 'hostname' && (!server.vmInfo || !!server.operation));
            form.querySelectorAll('button,input').forEach(input => input.disabled = blocked);
        });
    }
    async function loadServer(id, open = false) {
        const sequence = ++serverSequence;
        selectedServer = id;
        serverReady = false;
        if (open) { serverData = null; one('[data-tr-server-view]').hidden = true; manageNotice(''); managementTab('overview'); drawer('drawer_treas_detail'); }
        one('[data-tr-server-loading]').hidden = false;
        if (serverData) renderServer();
        try {
            const server = await api('server',null,false,{id});
            if (sequence !== serverSequence || !root.isConnected) return false;
            serverData = server; serverReady = true; renderServer(); one('[data-tr-server-view]').hidden = false;
            return true;
        } catch (error) { if (sequence === serverSequence && error.name !== 'AbortError') manageNotice(error.message); return false; }
        finally { if (sequence === serverSequence) one('[data-tr-server-loading]').hidden = true; }
    }
    async function manage(operation, fields) {
        if (busy || managementBusy || !serverReady || !selectedServer || !serverData) return;
        const id = selectedServer;
        const payload = {id,operation,...fields};
        const signature = JSON.stringify(payload);
        if (!requestKeys.has(signature)) requestKeys.set(signature,window.crypto?.randomUUID?.() || 'treas-' + Date.now() + '-' + Math.random().toString(36).slice(2));
        managementBusy = true; manageNotice(''); renderServer();
        try {
            const result = await api('manage',{...payload,requestKey:requestKeys.get(signature)});
            requestKeys.delete(signature);
            if (operation === 'hostname' && !demo) one('#treasHostname').value = fields.hostname;
            const queued = result.action && typeof result.action === 'object' && ['pending','running'].includes(result.action.status);
            const messages = {power:(""+(window.ZonelyI18n?.t("ui_e8894d9b031b240c")??"Güç komutu gönderildi.")+""),rename:(""+(window.ZonelyI18n?.t("ui_18d513c5530ed415")??"Hizmet adı kaydedildi.")+""),hostname:queued ? (""+(window.ZonelyI18n?.t("ui_09f4bc83952e126a")??"Hostname güncellemesi sıraya alındı.")+"") : (""+(window.ZonelyI18n?.t("ui_ba7f270918feb52c")??"Hostname güncelleme isteği gönderildi.")+""),rdns:(""+(window.ZonelyI18n?.t("ui_ce98e6a20188b953")??"rDNS kaydı güncellendi.")+"")};
            if (demo && operation === 'hostname') messages.hostname = 'Hostname kaydedildi.';
            const loaded = await loadServer(id);
            // The provider does not expose the current hostname in its server-detail response.
            if (operation === 'hostname' && !demo && serverData) serverData.requestedHostname = fields.hostname;
            if (operation === 'rename') { const service = (state.services || []).find(item => item.id === id); if (service) service.name = fields.name; renderTable(); }
            manageNotice(loaded ? messages[operation] : (""+(window.ZonelyI18n?.t("ui_8eae63bf1eabaf43")??"İstek gönderildi. Güncel durum için yönetim ekranını yeniden açın.")+""),true);
        } catch (error) { if (error.name !== 'AbortError') manageNotice(error.message); }
        finally { managementBusy = false; if (serverData) renderServer(); }
    }
    document.addEventListener('click', async event => {
        if (!root.isConnected || !surfaces.some(surface => surface.contains(event.target))) return;
        const target = event.target.closest('button');
        if (!target) return;
        if (target.dataset.trTab) tab(target.dataset.trTab);
        if (target.dataset.trManageTab) managementTab(target.dataset.trManageTab);
        if (target.hasAttribute('data-tr-open-connect')) { notice('',false,true); drawer('drawer_treas_connect'); }
        if (target.hasAttribute('data-tr-connect')) notice('',false,true);
        if (target.id === 'drawer_treas_connect_close') one('#treasApiKey').value = '';
        if (target.dataset.trDetailId && !managementBusy) await loadServer(target.dataset.trDetailId,true);
        if (target.dataset.trPower && !busy && !managementBusy && serverReady && serverData) {
            const confirmedServer = selectedServer;
            const power = target.dataset.trPower;
            const labels = {on:(""+(window.ZonelyI18n?.t("ui_55bf98abbcdbaf64")??"Başlat")+""),shutdown:(""+(window.ZonelyI18n?.t("ui_8025c2941b975c10")??"Kapat")+""),graceful_reboot:(""+(window.ZonelyI18n?.t("ui_f9e0c9d7dcee76c4")??"Yeniden Başlat")+"")};
            const texts = {on:(""+(window.ZonelyI18n?.t("ui_6993fc1db8939639")??"Sunucu başlatılacak.")+""),shutdown:(""+(window.ZonelyI18n?.t("ui_d37f477c8600a33a")??"Sunucunun tamamı kapatılacak. Çalışan oyunlar ve uygulamalar duracak. Konuk araçları yoksa doğrudan kapatma uygulanabilir.")+""),graceful_reboot:(""+(window.ZonelyI18n?.t("ui_ec96fa40270fe235")??"Sunucunun tamamı yeniden başlatılacak. Çalışan oyunlar ve uygulamalar geçici olarak duracak. Konuk araçları yoksa donanımsal yeniden başlatma uygulanabilir.")+"")};
            const result = window.Swal ? await window.Swal.fire({titleText:(serverData.serviceName || (""+(window.ZonelyI18n?.t("ui_d8105fe54ebeb5e2")??"Sunucu")+"")) + ' — ' + labels[power],text:texts[power],icon:'question',showCancelButton:true,confirmButtonText:labels[power],cancelButtonText:(""+(window.ZonelyI18n?.t("ui_d988b7cc890e500e")??"Vazgeç")+"")}) : {isConfirmed:window.confirm(texts[power])};
            if (result.isConfirmed && confirmedServer === selectedServer) await manage('power',{power});
        }
        if (target.hasAttribute('data-tr-disconnect') && !busy && !managementBusy) {
            let confirmed = false;
            if (window.Swal) { const result = await window.Swal.fire({title:(""+(window.ZonelyI18n?.t("ui_0731602492681d25")??"Treas bağlantısı kaldırılsın mı?")+""),text:(""+(window.ZonelyI18n?.t("ui_10e0ac60b581ff78")??"Treas hizmetleriniz etkilenmez. Bu panelde tekrar görmek için API anahtarınızı yeniden bağlayabilirsiniz.")+""),icon:'question',showCancelButton:true,confirmButtonText:(""+(window.ZonelyI18n?.t("ui_76dbbf816f72744e")??"Bağlantıyı Kaldır")+""),cancelButtonText:(""+(window.ZonelyI18n?.t("ui_d988b7cc890e500e")??"Vazgeç")+"")}); confirmed = result.isConfirmed; }
            else confirmed = window.confirm((""+(window.ZonelyI18n?.t("ui_689cca1c3e415583")??"Treas bağlantısı kaldırılsın mı? Treas hizmetleriniz etkilenmez.")+""));
            if (!confirmed || busy || managementBusy) return;
            busy = true; target.disabled = true;
            try {
                const result = await api('disconnect', {});
                state = {...result,services:[]}; connection(); renderTable(); one('#treasApiKey').value = '';
                drawer('drawer_treas_connect',false); tab('discover'); notice((""+(window.ZonelyI18n?.t("ui_a1b9fc7180bbd9aa")??"Treas bağlantısı kaldırıldı.")+""),true);
            } catch (error) { if (error.name !== 'AbortError') notice(error.message,false,true); }
            finally { busy = false; target.disabled = false; }
        }
    }, {signal});
    all('[role="tablist"]').forEach(tablist => tablist.addEventListener('keydown', event => {
        const buttons = Array.from(tablist.querySelectorAll('[role="tab"]'));
        const index = buttons.indexOf(event.target);
        if (index < 0) return;
        let next;
        if (event.key === 'ArrowRight') next = (index + 1) % buttons.length;
        else if (event.key === 'ArrowLeft') next = (index + buttons.length - 1) % buttons.length;
        else if (event.key === 'Home') next = 0;
        else if (event.key === 'End') next = buttons.length - 1;
        else return;
        event.preventDefault();
        if (buttons[next].dataset.trTab) tab(buttons[next].dataset.trTab);
        else managementTab(buttons[next].dataset.trManageTab);
        buttons[next].focus();
    }, {signal}));
    all('[data-tr-setting]').forEach(form => form.addEventListener('submit',async event => {
        event.preventDefault();
        if (busy || managementBusy || !serverReady || !form.reportValidity()) return;
        const confirmedServer = selectedServer;
        const fields = Object.fromEntries(new FormData(form));
        Object.keys(fields).forEach(key => fields[key] = fields[key].trim());
        if (form.dataset.trSetting === 'hostname') {
            const text = (""+(window.ZonelyI18n?.t("ui_6b58090d641a6ca1")??"Sunucunun işletim sistemi hostname değeri değiştirilecek.")+"");
            const answer = window.Swal ? await window.Swal.fire({title:(""+(window.ZonelyI18n?.t("ui_888767ed3fb8aa2e")??"Hostname değiştirilsin mi?")+""),text,icon:'question',showCancelButton:true,confirmButtonText:(""+(window.ZonelyI18n?.t("ui_33802c4b04c94b46")??"Kaydet")+""),cancelButtonText:(""+(window.ZonelyI18n?.t("ui_d988b7cc890e500e")??"Vazgeç")+"")}) : {isConfirmed:window.confirm(text)};
            if (!answer.isConfirmed || confirmedServer !== selectedServer) return;
        }
        await manage(form.dataset.trSetting,fields);
    },{signal}));
    one('[data-tr-form]').addEventListener('submit', async event => {
        event.preventDefault();
        if (busy || managementBusy || !event.currentTarget.reportValidity()) return;
        busy = true; notice('',false,true);
        const button = one('[data-tr-save]'), input = one('#treasApiKey');
        button.disabled = true; button.textContent = (""+(window.ZonelyI18n?.t("ui_bf5cfcd77e7725e8")??"Bağlanıyor…")+"");
        try {
            const result = await api('connect', {apiKey:input.value});
            input.value = ''; state = {...state,...result}; connection(); renderTable();
            drawer('drawer_treas_connect',false); tab('services'); notice((""+(window.ZonelyI18n?.t("ui_1e284bc674d9d14d")??"Treas hesabınız bağlandı. Aktif hizmetleriniz güncellendi.")+""),true);
        } catch (error) { if (error.name !== 'AbortError') notice(error.message,false,true); }
        finally { busy = false; button.disabled = false; button.textContent = state.connected ? (""+(window.ZonelyI18n?.t("ui_eebf1fbaeccbf102")??"Anahtarı Güncelle")+"") : (""+(window.ZonelyI18n?.t("ui_1d89b0382c7ad911")??"Bağlantıyı Kur")+""); }
    }, {signal});
    one('[data-tr-search]').addEventListener('input', event => {
        if (table) { if (!event.target.dataset.zeDtSearchBound) table.search(event.target.value).draw(); }
        else all('[data-tr-rows] tr').forEach(row => row.hidden = !row.textContent.toLocaleLowerCase('tr-TR').includes(event.target.value.toLocaleLowerCase('tr-TR')));
    }, {signal});
    signal.addEventListener('abort', () => { try { table?.destroy(); } catch (_) {} }, {once:true});
    window.zonelyCreateDrawerInstances?.();
    window.feather?.replace();
    (async function () {
        try {
            const result = await api('status');
            if (!root.isConnected) return;
            state = {...state,...result}; connection();
            if (state.connected) {
                tab('services'); await loadServices();
                if (demo && demoServers.has(root.dataset.demoOpen)) await loadServer(root.dataset.demoOpen,true);
            }
        } catch (error) { if (error.name !== 'AbortError' && root.isConnected) notice(error.message); }
    })();
})();
