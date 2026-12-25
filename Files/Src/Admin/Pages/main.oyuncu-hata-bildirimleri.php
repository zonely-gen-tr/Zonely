<section class="container-xxl py-4" aria-labelledby="bug-queue-title">
  <h1 id="bug-queue-title">Oyuncu hata bildirimleri</h1>
  <p id="bug-queue-status" role="status" aria-live="polite"></p>
  <div class="table-responsive">
    <table id="bug-queue-table" class="table table-row-bordered align-middle">
      <thead>
        <tr><th>No.</th><th>Başlık</th><th>Oyuncu</th><th>Tarih</th><th>Durum</th><th>İnceleme</th></tr>
      </thead>
      <tbody id="bug-queue"></tbody>
    </table>
  </div>
  <button id="bug-queue-more" class="btn btn-outline-primary mt-3" type="button" hidden>Daha eski bildirimler</button>
</section>
<script>
(() => {
  const root = document.getElementById('bug-queue');
  const status = document.getElementById('bug-queue-status');
  const more = document.getElementById('bug-queue-more');
  const states = {pending:'Bekliyor',reviewing:'İnceleniyor',resolved:'Çözüldü',dismissed:'Kapatıldı'};
  const table = document.getElementById('bug-queue-table');
  if (!table || table.dataset.reportQueueInitialized) return;
  table.dataset.reportQueueInitialized = 'true';
  const rowsById = new Map();
  let dataTable;
  let before;
  const api = async (action, {query = {}, body} = {}) => {
    const search = new URLSearchParams({main:'Templates',container:'TemplatesModulesApiController',module_id:'oyuncu-hata-bildirimleri',action,...query});
    const headers = {'X-Requested-With':'XMLHttpRequest'};
    if (body) {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="csrf-token"]')?.value;
      if (!csrf) throw Error('Yönetim oturumunuzu yenileyin.');
      headers['X-CSRF-Token'] = csrf;
      body = new URLSearchParams({...body,'csrf-token':csrf});
    }
    const response = await fetch('/Files/Controllers/ControllersAll.php?' + search, {method:body?'POST':'GET',headers,body});
    const data = await response.json();
    if (!response.ok || data.status !== 'success') throw Error(data.message || 'İşlem tamamlanamadı.');
    return data;
  };
  const add = (parent, tag, text, className) => {
    const element = document.createElement(tag);
    if (text) element.textContent = text;
    if (className) element.className = className;
    parent.append(element);
    return element;
  };
  const append = report => {
    const row = document.createElement('tr');
    row.dataset.reportId = report.id;
    add(row,'td',String(report.id));
    add(row,'td',report.title);
    add(row,'td',`#${report.player_id}`);
    add(row,'td',report.created_at);
    add(row,'td',states[report.state] || 'Bilinmiyor').dataset.reportState = '';
    const details = add(add(row,'td'),'details');
    add(details,'summary','Bildirimi aç');
    add(details,'p',report.description,'mt-2').style.whiteSpace = 'pre-wrap';
    const select = add(details,'select','','form-select');
    select.setAttribute('aria-label','Bildirim durumu');
    for (const [value,label] of Object.entries(states)) {
      const option = add(select,'option',label);
      option.value = value;
      option.defaultSelected = value === report.state;
    }
    const save = add(details,'button','Durumu kaydet','btn btn-primary mt-2');
    save.type = 'button';
    save.dataset.reportAction = 'update';
    if (Number(report.has_screenshot)) {
      const show = add(details,'button','Ekran görüntüsünü göster','btn btn-outline-secondary mt-2');
      show.type = 'button';
      show.dataset.reportAction = 'attachment';
    }
    return row;
  };
  root.addEventListener('click', async event => {
    const button = event.target.closest('button[data-report-action]');
    if (!button || button.disabled) return;
    const visibleRow = button.closest('tr');
    const id = visibleRow.dataset.reportId;
    const sourceRow = rowsById.get(id);
    if (!sourceRow) return;
    button.disabled = true;
    try {
      if (button.dataset.reportAction === 'update') {
        const state = visibleRow.querySelector('select').value;
        await api('update',{body:{id,state}});
        sourceRow.querySelector('[data-report-state]').textContent = states[state];
        for (const option of sourceRow.querySelector('select').options) {
          option.defaultSelected = option.value === state;
        }
        sourceRow.querySelector('details').open = true;
        if (dataTable) dataTable.clear().rows.add([...rowsById.values()]).draw(false);
        status.textContent = `Bildirim #${id} güncellendi.`;
      } else {
        const data = await api('attachment',{query:{id}});
        const image = add(button.closest('details'),'img','','img-fluid rounded mt-2');
        image.alt = `Bildirim #${id} ekran görüntüsü`;
        image.src = 'data:image/jpeg;base64,' + data.jpeg;
        button.hidden = true;
      }
    } catch (error) { status.textContent = error.message; }
    finally { button.disabled = false; }
  });
  const load = async () => {
    more.disabled = true;
    try {
      const data = await api('queue',{query:before?{before}:{}});
      const rows = data.reports.map(append);
      for (const row of rows) rowsById.set(row.dataset.reportId,row);
      if (dataTable) dataTable.rows.add(rows).draw(false);
      else root.append(...rows);
      if (data.reports.length) before = data.reports[data.reports.length-1].id;
      more.hidden = data.reports.length < 25;
      status.textContent = before ? '' : 'Henüz hata bildirimi yok.';
    } catch (error) { status.textContent = error.message; }
    finally { more.disabled = false; }
  };
  more.addEventListener('click',load);
  const start = async () => {
    const $ = window.jQuery;
    if ($?.fn?.DataTable) {
      dataTable = $(table).DataTable({
        order:[[0,'desc']], pageLength:10,
        columnDefs:[{targets:5,orderable:false,searchable:false}],
        language:{search:'Yüklenen bildirimlerde ara',lengthMenu:'Sayfada _MENU_ kayıt',
          emptyTable:'Henüz hata bildirimi yok.',zeroRecords:'Eşleşen bildirim yok.',
          info:'_TOTAL_ kayıttan _START_–_END_',infoEmpty:'0 kayıt',
          paginate:{previous:'Önceki',next:'Sonraki'}}
      });
    }
    await load();
  };
  if (document.readyState === 'complete') void start();
  else window.addEventListener('load',start,{once:true});
})();
</script>
