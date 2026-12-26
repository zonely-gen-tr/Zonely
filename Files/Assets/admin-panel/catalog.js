(() => {
    'use strict';
    if (window.__zonelyCatalog) return;
    window.__zonelyCatalog = true;
    const panels = {theme:'#themeManager', module:'#addonsEditForm'};
    const label = {theme:'Tema',module:'Modül'};
    const running = new Set();
    const once = {};
    const delay = (kind,ms)=>{
        once[kind]=Date.now()+ms;
        try {sessionStorage.setItem('zonely.catalog.next.'+kind,String(once[kind]));}catch{}
    };
    for(const kind of Object.keys(panels)){
        try {
            const next=Number(sessionStorage.getItem('zonely.catalog.next.'+kind));
            if(next>0 && next<=Date.now()+3600000)once[kind]=next;
        }catch{}
    }
    const tokens = {};
    function node(tag, cls, text) {
        const el = document.createElement(tag);
        el.className = cls || '';
        if (text) el.textContent = text;
        return el;
    }
    function button(text, cls, action) {
        const el=node('button','btn btn-sm '+cls,text);
        el.type='button';
        el.addEventListener('click',async()=>{
            el.disabled=true;
            try {await action();} catch(err){window.toastr?.error(err.message);}
            finally {el.disabled=false;}
        });
        return el;
    }
    async function request(kind,op,body) {
        const container=kind==='theme'?'WorkspaceThemesListController':'WorkspaceModulesListController';
        const url='/Files/Controllers/ControllersAll.php?main=Workspace&container='+container+'&catalog='+op;
        const headers={'X-Requested-With':'XMLHttpRequest',Accept:'application/json'};
        if (body) {
            const csrf=tokens[kind];
            if (!csrf) throw Error('Sayfayı yenileyip tekrar deneyin.');
            body.set('csrf_token',csrf);body.set('csrf-token',csrf);headers['X-CSRF-Token']=csrf;
        }
        const response=await fetch(url,{method:body?'POST':'GET',headers,body,credentials:'same-origin',cache:'no-store'});
        const data=await response.json();
        if (!response.ok || data.status!=='success') throw Error(data.message || 'İşlem tamamlanamadı.');
        if (data.csrf) tokens[kind]=data.csrf;
        return data;
    }
    function dialog(kind) {
        const id='catalog-share-'+kind;
        let modal=document.getElementById(id);
        if (modal) return modal;
        modal=node('div','modal fade');
        modal.id=id; modal.tabIndex=-1;
        const title=label[kind]+' paylaş';
        modal.setAttribute('aria-label',title);
        modal.innerHTML='<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><form class="modal-content">'+
            '<div class="modal-header"><h3 class="modal-title">'+title+'</h3><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button></div>'+
            '<div class="modal-body"><div class="row g-4">'+
            '<label class="col-12 form-label">GitHub deposu<input class="form-control mt-2" placeholder="gelistirici/depo" name="repo" pattern="[a-zA-Z0-9\\-]+/[a-zA-Z0-9_.\\-]+" required maxlength="140"></label>'+
            '<label class="col-sm-7 form-label">'+label[kind]+' kimliği<input class="form-control mt-2" placeholder="Ornek" name="slug" pattern="[A-Za-z][A-Za-z0-9_\\-]{0,63}" required></label>'+
            '<label class="col-sm-5 form-label">Sürüm<input class="form-control mt-2" placeholder="1.0.0" name="version" pattern="[0-9]{1,5}\\.[0-9]{1,5}\\.[0-9]{1,5}" required></label>'+
            '<label class="col-12 form-label">ZIP dosyasının SHA-256 değeri<input class="form-control mt-2" maxlength="64" pattern="[a-fA-F0-9]{64}" name="digest" required></label>'+
            '<label class="col-12 form-label">Dosyadan hesapla<input class="form-control mt-2" type="file" accept=".zip"></label>'+
            (kind==='module'?'<label><input type="checkbox" name="preview" value="1"> Görselleri ekle</label>':'')+
            '<div class="text-muted text-break" data-file-list></div>'+
            '<label><input type="checkbox" name="public" value="1" required> Herkese açık olarak paylaş</label>'+
            '<small class="text-muted">Dosyalar GitHub’da kalır. Bağlantılar ve sürüm bilgisi Zonely onayına gider.</small>'+
            '<div class="text-danger" role="alert"></div></div></div>'+
            '<div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">İptal</button><button type="submit" class="btn btn-primary">Onaya gönder</button></div></form></div>';
        document.body.append(modal);
        const form=modal.querySelector('form'), error=form.querySelector('[role=alert]');
        const hints=()=>{
            const f=form.elements;
            form.querySelector('[data-file-list]').textContent='GitHub Releases · v'+(f.version.value||'1.0.0')+' · '+(f.slug.value||'Ornek')+'.zip'+
                (kind==='theme'||f.preview?.checked?' · preview-light.webp · preview-dark.webp':'');
        };
        form.addEventListener('input',hints); hints();
        form.querySelector('[type=file]').onchange=async e=>{
            const file=e.target.files[0]; if(!file)return;
            error.textContent='';form.elements.digest.value='';
            if(file.size>31457280){error.textContent='ZIP en fazla 30 MB olabilir.';return;}
            try{
                const hash=await crypto.subtle.digest('SHA-256',await file.arrayBuffer());
                if(e.target.files[0]===file) form.elements.digest.value=Array.from(new Uint8Array(hash),x=>x.toString(16).padStart(2,'0')).join('');
            }catch{error.textContent='SHA-256 değerini elle girin.';}
        };
        form.onsubmit=async e=>{
            e.preventDefault();
            const submit=form.querySelector('[type=submit]');
            if(submit.disabled)return;
            submit.disabled=true;error.textContent='';
            try{
                const fields=new URLSearchParams();
                for(const k of ['repo','slug','version','digest','public','preview']){
                    const input=form.elements[k];
                    if(input && (input.type!=='checkbox'||input.checked))fields.set(k,input.value.trim());
                }
                await request(kind,'submit',fields);
                bootstrap.Modal.getInstance(modal).hide();
                form.reset();hints();
                await paint(kind);
            }catch(e){error.textContent=e.message;}finally{submit.disabled=false;}
        };
        return modal;
    }
    async function paint(kind,state) {
        const area=document.querySelector(panels[kind]);
        if(!area)return;
        const data=state || await request(kind,'state');
        let row=document.getElementById('catalog-'+kind);
        if(!row){
            row=node('div','d-flex flex-wrap align-items-center gap-3 mb-4 justify-content-end');
            row.id='catalog-'+kind;area.before(row);
        }
        const fragment=document.createDocumentFragment();
        for(const item of data.items || []){
            const owned=item.mine && ['approved','pending'].includes(item.status);
            if(!item.mine && (kind!=='module'||item.status!=='approved'))continue;
            const installed=data.installed?.find(m=>m.id===item.slug);
            const card=node('div','d-flex align-items-center gap-3 flex-wrap rounded border p-3');
            if(kind==='module' && item.status==='approved' && Number(item.has_preview)){
                const image=node('img','rounded');
                image.loading='lazy';image.referrerPolicy='no-referrer';image.width=64;image.height=42;image.alt='';
                image.src='https://github.com/'+item.repo+'/releases/download/v'+item.version+'/preview-light.webp';
                image.onerror=()=>image.remove();card.append(image);
            }
            const display=installed?('Kurulu · '+installed.version):({approved:'Yayında',pending:'Onay bekliyor',rejected:'Reddedildi'})[item.status];
            card.append(node('strong','',item.slug+' · '+item.version),node('span','text-muted',display));
            if(!installed && kind==='module' && item.status==='approved'){
                card.append(button('Aktif et','btn-primary',async()=>{
                    await request(kind,'install',new URLSearchParams({slug:item.slug}));
                    await paint(kind);
                }));
            }
            if(owned)card.append(button('Geri çek','btn-light-danger',async()=>{
                if(!confirm(item.slug+' katalogdan çekilsin mi?'))return;
                await request(kind,'withdraw',new URLSearchParams({review:item.id}));
                await paint(kind);
                area.dispatchEvent(new Event('catalog:refresh'));
            }));
            fragment.append(card);
        }
        if (kind === 'module') {
            fragment.append(button(label[kind]+' paylaş','btn-light-primary',()=>bootstrap.Modal.getOrCreateInstance(dialog(kind)).show()));
        }
        row.classList.toggle('d-none', !fragment.childElementCount);
        row.replaceChildren(fragment);
    }
    async function run(kind) {
        if(running.has(kind))return;
        const visible=document.querySelector(panels[kind]);
        const due=Date.now()>=(once[kind]||0);
        if(!due && (!visible || document.getElementById('catalog-'+kind)))return;
        running.add(kind);
        try {
            const state=await request(kind,'state');
            if(visible)await paint(kind,state);
            if(!due)return;
            const info=await request(kind,'refresh',new URLSearchParams());
            delay(kind,(info.connected===false || info.failed || info.busy)?300000:3600000);
            if(visible && (info.updated || info.connected)){
                await paint(kind);
                visible.dispatchEvent(new Event('catalog:refresh'));
            }
        }catch{once[kind]=Date.now()+300000;}
        finally{running.delete(kind);}
    }
    const sync=()=>{for(const type of Object.keys(panels))run(type);};
    function start(){
        sync();
        setInterval(()=>{if(!document.hidden)sync();},60000);
        document.addEventListener('visibilitychange',()=>{if(!document.hidden)sync();});
        let pending;
        new MutationObserver(()=>{
            if(Object.entries(panels).some(([k,v])=>document.querySelector(v)&&!document.getElementById('catalog-'+k))){
                clearTimeout(pending);pending=setTimeout(sync,250);
            }
        }).observe(document.body,{childList:true,subtree:true});
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();
