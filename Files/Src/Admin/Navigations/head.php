<html lang="[% server:value_admin_i18n_language %]">

    <head>
[% server:value_ui_i18n_runtime %]
        [% admin_include "Navigations/titles.php" %]
        <meta charset="utf-8">
        <script type="application/json" id="zonely-admin-navigation-context">[% server:value_admin_navigation_context %]</script>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <script>
            (function(w,d){
                var root = d.documentElement;


                try {
                    var prefsRaw = localStorage.getItem('zonelyAdminUiPrefs');
                    var prefs = prefsRaw ? JSON.parse(prefsRaw) : {};
                    var mode = prefs && (prefs.mode === 'light' || prefs.mode === 'dark') ? prefs.mode : localStorage.getItem('zonelyAdminMode');
                    if (mode !== 'light' && mode !== 'dark') {
                        var match = document.cookie.match(/(?:^|;\s*)theme=(light|dark)(?:;|$)/);
                        mode = match ? match[1] : '';
                    }
                    if (mode === 'light' || mode === 'dark') {
                        root.setAttribute('data-sq-mode', mode);
                        root.setAttribute('data-theme', mode);
                        root.setAttribute('data-bs-theme', mode);
                        root.classList.toggle('dark-theme', mode === 'dark');
                        var light = mode === 'light';
                        var earlyColors = {
                            '--sq-bg-body': light ? '#f8fafc' : '#0a0a0b',
                            '--sq-bg-sidebar': light ? '#ffffff' : '#0d0d0f',
                            '--sq-bg-soft': light ? '#ffffff' : '#141416',
                            '--sq-input-bg': light ? '#f1f5f9' : '#1b1b1e',
                            '--sq-hover-bg': light ? '#f1f5f9' : '#1b1b1e',
                            '--sq-border': light ? '#e2e8f0' : '#2a2a2e',
                            '--sq-text-main': light ? '#0f172a' : '#f5f5f5',
                            '--sq-text-muted': light ? '#64748b' : '#a3a3a3',
                            '--sq-text-soft': light ? '#334155' : '#d4d4d4'
                        };
                        Object.keys(earlyColors).forEach(function(name) {
                            var field = name.slice(5).replace(/-([a-z])/g, function(_, letter) { return letter.toUpperCase(); });
                            var saved = prefs && prefs[field];
                            root.style.setProperty(name, typeof saved === 'string' && /^#[0-9a-f]{6}$/i.test(saved) ? saved : earlyColors[name]);
                        });
                    }
                    if (prefs && prefs.preset) root.setAttribute('data-sq-preset', prefs.preset);
                    var navLayout = ['top','rail','rail-compact'].indexOf(prefs && prefs.navLayout) !== -1 ? prefs.navLayout : 'top';
                    var secondaryCookie = '';
                    try {
                        secondaryCookie = document.cookie.split(';').map(function(row){ return row.trim(); }).reduce(function(found,row){
                            if (found) return found;
                            return row.indexOf('asideSecondary=') === 0 ? row.substring('asideSecondary='.length) : '';
                        }, '');
                    } catch (cookieError) {}
                    var secondaryState = secondaryCookie === 'hide' || secondaryCookie === 'show'
                        ? secondaryCookie
                        : (prefs && prefs.secondarySidebar === 'hide' ? 'hide' : 'show');
                    root.setAttribute('data-sq-nav-layout', navLayout);
                    root.setAttribute('data-sq-secondary', secondaryState === 'hide' ? 'hidden' : 'visible');
                } catch (e) {
                    root.setAttribute('data-sq-nav-layout', 'top');
                    root.setAttribute('data-sq-secondary', 'visible');
                }

                w.zonelyPrepareAdminRoute = function(input) {
                    var path = String(input || '/admin').split('?')[0].split('#')[0].replace(/\/+$/, '');
                    var overview = path === '/admin' || path === '/admin/graphics';
                    var fullscreen = /^\/admin\/(?:zonely-ai|mail)(?:\/|$)/.test(path);
                    var tail = overview ? 'graphics' : path.replace(/^\/admin\/?/, '').replace(/[^a-z0-9]+/gi, '-').replace(/^-|-$/g, '').toLowerCase();
                    var listView='default';try{listView=localStorage.getItem('zonely-admin-view:'+path)||'default';}catch(e){}
                    root.dataset.zeListView=listView==='normal'?'normal':'default';
                    Array.from(root.classList).forEach(function(name) {
                        if (/^ze-route-admin(?:-|$)/.test(name)) root.classList.remove(name);
                    });
                    root.classList.add(tail ? 'ze-route-admin-' + tail : 'ze-route-admin');
                    var pageBuilder = path === '/admin/page-builder';
                    root.classList.toggle('page-builder-no-aside', pageBuilder);
                    root.classList.toggle('ze-page-builder-hydrating', pageBuilder);
                    if (!pageBuilder) root.classList.remove('ze-page-builder-ready');
                    root.setAttribute('data-sq-route-side', (overview || fullscreen) ? 'hidden' : 'visible');
                };
                w.zonelyPrepareAdminRoute(w.location.pathname);
                d.documentElement.classList.add('sq-admin-booting');
            })(window,document);
        </script>
        [% server:render_admin_drawer_route_map %]
        <style id="sq-admin-critical-layout">
            #zonely_aside [data-sq-account-dropdown][hidden],
            #zonely_aside [data-sq-account-dropdown][aria-hidden="true"] {
                display: none !important;
                visibility: hidden !important;
                animation: none !important;
            }
            body.sq-theme-shell #zonely_wrapper {
                padding-top: 0 !important;
                margin-top: 0 !important;
            }
            body.sq-theme-shell .sq-layout-container {
                padding-top: 0 !important;
                margin-top: 0 !important;
                row-gap: 0 !important;
            }
            html.sq-admin-booting body.sq-theme-shell .sq-layout-container,
            html.sq-admin-booting body.sq-theme-shell .sq-main-container,
            html.sq-admin-booting body.sq-theme-shell #zonely_aside,
            html.sq-admin-booting body.sq-theme-shell #zonely_aside .aside-primary,
            html.sq-admin-booting body.sq-theme-shell #zonely_aside .aside-secondary {
                transition: none !important;
                animation: none !important;
            }
            html.sq-admin-booting body.sq-theme-shell #zonely_header2,
            html.sq-admin-booting body.sq-theme-shell #zonely_header2 .sq-header-row,
            html.sq-admin-booting body.sq-theme-shell #zonely_aside .sq-header-actions,
            html.sq-admin-booting body.sq-theme-shell #zonely_aside #sortable {
                transition: none !important;
                animation: none !important;
            }
            @media (min-width: 992px) {
                html[data-sq-nav-layout="top"] body.sq-theme-shell #zonely_header2.sq-navbar-top {
                    display: none !important;
                }
                html[data-sq-nav-layout="top"]:not([data-sq-breadcrumb-fallback]) body.sq-theme-shell #zonely_header2 {
                    display: none !important;
                }
                html[data-sq-nav-layout="top"]:not([data-sq-breadcrumb-fallback]) body.sq-theme-shell .sq-layout-container {
                    grid-template-rows: 0 48px auto !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="top"][data-sq-breadcrumb-fallback] body.sq-theme-shell .sq-layout-container {
                    grid-template-rows: 0 48px auto !important;
                }
                html[data-sq-nav-layout="top"][data-sq-breadcrumb-fallback] body.sq-theme-shell .sq-layout-container:not(:has(> #zonely_header2)) {
                    grid-template-rows: 48px auto !important;
                    grid-template-areas: "sq-admin-nav sq-admin-nav" "sq-admin-side sq-admin-main" !important;
                    height: calc(100dvh - 64px) !important;
                    max-height: calc(100dvh - 64px) !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail"] body.sq-theme-shell .sq-layout-container {
                    display: grid !important;
                    grid-template-rows: minmax(0,1fr) !important;
                    grid-template-columns: 76px 288px minmax(0,1fr) !important;
                    grid-template-areas: "sq-admin-rail sq-admin-side sq-admin-main" !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail"] body.sq-theme-shell .sq-main-container {
                    grid-area: sq-admin-main !important;
                    width: 100% !important;
                    min-width: 0 !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail"] body.sq-theme-shell #zonely_aside.sq-admin-aside {
                    display: contents !important;
                    position: static !important;
                    inset: auto !important;
                    transform: none !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail"] body.sq-theme-shell #zonely_aside.sq-admin-aside > .aside-primary {
                    grid-area: sq-admin-rail !important;
                    width: 76px !important;
                    min-width: 76px !important;
                    max-width: 76px !important;
                    height: 100% !important;
                    min-height: 0 !important;
                    display: flex !important;
                    flex-direction: column !important;
                    align-items: stretch !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail"] body.sq-theme-shell #zonely_aside .aside-secondary {
                    grid-area: sq-admin-side !important;
                    width: 288px !important;
                    min-width: 288px !important;
                    max-width: 288px !important;
                    height: 100% !important;
                    min-height: 0 !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail-compact"] body.sq-theme-shell .sq-layout-container {
                    display: grid !important;
                    grid-template-columns: 288px minmax(0,1fr) !important;
                    grid-template-areas: "sq-admin-side sq-admin-main" !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail-compact"] body.sq-theme-shell #zonely_header2 {
                    display: none !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail"][data-sq-route-side="hidden"] body.sq-theme-shell .sq-layout-container,
                html.sq-admin-booting[data-sq-nav-layout="rail"][data-sq-secondary="hidden"] body.sq-theme-shell .sq-layout-container {
                    grid-template-columns: 76px minmax(0,1fr) !important;
                    grid-template-areas: "sq-admin-rail sq-admin-main" !important;
                }
                html.sq-admin-booting[data-sq-nav-layout="rail-compact"][data-sq-route-side="hidden"] body.sq-theme-shell .sq-layout-container,
                html.sq-admin-booting[data-sq-nav-layout="rail-compact"][data-sq-secondary="hidden"] body.sq-theme-shell .sq-layout-container {
                    grid-template-columns: minmax(0,1fr) !important;
                    grid-template-areas: "sq-admin-main" !important;
                }
                html.sq-admin-booting[data-sq-route-side="hidden"] body.sq-theme-shell #zonely_aside .aside-secondary,
                html.sq-admin-booting[data-sq-secondary="hidden"] body.sq-theme-shell #zonely_aside .aside-secondary {
                    width: 0 !important;
                    min-width: 0 !important;
                    max-width: 0 !important;
                    opacity: 0 !important;
                    overflow: hidden !important;
                    pointer-events: none !important;
                    display: none !important;
                    grid-area: unset !important;
                }
            }
        </style>
        <script src="/Files/Assets/vendor/feather-icons-4.29.2/feather.min.js"></script>
        <meta name="keywords" content="
            [% server:value_get_settings %]
            ">
        <link rel="canonical" href="
            [% server:value_site_url %]
            " />
        <meta property="og:locale" content="tr_TR" />
        <meta property="og:type" content="website" />
        <meta property="og:url" content="
            [% server:value_site_url_primary %]
            " />
        <meta property="og:site_name" content="
            [% server:value_get_settings_primary %]
            " />
        <link rel="shortcut icon" type="image/x-icon" data-zonely-nav-href="favicon" href="[% settings_asset:favicon %]">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        [% script "Scripts/Navigations/scripts.php" bundle="search_secondary" %]
        [% script "Scripts/Navigations/endbar.php" bundle="bootstrap" %]

        [% script "Scripts/Navigations/head.php" bundle="search" %]
        <link href="/Files/Assets/admin-panel/bootstrap-5.3.3.min.css" rel="stylesheet" type="text/css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH">
        <link href="/Files/Assets/vendor/select2-4.0.13/select2.min.css" rel="stylesheet" type="text/css">
        [% style "Styles/Navigations/head.php" %]
        [% style "Styles/Navigations/endbar.php" %]
        <link rel="stylesheet" href="/Files/Assets/admin-panel/panel.css?v=1">
        [% script "Scripts/Navigations/head.php" bundle="admin_performance" %]

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

        [% script "Scripts/Global/jquery.php" %]
        <script src="/Files/Assets/admin-panel/hizmetler.js?v=11"></script>
        <script defer src="/Files/Assets/admin-panel/catalog.js?v=1"></script>
        <script src="/Files/Assets/vendor/bootstrap-5.3.3/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"></script>
        <script src="/Files/Assets/vendor/select2-4.0.13/select2.full.min.js"></script>

        [% script "Scripts/Navigations/head.php" bundle="admin_native_dialog" %]
        [% script "Scripts/Navigations/head.php" bundle="admin_core_compat" %]

        [% script "Scripts/Navigations/head.php" bundle="runtime" %]
        [% script "Scripts/Navigations/head.php" bundle="search_primary" %]
        [% script "Scripts/Navigations/head.php" bundle="runtime_primary" %]
        [% script "Scripts/Navigations/head.php" bundle="runtime_secondary" %]

        <script defer src="/Files/Assets/vendor/lozad-1.14.0/lozad.min.js"></script>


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
        function scopedReplace(scope,options){
            var root=scope && scope.querySelectorAll ? scope : d;
            var attrs={};
            Object.keys(options||{}).forEach(function(key){if(key!=='element'&&key!=='root')attrs[key]=options[key];});
            var icons=[];
            if(root.nodeType===1 && root.matches('[data-feather]')) icons.push(root);
            root.querySelectorAll('[data-feather]').forEach(function(el){icons.push(el);});
            icons.forEach(function(el){
                var name=String(el.getAttribute('data-feather')||'').trim().toLowerCase();
                var icon=w.feather.icons&&w.feather.icons[name];
                if(!icon)return;
                var own={};
                Array.prototype.forEach.call(el.attributes||[],function(attr){if(attr.name!=='data-feather')own[attr.name]=attr.value;});
                var classes=['feather','feather-'+name,attrs['class'],own['class']].filter(Boolean).join(' ');
                var merged=Object.assign({},attrs,own,{'class':classes});
                el.outerHTML=icon.toSvg(merged);
            });
        }
        var safe=function(options){
            var requestedScope=options&&(options.element||options.root);
            var scope=requestedScope&&requestedScope.querySelectorAll ? requestedScope : d;
            sanitize(scope);
            if(scope!==d){scopedReplace(scope,options||{});return;}
            var attrs=Object.assign({},options||{});
            delete attrs.element;
            delete attrs.root;
            return original(attrs);
        };
        safe.__zonelySafe=true;
        safe.__zonelyOriginal=original;
        w.feather.replace=safe;
        w.zonelySafeFeatherRefresh=function(scope,options){
            var attrs=Object.assign({},options||{'stroke-width':1.8},{element:scope||d});
            return safe(attrs);
        };
        sanitize(d);
        try { safe({element:d,'stroke-width':1.8}); } catch(e) {}
        return true;
    }
    if (!install()) {
        var tries=0, timer=setInterval(function(){ if (install() || ++tries>160) clearInterval(timer); },25);
    }
    d.addEventListener('spa:loaded',function(){ if (install() && w.zonelySafeFeatherRefresh) { try{w.zonelySafeFeatherRefresh(d);}catch(e){} } });
    function watchNewIcons(){
        if(!d.body || !w.MutationObserver || w.__zonelyAdminFeatherObserver)return;
        if(install() && w.zonelySafeFeatherRefresh){
            try{w.zonelySafeFeatherRefresh(d.getElementById('zonely_content')||d);}catch(e){}
        }
        var pending=new Set(), frame=0;
        function flush(){
            frame=0;
            if(!install() || !w.zonelySafeFeatherRefresh){pending.clear();return;}
            pending.forEach(function(node){
                if(node.isConnected && (node.hasAttribute('data-feather') || node.querySelector('[data-feather]'))){
                    try{w.zonelySafeFeatherRefresh(node);}catch(e){}
                }
            });
            pending.clear();
        }
        var observer=new MutationObserver(function(records){
            records.forEach(function(record){
                record.addedNodes.forEach(function(node){
                    if(node.nodeType!==1 || !node.closest('.drawer, .modal, #zonely_content, #zonely_aside, #zonely_header2'))return;
                    if(node.hasAttribute('data-feather') || node.querySelector('[data-feather]'))pending.add(node);
                });
            });
            if(pending.size && !frame)frame=w.requestAnimationFrame(flush);
        });
        observer.observe(d.body,{childList:true,subtree:true});
        w.__zonelyAdminFeatherObserver=observer;
    }
    if(d.readyState==='loading')d.addEventListener('DOMContentLoaded',watchNewIcons,{once:true});
    else watchNewIcons();
})(window,document);
</script>
    </head>



