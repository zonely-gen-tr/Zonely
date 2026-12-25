(() => {
 'use strict';
 if(window.ZonelyNavigation){window.ZonelyNavigation.scan();return;}
 const endpoint='/Files/Src/MVC/Http/Endpoints/navigation.php';
 let catalog=null,pending=null,scanTimer;
 const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const request=async(action,body)=>{const r=await fetch(`${endpoint}?action=${action}`,body?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({...body,csrf:catalog?.csrf})}:{});const d=await r.json();if(!r.ok||d.status!=='success')throw Error(d.message||(""+(window.ZonelyI18n?.t("ui_6d81ffe1bb279800")??"İşlem tamamlanamadı.")+""));return d;};
 const load=async(force=false)=>{if(force){catalog=null;pending=null;}if(catalog)return catalog;if(!pending)pending=request('catalog').then(d=>(catalog=d)).catch(e=>{pending=null;throw e;});return pending;};
 const notify=(message,error=false)=>{if(window.toastr)window.toastr[error?'error':'success'](message);};
 const confirm=async(title,text,confirmText=(""+(window.ZonelyI18n?.t("ui_16af0423de669399")??"Evet, sıfırla")+""))=>{if(!window.Swal){notify((""+(window.ZonelyI18n?.t("ui_c1693fc154a002bd")??"Onay penceresi yüklenemedi. Sayfayı yenileyin.")+""),true);return false;}return (await Swal.fire({icon:'warning',title,text,showCancelButton:true,confirmButtonText:confirmText,cancelButtonText:(""+(window.ZonelyI18n?.t("ui_d988b7cc890e500e")??"Vazgeç")+""),confirmButtonColor:'#ef4444',reverseButtons:true})).isConfirmed;};
 const parse=(template,value)=>{const keys=[];const rx=template.split(/(\{[A-Za-z0-9_]+\})/).map(p=>/^\{/.test(p)?(keys.push(p.slice(1,-1)),'([^/?#]+)'):p.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')).join('');const m=value.match(new RegExp(`^${rx}/?$`));if(!m)return null;try{return Object.fromEntries(keys.map((k,i)=>[k,decodeURIComponent(m[i+1])]));}catch{return null;}};
 function picker(input,data){
  if(input.dataset.znPagePicker)return;input.dataset.znPagePicker='1';
  const routes=data.routes.filter(r=>r.scope==='theme').map(r=>r.kind==='redirect'?{...r,path:r.canonical}:r),wrap=document.createElement('div');wrap.className='zn-page-picker';
  const id=`zn-page-${Math.random().toString(36).slice(2)}`;
  wrap.innerHTML=`<label class="form-label" for="${id}">${(window.ZonelyI18n?.h("ui_3feb7cf82e9fcf83")??"Sayfa Türü")}</label><select class="form-select" id="${id}" aria-label="${(window.ZonelyI18n?.h("ui_3feb7cf82e9fcf83")??"Sayfa Türü")}"><option value="">${(window.ZonelyI18n?.h("ui_bd8a47e2b757dbae")??"Özel Sayfa")}</option>${routes.map(r=>`<option value="${esc(r.key)}">${esc(r.name)}${r.parameters.length?' · '+esc(r.path):''}</option>`).join('')}</select><div class="zn-page-fields"></div><output class="zn-page-picker-preview"></output>`;
  input.before(wrap);const select=wrap.querySelector('select'),fields=wrap.querySelector('.zn-page-fields'),preview=wrap.querySelector('output');let selected=null;
  if(input.id){const oldLabel=input.parentElement.querySelector(`label[for="${CSS.escape(input.id)}"]`);if(oldLabel)oldLabel.style.display='none';}input.setAttribute('aria-label',(""+(window.ZonelyI18n?.t("ui_97bce30b36561dd1")??"Özel Bağlantı")+""));
  if(input.form&&!input.form.querySelector('[name="navigation_csrf"]')){const token=document.createElement('input');token.type='hidden';token.name='navigation_csrf';token.value=data.csrf;input.form.appendChild(token);}
  const update=(silent=false)=>{if(!selected){input.hidden=false;input.setCustomValidity('');preview.textContent='';return;}let valid=true;const values=Object.fromEntries([...fields.querySelectorAll('input')].map(i=>{if(!i.value.trim())valid=false;return [i.dataset.key,i.value.trim()];}));const fill=path=>path.replace(/\{([A-Za-z0-9_]+)\}/g,(_,k)=>encodeURIComponent(values[k]||''));input.value=valid?fill(selected.canonical):'';input.hidden=true;input.setCustomValidity(valid?'':(""+(window.ZonelyI18n?.t("ui_cbae08cf14645230")??"Sayfanın gerekli alanlarını doldurun.")+""));preview.textContent=valid?fill(selected.path):(""+(window.ZonelyI18n?.t("ui_cbae08cf14645230")??"Sayfanın gerekli alanlarını doldurun.")+"");if(silent!==true){input.dispatchEvent(new Event('input',{bubbles:true}));input.dispatchEvent(new Event('change',{bubbles:true}));}};
  const choose=(values={},preserve=false)=>{selected=routes.find(r=>r.key===select.value)||null;fields.innerHTML=selected?selected.parameters.map(k=>`<label class="form-label">${esc(({id:'Kimlik',slug:(""+(window.ZonelyI18n?.t("ui_4c4345ceff16e2f3")??"Bağlantı Adı")+""),categoryslug:(""+(window.ZonelyI18n?.t("ui_389ca791ad8e97ed")??"Kategori Bağlantısı")+""),username:(""+(window.ZonelyI18n?.t("ui_1b288d82c96ba517")??"Kullanıcı Adı")+""),page:(""+(window.ZonelyI18n?.t("ui_e7ec23f0b46ab0a1")??"Sayfa Numarası")+"")})[k]||k)}<input class="form-control mt-2" data-key="${esc(k)}" value="${esc(values[k]||'')}" required autocomplete="off"></label>`).join(''):'';update(preserve);fields.querySelectorAll('input').forEach(i=>i.addEventListener('input',update));};
  select.addEventListener('change',()=>choose());
  const sync=()=>{let value=input.value.trim();try{const u=new URL(value,location.origin);if(u.origin===location.origin)value=u.pathname+u.search+u.hash;}catch{}let found=null,values={};for(const r of routes){for(const path of [r.path,r.canonical]){const match=parse(path,value);if(match){found=r;values=match;break;}}if(found)break;}select.value=found?.key||'';choose(values,true);};
  sync();input.form?.addEventListener('reset',()=>setTimeout(sync,0));wrap.znSync=sync;
 }
 function icons(root){if(!window.feather?.icons)return;root.querySelectorAll('i[data-feather]').forEach(node=>{const icon=feather.icons[node.dataset.feather];if(icon)node.outerHTML=icon.toSvg({width:17,height:17,'stroke-width':2,'aria-hidden':'true'});});}
 function resets(){for(const [id,table,label]of [['drawer_menus_add_button','menus',(""+(window.ZonelyI18n?.t("ui_517efc85d4e51092")??"Menüleri Sıfırla")+"")],['drawer_footer_menus_add_button_dock','footermenus',(""+(window.ZonelyI18n?.t("ui_3b91a7e64d19da31")??"Footer Menüleri Sıfırla")+"")]]){
  const add=document.getElementById(id)||(table==='footermenus'?document.getElementById('drawer_footer_menus_add_button'):null);if(!add)continue;
  const target=table==='menus'?(document.querySelector('#themePreviewWorkspace .theme-preview-workspace-tabs')||add.parentElement):add.parentElement;
  const existing=document.querySelector(`[data-navigation-reset="${table}"]`);if(existing){if(existing.parentElement!==target)target.appendChild(existing);continue;}
  const b=document.createElement('button');b.type='button';b.className='btn btn-icon btn-light btn-sm zn-navigation-reset';b.dataset.navigationReset=table;b.title=label;b.setAttribute('aria-label',label);b.innerHTML='<i data-feather="rotate-ccw"></i>';target.appendChild(b);icons(b);
  b.onclick=async()=>{if(b.disabled)return;b.disabled=true;try{await load();if(!await confirm(label,(window.ZonelyI18n?.f("ui_1ae98e9278687146",[table==='menus'?'Üst menüler':'Footer menüleri'])??`${table==='menus'?'Üst menüler':'Footer menüleri'}, sitenizin kurulum türüne göre ilk hâline dönecek. Eklediğiniz menüler kaldırılacak.`)))return;const d=await request('reset',{table,confirm:'reset-navigation'});notify((window.ZonelyI18n?.f("ui_37507ce806a51ed8",[d.count])??`${d.count} menü kurulumdaki hâline döndürüldü.`));location.reload();}catch(e){notify(e.message,true);}finally{b.disabled=false;}};
 }}

 async function routeAdmin(root,data){
  if(root.dataset.ready)return;
  if(!window.jQuery?.fn?.DataTable){root.querySelector('[data-route-notice]').textContent=(""+(window.ZonelyI18n?.t("ui_db62125131df96f8")??"Tablo yüklenemedi. Sayfayı yenileyin.")+"");return;}
  root.dataset.ready='1';let current=data,toggling=false;
  const scope=root.querySelector('[data-route-scope]'),search=root.querySelector('[data-route-search]'),rows=root.querySelector('[data-route-rows]'),modal=root.querySelector('[data-route-modal]'),form=root.querySelector('[data-route-form]'),notice=root.querySelector('[data-route-notice]');
  const filtered=()=>current.routes.filter(r=>r.scope===scope.value);
  const filterFor=r=>current.filters.find(f=>f.lastUrl===r.canonical);
  const routeStatus=r=>{
   if(!r.canToggle)return '';
   const status=r.enabled
    ? (window.ZonelyI18n?.t('ui_cdbc1ca42faa1700')??'Aktif')
    : (window.ZonelyI18n?.t('ui_944009dc0ea54160')??'Pasif');
   return `<label class="form-check form-switch d-inline-flex align-items-center gap-2 mb-0 text-nowrap"><input class="form-check-input" type="checkbox" role="switch" data-route-toggle="${esc(r.key)}" aria-label="${esc(r.name+' · '+r.canonical)}" ${r.enabled?'checked':''}><span>${esc(status)}</span></label>`;
  };
  const actions=r=>{const f=filterFor(r);return `<div class="d-flex justify-content-end gap-2"><button class="btn btn-sm btn-icon btn-light" type="button" data-route-edit="${esc(r.key)}" title="${(window.ZonelyI18n?.h("ui_ab6f541f10055a62")??"Düzenle")}" aria-label="${(window.ZonelyI18n?.h("ui_ab6f541f10055a62")??"Düzenle")}"><i data-feather="edit-3"></i></button>${f&&(f.origin||'custom')==='custom'?`<button type="button" class="btn btn-sm btn-icon btn-light-danger" data-route-delete="${Number(f.id)}" title="${(window.ZonelyI18n?.h("ui_dd122751482c26c6")??"Sil")}" aria-label="${(window.ZonelyI18n?.h("ui_dd122751482c26c6")??"Sil")}"><i data-feather="trash-2"></i></button>`:''}</div>`;};
  const table=jQuery(root.querySelector('[data-route-table]')).DataTable({data:filtered(),pageLength:10,lengthMenu:[10,25,50,100],order:[[0,'asc']],autoWidth:false,columns:[
   {data:'name',render:(v,type)=>type==='display'?esc(v):v},
   {data:'canonical',className:'zn-route-row-path',render:(v,type)=>type==='display'?esc(v):v},
   {data:'path',className:'zn-route-row-path',render:(v,type)=>type==='display'?esc(v):v},
   {data:null,orderable:false,searchable:false,render:(_v,type,r)=>type==='display'?routeStatus(r):''},
   {data:null,orderable:false,searchable:false,className:'text-end',render:(_v,type,r)=>type==='display'?actions(r):''}
  ],language:{emptyTable:(""+(window.ZonelyI18n?.t("ui_348cb38265478b28")??"Rota bulunamadı.")+""),zeroRecords:(""+(window.ZonelyI18n?.t("ui_348cb38265478b28")??"Rota bulunamadı.")+"")},drawCallback:()=>icons(root)});
  const render=(keepPage=true)=>{
   root.querySelector('[data-route-add]').hidden=scope.value==='admin';
   const page=table.page();
   table.clear().rows.add(filtered()).search(search.value).draw(keepPage?false:true);
   const pageCount=table.page.info().pages;
   if(keepPage&&pageCount&&page>=pageCount)table.page(pageCount-1).draw('page');
  };
  const hint=()=>{
   const redirect=form.elements.kind.value==='redirect';

   form.querySelector('[data-route-local]').hidden=!redirect;
   form.elements.redirectPath.required=redirect;
   form.elements.redirectPath.disabled=!redirect;
   form.querySelector('[data-route-target-label]').textContent=redirect
    ? (window.ZonelyI18n?.t('ui_d6ce181689e62211')??'Yönlendirilecek Bağlantı')
    : (window.ZonelyI18n?.t('ui_ffeff59d48ccb358')??'Yeni Rota');
   form.elements.newUrl.placeholder=redirect?'':'/magaza';
   form.elements.name.placeholder=redirect?'':(""+(window.ZonelyI18n?.t("ui_315ffdf1f3e41d79")??"Rota adı")+"");
   const r=filtered().find(r=>r.canonical===form.elements.lastUrl.value);
   form.querySelector('[data-route-parameters]').textContent=redirect?'':r?.parameters.length?(window.ZonelyI18n?.f("ui_50dabe32f45d9953",[r.parameters.map(k=>`{${k}}`).join(', ')])??`Yeni rotada ${r.parameters.map(k=>`{${k}}`).join(', ')} alanlarını koruyun.`):(""+(window.ZonelyI18n?.t("ui_22dab0a73db4c43a")??"Kullanmak istediğiniz adresi / ile başlayarak yazın.")+"");
  };
  const open=key=>{
   form.reset();form.elements.origin.value='custom';form.elements.kind.value='redirect';
   if(key){const r=filtered().find(r=>r.key===key);if(!r)return;const f=filterFor(r);form.elements.kind.value=r.kind==='redirect'?'redirect':'alias';form.elements.lastUrl.value=r.canonical;form.elements.id.value=f?.id||0;form.elements.origin.value=f?(f.origin||'custom'):'default';form.elements.name.value=f?.name||r.name;form.elements.newUrl.value=f?.newUrl||r.canonical;if(r.kind==='redirect')form.elements.redirectPath.value=r.canonical;}
   form.querySelector('[data-route-form-notice]').textContent='';hint();bootstrap.Modal.getOrCreateInstance(modal).show();
  };
  scope.onchange=()=>render(false);if(!search.dataset.zeDtSearchBound)search.oninput=()=>table.search(search.value).draw();root.querySelector('[data-route-add]').onclick=()=>{if(scope.value==='theme')open();};
  if(search.value)table.search(search.value).draw();

  rows.onchange=async e=>{
   const toggle=e.target.closest('[data-route-toggle]');
   if(!toggle)return;
   const route=current.routes.find(r=>r.key===toggle.dataset.routeToggle);
   if(!route?.canToggle)return;
   const enabled=toggle.checked;
   toggle.checked=route.enabled;
   if(toggling)return;
   toggling=true;
   toggle.disabled=true;
   notice.textContent='';
   try{
    await request('filter-toggle',{canonical:route.canonical,enabled});
    current=await load(true);
    render();
    rows.querySelector(`[data-route-toggle="${CSS.escape(route.key)}"]`)?.focus({preventScroll:true});
   }catch(error){
    notice.textContent=error.message;
   }finally{
    toggle.disabled=false;
    toggling=false;
   }
  };
  rows.onclick=async e=>{const edit=e.target.closest('[data-route-edit]'),del=e.target.closest('[data-route-delete]');if(edit)open(edit.dataset.routeEdit);if(del){try{if(!await confirm('Rota Filtresi Silinsin mi?',(""+(window.ZonelyI18n?.t("ui_590c96befa25085b")??"Eklediğiniz filtre kaldırılacak. Sayfanın varsayılan rotası kullanılmaya devam edecek.")+""),(""+(window.ZonelyI18n?.t("ui_dd122751482c26c6")??"Sil")+"")))return;await request('filter-delete',{id:Number(del.dataset.routeDelete)});current=await load(true);render();}catch(e){notice.textContent=e.message;}}};
  form.onsubmit=async e=>{e.preventDefault();const button=form.querySelector('[type=submit]');button.disabled=true;try{await request('filter-save',{...Object.fromEntries(new FormData(form)),lastUrl:form.elements.kind.value==='redirect'?form.elements.redirectPath.value:form.elements.lastUrl.value});current=await load(true);bootstrap.Modal.getOrCreateInstance(modal).hide();render();notify('Rota kaydedildi.');}catch(e){form.querySelector('[data-route-form-notice]').textContent=e.message;}finally{button.disabled=false;}};
 }
 const inputSelector='#menusForm input[name="link"],#footerMenusForm input[name="link"],#shopPublicUrl,form[id*="menus"] input[name="link"],form[id*="Menus"] input[name="link"],#menu_link2,#menu_link_footer2';
 const watchSelector=`${inputSelector},[data-route-admin],#drawer_menus_add_button,#drawer_footer_menus_add_button_dock,#drawer_footer_menus_add_button`;
 async function scan(){const inputs=[...document.querySelectorAll(inputSelector)].filter(i=>!i.dataset.znPagePicker),admins=[...document.querySelectorAll('[data-route-admin]:not([data-ready])')];resets();if(!inputs.length&&!admins.length)return;
  try{const d=await load();inputs.filter(i=>i.isConnected).forEach(i=>picker(i,d));admins.filter(r=>r.isConnected).forEach(r=>routeAdmin(r,d));}catch(e){admins.forEach(r=>{const notice=r.querySelector('[data-route-notice]');if(notice)notice.textContent=e.message;});}
 }
 window.ZonelyNavigation={scan};
 document.addEventListener('shown.bs.modal',()=>document.querySelectorAll('.zn-page-picker').forEach(w=>w.znSync?.()));document.addEventListener('spa:loaded',scan);
 new MutationObserver(m=>{if(m.some(x=>[...x.addedNodes].some(n=>n.nodeType===1&&!n.closest?.('.zn-page-picker')&&(n.matches(watchSelector)||n.querySelector(watchSelector))))){clearTimeout(scanTimer);scanTimer=setTimeout(scan,100);}}).observe(document.documentElement,{childList:true,subtree:true});
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',scan,{once:true});else scan();
})();
