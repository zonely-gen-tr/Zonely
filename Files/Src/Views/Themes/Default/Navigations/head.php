<html lang="[% server:value_i18n_language %]" data-zonely-theme="Default" data-theme-name="Default" data-zonely-ui="bootstrap" data-zonely-toast-close="[% text:close %]" data-credit-round="[% value getSettings.virgulluFiyat %]" data-currency-symbol-hidden="[% value getSettings.hideCurrencySymbol %]">

    <head lang="[% server:value_i18n_language %]">
[% server:value_ui_i18n_runtime %]

        [% server:prepare_ztplinc %]
        <meta charset="utf-8">
        <script id="zonely-product-initial-guard">
        (function(root) {
            var path = location.pathname.replace(/^\/(?:default|brivn|norix|velux)(?=\/)/i, '');
            if (!new RegExp('^/shop/(?:gold/)?[^/]+/[1-9][0-9]*/[^/]+/?$', 'i').test(path)) return;
            root.setAttribute('data-zonely-product-pending', '');
            window.setTimeout(function() { root.removeAttribute('data-zonely-product-pending'); }, 15000);
        })(document.documentElement);
        </script>
        
        
        [% script "Scripts/Global/jquery.php" %]
        [% server:if_zonelyishomerequest %]
        
        
        <script id="zonely-home-initial-styles">
        (function(d,w){
            if (d.readyState !== 'loading') return;
            var root = d.documentElement;
            var settled = new WeakSet();
            var ready = false;
            var released = false;
            var queued = false;
            root.setAttribute('data-zonely-initial-styles','');
            function release(){
                if (released) return;
                released = true;
                root.removeAttribute('data-zonely-initial-styles');
                d.removeEventListener('load',onAsset,true);
                d.removeEventListener('error',onAsset,true);
                d.removeEventListener('pointerdown',release,true);
                d.removeEventListener('keydown',release,true);
                w.removeEventListener('load',finish);
            }
            function finish(){
                if (queued || released) return;
                queued = true;
                w.requestAnimationFrame(function(){ w.requestAnimationFrame(release); });
            }
            function check(){
                if (!ready || released) return;
                var links = d.querySelectorAll('link[rel="stylesheet"],link[rel="preload"][as="style"]');
                for (var i=0;i<links.length;i++) {
                    if (!links[i].sheet && !settled.has(links[i])) return;
                }
                finish();
            }
            function onAsset(e){
                if (e.target.tagName !== 'LINK') return;
                settled.add(e.target);
                check();
            }
            d.addEventListener('load',onAsset,true);
            d.addEventListener('error',onAsset,true);
            d.addEventListener('pointerdown',release,true);
            d.addEventListener('keydown',release,true);
            d.addEventListener('DOMContentLoaded',function(){ ready=true; check(); },{once:true});
            w.addEventListener('load',finish,{once:true});
        })(document,window);
        </script>
        [% server:end_zonelyishomerequest %]

        <script id="zonely-initial-color-theme">
        (function(d,w){
            if (d.readyState !== 'loading') return;
            var theme = null;
            var match = d.cookie.match(/(?:^|;\s*)theme=([^;]*)/);
            if (match) {
                try { theme = decodeURIComponent(match[1]); } catch (e) {}
            }
            if (theme !== 'dark' && theme !== 'light') {
                theme = [% server:value_initial_color_theme %];
            }
            if (theme !== 'dark' && theme !== 'light') {
                theme = w.matchMedia && w.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            if (theme === 'dark') d.documentElement.setAttribute('data-theme','dark');
            else d.documentElement.removeAttribute('data-theme');
            d.documentElement.setAttribute('data-bs-theme',theme);
        })(document,window);
        </script>

        <script id="zonely-auth-route-bootstrap">
        (function(d,w){
            var chromeSelector='.zn-header,.zn-navbar,.community-ribbon,.zn-footer,footer,#zonely_header,#mainheader,#mainheader2,#footer,#pre-menu,#breadcrumbsLoad';
            function isAuthPath(){
                var p=String(w.location.pathname||'/').replace(/\/+$/,'')||'/';
                return /^\/(?:(?:Default|Developer)\/)?(?:(?:login|recovery|recover)(?:\/[\w-]+\/[\w-]+)?|register)$/i.test(p);
            }
            function hasAuthDom(){
                return !!d.querySelector('.zn-auth-layout,#loginForm:not([data-developer-verify-form]),#registerForm,#recoverForm,#recoveryForm');
            }
            function setChromeHidden(auth){
                if(d.body) d.body.classList.toggle('zn-auth-page',auth);
                d.querySelectorAll(chromeSelector).forEach(function(el){
                    if(auth){
                        if(!el.hasAttribute('data-zonely-auth-hidden')){
                            el.setAttribute('data-zonely-auth-old-display',el.style.getPropertyValue('display')||'');
                            el.setAttribute('data-zonely-auth-old-priority',el.style.getPropertyPriority('display')||'');
                        }
                        el.setAttribute('data-zonely-auth-hidden','1');
                        el.style.setProperty('display','none','important');
                    }else if(el.hasAttribute('data-zonely-auth-hidden')){
                        var old=el.getAttribute('data-zonely-auth-old-display')||'';
                        var pri=el.getAttribute('data-zonely-auth-old-priority')||'';
                        if(old) el.style.setProperty('display',old,pri);
                        else el.style.removeProperty('display');
                        el.removeAttribute('data-zonely-auth-hidden');
                        el.removeAttribute('data-zonely-auth-old-display');
                        el.removeAttribute('data-zonely-auth-old-priority');
                    }
                });
            }
            function sync(){
                var auth=isAuthPath()||hasAuthDom();
                d.documentElement.classList.toggle('zn-auth-route',auth);
                setChromeHidden(auth);
            }
            var queued=false;
            function queueSync(){
                if(queued) return;
                queued=true;
                (w.requestAnimationFrame||function(cb){return setTimeout(cb,0)})(function(){queued=false;sync();});
            }
            sync();
            w.addEventListener('popstate',queueSync);
            w.addEventListener('pageshow',queueSync);
            d.addEventListener('spa:loaded',queueSync);
            d.addEventListener('DOMContentLoaded',function(){
                sync();
                if(w.MutationObserver){
                    new MutationObserver(queueSync).observe(d.body||d.documentElement,{childList:true,subtree:true});
                }
            });
        })(document,window);
        </script>
        
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        [% server:if_zonelyhomepriorityimage_not_equal %]
            <link rel="preload" as="image" href="[% server:value_zonelyhomepriorityimage_url %]" fetchpriority="high">

        [% server:end_zonelyhomepriorityimage_not_equal %]
        [% server:render_public_ui_scroll %]
        [% server:render_public_ui_runtime %]




        [% server:render_public_ui_countries %]
        [% server:render_public_ui_widgets %]
        [% server:if_not_zonelyishomerequest %]
            
        [% server:end_not_zonelyishomerequest %]

        [% script "Scripts/Global/head.php" bundle="turnstile"  %]
        [% script "Scripts/Global/turnstile-runtime.php" %]

        [% script "Scripts/Global/head.php" bundle="notifications"  %]

        [% script "Scripts/Global/head.php" bundle="filters-primary"  %]

    <script>
(function(w,d){
    if (w.__zonelySafeFeatherBoot) return;
    w.__zonelySafeFeatherBoot=true;
    function install(){
        if (!w.feather || typeof w.feather.replace!=='function') return false;
        if (w.feather.replace.__zonelySafe) return true;
        var original=w.feather.replace.bind(w.feather);
        function sanitize(scope){
            var root=scope && scope.querySelectorAll ? scope : d;
            root.querySelectorAll('[data-feather]').forEach(function(el){
                var name=String(el.getAttribute('data-feather')||'').trim().toLowerCase();
                if (!name || name==='empty' || name==='none' || name==='null' || name==='undefined' || name==='-') {
                    el.removeAttribute('data-feather');
                    el.setAttribute('aria-hidden','true');
                    return;
                }
                if (w.feather.icons && !w.feather.icons[name]) {
                    var aliases={'address-card':'user','bars':'menu','cart-plus':'shopping-cart','comment':'message-square','comments':'message-circle','pencil':'edit-3','question-circle':'help-circle','shopping-basket':'shopping-cart','sign-in':'log-in','sign-out':'log-out','store':'shopping-bag'};
                    if (aliases[name] && w.feather.icons[aliases[name]]) el.setAttribute('data-feather',aliases[name]);
                    else { el.removeAttribute('data-feather'); el.setAttribute('aria-hidden','true'); }
                }
            });
        }
        var safe=function(options){ sanitize(d); return original(options); };
        safe.__zonelySafe=true;
        safe.__zonelyOriginal=original;
        w.feather.replace=safe;
        w.zonelySafeFeatherRefresh=function(scope,options){ sanitize(scope||d); return original(options||{'stroke-width':1.8}); };
        sanitize(d);
        return true;
    }
    function refresh(scope){
        if (install() && w.zonelySafeFeatherRefresh) {
            try{w.zonelySafeFeatherRefresh(scope||d);}catch(e){}
        }
    }
    if (!install()) {
        d.addEventListener('DOMContentLoaded',function(){refresh(d);},{once:true});
    } else {
        refresh(d);
    }
    var featherObserver;
    var featherFrame = 0;
    d.addEventListener('spa:loaded', function (event) {
        var root = event.detail?.target || d.getElementById('zonely_content');
        featherObserver?.disconnect();
        w.cancelAnimationFrame(featherFrame);
        featherFrame = 0;
        if (!root) return;

        refresh(root);
        featherObserver = new MutationObserver(function (records) {
            if (featherFrame || !records.some(function (record) {
                if (record.type === 'attributes') return record.target.hasAttribute('data-feather');
                return Array.from(record.addedNodes).some(function (node) {
                    return node.nodeType === 1 && (node.matches('[data-feather]') || node.querySelector('[data-feather]'));
                });
            })) return;
            featherFrame = w.requestAnimationFrame(function () {
                featherFrame = 0;
                if (root.isConnected) refresh(root);
            });
        });
        featherObserver.observe(root, { childList: true, subtree: true, attributes: true, attributeFilter: ['data-feather'] });
    });
    d.addEventListener('shown.bs.modal',function(e){refresh(e.target||d);});
    d.addEventListener('shown.bs.offcanvas',function(e){refresh(e.target||d);});
    d.addEventListener('zonely:drawer:shown',function(e){refresh(e && e.detail && e.detail.drawer ? e.detail.drawer : d);});
})(window,document);
</script>



        
    

<script data-zonely-spa-replay="1" data-zonely-source="BannerLayout">
(()=>{
 const previous=window.ZonelyBannerLayout;if(previous){previous.refresh();return;}
 const root=document.documentElement;
 const selector='#zonely-hero-header,#zonely_header,.zn-navbar,.mobile-topbar,.mobile-nav-panel,.zc-topbar,.zc-rail,.zn-auth-back';
 let frame=0,notice=null,discount=null,announcement=null,inner=null,spacer=null;
 const resize=new ResizeObserver(refresh);
 function variable(el,name,value){if(el.style.getPropertyValue(name)!==value)el.style.setProperty(name,value);}
 function refresh(){if(!frame)frame=requestAnimationFrame(sync);}
 function observe(current,next){if(current===next)return next;if(current)resize.unobserve(current);if(next)resize.observe(next);return next;}
 function sync(){
  frame=0;if(!document.body)return;
  notice=observe(notice,document.getElementById('topNotice'));
  discount=observe(discount,document.getElementById('mainheader2'));
  announcement=observe(announcement,document.querySelector('.zonely-announcement-bar'));
  inner=observe(inner,notice?.querySelector('.top-notice-inner')||null);
  if(notice&&inner&&notice.classList.contains('show')){
   const height=Math.ceil(inner.scrollHeight)+'px';
   variable(notice,'--top-notice-height',height);variable(notice,'--top-notice-height-mobile',height);
  }
   
  const noticeHeight=0;
  variable(root,'--zonely-notice-space','0px');
  document.getElementById('zonely-notice-spacer')?.remove();
  const nav=document.getElementById('zonely_header');
  const norix=document.querySelector('.norix-site-header.is-sticky');
   
  let sticky=document.body.classList.contains('ghost-scroll-header')||!!norix;
  if(nav&&root.getAttribute('data-zonely-theme')==='Default'){
   nav.removeAttribute('data-zonely-banner-offset');
   const style=getComputedStyle(nav),top=parseFloat(style.top)||0;
   sticky=window.scrollY>0&&/^(fixed|sticky)$/.test(style.position)&&nav.getBoundingClientRect().top<=top+1;
  }
  document.body.toggleAttribute('data-zonely-sticky-chrome',sticky);
  const discountRect=sticky?null:discount?.getBoundingClientRect();
  const announcementRect=sticky?null:announcement?.getBoundingClientRect();
  const stack=Math.max(0,discountRect?.height>0?discountRect.bottom:0,announcementRect?.height>0?announcementRect.bottom:0);
  if (stack <= 0 && noticeHeight <= 0) {
   document.querySelectorAll('[data-zonely-banner-offset]').forEach(el => el.removeAttribute('data-zonely-banner-offset'));
   return;
  }
  document.querySelectorAll(selector).forEach(el=>{
    
   el.removeAttribute('data-zonely-banner-offset');
   const style=getComputedStyle(el),position=style.position;
   const offset=el.matches('.zc-rail,.zn-auth-back')?noticeHeight:stack;
   const absoluteNorix=position==='absolute'&&el.matches('.norix-site-header');
   if(offset<=0||!(['fixed','sticky'].includes(position)||absoluteNorix)||style.top==='auto'||el.getBoundingClientRect().height<=0)return;
   const top=parseFloat(style.top);if(!Number.isFinite(top))return;
   variable(el,'--zonely-banner-base-top',top+'px');variable(el,'--zonely-banner-chrome-offset',offset+'px');
   el.setAttribute('data-zonely-banner-offset','');
  });
 }
 function start(){
  new MutationObserver(records=>{
   for(const record of records){
    if(record.type==='attributes'){
     if(record.target===document.body||record.target===notice||record.target===discount||record.target===announcement||record.target.matches?.(selector)&&record.attributeName==='class'){refresh();return;}
    }else if([...record.addedNodes,...record.removedNodes].some(n=>n.nodeType===1&&(n.matches?.('#topNotice,#mainheader2,.zonely-announcement-bar,'+selector)||n.querySelector?.('#topNotice,#mainheader2,.zonely-announcement-bar,'+selector)))){refresh();return;}
   }
  }).observe(document.body,{subtree:true,childList:true,attributes:true,attributeFilter:['class','style']});
  window.addEventListener('resize',refresh,{passive:true});window.addEventListener('scroll',refresh,{passive:true});
  window.addEventListener('pageshow',refresh,{passive:true});
  document.addEventListener('spa:loaded',refresh);document.addEventListener('zonely:spa:loaded',refresh);refresh();
 }
 window.ZonelyBannerLayout={refresh};
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();

</script>


[% server:render_public_ui_components %]
<script>
if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
window.ZonelyUIComponents?.scroll.mount({ scrollbar: 'auto-hide' });
window.ZonelyUIComponents?.mountCarouselControls();
window.ZonelyUIComponents?.mountActiveNavigation();
window.ZonelyUIComponents?.mountPublicDrawers();
window.ZonelyUIComponents?.installToastr({ closeLabel: document.documentElement.dataset.zonelyToastClose });
function formatDeveloperCredit(amount) {
    const settings = document.documentElement.dataset;
    const decimals = settings.creditRound === '1' ? 0 : 2;
    const options = [...(document.getElementById('currencySwitcher')?.options ?? [])];
    const selectedCode = options.find(option => option.defaultSelected)?.value || 'TRY';
    const currency = options.find(option => option.value === selectedCode);
    const rate = Number(currency?.dataset.rate) || 1;
    const converted = (Number(amount) * rate).toLocaleString(document.documentElement.lang || undefined, {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
    if (settings.currencySymbolHidden === '1') return converted;
    if (!currency || currency.value === 'TRY') return converted + ' ₺';
    const symbol = currency.dataset.symbol || currency.value;
    return symbol + ' ' + converted;
}
function refreshDeveloperCreditBalances() {
    for (const balance of document.querySelectorAll('[data-developer-credit-balance]')) {
        const amount = balance.dataset.developerCreditBalance;
        if (amount !== '' && Number.isFinite(Number(amount))) balance.textContent = formatDeveloperCredit(amount);
    }
}
document.addEventListener('DOMContentLoaded', refreshDeveloperCreditBalances);
document.addEventListener('spa:loaded', refreshDeveloperCreditBalances);
function refreshDeveloperRegistrationTimes() {
    const formatter = new Intl.RelativeTimeFormat(document.documentElement.lang || 'tr', { numeric: 'auto' });
    const units = [['year', 31536000], ['month', 2592000], ['week', 604800], ['day', 86400], ['hour', 3600], ['minute', 60], ['second', 1]];
    for (const time of document.querySelectorAll('[data-developer-register-date]')) {
        const dates = [time.dataset.developerRegisterDate, time.dataset.authmeRegisterDate, time.dataset.nloginRegisterDate];
        const date = dates.map(value => {
            const raw = (value || '').trim();
            if (!raw || raw.startsWith('0000-00-00')) return null;
            const timestamp = Number(raw);
            if (Number.isFinite(timestamp)) return timestamp > 0 ? new Date(timestamp < 1e12 ? timestamp * 1000 : timestamp) : null;
            const iso = raw.replace(' ', 'T');
             
            return new Date(/[+-][0-9]{2}:?[0-9]{2}$|Z$/i.test(iso) ? iso : iso + '+03:00');
        }).find(candidate => candidate && Number.isFinite(candidate.getTime()));
        if (!date) continue;
        const age = Math.max(0, Math.floor((Date.now() - date.getTime()) / 1000));
        const [unit, seconds] = units.find(([, size]) => age >= size) || units.at(-1);
        time.dateTime = date.toISOString();
        time.title = date.toLocaleString(document.documentElement.lang || undefined);
        time.textContent = time.dataset.registerDateFormat === "date"
            ? date.toLocaleDateString(document.documentElement.lang || undefined, { dateStyle: "medium" })
            : formatter.format(-Math.floor(age / seconds), unit);
        time.hidden = false;
    }
}
document.addEventListener('DOMContentLoaded', refreshDeveloperRegistrationTimes);
document.addEventListener('spa:loaded', refreshDeveloperRegistrationTimes);
function prepareDeveloperSupportLinks(root) {
    for (const link of root.querySelectorAll('a.edit-supports-notification[data-id]')) {
        const id = Number(link.dataset.id);
        if (!Number.isSafeInteger(id) || id <= 0) continue;
        link.href = '/support/' + id;
        link.classList.remove('edit-supports-notification');
    }
}
</script>
[% style "Styles/Global/developer.php" attrs="id=\"zonely-developer-ui\"" %]
</head>
