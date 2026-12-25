(() => {
    'use strict';

    const select = (root, name) => root.querySelector('[data-' + name + ']');
    const countryMeta = {"flags":{"AC":[20,10,0],"AD":[20,14,-22],"AE":[20,10,-44],"AF":[20,14,-66],"AG":[20,14,-88],"AI":[20,10,-110],"AL":[20,15,-132],"AM":[20,10,-154],"AO":[20,14,-176],"AQ":[20,14,-198],"AR":[20,13,-220],"AS":[20,10,-242],"AT":[20,14,-264],"AU":[20,10,-286],"AW":[20,14,-308],"AX":[20,13,-330],"AZ":[20,10,-352],"BA":[20,10,-374],"BB":[20,14,-396],"BD":[20,12,-418],"BE":[18,15,-440],"BF":[20,14,-460],"BG":[20,12,-482],"BH":[20,12,-504],"BI":[20,12,-526],"BJ":[20,14,-548],"BL":[20,14,-570],"BM":[20,10,-592],"BN":[20,10,-614],"BO":[20,14,-636],"BQ":[20,14,-658],"BR":[20,14,-680],"BS":[20,10,-702],"BT":[20,14,-724],"BV":[20,15,-746],"BW":[20,14,-768],"BY":[20,10,-790],"BZ":[20,14,-812],"CA":[20,10,-834],"CC":[20,10,-856],"CD":[20,15,-878],"CF":[20,14,-900],"CG":[20,14,-922],"CH":[15,15,-944],"CI":[20,14,-961],"CK":[20,10,-983],"CL":[20,14,-1005],"CM":[20,14,-1027],"CN":[20,14,-1049],"CO":[20,14,-1071],"CP":[20,14,-1093],"CR":[20,12,-1115],"CU":[20,10,-1137],"CV":[20,12,-1159],"CW":[20,14,-1181],"CX":[20,10,-1203],"CY":[20,13,-1225],"CZ":[20,14,-1247],"DE":[20,12,-1269],"DG":[20,10,-1291],"DJ":[20,14,-1313],"DK":[20,15,-1335],"DM":[20,10,-1357],"DO":[20,13,-1379],"DZ":[20,14,-1401],"EA":[20,14,-1423],"EC":[20,14,-1445],"EE":[20,13,-1467],"EG":[20,14,-1489],"EH":[20,10,-1511],"ER":[20,10,-1533],"ES":[20,14,-1555],"ET":[20,10,-1577],"EU":[20,14,-1599],"FI":[20,12,-1621],"FJ":[20,10,-1643],"FK":[20,10,-1665],"FM":[20,11,-1687],"FO":[20,15,-1709],"FR":[20,14,-1731],"GA":[20,15,-1753],"GB":[20,10,-1775],"GD":[20,12,-1797],"GE":[20,14,-1819],"GF":[20,14,-1841],"GG":[20,14,-1863],"GH":[20,14,-1885],"GI":[20,10,-1907],"GL":[20,14,-1929],"GM":[20,14,-1951],"GN":[20,14,-1973],"GP":[20,14,-1995],"GQ":[20,14,-2017],"GR":[20,14,-2039],"GS":[20,10,-2061],"GT":[20,13,-2083],"GU":[20,11,-2105],"GW":[20,10,-2127],"GY":[20,12,-2149],"HK":[20,14,-2171],"HM":[20,10,-2193],"HN":[20,10,-2215],"HR":[20,10,-2237],"HT":[20,12,-2259],"HU":[20,10,-2281],"IC":[20,14,-2303],"ID":[20,14,-2325],"IE":[20,10,-2347],"IL":[20,15,-2369],"IM":[20,10,-2391],"IN":[20,14,-2413],"IO":[20,10,-2435],"IQ":[20,14,-2457],"IR":[20,12,-2479],"IS":[20,15,-2501],"IT":[20,14,-2523],"JE":[20,12,-2545],"JM":[20,10,-2567],"JO":[20,10,-2589],"JP":[20,14,-2611],"KE":[20,14,-2633],"KG":[20,12,-2655],"KH":[20,13,-2677],"KI":[20,10,-2699],"KM":[20,12,-2721],"KN":[20,14,-2743],"KP":[20,10,-2765],"KR":[20,14,-2787],"KW":[20,10,-2809],"KY":[20,10,-2831],"KZ":[20,10,-2853],"LA":[20,14,-2875],"LB":[20,14,-2897],"LC":[20,10,-2919],"LI":[20,12,-2941],"LK":[20,10,-2963],"LR":[20,11,-2985],"LS":[20,14,-3007],"LT":[20,12,-3029],"LU":[20,12,-3051],"LV":[20,10,-3073],"LY":[20,10,-3095],"MA":[20,14,-3117],"MC":[19,15,-3139],"MD":[20,10,-3160],"ME":[20,10,-3182],"MF":[20,14,-3204],"MG":[20,14,-3226],"MH":[20,11,-3248],"MK":[20,10,-3270],"ML":[20,14,-3292],"MM":[20,14,-3314],"MN":[20,10,-3336],"MO":[20,14,-3358],"MP":[20,10,-3380],"MQ":[20,14,-3402],"MR":[20,14,-3424],"MS":[20,10,-3446],"MT":[20,14,-3468],"MU":[20,14,-3490],"MV":[20,14,-3512],"MW":[20,14,-3534],"MX":[20,12,-3556],"MY":[20,10,-3578],"MZ":[20,14,-3600],"NA":[20,14,-3622],"NC":[20,10,-3644],"NE":[18,15,-3666],"NF":[20,10,-3686],"NG":[20,10,-3708],"NI":[20,12,-3730],"NL":[20,14,-3752],"NO":[20,15,-3774],"NP":[13,15,-3796],"NR":[20,10,-3811],"NU":[20,10,-3833],"NZ":[20,10,-3855],"OM":[20,10,-3877],"PA":[20,14,-3899],"PE":[20,14,-3921],"PF":[20,14,-3943],"PG":[20,15,-3965],"PH":[20,10,-3987],"PK":[20,14,-4009],"PL":[20,13,-4031],"PM":[20,14,-4053],"PN":[20,10,-4075],"PR":[20,14,-4097],"PS":[20,10,-4119],"PT":[20,14,-4141],"PW":[20,13,-4163],"PY":[20,11,-4185],"QA":[20,8,-4207],"RE":[20,14,-4229],"RO":[20,14,-4251],"RS":[20,14,-4273],"RU":[20,14,-4295],"RW":[20,14,-4317],"SA":[20,14,-4339],"SB":[20,10,-4361],"SC":[20,10,-4383],"SD":[20,10,-4405],"SE":[20,13,-4427],"SG":[20,14,-4449],"SH":[20,10,-4471],"SI":[20,10,-4493],"SJ":[20,15,-4515],"SK":[20,14,-4537],"SL":[20,14,-4559],"SM":[20,15,-4581],"SN":[20,14,-4603],"SO":[20,14,-4625],"SR":[20,14,-4647],"SS":[20,10,-4669],"ST":[20,10,-4691],"SV":[20,12,-4713],"SX":[20,14,-4735],"SY":[20,14,-4757],"SZ":[20,14,-4779],"TA":[20,10,-4801],"TC":[20,10,-4823],"TD":[20,14,-4845],"TF":[20,14,-4867],"TG":[20,13,-4889],"TH":[20,14,-4911],"TJ":[20,10,-4933],"TK":[20,10,-4955],"TL":[20,10,-4977],"TM":[20,14,-4999],"TN":[20,14,-5021],"TO":[20,10,-5043],"TR":[20,14,-5065],"TT":[20,12,-5087],"TV":[20,10,-5109],"TW":[20,14,-5131],"TZ":[20,14,-5153],"UA":[20,14,-5175],"UG":[20,14,-5197],"UM":[20,11,-5219],"US":[20,11,-5241],"UY":[20,14,-5263],"UZ":[20,10,-5285],"VA":[15,15,-5307],"VC":[20,14,-5324],"VE":[20,14,-5346],"VG":[20,10,-5368],"VI":[20,14,-5390],"VN":[20,14,-5412],"VU":[20,12,-5434],"WF":[20,14,-5456],"WS":[20,10,-5478],"XK":[20,15,-5500],"YE":[20,14,-5522],"YT":[20,14,-5544],"ZA":[20,14,-5566],"ZM":[20,14,-5588],"ZW":[20,10,-5610]},"positions":{"AC":[-7.9,-14.4],"AD":[42.55,1.54],"AE":[23.47,54.55],"AF":[34.16,66.5],"AG":[17.35,-61.79],"AI":[18.24,-63.03],"AL":[40.65,20.11],"AM":[40.46,44.8],"AO":[-12.18,17.98],"AQ":[-79.84,35.89],"AR":[-33.5,-64.17],"AS":[-14.33,-170.75],"AT":[47.52,14.13],"AU":[-12.43,123.59],"AW":[12.52,-69.97],"AX":[60.2,20],"AZ":[40.4,47.21],"BA":[44.09,18.07],"BB":[13.16,-59.57],"BD":[24.21,89.68],"BE":[50.79,4.8],"BF":[12.67,-1.36],"BG":[42.51,25.16],"BH":[26.06,50.55],"BI":[-3.33,29.92],"BJ":[10.32,2.35],"BL":[17.9,-62.83],"BM":[32.3,-64.76],"BN":[4.45,114.55],"BO":[-16.67,-64.59],"BQ":[12.2,-68.3],"BR":[-30.19,-57.62],"BS":[26.4,-77.15],"BT":[27.54,90.04],"BV":[-54.4,3.4],"BW":[-22.1,24.18],"BY":[53.82,28.42],"BZ":[17.2,-88.71],"CA":[60.32,-101.91],"CC":[-12.1,96.8],"CD":[-1.86,23.46],"CF":[6.99,20.91],"CG":[0.14,15.9],"CH":[46.72,7.46],"CI":[7.49,-5.57],"CK":[-21.22,-159.79],"CL":[-38.15,-72.32],"CM":[4.59,12.47],"CN":[32.5,106.34],"CO":[3.37,-73.17],"CP":[10.3,-109.2],"CR":[10.07,-84.08],"CU":[21.33,-77.98],"CV":[15.07,-23.64],"CW":[12.15,-68.92],"CX":[-10.5,105.6],"CY":[34.91,33.08],"CZ":[49.88,15.38],"DE":[50.96,9.68],"DG":[-7.3,72.4],"DJ":[11.98,42.5],"DK":[55.97,9.02],"DM":[15.46,-61.34],"DO":[19.1,-70.65],"DZ":[27.4,2.81],"EA":[35.9,-5.3],"EC":[-1.26,-78.19],"EE":[58.72,25.87],"EG":[26.19,29.45],"EH":[23.97,-12.63],"ER":[15.79,38.29],"ES":[40.09,-3.46],"ET":[8.03,39.09],"FI":[63.25,27.28],"FJ":[-17.83,177.98],"FK":[-51.61,-58.74],"FM":[6.89,158.23],"FO":[62.19,-7.06],"FR":[10.3,-109.22],"GA":[-0.44,11.84],"GB":[54.4,-2.12],"GD":[12.11,-61.68],"GE":[41.87,43.74],"GF":[4,-53],"GG":[49.46,-2.56],"GH":[7.72,-1.04],"GI":[36.13,-5.35],"GL":[74.32,-39.34],"GM":[13.64,-15.0],"GN":[10.62,-10.02],"GP":[16.3,-61.5],"GQ":[2.33,8.99],"GR":[39.49,21.73],"GS":[-55.68,-31.06],"GT":[14.98,-90.5],"GU":[13.35,144.7],"GW":[12.16,-14.52],"GY":[5.12,-58.94],"HK":[22.45,114.1],"HM":[-53.1,73.51],"HN":[14.79,-86.89],"HR":[45.81,16.37],"HT":[19.26,-72.22],"HU":[47.09,19.45],"IC":[28.3,-16.5],"ID":[-0.95,101.89],"IE":[53.08,-7.8],"IL":[30.91,34.85],"IM":[54.22,-4.53],"IN":[22.69,79.36],"IO":[-6.19,71.35],"IQ":[33.09,43.26],"IR":[32.17,54.93],"IS":[64.78,-18.67],"IT":[44.73,11.08],"JE":[49.22,-2.09],"JM":[18.14,-77.32],"JO":[30.81,36.38],"JP":[36.14,138.44],"KE":[0.55,37.91],"KG":[41.67,74.53],"KH":[12.65,104.5],"KI":[1.82,-157.38],"KM":[-11.73,43.32],"KN":[17.34,-62.76],"KP":[39.89,126.44],"KR":[36.38,128.13],"KW":[29.41,47.31],"KY":[19.32,-81.24],"KZ":[45.98,63.38],"LA":[19.43,102.53],"LB":[34.13,35.99],"LC":[13.89,-60.98],"LI":[47.11,9.56],"LK":[7.58,80.7],"LR":[6.45,-9.46],"LS":[-29.48,28.25],"LT":[55.1,24.09],"LU":[49.73,6.08],"LV":[57.07,25.46],"LY":[26.64,18.01],"MA":[31.65,-7.19],"MC":[43.74,7.4],"MD":[47.43,28.49],"ME":[42.8,19.14],"MF":[18.08,-63.05],"MG":[-18.63,46.7],"MH":[7.08,171.19],"MK":[41.56,21.56],"ML":[18.69,-2.04],"MM":[21.57,95.8],"MN":[46.0,104.15],"MO":[22.13,113.56],"MP":[15.19,145.73],"MQ":[14.6,-61],"MR":[19.59,-9.74],"MS":[16.74,-62.19],"MT":[35.89,14.43],"MU":[-20.3,57.57],"MV":[4.17,73.51],"MW":[-13.39,33.61],"MX":[23.92,-102.29],"MY":[2.53,113.84],"MZ":[-13.94,37.84],"NA":[-20.58,17.11],"NC":[-21.06,165.08],"NE":[17.45,9.5],"NF":[-29.03,167.95],"NG":[9.44,7.5],"NI":[12.67,-85.07],"NL":[52.42,5.61],"NO":[61.36,9.68],"NP":[28.3,83.64],"NR":[-0.52,166.93],"NU":[-19.05,-169.86],"NZ":[-39.76,172.79],"OM":[22.12,57.34],"PA":[8.72,-80.35],"PE":[-12.98,-72.9],"PF":[-17.63,-149.46],"PG":[-5.7,143.91],"PH":[11.2,122.47],"PK":[29.33,68.55],"PL":[51.99,19.49],"PM":[47.04,-56.33],"PN":[-24.36,-128.32],"PR":[18.23,-66.48],"PS":[32.05,35.29],"PT":[39.61,-8.27],"PW":[7.52,134.58],"PY":[-21.67,-60.15],"QA":[25.24,51.14],"RE":[-21.1,55.5],"RO":[45.73,24.97],"RS":[44.19,20.79],"RU":[58.25,44.69],"RW":[-1.9,30.1],"SA":[23.81,44.7],"SB":[-8.03,159.17],"SC":[-4.68,55.48],"SD":[16.33,29.26],"SE":[65.86,19.02],"SG":[1.37,103.82],"SH":[-15.95,-5.71],"SI":[46.06,14.92],"SJ":[78.8,15.6],"SK":[48.73,19.05],"SL":[8.62,-11.76],"SM":[43.93,12.44],"SN":[15.14,-14.78],"SO":[3.57,45.19],"SR":[4.14,-55.91],"SS":[7.23,30.39],"ST":[0.97,7.02],"SV":[13.69,-88.89],"SX":[18.04,-63.07],"SY":[35.01,38.28],"SZ":[-26.53,31.47],"TA":[-37.1,-12.3],"TC":[21.82,-71.75],"TD":[15.14,18.65],"TF":[-49.3,69.12],"TG":[8.81,1.06],"TH":[15.46,101.07],"TJ":[38.2,72.59],"TK":[-9.2,-171.8],"TL":[-8.8,125.85],"TM":[39.86,58.68],"TN":[33.69,9.01],"TO":[-21.21,-175.16],"TR":[39.35,34.51],"TT":[11.0,-60.92],"TV":[-8.51,179.21],"TW":[23.65,120.87],"TZ":[-6.05,34.96],"UA":[49.72,32.14],"UG":[1.97,32.95],"UM":[19.29,166.64],"US":[39.54,-97.48],"UY":[-32.96,-55.97],"UZ":[41.69,64.01],"VA":[41.9,12.45],"VC":[13.09,-61.34],"VE":[7.18,-64.6],"VG":[18.43,-64.64],"VI":[17.75,-64.78],"VN":[21.72,105.39],"VU":[-15.37,166.91],"WF":[-14.29,-178.14],"WS":[-13.64,-172.44],"XK":[42.6,20.9],"YE":[15.33,45.87],"YT":[-12.8,45.2],"ZA":[-29.71,23.67],"ZM":[-14.66,26.4],"ZW":[-18.91,29.93]}};
    function countryFlag(value, registration=false) {
        const code=String(value||'').toUpperCase();
        const shape=countryMeta.flags[code];
        if (!/^[A-Z]{2}$/.test(code) || !shape) return null;
        const node=document.createElement('span');
        node.className='za-country-flag';
        const [width,height,x]=shape;
        node.style.cssText='display:inline-block;vertical-align:middle;flex:none;border-radius:2px;'+
            'width:'+width+'px;height:'+height+'px;background:url("/Files/Assets/css/lang/img/flags.png") no-repeat '+x+'px 0;'+
            (registration?'margin-inline-start:7px;':'margin-inline-end:7px;');
        let name=code;
        try { name=new Intl.DisplayNames([document.documentElement.lang||'tr'],{type:'region'}).of(code)||code; } catch {}
        node.title=(registration?'Kayıt ülkesi · ':'')+name;
        node.setAttribute('role','img');
        node.setAttribute('aria-label',node.title);
        node.dataset.country=code;
        return node;
    }
    window.ZonelyCountryFlag=countryFlag;
    const panel = document.documentElement;
    const sidebar = select(document, 'panel-sidebar');
    const menu = select(document, 'panel-menu');
    const backdrop = select(document, 'panel-menu-close');
    const groupSelect = select(document, 'panel-group-select');
    const mainNavigation = document.querySelector('.za-topbar');
    const footer = document.querySelector('.za-footer');
    const groupButtons = Array.from(mainNavigation.querySelectorAll('[data-panel-group-choice]'));
    const groups = Array.from(sidebar.querySelectorAll('[data-panel-group]'));
    const groupCrumb = select(document, 'panel-crumb-group');
    const searchDialog = select(document, 'panel-search-dialog');
    const searchInput = select(searchDialog, 'panel-search-input');
    const searchResults = select(searchDialog, 'panel-search-results');
    const searchLinks = groups.flatMap(group => Array.from(group.querySelectorAll('a')));
    const locale = panel.lang || 'tr';
    const panelText = phrase => window.ZonelyPanelLabels?.[phrase] || phrase;
    const number = new Intl.NumberFormat(locale, { maximumFractionDigits: 2 });
    const percent = new Intl.NumberFormat(locale, { style: 'percent', maximumFractionDigits: 2 });
    const requestError = 'İşlem tamamlanamadı. Tekrar deneyin.';
    let main = select(document, 'panel-page');
    let pageRequest = new AbortController();
    let navigation;
    let restorePage;
    let productFlash = '';

    function element(tag, name, value) {
        const node = document.createElement(tag);
        if (name) node.className = name;
        if (value != null) node.textContent = String(value);
        return node;
    }

    function stored(key, fallback) {
        try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch { return fallback; }
    }

    function store(key, value) {
        try { localStorage.setItem(key, JSON.stringify(value)); } catch {}
    }

    function titled(node, label) {
        node.dataset.tip = label;
        return node;
    }

    function installTooltips() {
        const tip = element('div', 'za-tooltip');
        tip.id = 'za-tooltip';
        tip.role = 'tooltip';
        tip.hidden = true;
        document.body.append(tip);
        let target;
        let description;

        function close() {
            if (!target) return;
            if (description) target.setAttribute('aria-describedby', description);
            else target.removeAttribute('aria-describedby');
            target = null;
            tip.hidden = true;
        }

        function open(next) {
            if (!next?.dataset.tip || next === target) return;
            close();
            target = next;
            description = target.getAttribute('aria-describedby');
            target.setAttribute('aria-describedby', [description, tip.id].filter(Boolean).join(' '));
            tip.textContent = target.dataset.tip;
            tip.hidden = false;
            const rect = target.getBoundingClientRect();
            const top = rect.top - tip.offsetHeight - 7;
            tip.style.left = Math.max(8, Math.min(innerWidth - tip.offsetWidth - 8, rect.left + (rect.width - tip.offsetWidth) / 2)) + 'px';
            tip.style.top = (top > 8 ? top : Math.min(innerHeight - tip.offsetHeight - 8, rect.bottom + 7)) + 'px';
        }

        document.addEventListener('pointerover', event => {
            if (event.pointerType !== 'touch') open(event.target.closest('[data-tip]'));
        });
        document.addEventListener('pointerout', event => {
            if (target?.contains(event.target) && !target.contains(event.relatedTarget) && !target.matches(':focus-visible')) close();
        });
        document.addEventListener('focusin', event => {
            const next = event.target.closest('[data-tip]');
            if (next) open(next);
            else close();
        });
        document.addEventListener('focusout', event => { if (target?.contains(event.target)) close(); });
        document.addEventListener('pointerdown', event => {
            if (event.pointerType === 'touch') open(event.target.closest('[data-tip]'));
            if (target && !target.contains(event.target)) close();
        });
        document.addEventListener('keydown', event => { if (event.key === 'Escape') close(); });
        window.addEventListener('scroll', close, { passive: true });
        window.addEventListener('resize', close);
        return close;
    }
    const closeTooltip = installTooltips();
    let noticeTimer;
    function notify(message, tone) {
        const notice = select(document, 'panel-notice');
        notice.dataset.tone = tone;
        select(notice, 'panel-notice-text').textContent = message;
        notice.hidden = false;
        clearTimeout(noticeTimer);
        noticeTimer = setTimeout(() => { notice.hidden = true; }, tone === 'error' ? 6500 : 3500);
    }
    select(document, 'panel-notice-close').addEventListener('click', () => {
        clearTimeout(noticeTimer);
        select(document, 'panel-notice').hidden = true;
    });

    function status(element, message, tone = '') {
        element.textContent = message;
        element.dataset.tone = tone;
        if (message && (tone === 'success' || tone === 'error') && element.matches('[data-product-status], [data-product-save-status]')) {
            notify(message, tone);
        }
    }

    async function json(url, options = {}) {
        const response = await fetch(url, options);
        const data = await response.json().catch(() => null);
        if (!response.ok || !data || data.status === 'error' || data.success === false) {
            throw new Error(data?.message || requestError);
        }
        return data;
    }

    function showMenu(open) {
        sidebar.toggleAttribute('data-open', open);
        backdrop.hidden = !open;
        menu.setAttribute('aria-expanded', String(open));
    }

    let dockFrame = 0;
    let dockLift = 0;

    function syncCompactDock() {
        dockFrame = 0;
        let lift = 0;
        if (panel.dataset.panelNavigation === 'rail-compact') {
            const rect = footer.getBoundingClientRect();
            lift = Math.round(Math.max(0, Math.min(rect.height, window.innerHeight - rect.top)));
        }
        if (lift === dockLift) return;
        dockLift = lift;
        panel.style.setProperty('--za-dock-lift', lift + 'px');
    }

    function queueCompactDock() {
        if (!dockFrame && (panel.dataset.panelNavigation === 'rail-compact' || dockLift)) {
            dockFrame = requestAnimationFrame(syncCompactDock);
        }
    }

    window.addEventListener('scroll', queueCompactDock, { passive: true });
    window.addEventListener('resize', queueCompactDock, { passive: true });
    if (window.ResizeObserver) new ResizeObserver(queueCompactDock).observe(footer);

    function keepDockSelectionVisible(choice) {
        if (panel.dataset.panelNavigation !== 'rail-compact' || !choice) return;
        const linkRect = choice.getBoundingClientRect();
        const dockRect = mainNavigation.getBoundingClientRect();
        if (linkRect.left < dockRect.left + 6) {
            mainNavigation.scrollBy({ left: linkRect.left - dockRect.left - 6 });
        } else if (linkRect.right > dockRect.right - 6) {
            mainNavigation.scrollBy({ left: linkRect.right - dockRect.right + 6 });
        }
    }

    function showGroup(name) {
        groupSelect.value = name;
        for (const group of groups) group.hidden = group.dataset.panelGroup !== name;
        for (const choice of groupButtons) {
            choice.setAttribute('aria-expanded', String(choice.dataset.panelGroupChoice === name));
        }
        keepDockSelectionVisible(mainNavigation.querySelector('[aria-expanded="true"], [aria-current="page"]'));
    }

    function updateTitle() {
        document.body.dataset.panelLayout = main.dataset.panelPage;
        for (const link of mainNavigation.querySelectorAll('[data-panel-top-group]')) {
            if (link.dataset.panelTopGroup === main.dataset.group) link.setAttribute('aria-current', 'page');
            else link.removeAttribute('aria-current');
        }
        showGroup(sidebar.hasAttribute('data-desktop-open') ? groupSelect.value : main.dataset.group);
        queueCompactDock();
        const group = groupButtons.find(button => button.dataset.panelGroupChoice === main.dataset.group);
        groupCrumb.hidden = !group;
        groupCrumb.textContent = group?.textContent.trim() ?? '';
        select(document, 'panel-title').textContent = main.dataset.breadcrumb;
        document.title = main.dataset.title;
        sidebar.querySelectorAll('a[data-panel-link]').forEach(link => {
            const active = link.pathname === (main.dataset.parentPath || main.dataset.path);
            link.classList.toggle('active', active);
            if (active) link.setAttribute('aria-current', 'page');
            else link.removeAttribute('aria-current');
        });
    }

    function mountMailSidebar(signal) {
        const group = sidebar.querySelector('[data-panel-group="mail"]');
        const connected = main.querySelector('#googleMailConnected');
        const mailMenu = connected?.querySelector('.gm-sidebar');
        const pageLink = group?.querySelector('a');
        if (!mailMenu || !pageLink) return;

        const layout = mailMenu.parentElement;
        const settings = mailMenu.querySelector('[data-panel-mail-settings]');
        const mailboxItems = Array.from(settings.parentElement.children).filter(item => item !== settings);
        settings.hidden = false;
        const bulkButton = mailMenu.querySelector('#googleMailBulkOpenNavBtn');
        const bulkPath = '/admin/mail/bulk';
        const mailPath = '/admin/mail';
        const settingsPath = '/admin/mail/settings';
        const currentPath = main.dataset.path.replace(/\/$/, '');
        const bulkView = currentPath === bulkPath;
        const settingsView = currentPath === settingsPath;
        const openSettingsButton = settings.querySelector('button');
        const tabs = new Map(Array.from(mailMenu.querySelectorAll('[data-bs-target]'), button => [
            button.dataset.bsTarget.replace(/^#googleMail|Pane$/g, '').toLowerCase(), button
        ]));
        const requestedTab = new URLSearchParams(location.search).get('mailbox');
        const navigateMail = (path, mailbox) => {
            const url = new URL(path, location.origin);
            if (mailbox && mailbox !== 'inbox') url.searchParams.set('mailbox', mailbox);
            void window.zonelyAdminSpaNavigate(url.href);
        };
        let initialTab = bulkView || settingsView ? null : tabs.get(requestedTab);
        let closeBulk;
        let bulkForm;
        if (bulkView) {
            const modal = main.querySelector('#googleMailBulkModal');
            bulkForm = modal.querySelector('#googleMailBulkForm');
            const form = bulkForm;
            closeBulk = form.querySelector('#googleMailBulkCloseBtn');
            form.classList.add('card', 'gm-bulk-page');
            const heading = form.querySelector('.modal-title');
            heading.id = 'googleMailBulkTitle';
            form.setAttribute('aria-labelledby', heading.id);
            form.querySelector('.modal-header').className = 'card-header';
            form.querySelector('.modal-body').className = 'card-body';
            form.querySelector('.modal-footer').className = 'card-footer d-flex justify-content-between gap-3 flex-wrap';
            form.querySelector('.btn-close').remove();
            closeBulk.removeAttribute('data-bs-dismiss');
            closeBulk.textContent = closeBulk.dataset.backLabel;
            closeBulk.addEventListener('click', () => navigateMail(mailPath), { signal });
            connected.append(form);
            modal.remove();
            bulkButton.classList.add('active');
            bulkButton.setAttribute('aria-current', 'page');
        }
        if (settingsView) {
            const modal = main.querySelector('#googleMailSettingsModal');
            const form = modal.querySelector('#googleMailSettingsForm');
            const close = form.querySelector('.modal-footer [data-bs-dismiss="modal"]');
            form.classList.add('card', 'gm-settings-page');
            const heading = form.querySelector('.modal-title');
            heading.id = 'googleMailSettingsTitle';
            form.setAttribute('aria-labelledby', heading.id);
            form.querySelector('.modal-header').className = 'card-header';
            form.querySelector('.modal-body').className = 'card-body';
            form.querySelector('.modal-footer').className = 'card-footer d-flex justify-content-between gap-3 flex-wrap';
            form.querySelector('.btn-close').remove();
            close.removeAttribute('data-bs-dismiss');
            close.textContent = form.dataset.backLabel;
            close.addEventListener('click', () => navigateMail(mailPath), { signal });
            connected.before(form);
            modal.remove();
            openSettingsButton.classList.add('active');
            openSettingsButton.setAttribute('aria-current', 'page');
        }
        if (bulkView || settingsView) {
            tabs.forEach(button => {
                button.classList.remove('active');
                button.setAttribute('aria-selected', 'false');
            });
        }

        const openSettingsPage = event => {
            event.preventDefault();
            event.stopPropagation();
            showMenu(false);
            if (!settingsView && !closeBulk?.disabled) navigateMail(settingsPath);
        };
        openSettingsButton.addEventListener('click', openSettingsPage, { capture: true, signal });
        main.querySelector('#googleMailEmptySettingsBtn')?.addEventListener('click', openSettingsPage, { capture: true, signal });

        const openBulkPage = event => {
            event.preventDefault();
            event.stopPropagation();
            showMenu(false);
            if (!bulkView) navigateMail(bulkPath);
        };
        bulkButton.addEventListener('click', openBulkPage, { capture: true, signal });
        const composeBulk = main.querySelector('#googleMailOpenBulkBtn');
        composeBulk.addEventListener('click', openBulkPage, { capture: true, signal });
        if (bulkView || settingsView) {
            tabs.forEach((button, mailbox) => button.addEventListener('click', event => {
                event.preventDefault();
                event.stopPropagation();
                if (!closeBulk?.disabled) navigateMail(mailPath, mailbox);
            }, { capture: true, signal }));
        }

        const syncVisibility = () => {
            const disconnected = connected.classList.contains('d-none');
            mailboxItems.forEach(item => { item.hidden = disconnected; });
            pageLink.hidden = true;
            if (bulkForm && !disconnected) {
                const form = bulkForm;
                bulkForm = null;
                window.zonelyBootFroalaEditors?.(form, true);
            }
            if (initialTab && !disconnected) {
                const tab = initialTab;
                initialTab = null;
                queueMicrotask(() => { if (!signal.aborted) tab.click(); });
            }
        };
        syncVisibility();
        group.append(mailMenu);

        const connection = new MutationObserver(syncVisibility);
        connection.observe(connected, { attributes: true, attributeFilter: ['class'] });
        mailMenu.addEventListener('click', event => {
            const button = event.target.closest('.gm-nav-link');
            if (!button || !sidebar.hasAttribute('data-open')) return;
            showMenu(false);
            if (button.hasAttribute('data-bs-target')) menu.focus();
        }, { signal });
        signal.addEventListener('abort', () => {
            connection.disconnect();
            layout.prepend(mailMenu);
            settings.hidden = true;
            mailboxItems.forEach(item => { item.hidden = false; });
            pageLink.hidden = false;
        }, { once: true });
    }

    function mount() {
        restorePage = null;
        updateTitle();
        mountMailSidebar(pageRequest.signal);
        const transferTab = main.querySelector('#dbmTransferTab');
        if (transferTab) {
            transferTab.closest('[role="tablist"]').addEventListener('shown.bs.tab', event => {
                const url = new URL(location.href);
                if (event.target === transferTab) url.hash = 'dbmTransferPane';
                else if (url.hash === '#dbmTransferPane') url.hash = '';
                if (url.href !== location.href) history.replaceState(history.state, '', url);
            }, { signal: pageRequest.signal });
            if (location.hash === '#dbmTransferPane') transferTab.click();
        }
        const dashboard = select(main, 'dashboard');
        const routes = select(main, 'route-manager');
        const settings = select(main, 'panel-save');
        const discount = select(main, 'discount-page');
        const productCatalog = select(main, 'product-catalog');
        const productEditor = select(main, 'product-editor');
        const operationUser = select(main, 'panel-user-field');
        if (operationUser) mountOperationUserSearch(operationUser);
        const creditForm = select(main, 'panel-credit-give');
        if (creditForm) loadCreditOptions(creditForm, pageRequest.signal);
        const orders = select(main, 'orders-list');
        const orderOperation = select(main, 'order-operation');
        if (dashboard) restorePage = mountDashboard(dashboard, pageRequest.signal);
        if (routes) restorePage = mountRoutes(routes, pageRequest.signal);
        if (settings) mountSettings(settings);
        if (discount) mountBulkDiscount(discount, pageRequest.signal);
        if (productCatalog) restorePage = mountProductCatalog(productCatalog, pageRequest.signal);
        if (productEditor) mountProductEditor(productEditor, pageRequest.signal);
        if (orders) restorePage = mountOrders(orders, pageRequest.signal);
        if (orderOperation) {
            if (orderOperation.hasAttribute('data-order-create')) mountOrderCreate(orderOperation, pageRequest.signal);
            mountOrderOperation(orderOperation, pageRequest.signal);
        }
    }

    function mountOrderOperation(form, signal) {
        const submit = form.querySelector('button[type="submit"]');
        const feedback = select(form, 'order-operation-status');
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (submit.disabled) return;
            submit.disabled = true;
            form.setAttribute('data-order-submitting', '');
            status(feedback, '');
            try {
                const body = new FormData(form);
                const endpoint = new URL(form.getAttribute('action'), location.origin);
                if (endpoint.pathname === '/__demo/api') body.set('bootstrapOrders', '1');
                let message = form.dataset.success;
                if (form.dataset.orderOperation === 'transfer') {
                    const response = await fetch(endpoint, { method: 'POST', body, signal });
                    const result = (await response.text()).trim();
                    if (!response.ok || result !== 'success') {
                        throw new Error(JSON.parse(form.dataset.transferErrors)[result] || requestError);
                    }
                } else {
                    message = (await json(endpoint, { method: 'POST', body, signal })).message || message;
                }
                if (signal.aborted) return;
                notify(message, 'success');
                history.replaceState({ zonelyPanel: true }, '', form.dataset.returnUrl);
                await navigate(form.dataset.returnUrl, false);
            } catch (error) {
                if (!signal.aborted) status(feedback, error.message || requestError, 'error');
            } finally {
                form.removeAttribute('data-order-submitting');
                submit.disabled = false;
            }
        });
    }

    function mountOrderCreate(form, signal) {
        const items = select(form, 'order-items');
        const template = select(form, 'order-item-template');
        const priceStatus = select(form, 'order-prices');
        const retry = select(form, 'order-options-retry');
        const add = select(form, 'order-add-item');
        const submit = form.querySelector('button[type="submit"]');
        const user = form.elements.namedItem('user');
        const total = form.elements.namedItem('order_total');
        const priceRequests = new Map();
        let products = [];
        let index = 0;
        let manualTotal = false;
        const selects = mountProductSelects(form, signal, pickerChanged);

        function syncTotals() {
            let cents = 0;
            for (const row of items.children) {
                const quantity = Number(select(row, 'order-item-quantity').value) || 0;
                const unit = Math.round((Number(select(row, 'order-unit-price').value) || 0) * 100);
                const line = Math.max(0, quantity) * Math.max(0, unit);
                select(row, 'order-line-total').value = (line / 100).toFixed(2);
                cents += line;
                select(row, 'order-remove-item').disabled = items.children.length < 2;
            }
            if (!manualTotal) total.value = (cents / 100).toFixed(2);
            submit.disabled = !products.length || priceRequests.size > 0 || form.hasAttribute('data-order-submitting');
        }

        async function refreshPrice(picker) {
            const row = picker.closest('[data-order-item]');
            const field = select(row, 'order-unit-price');
            const option = picker.selectedOptions[0];
            priceRequests.get(row)?.abort();
            priceRequests.delete(row);
            field.value = (Number(option?.dataset.price) || 0).toFixed(2);
            field.readOnly = false;
            field.removeAttribute('title');
            if (!picker.value) {
                syncTotals();
                return;
            }
            const [id, order] = picker.value.split(':');
            const url = new URL(form.dataset.priceUrl, location.origin);
            url.searchParams.set('product_id', id);
            url.searchParams.set('user_id', user.value || '0');
            if (order !== undefined || option.dataset.order) url.searchParams.set('order', order ?? option.dataset.order);
            const pending = new AbortController();
            priceRequests.set(row, pending);
            field.readOnly = true;
            status(priceStatus, '');
            syncTotals();
            try {
                const response = await json(url, { signal: pending.signal });
                if (pending.signal.aborted || signal.aborted) return;
                const amount = Number(response.data?.unit_price);
                if (!Number.isFinite(amount) || amount < 0) throw new Error(requestError);
                field.value = amount.toFixed(2);
                field.title = response.data.price_source_label || '';
            } catch (error) {
                if (!pending.signal.aborted && !signal.aborted) status(priceStatus, form.dataset.priceFallback, 'error');
            } finally {
                if (priceRequests.get(row) === pending) {
                    priceRequests.delete(row);
                    field.readOnly = false;
                    syncTotals();
                }
            }
        }

        function pickerChanged(field) {
            if (field === user) items.querySelectorAll('[data-order-item-product]').forEach(picker => { if (picker.value) refreshPrice(picker); });
            else if (field.matches('[data-order-item-product]')) refreshPrice(field);
        }

        function addItem() {
            const row = template.content.firstElementChild.cloneNode(true);
            const picker = select(row, 'order-item-product');
            const prefix = 'items[' + index++ + ']';
            picker.name = prefix + '[product_id]';
            select(row, 'order-item-quantity').name = prefix + '[quantity]';
            select(row, 'order-unit-price').name = prefix + '[unit_price]';
            picker.append(...products.map(product => {
                const option = new Option(product.label, product.value);
                option.dataset.order = product.order;
                option.dataset.price = product.price;
                return option;
            }));
            items.append(row);
            selects.observe(row);
            syncTotals();
            return picker;
        }

        async function loadProducts() {
            add.disabled = true;
            retry.hidden = true;
            try {
                const data = await json(form.dataset.optionsUrl, { signal });
                if (signal.aborted) return;
                const markup = document.createElement('template');
                markup.innerHTML = String(data.data?.products_html ?? '');
                products = [...markup.content.querySelectorAll('option')]
                    .filter(option => /^[1-9]\d*(?::\d+)?$/.test(option.value))
                    .map(option => ({ value: option.value, label: option.textContent.trim(),
                        order: option.dataset.order ?? '', price: option.dataset.price ?? 0 }));
                if (!products.length) throw new Error(requestError);
                status(priceStatus, '');
                add.disabled = false;
                addItem();
            } catch (error) {
                if (signal.aborted) return;
                retry.hidden = false;
                status(priceStatus, error.message || requestError, 'error');
            }
        }

        add.addEventListener('click', () => addItem().focus());
        retry.addEventListener('click', loadProducts);
        form.addEventListener('change', event => {
            if (!event.target.classList.contains('select2-hidden-accessible')) pickerChanged(event.target);
        });
        form.addEventListener('input', event => {
            if (event.target === total) manualTotal = total.value !== '';
            syncTotals();
        });
        items.addEventListener('click', event => {
            const button = event.target.closest('[data-order-remove-item]');
            if (!button || items.children.length < 2) return;
            const row = button.closest('[data-order-item]');
            priceRequests.get(row)?.abort();
            priceRequests.delete(row);
            selects.dispose(row);
            row.remove();
            syncTotals();
        });
        signal.addEventListener('abort', () => {
            priceRequests.forEach(pending => pending.abort());
            priceRequests.clear();
        }, { once: true });
        loadProducts();
    }

    function mountOrders(root, signal) {
        const search = select(root, 'orders-search');
        const size = select(root, 'orders-size');
        const feedback = select(root, 'orders-feedback');
        const retry = select(root, 'orders-retry');
        const tbody = select(root, 'orders-rows');
        const prev = select(root, 'orders-prev');
        const next = select(root, 'orders-next');
        const selectAll = select(root, 'orders-select-all');
        const removeSelected = select(root, 'orders-delete');
        const reorder = select(root, 'orders-reorder');
        const create = select(root, 'orders-create');
        const labels = JSON.parse(root.dataset.actionLabels);
        const columns = [...root.querySelectorAll('th[data-order-column]')];
        const columnSettings = root.querySelector('.za-orders-columns');
        const columnInputs = [...columnSettings.querySelectorAll('input[type="checkbox"]')];
        const savedColumns = stored('zonely-admin-order-hidden-columns', []);
        const hidden = new Set(Array.isArray(savedColumns) ? savedColumns.filter(key =>
            columnInputs.some(input => input.value === key)) : []);
        columnInputs.forEach(input => { input.checked = !hidden.has(input.value); });
        columns.forEach(heading => { heading.hidden = hidden.has(heading.dataset.orderColumn); });
        const markup = document.createElement('template');
        let page = 1;
        let request;
        let debounce;
        let draw = 0;
        let originalOrder = [];
        let draggedRow;

        function orderUrl(operation, id, ids = []) {
            const url = listLocation();
            if (operation) url.searchParams.set('islem', operation);
            if (id) url.searchParams.set('siparis', id);
            if (ids.length) url.searchParams.set('kayitlar', ids.join(','));
            return url.href;
        }

        function actions(row, id) {
            const detailId = Number(row.order_view_id ?? row.orderViewId ?? row.licenseID ?? row.lisansID ?? id);
            const block = element('div', 'za-order-actions');
            const trigger = element('button', 'btn za-product-menu-toggle', '⋯');
            const menu = element('div', 'za-product-menu');
            menu.id = 'za-order-actions-' + id;
            menu.setAttribute('popover', 'auto');
            trigger.type = 'button';
            trigger.setAttribute('aria-label', labels.menu + ' #' + id);
            trigger.setAttribute('aria-controls', menu.id);
            trigger.setAttribute('aria-expanded', 'false');
            trigger.setAttribute('popovertarget', menu.id);
            const link = (label, url) => {
                const item = element('a', 'za-product-menu-item', label);
                item.href = url;
                item.setAttribute('data-panel-link', '');
                item.setAttribute('data-order-detail-link', '');
                menu.append(item);
                return item;
            };
            const details = link(root.dataset.view, orderUrl('', detailId || id));
            details.setAttribute('aria-label', root.dataset.view + ' #' + (detailId || id));
            details.autofocus = true;
            const add = (operation, label = labels[operation]) => link(label, orderUrl(operation, id));
            if (Number(row.is_expired) === 1) add('renew');
            else {
                if (Number(row.can_process) === 1) add('process');
                add('toggle_suspend', Number(row.is_suspended) === 1 ? labels.resume : labels.toggle_suspend);
                add('reset_duration');
                if (Number(row.can_transfer_game) === 1) add('transfer');
                if (Number(row.can_move_product) === 1) add('move');
            }
            menu.addEventListener('toggle', event => {
                const open = event.newState === 'open';
                trigger.setAttribute('aria-expanded', String(open));
                if (!open) return;
                const rect = trigger.getBoundingClientRect();
                const width = menu.offsetWidth;
                const height = menu.offsetHeight;
                menu.style.left = Math.max(8, Math.min(innerWidth - width - 8, rect.right - width)) + 'px';
                menu.style.top = Math.max(8, rect.bottom + height + 8 <= innerHeight ? rect.bottom + 4 : rect.top - height - 4) + 'px';
            });
            menu.addEventListener('keydown', event => {
                const items = [...menu.querySelectorAll('a')];
                const current = items.indexOf(event.target);
                const target = { ArrowDown: (current + 1) % items.length, ArrowUp: (current + items.length - 1) % items.length,
                    Home: 0, End: items.length - 1 }[event.key];
                if (target === undefined) return;
                event.preventDefault();
                items[target].focus();
            });
            block.append(trigger, menu);
            return block;
        }

        const rowIds = () => [...tbody.rows].map(row => Number(row.dataset.orderId));
        function updateSelection() {
            const boxes = [...tbody.querySelectorAll('[data-order-select]')];
            const ids = boxes.filter(box => box.checked).map(box => Number(box.value));
            selectAll.disabled = !boxes.length;
            selectAll.checked = ids.length > 0 && ids.length === boxes.length;
            selectAll.indeterminate = ids.length > 0 && ids.length < boxes.length;
            removeSelected.hidden = !ids.length;
            removeSelected.href = orderUrl('delete', null, ids);
            select(removeSelected, 'orders-selection').textContent = ids.length ? '(' + ids.length + ')' : '';
            const order = rowIds();
            reorder.hidden = order.every((id, index) => id === originalOrder[index]);
            reorder.href = orderUrl('reorder', null, order);
        }

        function parseText(value) {
            markup.innerHTML = String(value ?? '');
            return markup.content;
        }

        function appendImage(parent, source, className) {
            if (!/^(?:https?:\/\/|\/)/i.test(source ?? '')) return;
            let url;
            try { url = new URL(source, location.origin); }
            catch { return; }
            if (!['http:', 'https:'].includes(url.protocol) || url.username || url.password) return;
            const image = element('img', className);
            image.loading = 'lazy';
            image.alt = '';
            image.src = url.href;
            parent.append(image);
        }

        function orderBadge(label, tone) {
            return element('span', 'za-order-badge za-order-' + tone, label);
        }

        function renderRow(row) {
            const id = Number(row.id ?? row.licenseID);
            const tr = element('tr');
            tr.dataset.orderId = id;
            const accountId = Number(row.userid ?? row.user_id ?? row.userID ?? 0);
            const profile = parseText(row.profile_link);
            const account = row.username || row.user_name || row.buyer_username || row.buyer_subname || row.subname ||
                (profile.querySelector('strong, .username, a') || profile).textContent.trim() || (accountId ? '#' + accountId : '–');
            const total = row.priceNumber ?? row.total ?? row.amount ?? row.price;
            const currency = row.currency ?? row.cashName;
            const values = {
                account,
                product: row.product_title || row.productName || row.realProductName || row.product_name || row.name,
                total: row.total_formatted || row.price_formatted || [total, currency].filter(value => value != null && value !== '').join(' '),
                method: row.payment_method || row.paymentMethod,
                renewal: row.renewal_date || row.expiry_at || row.duetdate,
                date: row.tarih || row.created_at,
            };
            for (const heading of columns) {
                const key = heading.dataset.orderColumn;
                const cell = element('td');
                cell.dataset.orderColumn = key;
                cell.dataset.label = heading.textContent.trim();
                cell.hidden = hidden.has(key);
                if (key === 'select' && Number.isSafeInteger(id) && id > 0) {
                    const box = element('input', 'form-check-input');
                    box.type = 'checkbox';
                    box.value = id;
                    box.setAttribute('data-order-select', '');
                    box.setAttribute('aria-label', labels.select + ' #' + id);
                    const grip = element('button', 'btn btn-sm za-button-neutral za-order-grip', '⠿');
                    grip.type = 'button';
                    grip.draggable = true;
                    grip.setAttribute('data-order-grip', '');
                    grip.setAttribute('aria-label', labels.sort + ' #' + id);
                    grip.setAttribute('aria-keyshortcuts', 'Alt+ArrowUp Alt+ArrowDown');
                    cell.append(box, grip);
                } else if (key === 'avatar') {
                    const avatar = element('div', 'za-order-avatar');
                    appendImage(avatar, row.avatar, 'za-order-avatar-image');
                    appendImage(avatar, parseText(row.frameExecutor).querySelector('img')?.getAttribute('data-src'), 'za-order-avatar-frame');
                    avatar.append(element('span', 'za-order-number', '#' + id));
                    cell.append(avatar);
                } else if (key === 'status') {
                    const badge = parseText(row.status_badge ?? row.status);
                    const cls = badge.firstElementChild?.className ?? '';
                    const tone = cls.match(/badge-(?:light-)?(danger|warning|success|info|primary)\b/)?.[1] ?? 'neutral';
                    cell.append(orderBadge(badge.textContent.trim() || '–', tone));
                } else if (key === 'delivery' && Number(row.is_smm_order) === 1) {
                    if (row.service_type === 'provider' || (Number(row.provider_id) > 0 && row.provider_service_id)) {
                        const progress = element('progress', 'za-order-progress');
                        progress.max = 100;
                        progress.value = Math.max(0, Math.min(100, Number(row.smm_progress_percent) || 0));
                        progress.setAttribute('aria-label', root.dataset.provider);
                        cell.append(orderBadge(root.dataset.provider, 'primary'), progress, progress.value + '%');
                    } else {
                        const delivery = Number(row.manual_delivery_status);
                        cell.append(delivery === 1 ? orderBadge(root.dataset.manualDone, 'success') :
                            delivery === 2 ? orderBadge(root.dataset.manualCanceled, 'danger') :
                                orderBadge(root.dataset.manualWaiting, 'warning'));
                    }
                } else if (key === 'product') {
                    const product = element('div', 'za-order-product', values.product || '–');
                    if (row.purchase_options_text) product.title = row.purchase_options_text;
                    const variants = Number(row.purchase_variants_count);
                    const extras = Number(row.purchase_extras_count);
                    if (variants || extras) {
                        const badges = element('div', 'za-order-options');
                        if (variants) badges.append(orderBadge(variants + ' ' + root.dataset.variant, 'primary'));
                        if (extras) badges.append(orderBadge(extras + ' ' + root.dataset.extra, 'info'));
                        product.append(badges);
                    }
                    cell.append(product);
                } else if (key === 'actions') {
                    if (Number.isSafeInteger(id) && id > 0) cell.append(actions(row, id));
                } else cell.textContent = values[key] || '–';
                tr.append(cell);
            }
            return tr;
        }

        async function load() {
            request?.abort();
            const current = new AbortController();
            request = current;
            const limit = Number(size.value);
            const offset = (page - 1) * limit;
            create.href = orderUrl('ekle');
            const url = new URL(root.dataset.listUrl, location.origin);
            url.searchParams.set('start', offset);
            url.searchParams.set('length', limit);
            url.searchParams.set('search', search.value.trim());
            url.searchParams.set('draw', ++draw);
            status(feedback, root.dataset.loading);
            retry.hidden = true;
            prev.disabled = next.disabled = true;
            root.setAttribute('aria-busy', 'true');
            try {
                const data = await json(url, { signal: current.signal });
                if (current.signal.aborted || signal.aborted) return;
                if (!Array.isArray(data.data)) throw new Error(requestError);
                const total = Math.max(0, Number(data.recordsFiltered ?? data.recordsTotal) || 0);
                const last = Math.max(1, Math.ceil(total / limit));
                if (page > last) {
                    page = last;
                    history.replaceState(history.state, '', listLocation());
                    return load();
                }
                tbody.replaceChildren(...data.data.map(renderRow));
                originalOrder = rowIds();
                updateSelection();
                prev.disabled = page <= 1;
                next.disabled = page >= last;
                select(root, 'orders-page').textContent = number.format(page);
                select(root, 'orders-count').textContent = (total ? number.format(offset + 1) + '–' +
                    number.format(Math.min(total, offset + data.data.length)) + ' / ' : '') + number.format(total) + ' ' + root.dataset.records;
                status(feedback, data.data.length ? '' : root.dataset.empty);
            } catch (error) {
                if (current.signal.aborted || signal.aborted) return;
                status(feedback, error.message || requestError, 'error');
                retry.hidden = false;
            } finally {
                if (request === current) root.removeAttribute('aria-busy');
            }
        }

        function listLocation() {
            const url = new URL(location.href);
            const query = search.value.trim();
            if (query) url.searchParams.set('aranan', query);
            else url.searchParams.delete('aranan');
            if (page > 1) url.searchParams.set('sayfa', page);
            else url.searchParams.delete('sayfa');
            if (size.value !== '10') url.searchParams.set('adet', size.value);
            else url.searchParams.delete('adet');
            return url;
        }

        function moveTo(value, historyMethod = 'pushState') {
            clearTimeout(debounce);
            page = value;
            history[historyMethod](history.state, '', listLocation());
            load();
        }

        function restore(url) {
            clearTimeout(debounce);
            search.value = url.searchParams.get('aranan') || '';
            const limit = url.searchParams.get('adet');
            size.value = ['25', '50', '100'].includes(limit) ? limit : '10';
            page = Math.max(1, Math.min(1000000, Number.parseInt(url.searchParams.get('sayfa'), 10) || 1));
            load();
        }

        search.addEventListener('input', () => {
            clearTimeout(debounce);
            debounce = setTimeout(() => moveTo(1, 'replaceState'), 250);
        });
        size.addEventListener('change', () => moveTo(1));
        prev.addEventListener('click', () => moveTo(page - 1));
        next.addEventListener('click', () => moveTo(page + 1));
        retry.addEventListener('click', load);
        tbody.addEventListener('change', event => {
            if (event.target.matches('[data-order-select]')) updateSelection();
        });
        selectAll.addEventListener('change', () => {
            tbody.querySelectorAll('[data-order-select]').forEach(box => { box.checked = selectAll.checked; });
            updateSelection();
        });
        tbody.addEventListener('dragstart', event => {
            const grip = event.target.closest('[data-order-grip]');
            if (!grip) return;
            draggedRow = grip.closest('tr');
            event.dataTransfer.setData('text/plain', draggedRow.dataset.orderId);
            event.dataTransfer.effectAllowed = 'move';
        });
        tbody.addEventListener('dragover', event => {
            if (!draggedRow || event.target.closest('tr') === draggedRow) return;
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
        });
        tbody.addEventListener('drop', event => {
            const target = event.target.closest('tr');
            if (!draggedRow || !target || target === draggedRow) return;
            event.preventDefault();
            const rect = target.getBoundingClientRect();
            if (event.clientY > rect.top + rect.height / 2) target.after(draggedRow);
            else target.before(draggedRow);
            updateSelection();
        });
        tbody.addEventListener('dragend', () => { draggedRow = null; });
        tbody.addEventListener('keydown', event => {
            const grip = event.target.closest('[data-order-grip]');
            if (!grip || !event.altKey || !['ArrowUp', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            const row = grip.closest('tr');
            if (event.key === 'ArrowUp') row.previousElementSibling?.before(row);
            else row.nextElementSibling?.after(row);
            grip.focus();
            updateSelection();
        });
        columnSettings.addEventListener('change', event => {
            const input = event.target;
            if (input.checked) hidden.delete(input.value);
            else hidden.add(input.value);
            store('zonely-admin-order-hidden-columns', [...hidden]);
            root.querySelectorAll('[data-order-column]').forEach(cell => {
                cell.hidden = hidden.has(cell.dataset.orderColumn);
            });
        });
        signal.addEventListener('abort', () => {
            clearTimeout(debounce);
            request?.abort();
        }, { once: true });
        restore(new URL(location.href));
        return restore;
    }

    async function navigate(url, push, state = {}) {
        navigation?.abort();
        const controller = new AbortController();
        navigation = controller;
        window.NProgress?.start();
        showMenu(false);
        try {
            const response = await fetch(url, { headers: { 'X-Zonely-Panel': '1' }, signal: controller.signal });
            if (!response.ok || response.headers.get('X-Zonely-Panel') !== 'bootstrap') throw new Error();
            const html = new DOMParser().parseFromString(await response.text(), 'text/html');
            const next = select(html, 'panel-page');
            if (!next || next.dataset.path !== new URL(url, location.origin).pathname) throw new Error();
            if (next.dataset.panelPage === 'bulk-discount' && !window.ZonelyDatePicker) throw new Error();
            if (['/admin/shop/coupons', '/admin/supports/quick-answers'].includes(next.dataset.parentPath) && !window.jQuery?.fn.DataTable) throw new Error();
            if (controller.signal.aborted) return;
            closeTooltip();
            if (searchDialog.open) searchDialog.close();
            main.querySelectorAll('dialog[open]').forEach(dialog => dialog.close());
            pageRequest.abort();
            pageRequest = new AbortController();
            sidebar.removeAttribute('data-desktop-open');
            main.replaceWith(next);
            main = next;
            if (push) history.pushState({ ...state, zonelyPanel: true }, '', url);
            mount();
            main.focus({ preventScroll: true });
            window.ZonelyUIComponents?.scroll.reset();
        } catch (error) {
            if (!controller.signal.aborted) location.assign(url);
        } finally {
            if (navigation === controller) window.NProgress?.done();
        }
    }

    function mountProductCatalog(root, signal) {
        const tree = select(root, 'product-tree');
        const table = select(root, 'product-table');
        const heading = select(root, 'product-table-head');
        const rows = select(root, 'product-rows');
        const search = select(root, 'product-search');
        const limit = select(root, 'product-limit');
        const next = select(root, 'product-next');
        const previous = select(root, 'product-prev');
        const notice = select(root, 'product-status');
        const retry = select(root, 'product-retry');
        const list = select(root, 'product-list');
        const confirm = select(root, 'product-confirm');
        const confirmForm = select(root, 'product-confirm-form');
        const confirmStatus = select(root, 'product-confirm-status');
        const confirmButton = confirmForm.querySelector('button[type="submit"]');
        const movePanel = select(root, 'product-move');
        const moveForm = select(root, 'product-move-form');
        const moveTarget = select(moveForm, 'move-target');
        const moveNotice = select(moveForm, 'move-status');
        const moveButton = moveForm.querySelector('button[type="submit"]');
        const bulk = select(root, 'product-delete-selected');
        const selectAll = select(root, 'product-select-all');
        const views = Array.from(root.querySelectorAll('[data-product-view]'));
        const group = select(root, 'product-tree-group');
        const item = select(root, 'product-tree-row');
        const actionTemplate = select(root, 'product-actions-template');
        const productNames = new Map();
        const categoryNames = new Map();
        const categoryViews = select(root, 'category-views');
        const categoryTreeView = select(root, 'category-tree-view');
        const operationCsrf = confirmForm.elements.namedItem('csrf-token').value;
        const saved = history.state?.productCatalog;
        const markup = document.createElement('template');
        const categoryOnly = 'categories';
        let view = views.some(button => button.dataset.productView === saved?.view) ? saved.view :
            (new URL(location.href).searchParams.get('gorunum') === 'kategoriler' ? categoryOnly : 'tree');
        let page = Number.isSafeInteger(saved?.page) && saved.page > 0 ? saved.page : 1;
        if ([10, 25, 50, 100].includes(saved?.limit)) limit.value = String(saved.limit);
        if (typeof saved?.search === 'string') search.value = saved.search;
        let request;
        let catalogue;
        let debounce;
        let draw = 0;
        let menuIndex = 0;
        let openActionMenu;
        let deleteIds = [];
        let operationKind = 'product';
        let moveItem;
        let saving = false;
        let dragItem;
        let dragMark;
        let flash = productFlash;
        productFlash = '';
        const categoryView = () => view === categoryOnly || view === 'categories-table';
        const tableView = () => view === 'table' || view === 'categories-table';

        function remember() {
            history.replaceState({ ...history.state, productCatalog: { view, page, limit: Number(limit.value),
                search: search.value } }, '', location.href);
        }

        function readMarkup(value) {
            markup.innerHTML = String(value ?? '');
            return markup.content;
        }

        function plain(value) {
            const text = String(value ?? '');
            return /[<&]/.test(text) ? readMarkup(text).textContent.trim() : text;
        }

        function safeUrl(value) {
            if (!/^(?:https?:\/\/|\/)/i.test(value ?? '')) return null;
            try {
                const url = new URL(value, location.origin);
                return ['http:', 'https:'].includes(url.protocol) && !url.username && !url.password ? url.href : null;
            } catch { return null; }
        }

        function setPrice(node, value) {
            if (/<span\b/i.test(value ?? '')) {
                const parts = readMarkup(value).querySelectorAll('span');
                if (parts.length === 2 && parts[0].style.textDecoration.includes('line-through')) {
                    node.append(element('s', 'za-muted', parts[0].textContent.trim()),
                        ' ', element('strong', '', parts[1].textContent.trim()));
                    return;
                }
            }
            node.textContent = plain(value);
        }

        function productIdentity(product) {
            const id = Number(product.productid ?? product.id);
            const name = plain(product.productName) || product.name;
            if (Number.isSafeInteger(id) && id > 0) productNames.set(id, name);
            return { id, name };
        }

        function productActions(id, name, kind = 'product') {
            const actions = actionTemplate.content.cloneNode(true);
            for (const link of actions.querySelectorAll('[data-product-open]')) {
                const url = new URL('/admin/shop', location.origin);
                url.searchParams.set('panel', 'bootstrap');
                url.searchParams.set('islem', (kind === 'category' ? 'kategori-' : '') + link.dataset.productOpen);
                url.searchParams.set(kind === 'category' ? 'kategori' : 'urun', String(id));
                link.href = url;
            }
            select(actions, 'product-delete').dataset.productDelete = String(id);
            const toggle = select(actions, 'product-menu-toggle');
            const menu = select(actions, 'product-menu');
            menu.dataset.catalogKind = kind;
            menu.dataset.catalogId = String(id);
            menu.id = 'za-product-actions-' + ++menuIndex;
            toggle.setAttribute('popovertarget', menu.id);
            toggle.setAttribute('aria-controls', menu.id);
            toggle.setAttribute('aria-label', (kind === 'category' ? root.dataset.categoryActions : root.dataset.actions) + ' · ' + name);
            function positionMenu() {
                const rect = toggle.getBoundingClientRect();
                const below = rect.bottom + 5;
                const height = menu.offsetHeight;
                menu.style.top = Math.max(8, below + height > innerHeight - 8 ? rect.top - height - 5 : below) + 'px';
                menu.style.left = Math.max(8, Math.min(innerWidth - 173, rect.right - 165)) + 'px';
            }
            menu.addEventListener('beforetoggle', event => {
                const expanded = event.newState === 'open';
                toggle.setAttribute('aria-expanded', String(expanded));
                if (expanded) {
                    openActionMenu = menu;
                    positionMenu();
                } else if (openActionMenu === menu) openActionMenu = null;
            });
            menu.addEventListener('toggle', () => { if (menu.matches(':popover-open')) positionMenu(); });
            menu.addEventListener('catalog-position', positionMenu);
            return actions;
        }

        function productLine(product) {
            const node = item.content.firstElementChild.cloneNode(true);
            const { id, name } = productIdentity(product);
            node.dataset.catalogRow = 'product';
            node.dataset.catalogId = String(id);
            select(node, 'product-name').textContent = name;
            setPrice(select(node, 'product-price'), product.priceNumber ?? product.price);
            if (productNames.has(id)) select(node, 'product-actions').append(productActions(id, name));
            return node;
        }

        function categoryGroup(category, categoriesOnly, term) {
            const node = group.content.firstElementChild.cloneNode(true);
            const children = select(node, 'product-children');
            select(node, 'product-category-name').textContent = category.name;
            const id = Number(category.id ?? 0);
            node.dataset.catalogRow = 'category';
            node.dataset.catalogId = String(id);
            if (id > 0) {
                categoryNames.set(id, category.name);
                select(node, 'product-actions').append(productActions(id, category.name, 'category'));
            } else select(node, 'catalog-grip').hidden = true;
            for (const child of category.children ?? []) {
                const entry = categoryGroup(child, categoriesOnly, term);
                if (entry) children.append(entry);
            }
            if (!categoriesOnly) {
                for (const product of category.products ?? []) children.append(productLine(product));
            }
            if (term && !children.childElementCount && !category.name.toLocaleLowerCase(locale).includes(term)) return null;
            if (!children.childElementCount) node.classList.add('za-products-leaf');
            return node;
        }

        function renderTree() {
            const categoriesOnly = view === categoryOnly;
            const term = categoriesOnly ? search.value.trim().toLocaleLowerCase(locale) : '';
            const fragment = document.createDocumentFragment();
            for (const category of catalogue.categories) {
                const entry = categoryGroup(category, categoriesOnly, term);
                if (entry) fragment.append(entry);
            }
            if (!categoriesOnly && catalogue.uncategorized?.length) {
                fragment.append(categoryGroup({ name: root.dataset.uncategorized, products: catalogue.uncategorized }, false, ''));
            }
            if (!fragment.childElementCount) fragment.append(element('p', 'za-products-empty',
                categoriesOnly ? root.dataset.emptyCategories : root.dataset.empty));
            tree.replaceChildren(fragment);
        }

        function renderTable(result, categories) {
            const fragment = document.createDocumentFragment();
            for (const product of result.data) {
                const row = element('tr');
                const { id, name } = categories ? { id: Number(product.id), name: plain(product.name) } : productIdentity(product);
                if (categories) categoryNames.set(id, name);
                row.dataset.catalogRow = categories ? 'category' : 'product';
                row.dataset.catalogId = String(id);
                const selectionCell = element('td');
                const actions = element('td', 'text-end');
                if (Number.isSafeInteger(id) && id > 0) {
                    const toggle = element('input', 'form-check-input');
                    toggle.type = 'checkbox';
                    toggle.dataset.productPick = String(id);
                    toggle.setAttribute('aria-label', (categories ? root.dataset.categorySelection : root.dataset.selection) + ' · ' + name);
                    const controls = element('div', 'za-product-pick-cell');
                    const grip = select(item.content, 'catalog-grip').cloneNode(true);
                    controls.append(grip, toggle);
                    selectionCell.append(controls);
                    actions.append(productActions(id, name, categories ? 'category' : 'product'));
                }
                const avatarCell = element('td');
                const avatarUrl = safeUrl(product.avatar) || safeUrl(readMarkup(product.avatar).querySelector('img')?.getAttribute('src'));
                if (avatarUrl) {
                    const avatar = element('img', 'za-products-avatar');
                    avatar.alt = '';
                    avatar.loading = 'lazy';
                    avatar.src = avatarUrl;
                    avatarCell.append(avatar);
                }
                const account = element('td');
                const profile = readMarkup(product.profile_link);
                const profileUrl = safeUrl(profile.querySelector('a')?.getAttribute('href'));
                const username = profile.textContent.trim();
                if (profileUrl) {
                    const link = element('a', '', username);
                    link.href = profileUrl;
                    account.append(link);
                } else account.textContent = username;
                const nameCell = element('th', '', name);
                nameCell.scope = 'row';
                if (categories && Number(product.depth) > 0) nameCell.style.paddingInlineStart = (16 + Math.min(Number(product.depth), 12) * 12) + 'px';
                row.append(selectionCell, avatarCell, account, nameCell);
                if (!categories) {
                    const price = element('td');
                    setPrice(price, product.priceNumber ?? product.price);
                    row.append(element('td', '', plain(product.categories) || root.dataset.uncategorized), price,
                        element('td', '', plain(product.stockNumber ?? product.stock)));
                }
                row.append(element('td', '', plain(categories ? product.created_at : product.tarih)), actions);
                fragment.append(row);
            }
            if (!fragment.childElementCount) {
                const empty = element('td', 'za-products-empty', categories ? root.dataset.emptyCategories : root.dataset.empty);
                empty.colSpan = categories ? 6 : 9;
                const row = element('tr');
                row.append(empty);
                fragment.append(row);
            }
            rows.replaceChildren(fragment);
            const count = Number(result.recordsFiltered) || 0;
            const size = Number(limit.value);
            const start = (page - 1) * size;
            select(root, 'product-page').textContent = String(page);
            select(root, 'product-count').textContent = count ? `${start + 1} - ${Math.min(start + size, count)} / ${count} ${root.dataset.records}` : '';
            previous.disabled = page <= 1;
            next.disabled = start + size >= count;
            syncSelection();
        }

        function selectedIds() {
            return Array.from(rows.querySelectorAll('[data-product-pick]:checked'), input => Number(input.dataset.productPick));
        }

        function syncSelection() {
            const selected = selectedIds().length;
            const total = rows.querySelectorAll('[data-product-pick]').length;
            selectAll.disabled = !total;
            selectAll.checked = total > 0 && total === selected;
            selectAll.indeterminate = selected > 0 && selected < total;
            bulk.hidden = !tableView() || !selected;
            select(root, 'product-selection-count').textContent = String(selected);
        }

        async function load() {
            clearTimeout(debounce);
            request?.abort();
            const controller = new AbortController();
            request = controller;
            const readingTable = tableView();
            const categories = categoryView();
            tree.hidden = readingTable;
            table.hidden = !readingTable;
            heading.hidden = view === 'tree';
            categoryViews.hidden = !categories;
            categoryTreeView.setAttribute('aria-pressed', String(view === categoryOnly));
            for (const button of views) {
                const selected = button.dataset.productView === view || categories && (
                    button.closest('.za-products-toolbar') && button.dataset.productView === 'table' ||
                    button.dataset.productView === categoryOnly);
                button.setAttribute('aria-pressed', String(Boolean(selected)));
            }
            for (const column of table.querySelectorAll('[data-category-column], [data-product-column]')) {
                column.hidden = column.hasAttribute('data-category-column') !== categories;
            }
            retry.hidden = true;
            remember();
            if (!readingTable && catalogue) {
                renderTree();
                status(notice, flash, flash ? 'success' : '');
                flash = '';
                return;
            }
            status(notice, root.dataset.loading);
            if (readingTable) {
                rows.replaceChildren();
                syncSelection();
                previous.disabled = true;
                next.disabled = true;
            }
            const url = new URL(readingTable ? (categories ? root.dataset.categoryTableUrl : root.dataset.tableUrl) : root.dataset.treeUrl, location.origin);
            if (readingTable) {
                url.searchParams.set('draw', String(++draw));
                url.searchParams.set('start', String((page - 1) * Number(limit.value)));
                url.searchParams.set('length', limit.value);
                url.searchParams.set('search', search.value.trim());
            }
            try {
                const result = await json(url, { signal: controller.signal });
                if (controller.signal.aborted) return;
                if (readingTable) {
                    if (!Array.isArray(result.data)) throw new Error(requestError);
                    const lastPage = Math.max(1, Math.ceil(Number(result.recordsFiltered || 0) / Number(limit.value)));
                    if (page > lastPage) {
                        page = lastPage;
                        load();
                        return;
                    }
                    renderTable(result, categories);
                } else {
                    if (!Array.isArray(result.categories)) throw new Error(requestError);
                    catalogue = result;
                    renderTree();
                }
                status(notice, flash, flash ? 'success' : '');
                flash = '';
            } catch (error) {
                if (controller.signal.aborted) return;
                status(notice, error.message, 'error');
                retry.hidden = false;
            }
        }

        function catalogEntries(data) {
            const products = [];
            const categories = [];
            function visit(nodes, parent, depth) {
                for (const category of nodes) {
                    const id = Number(category.id);
                    categories.push({ id, parent, depth, rowOrder: category.row_order, name: category.name });
                    for (const product of category.products ?? []) {
                        products.push({ ...productIdentity(product), parent: id, rowOrder: product.row_order });
                    }
                    visit(category.children ?? [], id, depth + 1);
                }
            }
            visit(data.categories, 0, 0);
            for (const product of data.uncategorized ?? []) {
                products.push({ ...productIdentity(product), parent: 0, rowOrder: product.row_order });
            }
            for (const category of categories) categoryNames.set(category.id, category.name);
            return { product: products, category: categories };
        }

        async function getCatalogue(readSignal = signal) {
            if (catalogue) return catalogue;
            const result = await json(root.dataset.treeUrl, { signal: readSignal });
            if (!Array.isArray(result.categories)) throw new Error(requestError);
            if (!readSignal.aborted && !signal.aborted) catalogue = result;
            return result;
        }

        function operationBody(fields, url) {
            const body = new FormData();
            if (new URL(url, location.origin).pathname === '/__demo/api') body.set('bootstrapProducts', '1');
            body.set('csrf-token', operationCsrf);
            for (const [key, value] of Object.entries(fields)) {
                if (Array.isArray(value)) value.forEach(id => body.append(key + '[]', String(id)));
                else body.set(key, String(value));
            }
            return body;
        }

        function openOperation(mode, kind, ids) {
            if (!ids.length) return;
            const url = new URL(location.href);
            url.searchParams.set('islem', mode);
            url.searchParams.set(kind === 'category' ? 'kategori' : 'urun', ids.join(','));
            remember();
            history.pushState({ ...history.state, panelEditor: true }, '', url);
            restore(url);
        }

        function leaveOperation() {
            if (history.state?.panelEditor) {
                history.back();
                return;
            }
            const url = new URL(location.href);
            url.searchParams.delete('islem');
            url.searchParams.delete('urun');
            url.searchParams.delete('kategori');
            history.replaceState(history.state, '', url);
            restore(url);
        }

        async function restore(url = new URL(location.href)) {
            const mode = url.searchParams.get('islem');
            if (mode !== 'sil' && mode !== 'tasima') {
                confirm.hidden = true;
                movePanel.hidden = true;
                list.hidden = false;
                load();
                return;
            }
            clearTimeout(debounce);
            request?.abort();
            const controller = new AbortController();
            request = controller;
            const kind = url.searchParams.has('kategori') ? 'category' : 'product';
            operationKind = kind;
            const ids = (url.searchParams.get(kind === 'category' ? 'kategori' : 'urun') ?? '').split(',').map(Number);
            const moving = mode === 'tasima';
            const valid = ids.length <= (moving ? 1 : 100) && ids.every(id => Number.isSafeInteger(id) && id > 0);
            deleteIds = valid ? Array.from(new Set(ids)) : [];
            moveItem = null;
            list.hidden = true;
            confirm.hidden = moving;
            movePanel.hidden = !moving;
            confirmButton.disabled = true;
            moveButton.disabled = true;
            const names = select(confirm, 'product-confirm-items');
            const destinationTitle = select(movePanel, 'product-move-title');
            const confirmTitle = select(confirm, 'product-confirm-title');
            confirmTitle.textContent = confirmTitle.dataset[kind + 'Title'];
            destinationTitle.textContent = destinationTitle.dataset[kind + 'Title'];
            names.replaceChildren();
            status(confirmStatus, '');
            status(moveNotice, '');
            select(movePanel, 'move-subject').textContent = '';
            moveTarget.replaceChildren();
            select(moving ? movePanel : confirm, 'product-return').focus({ preventScroll: true });
            window.scrollTo(0, 0);
            const namesById = kind === 'category' ? categoryNames : productNames;
            const feedback = moving ? moveNotice : confirmStatus;
            try {
                let entries;
                if (valid && (moving || deleteIds.some(id => !namesById.has(id)))) {
                    const result = await getCatalogue(controller.signal);
                    if (controller.signal.aborted) return;
                    entries = catalogEntries(result);
                }
                if (!deleteIds.length || deleteIds.some(id => !namesById.has(id))) {
                    status(feedback, root.dataset.missing, 'error');
                    return;
                }
                if (moving) {
                    moveItem = entries[kind].find(entry => entry.id === deleteIds[0]);
                    if (!moveItem) throw new Error(root.dataset.missing);
                    select(movePanel, 'move-subject').textContent = moveItem.name;
                    const parents = new Map(entries.category.map(category => [category.id, category.parent]));
                    const permitted = entries.category.filter(category => kind !== 'category' ||
                        !isDescendant(parents, category.id, moveItem.id));
                    moveTarget.replaceChildren(new Option(kind === 'category' ? root.dataset.categoryEmpty : root.dataset.uncategorized, '0'),
                        ...permitted.map(category => new Option('– '.repeat(category.depth) + category.name, String(category.id))));
                    moveTarget.value = String(moveItem.parent);
                } else {
                    names.replaceChildren(...deleteIds.map(id => element('li', '', namesById.get(id))));
                    confirmButton.disabled = saving;
                }
            } catch (error) {
                if (!controller.signal.aborted) status(feedback, error.message, 'error');
            }
        }

        function isDescendant(parents, child, ancestor) {
            const seen = new Set();
            while (child && !seen.has(child)) {
                if (child === ancestor) return true;
                seen.add(child);
                child = parents.get(child);
            }
            return false;
        }

        async function writeMove(kind, row, target) {
            if (row.parent === target) return false;
            const url = kind === 'category' ? root.dataset.categoryMoveUrl : root.dataset.productMoveUrl;
            const fields = kind === 'category' ? { child_id: row.id, parent_id: target } :
                { product_id: row.id, category_id: target };
            await json(url, { method: 'POST', body: operationBody(fields, url) });
            return true;
        }

        async function orderRow(kind, id, direction, relativeId = 0) {
            if (saving) return;
            saving = true;
            try {
                const siblingsOf = catalogEntries(await getCatalogue())[kind];
                if (signal.aborted) return;
                const row = siblingsOf.find(entry => entry.id === id);
                if (!row) throw new Error(root.dataset.missing);
                const siblings = siblingsOf.filter(entry => entry.parent === row.parent);
                const index = siblings.findIndex(entry => entry.id === id);
                const relative = relativeId ? siblings.findIndex(entry => entry.id === relativeId) : index + direction;
                if (relative < 0 || relative >= siblings.length || relative === index) return;
                siblings.splice(index, 1);
                siblings.splice(relative, 0, row);
                const currentOrder = siblingsOf.slice().sort((a, b) =>
                    (a.rowOrder == null ? Infinity : Number(a.rowOrder)) - (b.rowOrder == null ? Infinity : Number(b.rowOrder)) || b.id - a.id);
                let nextSibling = 0;
                const reorderedIds = currentOrder.map(entry => entry.parent === row.parent ? siblings[nextSibling++].id : entry.id);
                const url = kind === 'category' ? root.dataset.categoryOrderUrl : root.dataset.productOrderUrl;
                await json(url, { method: 'POST', body: operationBody({ reorderedIds }, url) });
                if (signal.aborted) return;
                catalogue = null;
                flash = root.dataset.ordered;
                await load();
            } catch (error) {
                if (!signal.aborted) status(notice, error.message, 'error');
            } finally {
                saving = false;
            }
        }

        function clearDrag() {
            if (dragMark) dragMark.removeAttribute('data-drop-hover');
            dragMark = null;
            dragItem = null;
        }

        list.addEventListener('dragstart', event => {
            const grip = event.target.closest('[data-catalog-grip]');
            const row = grip?.closest('[data-catalog-row]');
            if (!row || saving) {
                if (grip) event.preventDefault();
                return;
            }
            dragItem = { kind: row.dataset.catalogRow, id: Number(row.dataset.catalogId) };
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', String(dragItem.id));
        });
        list.addEventListener('dragover', event => {
            const target = event.target.closest('[data-catalog-row]');
            if (!dragItem || !target || Number(target.dataset.catalogId) === dragItem.id &&
                target.dataset.catalogRow === dragItem.kind) return;
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
            if (target === dragMark) return;
            dragMark?.removeAttribute('data-drop-hover');
            dragMark = target;
            dragMark.setAttribute('data-drop-hover', '');
        });
        list.addEventListener('dragend', clearDrag);
        list.addEventListener('drop', async event => {
            const target = event.target.closest('[data-catalog-row]');
            if (!dragItem || !target || saving) return;
            event.preventDefault();
            const { kind, id } = dragItem;
            const targetKind = target.dataset.catalogRow;
            const targetId = Number(target.dataset.catalogId);
            const rect = (target.querySelector(':scope > summary') || target).getBoundingClientRect();
            const nesting = kind === 'category' && targetKind === 'category' &&
                event.clientY >= rect.top + rect.height * 0.28 && event.clientY <= rect.bottom - rect.height * 0.28;
            clearDrag();
            if (kind === targetKind && id === targetId) return;
            const entries = catalogEntries(await getCatalogue().catch(error => {
                if (!signal.aborted) status(notice, error.message, 'error');
                return { categories: [] };
            }));
            if (signal.aborted) return;
            const row = entries[kind].find(item => item.id === id);
            const destination = entries[targetKind].find(item => item.id === targetId);
            if (!row || (targetId !== 0 && !destination)) return;
            if (!nesting && kind === targetKind && destination && row.parent === destination.parent) {
                orderRow(kind, id, 0, targetId);
                return;
            }
            const nextParent = targetKind === 'category' && (kind === 'product' || nesting)
                ? targetId : (destination?.parent ?? 0);
            const parents = new Map(entries.category.map(category => [category.id, category.parent]));
            if (kind === 'category' && isDescendant(parents, nextParent, row.id)) {
                status(notice, root.dataset.categoryCycle, 'error');
                return;
            }
            if (saving) return;
            saving = true;
            try {
                if (await writeMove(kind, row, nextParent) && !signal.aborted) {
                    catalogue = null;
                    flash = root.dataset.moved;
                    await load();
                }
            } catch (error) {
                if (!signal.aborted) status(notice, error.message, 'error');
            } finally {
                saving = false;
            }
        });

        function changeView(nextView) {
            if (nextView === view) return;
            view = nextView;
            page = 1;
            load();
        }

        for (const button of views) button.addEventListener('click', () => changeView(button.dataset.productView));
        categoryTreeView.addEventListener('click', () => changeView(categoryOnly));
        search.addEventListener('input', () => {
            page = 1;
            remember();
            request?.abort();
            clearTimeout(debounce);
            if (tableView()) {
                rows.replaceChildren();
                syncSelection();
                previous.disabled = true;
                next.disabled = true;
            }
            debounce = setTimeout(load, view === categoryOnly ? 0 : 220);
        });
        limit.addEventListener('change', () => { page = 1; load(); });
        next.addEventListener('click', () => { page++; load(); });
        previous.addEventListener('click', () => { page--; load(); });
        retry.addEventListener('click', load);
        rows.addEventListener('change', syncSelection);
        selectAll.addEventListener('change', () => {
            for (const input of rows.querySelectorAll('[data-product-pick]')) input.checked = selectAll.checked;
            syncSelection();
        });
        bulk.addEventListener('click', () => openOperation('sil', categoryView() ? 'category' : 'product', selectedIds()));
        list.addEventListener('click', event => {
            const button = event.target.closest('[data-product-delete], [data-product-move-open], [data-product-order]');
            if (!button || saving) return;
            const action = button.closest('[data-product-menu]');
            if (!action) return;
            const { catalogKind: kind, catalogId } = action.dataset;
            const id = Number(catalogId);
            openActionMenu?.hidePopover();
            if (button.hasAttribute('data-product-delete')) openOperation('sil', kind, [id]);
            else if (button.hasAttribute('data-product-move-open')) openOperation('tasima', kind, [id]);
            else orderRow(kind, id, Number(button.dataset.productOrder));
        });
        list.addEventListener('keydown', event => {
            const control = event.target.closest('[data-product-menu-toggle]');
            if (control && event.key === 'ArrowDown' && control.getAttribute('aria-expanded') === 'false') {
                event.preventDefault();
                control.click();
                return;
            }
            const actions = event.target.closest('[data-product-menu]');
            if (!actions || !['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
            const items = Array.from(actions.querySelectorAll('a[href], button:not(:disabled)')).filter(item => !item.hidden);
            const index = items.indexOf(event.target);
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? items.length - 1 :
                (index + (event.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
            event.preventDefault();
            items[next].focus();
        });
        const positionActionMenu = () => openActionMenu?.dispatchEvent(new Event('catalog-position'));
        window.addEventListener('scroll', positionActionMenu, { capture: true, passive: true, signal });
        window.addEventListener('resize', positionActionMenu, { signal });
        for (const panel of [confirm, movePanel]) {
            select(panel, 'product-return').addEventListener('click', () => { if (!saving) leaveOperation(); });
        }
        moveTarget.addEventListener('change', () => {
            moveButton.disabled = saving || !moveItem || Number(moveTarget.value) === moveItem.parent;
        });
        moveForm.addEventListener('submit', async event => {
            event.preventDefault();
            if (saving || !moveItem || moveButton.disabled) return;
            const target = Number(moveTarget.value);
            saving = true;
            moveButton.disabled = true;
            status(moveNotice, '');
            try {
                await writeMove(operationKind, moveItem, target);
                if (signal.aborted) return;
                catalogue = null;
                flash = root.dataset.moved;
                if (!movePanel.hidden) leaveOperation();
                else load();
            } catch (error) {
                if (!signal.aborted) status(moveNotice, error.message, 'error');
            } finally {
                saving = false;
                if (!movePanel.hidden) moveButton.disabled = false;
            }
        });
        confirmForm.addEventListener('submit', async event => {
            event.preventDefault();
            if (saving || confirmButton.disabled) return;
            const ids = deleteIds;
            const categories = operationKind === 'category';
            const namesById = categories ? categoryNames : productNames;
            saving = true;
            confirmButton.disabled = true;
            status(confirmStatus, '');
            try {
                const url = categories ? root.dataset.categoryDeleteUrl : root.dataset.deleteUrl;
                await json(url, { method: 'POST', body: operationBody({ ids }, url) });
                if (signal.aborted) return;
                catalogue = null;
                for (const id of ids) namesById.delete(id);
                flash = categories ? root.dataset.categoryDeleted : root.dataset.deleted;
                if (!confirm.hidden) leaveOperation();
                else load();
            } catch (error) {
                if (!signal.aborted) status(confirmStatus, error.message, 'error');
            } finally {
                saving = false;
                if (deleteIds === ids && namesById.has(ids[0])) confirmButton.disabled = false;
            }
        });
        signal.addEventListener('abort', () => {
            clearTimeout(debounce);
            request?.abort();
        }, { once: true });
        restore();
        return restore;
    }

    function mountProductTabs(form, label) {
        const controls = new WeakMap();
        let setIndex = 0;
        function mount(set) {
            const panels = Array.from(set.querySelectorAll(':scope > [data-product-tab]'));
            if (panels.length < 2) return;
            const list = element('div', 'nav nav-tabs za-product-tablist');
            list.setAttribute('role', 'tablist');
            list.setAttribute('aria-label', label);
            const buttons = panels.map(panel => {
                const id = 'za-product-tab-' + setIndex + '-' + panel.dataset.productTab;
                const button = element('button', 'nav-link', panel.querySelector('h2').textContent);
                button.type = 'button';
                button.id = id;
                button.setAttribute('role', 'tab');
                button.setAttribute('aria-controls', id + '-panel');
                panel.id = id + '-panel';
                panel.setAttribute('role', 'tabpanel');
                panel.setAttribute('aria-labelledby', id);
                panel.querySelector('h2').classList.add('visually-hidden');
                list.append(button);
                return button;
            });
            setIndex++;
            function selectTab(index, focus = false) {
                for (const [position, button] of buttons.entries()) {
                    const active = position === index;
                    button.classList.toggle('active', active);
                    button.setAttribute('aria-selected', String(active));
                    button.tabIndex = active ? 0 : -1;
                    panels[position].hidden = !active;
                }
                if (focus) buttons[index].focus();
                panels[index].dispatchEvent(new Event('product-tab-change', { bubbles: true }));
            }
            for (const [index, button] of buttons.entries()) {
                controls.set(panels[index], () => selectTab(index));
                button.addEventListener('click', () => selectTab(index));
                button.addEventListener('keydown', event => {
                    const offset = { ArrowLeft: -1, ArrowRight: 1, Home: -index, End: buttons.length - 1 - index }[event.key];
                    if (offset === undefined) return;
                    event.preventDefault();
                    selectTab((index + offset + buttons.length) % buttons.length, true);
                });
            }
            set.insertBefore(list, panels[0]);
            selectTab(0);
        }
        for (const set of form.querySelectorAll('[data-product-tabbed]')) mount(set);
        return {
            mount,
            reveal(field) {
                for (let panel = field.closest('[data-product-tab]'); panel; panel = panel.parentElement.closest('[data-product-tab]')) {
                    controls.get(panel)?.();
                }
            },
        };
    }

    const assetRequests = new Map();
    function loadPanelAsset(tag, path) {
        if (!assetRequests.has(path)) {
            const promise = new Promise((resolve, reject) => {
                const node = document.createElement(tag);
                if (tag === 'link') {
                    node.rel = 'stylesheet';
                    node.href = path;
                } else node.src = path;
                node.onload = resolve;
                node.onerror = () => { node.remove(); reject(new Error(requestError)); };
                document.head.append(node);
            }).catch(error => { assetRequests.delete(path); throw error; });
            assetRequests.set(path, promise);
        }
        return assetRequests.get(path);
    }

    async function loadFormVendor(folder, stylesheet, script, translation) {
        const base = '/Files/Assets/vendor/' + folder + '/';
        const dependencies = (async () => {
            if (!window.jQuery) await loadPanelAsset('script', '/Files/Src/Views/Themes/Default/Assets/vendor/jquery-3.7.1.min.js');
            await loadPanelAsset('script', base + script);
            if (translation && locale.startsWith('tr')) await loadPanelAsset('script', base + translation);
        })();
        await Promise.all([loadPanelAsset('link', base + stylesheet), dependencies]);
        return window.jQuery;
    }

    function userPickerOption(user) {
        return {
            id: String(user.id),
            text: String(user.clean_name ?? user.name ?? '').trim() || '#' + user.id,
            avatar: user.avatar
        };
    }

    function renderUserPickerOption(user, showAvatar = false) {
        const hasAvatar = showAvatar && /^(?:https?:\/\/|\/(?!\/)|data:image\/(?:svg\+xml|png|webp|jpeg);base64,)/i.test(user.avatar ?? '');
        if (!user.id || !hasAvatar) return user.text;
        const name = element('span', '', user.text);
        const option = element('span', 'za-user-option');
        const avatar = element('img');
        avatar.alt = '';
        avatar.src = user.avatar;
        option.append(avatar, name);
        return window.jQuery(option);
    }

    function mountProductSelects(root, signal, pickerChanged) {
        const controls = new Set();
        const watched = new WeakSet();
        const selectors = 'select[multiple], select[name="categoryID"], select[name="categoryIDs"], select[data-user-picker], select[data-order-item-product]';
        async function initialize(field) {
            observer.unobserve(field);
            try {
                const $ = await loadFormVendor('select2-4.0.13', 'select2.min.css', 'select2.full.min.js', null);
                if (signal.aborted || !field.isConnected) return;
                if (field.closest('[hidden]')) {
                    observer.observe(field);
                    return;
                }
                const options = { width: '100%', language: locale.startsWith('tr') ? 'tr' : 'en' };
                if (field.hasAttribute('data-user-picker')) {
                    options.minimumInputLength = 2;
                    options.ajax = {
                        url: root.dataset.userSearch, dataType: 'json', delay: 220, cache: true,
                        data: params => ({ q: params.term }),
                        processResults: data => ({ results: (data.users ?? []).map(userPickerOption) }),
                    };
                    options.templateResult = user => renderUserPickerOption(user, true);
                    options.templateSelection = user => renderUserPickerOption(user);
                }
                const control = $(field);
                control.select2(options);
                if (pickerChanged) control.on('change.zonelyPicker', () => pickerChanged(field));
                const label = field.closest('label')?.querySelector('span');
                const selection = field.nextElementSibling?.querySelector('.select2-selection');
                if (label && selection) {
                    label.id ||= 'za-select-label-' + (controls.size + 1);
                    selection.setAttribute('aria-labelledby', label.id);
                }
                controls.add(control);
            } catch {}
        }
        const observer = new IntersectionObserver(entries => {
            for (const entry of entries) if (entry.isIntersecting) initialize(entry.target);
        }, { rootMargin: '40px' });
        function observe(scope) {
            for (const field of scope.querySelectorAll(selectors)) {
                if (!watched.has(field)) {
                    watched.add(field);
                    observer.observe(field);
                }
            }
        }
        function dispose(scope) {
            for (const control of controls) {
                if (!scope.contains(control[0])) continue;
                control.off('.zonelyPicker');
                control.select2('destroy');
                controls.delete(control);
            }
        }
        signal.addEventListener('abort', () => {
            observer.disconnect();
            dispose(root);
        }, { once: true });
        observe(root);
        return { observe, dispose };
    }

    function mountProductTags(form, signal) {
        const instances = new Map();
        const base = '/Files/Assets/vendor/tagify-4.0.0/';
        const observer = new IntersectionObserver(async entries => {
            for (const { target, isIntersecting } of entries) {
                if (!isIntersecting) continue;
                observer.unobserve(target);
                try {
                    await Promise.all([loadPanelAsset('link', base + 'tagify.css'), loadPanelAsset('script', base + 'tagify.min.js')]);
                    if (signal.aborted || !target.isConnected) return;
                    if (target.closest('[hidden]')) observer.observe(target);
                    else instances.set(target, new window.Tagify(target));
                } catch {}
            }
        });
        for (const input of form.querySelectorAll('[data-product-tags]')) observer.observe(input);
        signal.addEventListener('abort', () => {
            observer.disconnect();
            for (const instance of instances.values()) instance.destroy();
        }, { once: true });
    }

    function mountProductRichEditors(root, signal, upload, gallerySource, imageLibrary) {
        const editors = new Map();
        const observed = new WeakSet();
        const loading = new WeakSet();
        const hasEditorAssets = root.dataset.editorScript && root.dataset.editorStyle;
        let editorAssets;
        let imageQueue = Promise.resolve();
        const observer = new IntersectionObserver(entries => {
            for (const entry of entries) if (entry.isIntersecting) initialize(entry.target);
        }, { rootMargin: '120px' });

        async function initialize(field) {
            if (loading.has(field) || editors.has(field) || field.closest('[hidden]')) return;
            loading.add(field);
            observer.unobserve(field);
            try {
                if (hasEditorAssets && !editorAssets) {
                    editorAssets = Promise.all([
                        loadPanelAsset('link', root.dataset.editorStyle),
                        loadPanelAsset('script', '/Files/Assets/vendor/feather-icons-4.29.2/feather.min.js'),
                        loadPanelAsset('script', root.dataset.editorScript)
                    ]).catch(() => null);
                }
                const $ = await loadFormVendor('froala-2.9.1', 'css/froala_editor.pkgd.min.css', 'js/froala_editor.pkgd.min.js', 'js/languages/tr.js');
                const useCustomToolbar = await editorAssets;
                if (signal.aborted || !field.isConnected) return;
                if (field.closest('[hidden]')) {
                    observer.observe(field);
                    return;
                }
                const control = $(field);
                if (field.value.includes('data-src=')) {
                    const html = document.createElement('template');
                    html.innerHTML = field.value;
                    for (const image of html.content.querySelectorAll('img[data-src]:not([src])')) {
                        const src = image.dataset.src;
                        if (/^(?:https?:\/\/|\/(?!\/))/i.test(src)) image.src = src;
                    }
                    field.value = html.innerHTML;
                }
                const wrapper = field.closest('label');
                const label = wrapper.querySelector('span');
                label.id ||= 'za-rich-label-' + (editors.size + 1);
                control.on('froalaEditor.image.beforeUpload.zonelyProduct', (event, editor, files) => {
                    const file = Array.from(files ?? [])[0];
                    if (file) {
                        editor.selection.save();
                        upload(file).then(name => {
                            if (signal.aborted || !field.isConnected) return;
                            editor.selection.restore();
                            editor.image.insert(gallerySource(name), true, null, editor.image.get());
                        }).catch(error => {
                            if (!signal.aborted) field.dispatchEvent(new CustomEvent('product-editor-error', { bubbles: true, detail: error.message }));
                        });
                    }
                    return false;
                });
                control.on('froalaEditor.contentChanged.zonelyProduct', (event, editor) => { field.value = editor.html.get(); });
                control.froalaEditor({
                    language: locale.startsWith('tr') ? 'tr' : 'en',
                    heightMin: field.rows > 3 ? 150 : 120,
                    heightMax: 300,
                    toolbarSticky: false,
                    toolbarButtons: ['paragraphFormat', 'fontFamily', 'fontSize', 'color', 'bold', 'italic', 'underline',
                        'strikeThrough', '|', 'align', 'formatOL', 'formatUL', 'quote', 'insertLink', 'insertImage',
                        'insertVideo', 'embedly', 'insertTable', '|', 'emoticons', 'insertHR', 'clearFormatting',
                        'spellChecker', 'help', 'html', '|', 'undo', 'redo'],
                    charCounterCount: false,
                    imageUpload: true,
                    fileUpload: false,
                    videoUpload: false,
                    htmlRemoveTags: ['script', 'style', 'object', 'embed'],
                });
                const froala = control.data('froala.editor');
                if (!froala) {
                    control.off('.zonelyProduct');
                    field.hidden = false;
                    throw new Error(root.dataset.richError);
                }
                froala.$el.attr({ 'aria-labelledby': label.id, role: 'textbox', 'aria-multiline': 'true' });
                const lifecycle = new AbortController();
                let closeEditor;
                if (useCustomToolbar && window.zonelyUpgradeFroalaEditor) {
                    froala.zonelyEditorUpload = file => {
                        imageQueue = imageQueue.then(async () => {
                            if (lifecycle.signal.aborted) return '';
                            const name = await upload(file);
                            return lifecycle.signal.aborted ? '' : gallerySource(name);
                        }).catch(error => {
                            if (!lifecycle.signal.aborted) field.dispatchEvent(new CustomEvent('product-editor-error', { bubbles: true, detail: error.message }));
                            return '';
                        });
                        return imageQueue;
                    };
                    closeEditor = window.zonelyUpgradeFroalaEditor(froala, lifecycle.signal);
                }
                const box = froala.$box[0].closest('.ai-ed-shell') || froala.$box[0];
                if (imageLibrary) {
                    const button = element('button', 'btn za-button-neutral btn-sm za-rich-library-trigger', root.dataset.libraryLabel);
                    button.type = 'button';
                    button.addEventListener('mousedown', event => event.preventDefault());
                    button.addEventListener('click', () => {
                        froala.selection.save();
                        imageLibrary.open(button, 'image/jpeg,image/png,image/gif,image/webp', async file => {
                            const name = await upload(file);
                            if (signal.aborted) return;
                            froala.selection.restore();
                            froala.image.insert(gallerySource(name), true);
                        });
                    });
                    box.after(button);
                }
                editors.set(field, { froala, lifecycle, closeEditor });
            } catch {
                if (!signal.aborted) field.dispatchEvent(new CustomEvent('product-editor-error', { bubbles: true, detail: root.dataset.richError }));
            } finally {
                loading.delete(field);
            }
        }

        function observe(scope) {
            for (const field of scope.querySelectorAll('[data-product-rich]')) {
                if (observed.has(field)) continue;
                observed.add(field);
                observer.observe(field);
            }
        }

        function dispose(scope) {
            for (const [field, { froala, lifecycle, closeEditor }] of editors) {
                if (!scope.contains(field)) continue;
                lifecycle.abort();
                closeEditor?.();
                froala.$oel.off('.zonelyProduct');
                froala.destroy();
                editors.delete(field);
            }
        }
        function activate(scope) {
            for (const field of scope.querySelectorAll('[data-product-rich]')) initialize(field);
        }
        root.addEventListener('product-tab-change', event => activate(event.target));
        signal.addEventListener('abort', () => {
            observer.disconnect();
            dispose(root);
        }, { once: true });
        observe(root);
        activate(root);
        return { observe, activate, dispose, sync: () => {
            for (const [field, { froala }] of editors) {
                if (field.isConnected) field.value = froala.html.get();
            }
        } };
    }

    function mountSkinViewer(details, signal, source, headOnly = false) {
        if (!details) return () => {};
        const stage = select(details, 'skin-canvas');
        const controls = select(details, 'skin-controls');
        const notice = select(details, 'skin-status');
        const rotate = select(details, 'skin-rotation');
        const walk = select(details, 'skin-walk');
        let viewer;
        let orbit;
        let animations;
        let activeSource;
        let frameTimer;
        let visibility = false;
        let revision = 0;
        walk.hidden = headOnly;

        function dispose() {
            revision++;
            clearInterval(frameTimer);
            orbit?.dispose();
            if (viewer) {
                const renderer = viewer.renderer;
                viewer.dispose();
                renderer.forceContextLoss?.();
            }
            viewer = orbit = animations = null;
            activeSource = '';
            controls.hidden = true;
        }

        function applyAnimation() {
            if (!animations) return;
            animations.rotation.paused = rotate.getAttribute('aria-pressed') !== 'true';
            animations.walking.paused = walk.getAttribute('aria-pressed') !== 'true';
        }
        for (const button of [rotate, walk]) button.addEventListener('click', () => {
            button.setAttribute('aria-pressed', String(button.getAttribute('aria-pressed') !== 'true'));
            applyAnimation();
        });

        async function sync() {
            if (!details.open || !visibility || signal.aborted) {
                dispose();
                return;
            }
            const selected = source();
            if (!selected) {
                dispose();
                status(notice, details.dataset.sourceNeeded);
                return;
            }
            if (selected === activeSource) return;
            dispose();
            activeSource = selected;
            const frames = Array.isArray(selected) ? selected : [selected];
            const current = revision;
            status(notice, details.dataset.loading);
            try {
                await loadPanelAsset('script', '/Files/Assets/js/three-r95.min.js');
                await loadPanelAsset('script', '/Files/Assets/js/3dskin.bundle.js');
                if (current !== revision || signal.aborted) return;
                const skin = window.skinview3d;
                const model = new skin.SkinViewer({ domElement: stage, width: Math.min(stage.clientWidth, 280), height: 248 });
                viewer = model;
                orbit = skin.createOrbitControls(model);
                const composite = new skin.CompositeAnimation();
                animations = { rotation: composite.add(skin.RotatingAnimation), walking: composite.add(skin.WalkingAnimation) };
                model.animation = composite;
                applyAnimation();
                if (headOnly) {
                    const player = model.playerObject.skin;
                    for (const part of ['body', 'rightArm', 'leftArm', 'rightLeg', 'leftLeg']) player[part].visible = false;
                    orbit.target.set(0, 0, 0);
                    model.camera.position.set(18, 10, 28);
                    orbit.update();
                }
                model.skinImg.addEventListener('load', () => {
                    if (current !== revision) return;
                    controls.hidden = false;
                    status(notice, '');
                    if (frames.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        let frame = 0;
                        frameTimer = setInterval(() => {
                            frame = (frame + 1) % frames.length;
                            if (frames[frame] !== model.skinUrl) model.skinUrl = frames[frame];
                        }, 550);
                    }
                }, { once: true });
                model.skinImg.addEventListener('error', () => {
                    if (current !== revision) return;
                    dispose();
                    status(notice, details.dataset.unavailable, 'error');
                }, { once: true });
                model.skinUrl = frames[0];
            } catch {
                if (current !== revision || signal.aborted) return;
                dispose();
                status(notice, details.dataset.unavailable, 'error');
            }
        }

        const observer = new IntersectionObserver(([entry]) => {
            visibility = entry.isIntersecting;
            sync();
        });
        observer.observe(stage);
        details.addEventListener('toggle', () => {
            if (details.open) status(notice, details.dataset.loading);
            sync();
        });
        signal.addEventListener('abort', () => {
            observer.disconnect();
            dispose();
        }, { once: true });
        return sync;
    }

    function mountPlayerSkin(form, signal) {
        const mode = select(form, 'skin-source');
        if (!mode) return;
        const pane = mode.closest('[data-product-tab]');
        const field = pane.querySelector('[data-skin-choice="file"]');
        const player = pane.querySelector('[data-skin-choice="name"]');
        const thumbnail = select(pane, 'product-cover-preview');
        const saved = thumbnail.getAttribute('src');
        const sync = mountSkinViewer(select(pane, 'skin-viewer'), signal, () => {
            if (mode.value === 'file') return thumbnail.getAttribute('src') || '/Files/Assets/img/skin-steve.png';
            if (!/^[A-Za-z0-9_]{1,16}$/.test(player.value)) return saved || '/Files/Assets/img/skin-steve.png';
            return '/Files/Src/MVC/Http/Endpoints/skin-preview.php?player=' + encodeURIComponent(player.value);
        });
        let timer;
        pane.addEventListener('change', event => {
            if (event.target === mode || event.target === field) queueMicrotask(sync);
        });
        player.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(sync, 300);
        });
        signal.addEventListener('abort', () => clearTimeout(timer), { once: true });
    }

    function mountProductCosmetics(root, signal) {
        const picker = select(root, 'product-cosmetic');
        if (!picker) return;
        const images = select(root, 'product-cosmetic-images');
        const notice = select(root, 'product-cosmetic-status');
        const categories = {
            hats: 'hat', balloons: 'balloon', banners: 'banner', morphes: 'morphe', particles: 'particle',
            pets: 'pet', animatedhats: 'animatedhat', clothes: 'clothes', gadgets: 'gadget', companions: 'companion'
        };
        const previews = new Map();
        const textures = new Map();
        const armorFilters = {
            orange: 'hue-rotate(20deg)', magenta: 'hue-rotate(300deg)', light_blue: 'hue-rotate(180deg)',
            yellow: 'hue-rotate(60deg)', lime: 'hue-rotate(90deg)', pink: 'hue-rotate(330deg)',
            gray: 'grayscale(100%)', light_gray: 'grayscale(50%)', cyan: 'hue-rotate(190deg)',
            purple: 'hue-rotate(270deg)', blue: 'hue-rotate(240deg)', brown: 'sepia(1)',
            green: 'hue-rotate(100deg)', black: 'brightness(0)'
        };
        const viewerHost = select(root, 'cosmetic-3d');
        const viewer = select(viewerHost, 'skin-viewer');
        const stage = select(viewer, 'skin-canvas');
        const syncViewer = mountSkinViewer(viewer, signal, () => textures.get(picker.value), true);
        function textureUrl(encoded, type) {
            const base = 'https://textures.minecraft.net/texture/';
            if (typeof encoded !== 'string') return '';
            if (/^[a-f0-9]+$/i.test(encoded)) return base + encoded;
            try {
                const prefix = type === 'hat' ? 'eyJ0ZXh0dXJlcyI6eyJTS0lOIjp7InVybCI6Imh0dHA6Ly90ZXh0dXJlcy5taW5lY3JhZnQubmV0L3RleHR1cmUv' : '';
                const url = JSON.parse(atob(prefix + encoded)).textures.SKIN.url;
                if (/^https?:\/\/textures\.minecraft\.net\/texture\/[a-f0-9]+$/i.test(url)) return url.replace(/^http:/i, 'https:');
            } catch {}
            return '';
        }

        function preview() {
            const { sources = [], type = '' } = previews.get(picker.value) ?? {};
            function makeImage(src, className, filter) {
                const image = element('img', className);
                image.alt = '';
                if (className === 'za-cosmetic-avatar') {
                    image.addEventListener('error', () => { image.src = '/Files/Assets/img/skin-steve-preview.png'; }, { once: true });
                }
                image.src = src;
                if (filter) image.style.filter = filter;
                return image;
            }
            const decorations = sources.map(({ src, color }) =>
                makeImage(src, 'za-cosmetic-item', armorFilters[color]));
            if (type === 'particle' && decorations.length) decorations.push(decorations[0].cloneNode(), decorations[0].cloneNode());
            if (decorations.length && ['pet', 'companion', 'particle', 'banner'].includes(type)) {
                decorations.unshift(makeImage(images.dataset.avatarUrl, 'za-cosmetic-avatar'));
            }
            images.dataset.cosmeticType = type;
            images.replaceChildren(...decorations);
            images.hidden = !decorations.length;
            stage.dataset.cosmeticType = type;
            stage.querySelectorAll('img').forEach(image => image.remove());
            if (type === 'balloon' && viewer.open) {
                stage.append(makeImage(images.dataset.avatarUrl, 'za-cosmetic-avatar'),
                    makeImage('/Files/Assets/img/lead.png', 'za-cosmetic-lead'));
            }
            viewerHost.hidden = !textures.has(picker.value);
            syncViewer();
        }
        const observer = new IntersectionObserver(async entries => {
            if (!entries.some(entry => entry.isIntersecting)) return;
            observer.disconnect();
            try {
                const data = await json(root.dataset.cosmeticsUrl, { signal });
                if (signal.aborted) return;
                const current = picker.value ? JSON.parse(picker.value) : null;
                const fragment = document.createDocumentFragment();
                let selected;
                for (const [key, type] of Object.entries(categories)) {
                    const group = element('optgroup');
                    group.label = type;
                    for (const [id, item] of Object.entries(data[key] ?? {})) {
                        if (!item?.name) continue;
                        const value = JSON.stringify({ type, id });
                        const option = new Option(item.name, value);
                        if (current?.type === type && String(current.id) === id) selected = value;
                        const frames = [item.texture ?? item.textures ?? item.items?.map(part => part.texture)].flat()
                            .map(texture => textureUrl(texture, type)).filter(Boolean);
                        if (frames.length) textures.set(value, frames);
                        const sources = [{ image_url: item.image_url || item.img_url }, ...(item.items ?? [])]
                            .filter(({ image_url: src }) => typeof src === 'string' && (/^\/Files\/Assets\//.test(src) || /^https?:\/\//i.test(src)))
                            .map(part => ({ src: part.image_url.replace(/^http:/i, 'https:'), color: String(part.color ?? '').toLowerCase() }));
                        previews.set(value, { sources, type });
                        group.append(option);
                    }
                    if (group.childElementCount) fragment.append(group);
                }
                if (selected) picker.replaceChildren(picker.options[0], fragment);
                else picker.append(fragment);
                if (selected) picker.value = selected;
                preview();
            } catch {
                if (!signal.aborted) status(notice, root.dataset.cosmeticsError, 'error');
            }
        });
        signal.addEventListener('abort', () => observer.disconnect(), { once: true });
        picker.addEventListener('change', preview);
        viewer.addEventListener('toggle', () => {
            if (stage.dataset.cosmeticType === 'balloon') preview();
        });
        observer.observe(picker);
    }

    let minecraftItems;
    function mountCategoryGui(form, signal) {
        const gui = select(form, 'category-gui');
        if (!gui) return;
        const toggle = form.elements.namedItem('zonely[showInGame]');
        const fields = select(gui, 'category-gui-fields');
        const icon = select(gui, 'category-icon');
        const list = gui.querySelector('datalist');
        const sync = () => { fields.hidden = !toggle.checked; };
        toggle.addEventListener('change', sync);
        sync();
        icon.addEventListener('focus', async () => {
            if (list.childElementCount) return;
            minecraftItems ??= json('https://raw.githubusercontent.com/PrismarineJS/minecraft-data/master/data/pc/1.20/items.json')
                .catch(error => { minecraftItems = null; throw error; });
            try {
                const result = await minecraftItems;
                if (signal.aborted || !Array.isArray(result) || list.childElementCount) return;
                const options = result.filter(item => /^[a-z0-9_]+$/.test(item.name) && typeof item.displayName === 'string')
                    .map(item => new Option(item.displayName, item.name));
                list.append(...options);
            } catch {}
        });
    }

    function mountImageLibrary(root, signal) {
        const dialog = select(root, 'image-library');
        if (!dialog) return null;
        const search = select(dialog, 'image-search');
        const grid = select(dialog, 'image-grid');
        const input = select(dialog, 'image-file');
        const preview = select(dialog, 'image-preview');
        const use = select(dialog, 'image-use');
        const message = select(dialog, 'image-status');
        const libraryPane = select(dialog, 'image-library-list');
        const uploadPane = select(dialog, 'image-upload');
        const editActions = select(dialog, 'image-edit-actions');
        const cropButton = select(dialog, 'image-crop');
        const rotate = select(dialog, 'image-rotate');
        const reset = select(dialog, 'image-reset');
        let items;
        let loading;
        let session;
        let pending = false;
        let previewUrl;
        let selected;
        let cropper;

        function matchesType(type, accept) {
            if (!accept) return type.startsWith('image/');
            return accept.split(',').some(value => value.endsWith('/*') ? type.startsWith(value.slice(0, -1)) : type === value);
        }

        function resetPreview() {
            cropper?.destroy();
            cropper = null;
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = null;
            preview.hidden = true;
            preview.removeAttribute('src');
            editActions.hidden = true;
            cropButton.hidden = false;
            rotate.hidden = true;
            reset.hidden = true;
        }

        function render() {
            if (libraryPane.hidden || !items) return;
            const term = search.value.toLocaleLowerCase(locale).trim();
            const matches = items.filter(item => (item.name + ' ' + (item.category ?? '')).toLocaleLowerCase(locale).includes(term));
            const fragment = document.createDocumentFragment();
            for (const item of matches) {
                const card = element('button', 'za-image-card');
                card.type = 'button';
                card.dataset.imageChoice = item.url;
                card.setAttribute('aria-pressed', String(selected?.url === item.url));
                const thumbnail = element('img');
                thumbnail.src = item.url;
                thumbnail.loading = 'lazy';
                thumbnail.alt = '';
                card.append(thumbnail, element('span', '', item.name));
                fragment.append(card);
            }
            grid.replaceChildren(fragment);
            status(message, matches.length ? '' : dialog.dataset.empty);
        }

        function showTab(value) {
            selected = null;
            input.value = '';
            resetPreview();
            use.disabled = true;
            const library = value === 'library';
            libraryPane.hidden = !library;
            uploadPane.hidden = library;
            for (const tab of dialog.querySelectorAll('[data-image-tab]')) {
                const active = tab.dataset.imageTab === value;
                tab.classList.toggle('active', active);
                tab.setAttribute('aria-pressed', String(active));
            }
            status(message, '');
            if (library && !items) load();
            else render();
        }

        async function load() {
            status(message, dialog.dataset.loading);
            loading ??= json(dialog.dataset.url, { signal }).then(result => {
                if (!Array.isArray(result.items)) throw new Error(requestError);
                items = result.items.filter(item => typeof item.name === 'string' &&
                    /^\/Files\/Assets\/img\/zonely_icon_pack\//.test(item.url ?? ''));
            }).finally(() => { loading = null; });
            try {
                await loading;
                if (dialog.open && !signal.aborted) render();
            } catch (error) {
                if (dialog.open && !signal.aborted && !libraryPane.hidden) status(message, error.message, 'error');
            }
        }

        dialog.addEventListener('click', event => {
            const button = event.target.closest('button');
            if (!button || pending) return;
            if (button.matches('[data-image-close], [data-image-cancel]')) dialog.close();
            else if (button.dataset.imageTab) showTab(button.dataset.imageTab);
            else if (button.dataset.imageChoice) {
                selected = items.find(item => item.url === button.dataset.imageChoice);
                for (const choice of grid.children) choice.setAttribute('aria-pressed', String(choice === button));
                use.disabled = !selected;
            }
        });
        search.addEventListener('input', render);
        function previewFile(file) {
            resetPreview();
            selected = file;
            if (selected && matchesType(selected.type, session.accept)) {
                previewUrl = URL.createObjectURL(selected);
                preview.src = previewUrl;
                preview.hidden = false;
                editActions.hidden = false;
                status(message, '');
            } else {
                if (selected) status(message, dialog.dataset.invalid, 'error');
                selected = null;
            }
            use.disabled = !selected;
        }
        input.addEventListener('change', () => previewFile(input.files[0]));
        mountFileDrop(uploadPane, '[data-image-drop]', () => pending, (target, files) => previewFile(files[0]));
        cropButton.addEventListener('click', async () => {
            const file = selected;
            const base = '/Files/Assets/vendor/cropperjs-1.6.2/';
            cropButton.disabled = true;
            try {
                await Promise.all([loadPanelAsset('link', base + 'cropper.min.css'), loadPanelAsset('script', base + 'cropper.min.js')]);
                if (signal.aborted || !dialog.open || selected !== file || !file) return;
                use.disabled = true;
                cropper = new window.Cropper(preview, {
                    viewMode: 1,
                    autoCropArea: 0.85,
                    background: false,
                    ready: () => { if (dialog.open && selected === file) use.disabled = false; },
                });
                cropButton.hidden = true;
                rotate.hidden = false;
                reset.hidden = false;
            } catch (error) {
                if (!signal.aborted) status(message, error.message, 'error');
            } finally {
                cropButton.disabled = false;
            }
        });
        rotate.addEventListener('click', () => cropper?.rotate(90));
        reset.addEventListener('click', () => cropper?.reset());
        use.addEventListener('click', async () => {
            if (!selected || pending) return;
            const choice = selected;
            const current = session;
            pending = true;
            use.disabled = true;
            try {
                let file = choice;
                if (!(choice instanceof File)) {
                    const response = await fetch(choice.url, { signal });
                    if (!response.ok) throw new Error(dialog.dataset.invalid);
                    const blob = await response.blob();
                    if (!matchesType(blob.type, current.accept)) throw new Error(dialog.dataset.invalid);
                    file = new File([blob], decodeURIComponent(new URL(choice.url, location.origin).pathname.split('/').pop()), { type: blob.type });
                } else if (cropper) {
                    const canvas = cropper.getCroppedCanvas({ maxWidth: 2048, maxHeight: 2048, imageSmoothingQuality: 'high' });
                    if (!canvas) throw new Error(dialog.dataset.invalid);
                    const blob = await new Promise(resolve => canvas.toBlob(resolve, choice.type));
                    if (!blob || !matchesType(blob.type, current.accept)) throw new Error(dialog.dataset.invalid);
                    const name = choice.name.replace(/\.[^.]*$/, '') + (blob.type === 'image/png' ? '.png' : choice.name.match(/\.[^.]*$/)?.[0] ?? '');
                    file = new File([blob], name, { type: blob.type });
                }
                if (signal.aborted) return;
                await current.apply(file);
                if (dialog.open) dialog.close();
            } catch (error) {
                if (!signal.aborted) status(message, error.message || dialog.dataset.invalid, 'error');
            } finally {
                pending = false;
                use.disabled = !dialog.open;
            }
        });
        dialog.addEventListener('cancel', event => { if (pending) event.preventDefault(); });
        dialog.addEventListener('close', () => {
            resetPreview();
            if (!signal.aborted) session?.trigger.focus({ preventScroll: true });
        });
        signal.addEventListener('abort', () => {
            if (dialog.open) dialog.close();
            resetPreview();
        }, { once: true });
        return {
            open(trigger, accept, apply) {
                session = { trigger, accept, apply };
                input.accept = accept;
                search.value = '';
                if (!dialog.open) dialog.showModal();
                showTab('library');
                search.focus();
            },
        };
    }

    function mountFileDrop(root, selector, busy, receive) {
        root.addEventListener('dragover', event => {
            const target = event.target.closest(selector);
            if (!target || !event.dataTransfer.types.includes('Files')) return;
            event.preventDefault();
            const enabled = !busy();
            target.toggleAttribute('data-drop-active', enabled);
            event.dataTransfer.dropEffect = enabled ? 'copy' : 'none';
        });
        root.addEventListener('dragleave', event => {
            const target = event.target.closest(selector);
            if (target && !target.contains(event.relatedTarget)) target.removeAttribute('data-drop-active');
        });
        root.addEventListener('drop', event => {
            const target = event.target.closest(selector);
            if (!target || !event.dataTransfer.files.length) return;
            event.preventDefault();
            target.removeAttribute('data-drop-active');
            if (!busy()) receive(target, Array.from(event.dataTransfer.files));
        });
    }

    function mountProductEditor(root, signal) {
        const back = select(root, 'product-back');
        const form = select(root, 'product-save-form');
        back.addEventListener('click', event => {
            if (history.state?.productReturn && event.button === 0 && !event.metaKey && !event.ctrlKey &&
                !event.shiftKey && !event.altKey) {
                event.preventDefault();
                history.back();
            }
        });
        if (!form) return;

        const notice = select(form, 'product-save-status');
        const tabs = mountProductTabs(form, root.dataset.tabsLabel);
        const submit = form.querySelector('button[type="submit"]');
        const skins = select(form, 'skin-source');
        const readOnly = submit.hasAttribute('data-product-read-only');
        const gallery = select(form, 'product-gallery');
        const galleryFiles = select(form, 'product-gallery-upload');
        const galleryStatus = select(form, 'product-gallery-status');
        const galleryImages = select(form, 'product-gallery-images');
        const galleryDrop = select(form, 'product-upload');
        const gallerySelection = select(form, 'gallery-selection');
        const gallerySelectAll = select(form, 'gallery-select-all');
        const galleryDelete = select(form, 'gallery-delete-selected');
        const gallerySelected = new Set();
        const mode = select(form, 'product-mode');
        const modeButtons = [...form.querySelectorAll('[data-product-mode-tab]')];
        const packages = select(form, 'game-packages');
        const featureRows = select(form, 'game-features');
        const comparison = select(form, 'game-comparison-value');
        const packageTemplate = select(form, 'game-package-template');
        const serverTemplate = select(form, 'game-server-template');
        const featureTemplate = select(form, 'game-feature-template');
        const commandTemplate = select(form, 'game-command-template');
        const priceGroups = () => form.querySelectorAll('[data-product-pricing]');
        const activePackages = () => Array.from(packages?.children ?? []);
        let nextPackage = Math.max(-1, ...activePackages().map(node => Number(node.dataset.packageIndex))) + 1;
        let saving = false;
        let uploading = false;
        let draggingPackage;
        let packageDrop;
        const galleryItems = () => gallery?.value.split(/[,\r\n]+/).map(url => url.trim()).filter(Boolean) ?? [];
        const galleryTypes = new Map([['image/jpeg', '.jpg'], ['image/png', '.png'], ['image/gif', '.gif'], ['image/webp', '.webp']]);
        const previewFiles = new Map();
        const gallerySource = name => root.dataset.galleryPreview && name.startsWith('preview-')
            ? root.dataset.galleryPreview + encodeURIComponent(name)
            : '/Files/Assets/img/slider/' + encodeURIComponent(name);
        const imageLibrary = mountImageLibrary(root, signal);
        const rich = mountProductRichEditors(root, signal, uploadEditorImage, gallerySource, imageLibrary);
        const selects = mountProductSelects(root, signal);
        mountProductTags(form, signal);

        function renderGallery() {
            if (!galleryImages) return;
            galleryImages.replaceChildren(...galleryItems().map((name, index) => {
                const thumbnail = element('div', 'za-product-thumbnail');
                const checkbox = element('input', 'form-check-input');
                checkbox.type = 'checkbox';
                checkbox.checked = gallerySelected.has(name);
                checkbox.dataset.galleryChoose = name;
                checkbox.setAttribute('aria-label', gallerySelectAll.parentElement.textContent.trim() + ' · ' + name);
                const button = element('button', 'btn btn-sm za-button-neutral', root.dataset.galleryRemove);
                button.type = 'button';
                button.dataset.galleryRemove = String(index);
                button.setAttribute('aria-label', root.dataset.galleryRemove + ' · ' + name);
                const image = element('img');
                image.alt = name;
                image.loading = 'lazy';
                if (/^[A-Za-z0-9_.-]+$/.test(name)) image.src = gallerySource(name);
                thumbnail.append(checkbox, image, button);
                return thumbnail;
            }));
            updateGallerySelection();
        }

        function updateGallerySelection() {
            const count = galleryItems().length;
            gallerySelection.hidden = !count;
            gallerySelectAll.checked = count > 0 && gallerySelected.size === count;
            gallerySelectAll.indeterminate = gallerySelected.size > 0 && gallerySelected.size < count;
            galleryDelete.disabled = gallerySelected.size === 0;
            select(galleryDelete, 'gallery-selected-count').textContent = gallerySelected.size ? '(' + gallerySelected.size + ')' : '';
        }
        gallerySelectAll?.addEventListener('change', () => {
            gallerySelected.clear();
            if (gallerySelectAll.checked) galleryItems().forEach(name => gallerySelected.add(name));
            renderGallery();
        });
        galleryImages?.addEventListener('change', event => {
            const name = event.target.dataset.galleryChoose;
            if (!name) return;
            if (event.target.checked) gallerySelected.add(name);
            else gallerySelected.delete(name);
            updateGallerySelection();
        });
        galleryDelete?.addEventListener('click', () => {
            if (root.dataset.galleryPreserveLast === '1' && galleryItems().every(name => gallerySelected.has(name))) {
                status(galleryStatus, root.dataset.galleryPreserveMessage, 'error');
                return;
            }
            gallery.value = galleryItems().filter(name => !gallerySelected.has(name)).join(',');
            gallerySelected.clear();
            renderGallery();
        });

        async function uploadImage(file) {
            if (!galleryTypes.has(file.type)) throw new Error(root.dataset.galleryInvalid);
            const args = new FormData();
            args.set('file', file, crypto.randomUUID() + galleryTypes.get(file.type));
            if (new URL(root.dataset.galleryUrl, location.origin).pathname === '/__demo/api') args.set('bootstrapProducts', '1');
            args.set('csrf-token', form.elements.namedItem('csrf-token').value);
            const data = await json(root.dataset.galleryUrl, { method: 'POST', body: args, signal });
            if (!/^[A-Za-z0-9_.-]+$/.test(data.filename ?? '')) throw new Error(requestError);
            return data.filename;
        }

        async function uploadEditorImage(file) {
            if (saving || uploading) throw new Error(root.dataset.saving);
            uploading = true;
            submit.disabled = true;
            try {
                return await uploadImage(file);
            } finally {
                uploading = false;
                submit.disabled = saving || readOnly;
            }
        }

        function updateCoverPreview(field) {
            const preview = select(field.closest('.za-product-form-grid'), 'product-cover-preview');
            if (!preview) return;
            const cached = previewFiles.get(field);
            if (cached) URL.revokeObjectURL(cached);
            preview.dataset.initialSource ??= preview.getAttribute('src') ?? '';
            const file = field.files[0];
            if (file) previewFiles.set(field, URL.createObjectURL(file));
            else previewFiles.delete(field);
            const src = previewFiles.get(field) || preview.dataset.initialSource;
            if (src) preview.src = src;
            else preview.removeAttribute('src');
            preview.hidden = !src;
            const reset = select(field.parentElement, 'product-cover-reset');
            if (reset) reset.hidden = !file;
        }

        function assignCover(field, file) {
            if (!file?.type.startsWith('image/')) {
                status(notice, root.dataset.galleryInvalid, 'error');
                return;
            }
            const transfer = new DataTransfer();
            transfer.items.add(file);
            field.files = transfer.files;
            field.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function reveal(control, visible) {
            control.closest('label').hidden = !visible;
            control.disabled = !visible;
        }

        function syncPrices() {
            for (const group of priceGroups()) {
                const paid = select(group, 'product-paid')?.value !== '1';
                const mode = select(group, 'game-discount')?.value;
                const enabled = mode ? mode !== 'none' : paid && select(group, 'product-discount')?.value === '1';
                const conditions = {
                    paid,
                    discount: enabled,
                    timed: enabled && (mode === 'limited' || select(group, 'product-timed')?.value === '1'),
                    stock: select(group, 'game-stock')?.value === 'limited' || select(group, 'product-stock')?.value === '1'
                };
                for (const control of group.querySelectorAll('[data-product-condition]')) {
                    reveal(control, conditions[control.dataset.productCondition]);
                }
            }
        }

        function syncBranch() {
            const kind = form.elements.namedItem('productType')?.value;
            const gameType = select(form, 'game-type')?.value;
            for (const branch of form.querySelectorAll('[data-product-kind], [data-game-kind]')) {
                const active = branch.dataset.productKind ? branch.dataset.productKind === kind : branch.dataset.gameKind === gameType;
                branch.hidden = !active;
                branch.disabled = !active;
            }
            if (skins) {
                for (const control of form.querySelectorAll('[data-skin-choice]')) reveal(control, control.dataset.skinChoice === skins.value);
            }
            syncPrices();
        }

        function setMarketingMode(value) {
            if (!mode) return;
            mode.value = value;
            form.elements.namedItem('productType').value = value === 'minecraft' ? 'minecraft' : 'software';
            for (const button of modeButtons) {
                const active = button.dataset.productModeTab === value;
                button.classList.toggle('active', active);
                button.setAttribute('aria-selected', String(active));
                button.tabIndex = active ? 0 : -1;
            }
            syncBranch();
            rich.activate(form);
        }
        modeButtons.forEach((button, index) => {
            button.addEventListener('click', () => setMarketingMode(button.dataset.productModeTab));
            button.addEventListener('keydown', event => {
                const offsets = { ArrowRight: 1, ArrowLeft: -1, Home: -index, End: modeButtons.length - 1 - index };
                if (!(event.key in offsets)) return;
                event.preventDefault();
                const selected = modeButtons[(index + offsets[event.key] + modeButtons.length) % modeButtons.length];
                setMarketingMode(selected.dataset.productModeTab);
                selected.focus();
            });
        });

        function parseList(input) {
            try {
                const rows = JSON.parse(input.value);
                return Array.isArray(rows) ? rows : [];
            } catch { return []; }
        }

        function addSalesRow(collection, item = {}) {
            const type = collection.dataset.salesCollection;
            const template = root.querySelector('[data-sales-template="' + type + '"]');
            const row = template.content.firstElementChild.cloneNode(true);
            for (const field of row.querySelectorAll('[data-sales-property]')) {
                const key = field.name;
                field.dataset.salesProperty = key;
                field.removeAttribute('name');
                let value = item[key];
                if (key === 'question') value ??= item.title;
                if (key === 'mode') value ??= item.selection;
                if (key === 'max_quantity') value ??= item.maxQuantity;
                if (field.type === 'checkbox') field.checked = Boolean(value);
                else if (value != null) field.value = Array.isArray(value) ? value.join('\n') : String(value);
            }
            select(collection, 'sales-rows').append(row);
            return row;
        }

        function syncSalesRow(row) {
            const selectType = row.querySelector('[data-sales-property="type"]');
            const quantityMode = row.querySelector('[data-sales-property="mode"]');
            if (selectType) reveal(row.querySelector('[data-sales-property="options"]'), selectType.value === 'select');
            if (quantityMode) reveal(row.querySelector('[data-sales-property="max_quantity"]'), quantityMode.value === 'quantity');
        }

        function initializeSales(scope) {
            for (const collection of scope.querySelectorAll('[data-sales-collection]')) {
                for (const item of parseList(select(collection, 'sales-value'))) syncSalesRow(addSalesRow(collection, item));
            }
        }

        function addFeature(item = {}) {
            const row = featureTemplate.content.firstElementChild.cloneNode(true);
            select(row, 'game-feature-name').value = item.name ?? '';
            select(row, 'game-feature-description').value = item.description ?? '';
            select(row, 'game-feature-name').removeAttribute('name');
            select(row, 'game-feature-description').removeAttribute('name');
            for (const [position, pkg] of activePackages().entries()) {
                addFeatureCell(row, pkg, item.values?.[position] ?? '');
            }
            featureRows.append(row);
            return row;
        }

        function addFeatureCell(row, pkg, value = '') {
            const field = element('label', 'za-product-field');
            const name = pkg.querySelector('[name$="[name]"]').value.trim();
            const position = activePackages().indexOf(pkg) + 1;
            const label = element('span', '', name || String(position));
            const input = element('input', 'form-control');
            input.value = value;
            input.dataset.gameFeaturePackage = pkg.dataset.packageIndex;
            field.append(label, input);
            select(row, 'game-feature-values').append(field);
        }

        function addPackage() {
            const section = packageTemplate.content.firstElementChild.cloneNode(true);
            section.dataset.packageIndex = String(nextPackage);
            for (const field of section.querySelectorAll('[name^="products[0]"]')) {
                field.name = field.name.replace('products[0]', 'products[' + nextPackage + ']');
            }
            nextPackage++;
            packages.append(section);
            comparison.closest('[data-game-comparison]').hidden = false;
            tabs.mount(section);
            rich.observe(section);
            selects.observe(section);
            for (const row of featureRows.children) addFeatureCell(row, section);
            syncPrices();
            section.querySelector('input')?.focus();
        }

        function placePackage(source, target, after) {
            if (!target || target === source) return;
            if (after) target.after(source);
            else target.before(source);
            for (const row of featureRows.children) {
                const fields = select(row, 'game-feature-values');
                for (const pkg of activePackages()) {
                    const input = fields.querySelector('[data-game-feature-package="' + pkg.dataset.packageIndex + '"]');
                    fields.append(input.closest('label'));
                }
            }
        }

        function clearPackageDrop() {
            packageDrop?.removeAttribute('data-package-drop');
            packageDrop = null;
        }
        packages?.addEventListener('dragstart', event => {
            const grip = event.target.closest('[data-game-package-grip]');
            if (!grip) return;
            draggingPackage = grip.closest('[data-game-package]');
            event.dataTransfer.setData('text/plain', draggingPackage.dataset.packageIndex);
            event.dataTransfer.effectAllowed = 'move';
        });
        packages?.addEventListener('dragover', event => {
            if (!draggingPackage) return;
            const target = event.target.closest('[data-game-package]');
            if (!target || target === draggingPackage) {
                clearPackageDrop();
                return;
            }
            event.preventDefault();
            clearPackageDrop();
            packageDrop = target;
            const bounds = target.getBoundingClientRect();
            target.dataset.packageDrop = event.clientY > bounds.top + bounds.height / 2 ? 'after' : 'before';
            event.dataTransfer.dropEffect = 'move';
        });
        packages?.addEventListener('drop', event => {
            if (!draggingPackage || !packageDrop) return;
            event.preventDefault();
            placePackage(draggingPackage, packageDrop, packageDrop.dataset.packageDrop === 'after');
            clearPackageDrop();
        });
        packages?.addEventListener('dragend', () => {
            draggingPackage = null;
            clearPackageDrop();
        });
        packages?.addEventListener('keydown', event => {
            const grip = event.target.closest('[data-game-package-grip]');
            if (!grip || !event.altKey || !['ArrowUp', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            const source = grip.closest('[data-game-package]');
            const after = event.key === 'ArrowDown';
            placePackage(source, after ? source.nextElementSibling : source.previousElementSibling, after);
            grip.focus();
        });

        function addServer(pkg) {
            const container = select(pkg, 'game-servers');
            const selectInput = serverTemplate.content.querySelector('select');
            const row = serverTemplate.content.firstElementChild.cloneNode(true);
            const field = row.querySelector('select');
            const used = Array.from(container.querySelectorAll('select'), input =>
                Number(input.name.match(/\[servers\]\[(\d+)\]/)?.[1]));
            field.name = 'products[' + pkg.dataset.packageIndex + '][servers][' + (Math.max(-1, ...used) + 1) + '][id]';
            if (selectInput.options.length <= 1) field.required = false;
            container.append(row);
            field.focus();
        }

        function removeRow(button) {
            const row = button.closest('.za-product-repeat-row, [data-game-package]');
            if (row.hasAttribute('data-game-package')) {
                if (activePackages().length <= 1) return;
                for (const field of featureRows.querySelectorAll('[data-game-feature-package="' + row.dataset.packageIndex + '"]')) {
                    field.closest('label').remove();
                }
            }
            rich.dispose(row);
            selects.dispose(row);
            for (const field of row.querySelectorAll('[data-product-cover-input]')) {
                if (previewFiles.has(field)) URL.revokeObjectURL(previewFiles.get(field));
                previewFiles.delete(field);
            }
            row.remove();
            if (row.hasAttribute('data-game-package') && !activePackages().length) comparison.closest('[data-game-comparison]').hidden = true;
        }

        function buildPayload() {
            const body = new FormData(form);
            if (new URL(form.action, location.origin).pathname === '/__demo/api') body.set('bootstrapProducts', '1');
            body.delete('galleryUpload');
            if (gallery && !gallery.matches(':disabled')) body.set(gallery.name, galleryItems().join(','));
            for (const collection of form.querySelectorAll('[data-sales-collection]')) {
                const hidden = select(collection, 'sales-value');
                if (hidden.matches(':disabled')) continue;
                const values = Array.from(select(collection, 'sales-rows').children, row => {
                    const fields = Array.from(row.querySelectorAll('[data-sales-property]')).filter(field => !field.matches(':disabled'));
                    return Object.fromEntries(fields.map(field => [field.dataset.salesProperty,
                        field.type === 'checkbox' ? field.checked : field.value]));
                });
                body.set(hidden.name, JSON.stringify(values));
            }
            for (const variants of form.querySelectorAll('[data-sales-variants]:not(:disabled)')) {
                body.delete(variants.name);
                body.set(variants.name.slice(0, -2), JSON.stringify(Array.from(variants.selectedOptions, option => Number(option.value))));
            }
            if (comparison && !comparison.matches(':disabled')) {
                const comparisonData = Array.from(featureRows.children, row => ({
                    name: select(row, 'game-feature-name').value.trim(),
                    description: select(row, 'game-feature-description').value.trim(),
                    values: Object.fromEntries(activePackages().map((pkg, index) => [
                        index, row.querySelector('[data-game-feature-package="' + pkg.dataset.packageIndex + '"]').value
                    ]))
                }));
                body.set(comparison.name, JSON.stringify(comparisonData));
            }
            for (const row of form.querySelectorAll('[data-game-server]')) {
                const server = row.querySelector('select');
                if (server.matches(':disabled') || !server.value) {
                    body.delete(server.name);
                    continue;
                }
                const prefix = server.name.slice(0, -4);
                for (const [index, command] of Array.from(row.querySelectorAll('[data-game-command]')).entries()) {
                    body.append(prefix + '[commands][' + index + '][cmd]', select(command, 'command-value').value);
                    body.append(prefix + '[commands][' + index + '][desc]', select(command, 'command-description').value);
                }
            }
            for (const field of form.querySelectorAll('[data-game-product-ids]:not(:disabled)')) {
                body.delete(field.name);
                for (const id of field.value.split(/[,\s]+/).filter(id => /^\d+$/.test(id))) body.append(field.name + '[]', id);
            }
            for (const input of form.querySelectorAll('[data-game-roles]:not(:disabled)')) {
                const prefix = input.name.replace(/\[role_ids\]\[\]$/, '');
                for (const option of input.selectedOptions) body.append(prefix + '[roles][]', option.textContent.trim());
            }
            return body;
        }

        form.addEventListener('change', event => {
            syncBranch();
            if (event.target.matches('[data-product-cover-input]')) updateCoverPreview(event.target);
            if (event.target.matches('[data-game-show-gui]')) {
                select(event.target.closest('[data-product-tab]'), 'game-gui-fields').hidden = !event.target.checked;
            }
            const row = event.target.closest('[data-sales-rows] > div');
            if (row) syncSalesRow(row);
        });
        form.addEventListener('click', event => {
            const button = event.target.closest('button');
            if (!button) return;
            if (button.hasAttribute('data-image-library-open') && imageLibrary) {
                event.preventDefault();
                const field = button.parentElement.querySelector('input[type="file"]');
                imageLibrary.open(button, field.accept, async file => {
                    if (field === galleryFiles) {
                        const name = await uploadEditorImage(file);
                        gallery.value = [...galleryItems(), name].join(',');
                        renderGallery();
                    } else assignCover(field, file);
                });
            } else if (button.hasAttribute('data-product-cover-reset')) {
                const field = select(button.parentElement, 'product-cover-input');
                field.value = '';
                updateCoverPreview(field);
            } else if (button.hasAttribute('data-sales-add')) syncSalesRow(addSalesRow(button.closest('[data-sales-collection]')));
            else if (button.hasAttribute('data-product-remove-row')) removeRow(button);
            else if (button.hasAttribute('data-game-add-package')) addPackage();
            else if (button.hasAttribute('data-game-add-server')) addServer(button.closest('[data-game-package]'));
            else if (button.hasAttribute('data-game-add-command')) {
                const commands = select(button.closest('[data-game-server]'), 'game-commands');
                commands.append(commandTemplate.content.cloneNode(true));
            } else if (button.hasAttribute('data-game-add-feature')) addFeature();
            else if (button.hasAttribute('data-gallery-remove')) {
                if (root.dataset.galleryPreserveLast === '1' && galleryItems().length === 1) {
                    status(galleryStatus, root.dataset.galleryPreserveMessage, 'error');
                    return;
                }
                const index = Number(button.dataset.galleryRemove);
                gallerySelected.delete(galleryItems()[index]);
                gallery.value = galleryItems().filter((name, position) => position !== index).join(',');
                renderGallery();
            } else if (button.dataset.productAddRow === 'video') {
                const template = root.querySelector('[data-product-row-template="video"]');
                form.querySelector('[data-product-rows="video"]').append(template.content.cloneNode(true));
            }
        });
        let invalidField = false;
        form.addEventListener('invalid', event => {
            if (invalidField) return;
            invalidField = true;
            tabs.reveal(event.target);
            const details = event.target.closest('details');
            if (details) details.open = true;
            setTimeout(() => { invalidField = false; }, 0);
        }, true);
        form.addEventListener('product-editor-error', event => status(notice, event.detail, 'error'));
        signal.addEventListener('abort', () => previewFiles.forEach(url => URL.revokeObjectURL(url)), { once: true });
        gallery?.addEventListener('change', renderGallery);
        async function uploadGallery(files) {
            if (!files.length || uploading || saving) return;
            uploading = true;
            submit.disabled = true;
            galleryFiles.disabled = true;
            status(galleryStatus, root.dataset.galleryUploading);
            try {
                for (const file of files) {
                    const filename = await uploadImage(file);
                    if (signal.aborted) return;
                    gallery.value = [...galleryItems(), filename].join(',\n');
                    renderGallery();
                }
                status(galleryStatus, '');
            } catch (error) {
                if (!signal.aborted) status(galleryStatus, error.message, 'error');
            } finally {
                uploading = false;
                galleryFiles.value = '';
                galleryFiles.disabled = false;
                submit.disabled = saving || readOnly;
            }
        }
        galleryFiles?.addEventListener('change', () => uploadGallery(Array.from(galleryFiles.files)));
        mountFileDrop(form, '[data-product-cover-drop], [data-product-upload]', () => saving || uploading, (target, files) => {
            if (target === galleryDrop) uploadGallery(files);
            else assignCover(select(target, 'product-cover-input'), files[0]);
        });
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (saving || uploading || readOnly) return;
            if (packages && !packages.closest('fieldset:disabled') && !activePackages().length) {
                status(notice, root.dataset.packageRequired, 'error');
                select(form, 'game-add-package').focus();
                return;
            }
            rich.sync();
            const body = buildPayload();
            saving = true;
            submit.disabled = true;
            status(notice, root.dataset.saving);
            try {
                const result = await json(form.action, { method: 'POST', body });
                if (signal.aborted) return;
                productFlash = result.message || root.dataset.success;
                if (history.state?.productReturn) history.back();
                else {
                    const url = new URL(root.dataset.listUrl, location.origin);
                    if (root.dataset.returnView === 'categories') url.searchParams.set('gorunum', 'kategoriler');
                    history.replaceState({ zonelyPanel: true }, '', url);
                    navigate(url, false);
                }
            } catch (error) {
                if (!signal.aborted) status(notice, error.message, 'error');
            } finally {
                saving = false;
                submit.disabled = uploading || readOnly;
            }
        });
        if (comparison) for (const row of parseList(comparison)) addFeature(row);
        initializeSales(form);
        if (mode) setMarketingMode(mode.value);
        else syncBranch();
        renderGallery();
        mountProductCosmetics(root, signal);
        mountPlayerSkin(form, signal);
        mountCategoryGui(form, signal);
        const provider = select(form, 'product-provider-fields');
        if (provider) mountProductProvider(provider, root, signal);
    }

    function mountProductProvider(fields, editor, signal) {
        const mode = select(fields, 'product-service-type');
        const provider = select(fields, 'product-provider');
        const service = select(fields, 'product-service');
        const notice = select(fields, 'product-provider-status');
        const counts = Array.from(fields.querySelectorAll('[data-product-provider-count]'));
        let providersLoaded = false;
        let services = [];
        let request;

        function replaceOptions(control, rows, key) {
            const selected = control.value;
            const previousLabel = control.selectedOptions[0]?.textContent ?? selected;
            const options = rows.map(row => new Option(row.name || row[key], String(row[key])));
            if (selected && !rows.some(row => String(row[key]) === selected)) options.push(new Option(previousLabel, selected));
            control.replaceChildren(control.options[0], ...options);
            control.value = selected;
        }

        function setCounts() {
            const selected = services.find(item => String(item.service) === service.value);
            if (!selected) return;
            counts[0].value = selected.min;
            counts[1].value = selected.max;
        }

        async function loadServices() {
            request?.abort();
            if (mode.value !== 'provider' || !provider.value) return;
            const controller = new AbortController();
            request = controller;
            try {
                const url = new URL(editor.dataset.serviceUrl, location.origin);
                url.searchParams.set('provider_id', provider.value);
                const result = await json(url, { signal: controller.signal });
                if (controller.signal.aborted || signal.aborted) return;
                services = result.data;
                replaceOptions(service, services, 'service');
                setCounts();
                status(notice, '');
            } catch (error) {
                if (!controller.signal.aborted && !signal.aborted) status(notice, error.message, 'error');
            }
        }

        async function updateProviderFields() {
            const visible = mode.value === 'provider';
            for (const control of [provider, service, ...counts]) {
                control.closest('label').hidden = !visible;
                control.disabled = !visible;
            }
            if (!visible) {
                request?.abort();
                status(notice, '');
                return;
            }
            try {
                if (!providersLoaded) {
                    const result = await json(editor.dataset.providerUrl, { signal });
                    replaceOptions(provider, result.data, 'id');
                    providersLoaded = true;
                }
                loadServices();
            } catch (error) {
                if (!signal.aborted && mode.value === 'provider') status(notice, error.message, 'error');
            }
        }
        mode.addEventListener('change', updateProviderFields);
        provider.addEventListener('change', () => {
            service.replaceChildren(service.options[0]);
            service.value = '';
            for (const count of counts) count.value = '';
            loadServices();
        });
        service.addEventListener('change', setCounts);
        signal.addEventListener('abort', () => request?.abort(), { once: true });
        updateProviderFields();
    }

    function mountDashboard(root, signal) {
        const range = select(root, 'dashboard-range');
        const series = Array.from(root.querySelectorAll('[data-dashboard-series]'));
        const chart = select(root, 'dashboard-chart');
        const axis = select(root, 'dashboard-axis');
        const products = select(root, 'dashboard-products');
        const salesBar = select(root, 'dashboard-sales-bar');
        const heatmap = select(root, 'dashboard-heatmap');
        const notice = select(root, 'dashboard-status');
        const dateEditor = select(root, 'period-dialog');
        const dateButton = select(root, 'period-open');
        const dateError = select(root, 'period-error');
        const supportBars = select(root, 'support-bars');
        const metricFields = Array.from(root.querySelectorAll('[data-metric]'));
        const shortDate = new Intl.DateTimeFormat(locale, { day: 'numeric', month: 'short', timeZone: 'UTC' });
        const compactDate = new Intl.DateTimeFormat(locale, { day: '2-digit', month: '2-digit', year: '2-digit', timeZone: 'UTC' });
        const day = 86_400_000;
        let trend;
        let current;
        let chartStart;
        let chartEnd;

        function drawChart() {
            closeTooltip();
            chart.replaceChildren();
            axis.replaceChildren();
            if (!trend?.labels) return;
            const active = Object.fromEntries(series.map(button => [button.dataset.dashboardSeries, button.getAttribute('aria-pressed') === 'true']));
            const counts = trend.counts || [];
            const maximumCount = Math.max(5, Math.ceil(Math.max(0, ...counts) / 5) * 5);
            const maximumSales = Math.max(100, Math.max(0, ...(trend.revenue || []), ...(trend.purchase_total || [])));
            const step = Math.pow(10, Math.floor(Math.log10(maximumSales)));
            const maximumMoney = Math.ceil(maximumSales / (step * 2)) * step * 2;
            const dayCount = Math.round((chartEnd - chartStart) / day) + 1;
            const plotted = new Map(trend.labels.map((label, index) => [Date.parse(label), index]));
            const svgNode = name => document.createElementNS('http://www.w3.org/2000/svg', name);
            const svg = svgNode('svg');
            svg.setAttribute('viewBox', '0 0 1000 200');
            svg.setAttribute('preserveAspectRatio', 'none');
            svg.setAttribute('aria-hidden', 'true');
            for (const key of ['revenue', 'purchase_total']) {
                if (!active[key]) continue;
                const line = svgNode('polyline');
                const points = [];
                const stride = Math.max(1, Math.ceil(dayCount / 720));
                for (let index = 0; index < dayCount; index += stride) {
                    const found = plotted.get(chartStart + index * day);
                    const amount = Number(trend[key]?.[found]) || 0;
                    points.push(((index + .5) / dayCount * 1000).toFixed(2) + ',' + (198 - amount / maximumMoney * 190).toFixed(2));
                }
                line.setAttribute('points', points.join(' '));
                line.setAttribute('vector-effect', 'non-scaling-stroke');
                line.setAttribute('class', key === 'revenue' ? 'za-revenue-line' : 'za-sales-line');
                svg.append(line);
            }
            const putTicks = (name, max) => {
                const column = select(root, name);
                const ticks = Array.from({ length: 5 }, (_, index) => {
                    const tick = document.createElement('span');
                    tick.textContent = number.format(max * (4 - index) / 4);
                    return tick;
                });
                column.replaceChildren(...ticks);
            };
            putTicks('chart-left', maximumMoney);
            putTicks('chart-right', maximumCount);
            trend.labels.forEach((label, index) => {
                const amount = Number(counts[index]) || 0;
                const offset = (Date.parse(label) - chartStart) / day;
                if (!active.counts || amount <= 0 || !Number.isFinite(offset) || offset < 0 || offset >= dayCount) return;
                const bar = document.createElement('span');
                bar.className = 'za-chart-bar';
                bar.setAttribute('aria-hidden', 'true');
                bar.style.setProperty('--za-bar-height', amount / maximumCount * 90 + '%');
                bar.style.setProperty('--za-bar-left', (offset + .5) / dayCount * 100 + '%');
                bar.style.setProperty('--za-bar-width', 75 / dayCount + '%');
                bar.title = label + ' · ' + number.format(amount);
                chart.append(bar);
            });
            chart.append(svg);
            const intervals = Math.min(5, dayCount - 1);
            for (let position = 0; position <= intervals; position++) {
                const tick = document.createElement('span');
                const offset = intervals ? Math.round(position * (dayCount - 1) / intervals) : 0;
                tick.textContent = shortDate.format(chartStart + offset * day);
                axis.append(tick);
            }
            const samples = Math.min(dayCount, 93);
            for (let index = 0; index < samples; index++) {
                const offset = Math.round(index * (dayCount - 1) / Math.max(1, samples - 1));
                const date = chartStart + offset * day;
                const match = plotted.get(date);
                const values = [panelText('Gelir') + ' ' + number.format(trend.revenue?.[match] || 0),
                    panelText('Satış') + ' ' + number.format(trend.purchase_total?.[match] || 0),
                    panelText('İşlem') + ' ' + number.format(counts[match] || 0)];
                const point = chartPoint(shortDate.format(date) + '\n' + values.join(' · '), 'za-chart-point');
                point.style.width = 100 / samples + '%';
                point.style.left = index * 100 / samples + '%';
                chart.append(point);
            }
            enableChartKeyboard(chart);
            chart.setAttribute('aria-label', panelText('Performans') + ' · ' + shortDate.format(chartStart) + ' – ' + shortDate.format(chartEnd));
        }

        function displayProducts(data) {
            const ranked = [...(data?.items || [])].sort((first, second) => second.value - first.value);
            const total = Number(data?.total) || 0;
            const visible = ranked.slice(0, 5);
            if (ranked.length > 5) visible.push({ name: panelText('Diğer'), value: ranked.slice(5).reduce((sum, row) => sum + Number(row.value), 0) });
            salesBar.replaceChildren(...visible.map(item => {
                const part = chartPoint(item.name + ' · ' + number.format(item.value) + ' ' + panelText('satış'), 'za-sales-segment');
                part.style.flexGrow = Number(item.value) || 0;
                return part;
            }));
            if (!ranked.length) salesBar.textContent = panelText(data ? 'Satış verisi yok.' : 'Satış bilgileri yüklenemedi.');
            enableChartKeyboard(salesBar);
            products.replaceChildren(...ranked.map(item => {
                const row = document.createElement('li');
                const name = document.createElement('span');
                const share = document.createElement('small');
                const quantity = document.createElement('strong');
                name.textContent = item.name;
                share.textContent = '%' + number.format(total ? Math.round(1000 * item.value / total) / 10 : 0);
                quantity.textContent = number.format(item.value);
                if (item.category) titled(row, panelText('Kategori') + ': ' + item.category);
                row.append(name, share, quantity);
                return row;
            }));
        }

        function displayActivity(data) {
            closeTooltip();
            const points = (data?.labels || []).map((label, index) => {
                const registrations = Number(data.registrations?.[index]) || 0;
                const logins = Number(data.logins?.[index]) || 0;
                const unique = Number(data.unique_logins?.[index]) || 0;
                return [Date.parse(label), { registrations, logins, activity: registrations + (unique || logins) }];
            });
            const values = new Map(points);
            const peak = Math.max(1, ...points.map(([, point]) => point.activity));
            const cells = Array.from({ length: 140 }, (_, index) => {
                const periodDay = chartEnd - (139 - index) * day;
                const point = values.get(periodDay);
                let label = shortDate.format(periodDay) + ' · ' + panelText('%s kayıt').replace('%s', number.format(point?.registrations || 0));
                if (data?.login_available) label += ' · ' + panelText('%s giriş').replace('%s', number.format(point?.logins || 0));
                const cell = chartPoint(label, 'za-heatmap-cell');
                if (point?.activity) cell.dataset.activity = String(Math.ceil(4 * point.activity / peak));
                return cell;
            });
            heatmap.replaceChildren(...cells);
            enableChartKeyboard(heatmap);
        }

        function displayMetrics(data) {
            metricFields.forEach(field => {
                const key = field.dataset.metric;
                const value = data[key];
                let label = value ?? '—';
                field.dataset.tone = '';
                if (typeof value === 'number') {
                    if (key.endsWith('_pct') || key.endsWith('_rate')) label = number.format(value) + '%';
                    else label = number.format(value);
                    if (key.endsWith('_pct') && value > 0) label = '+' + label;
                    if (key.endsWith('_pct') && value > 0) field.dataset.tone = 'success';
                    if (key === 'new_users') label = panelText('Yeni kayıt +%s').replace('%s', label);
                    if (key === 'total' && field.dataset.metricContext === 'open') label = panelText('Toplam %s talep').replace('%s', label);
                }
                field.textContent = label;
            });
        }

        async function load() {
            if (signal.aborted) return;
            current?.abort();
            const controller = new AbortController();
            current = controller;
            status(notice, panelText('Yükleniyor...'));
            const params = new FormData(range);
            chartStart = Date.parse(params.get('start'));
            chartEnd = Date.parse(params.get('end'));
            dateButton.textContent = compactDate.format(chartStart) + ' - ' + compactDate.format(chartEnd);
            const fields = ['summary', 'trend', 'auth-summary', 'support-summary', 'products', 'auth-trend'];
            const tasks = fields.map(action => {
                const url = new URL(root.dataset.endpoint, location.origin);
                url.searchParams.set('action', action);
                url.searchParams.set('start', params.get('start'));
                url.searchParams.set('end', params.get('end'));
                return json(url, { signal: controller.signal });
            });
            const results = await Promise.allSettled(tasks);
            if (controller.signal.aborted || signal.aborted) return;
            const [summary, activity, auth, support, sales, authTrend] = results.map(result => result.value);
            displayMetrics({ ...summary, ...auth, ...support, registrations: auth?.new_users,
                purchase_units: sales?.total,
                login_count: auth?.login_available ? auth.login_count : null,
                unique_logins: auth?.login_available ? auth.unique_logins : null });
            displayProducts(sales);
            displayActivity(authTrend);
            renderSupportBars(supportBars, support);
            trend = activity;
            drawChart();
            const failed = results.filter(result => result.status === 'rejected').length;
            status(notice, failed ? panelText('Bazı veriler yüklenemedi. Tarih aralığını tekrar uygulayın.') : '', failed ? 'error' : '');
        }

        signal.addEventListener('abort', () => current?.abort(), { once: true });
        range.addEventListener('submit', event => {
            event.preventDefault();
            const { start, end } = range.elements;
            if (start.value > end.value) {
                status(dateError, panelText('Başlangıç tarihi bitiş tarihinden sonra olamaz.'), 'error');
                return;
            }
            dateEditor.close();
            load();
        });
        dateButton.addEventListener('click', () => {
            status(dateError, '');
            range.elements.start.value = new Date(chartStart).toISOString().slice(0, 10);
            range.elements.end.value = new Date(chartEnd).toISOString().slice(0, 10);
            closeTooltip();
            dateEditor.showModal();
        });
        select(root, 'period-close').addEventListener('click', () => dateEditor.close());
        root.querySelectorAll('[data-period-move]').forEach(button => {
            button.addEventListener('click', () => {
                const offset = (chartEnd - chartStart + day) * Number(button.dataset.periodMove);
                range.elements.start.value = new Date(chartStart + offset).toISOString().slice(0, 10);
                range.elements.end.value = new Date(chartEnd + offset).toISOString().slice(0, 10);
                load();
            });
        });
        for (const button of series) {
            button.addEventListener('click', () => {
                button.setAttribute('aria-pressed', String(button.getAttribute('aria-pressed') !== 'true'));
                drawChart();
            });
        }
        const players = select(root, 'player-pulse');
        if (players) mountPlayerPulse(players, signal);
        mountDashboardWeather(root, signal);
        mountDashboardLayout(root);
        const restore = mountDashboardWorkspace(root, signal);
        load();
        return restore;
    }

    function chartPoint(label, className) {
        const button = titled(element('button', className), label);
        button.type = 'button';
        button.setAttribute('aria-label', label);
        button.tabIndex = -1;
        return button;
    }

    function enableChartKeyboard(host) {
        const buttons = Array.from(host.querySelectorAll('button[data-tip]:not([hidden])'));
        if (!buttons.length) return;
        buttons.at(-1).tabIndex = 0;
        host.onkeydown = event => {
            const current = buttons.indexOf(event.target);
            const moves = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -1, ArrowDown: 1 };
            if (current < 0 || !(event.key in moves)) return;
            event.preventDefault();
            const next = buttons[Math.min(buttons.length - 1, Math.max(0, current + moves[event.key]))];
            event.target.tabIndex = -1;
            next.tabIndex = 0;
            next.focus();
        };
    }

    function renderSupportBars(host, data) {
        if (!data) {
            host.textContent = panelText('Veri yüklenemedi.');
            return;
        }
        const counts = [['Açık', Math.max(0, data.open - data.user_reply)], ['Cevaplandı', data.answered],
            ['Kullanıcı yanıtı', data.user_reply], ['Kapalı', data.closed]];
        host.replaceChildren(...counts.map(([key, count]) => {
            const label = panelText(key);
            const percentValue = Math.round(100 * count / Math.max(1, data.total));
            const row = titled(element('div', 'za-support-line'), label + ' · ' + number.format(count) + ' · %' + percentValue);
            row.tabIndex = 0;
            const progress = element('span', 'za-support-progress');
            const bar = element('i');
            bar.style.width = percentValue + '%';
            progress.append(bar);
            row.append(element('span', '', label), progress, element('strong', '', number.format(count)));
            return row;
        }));
    }

    function mountDashboardWeather(root, signal) {
        const chip = select(root, 'weather');
        const timestamp = select(chip, 'weather-clock');
        const value = select(chip, 'weather-value');
        const conditions = { 0: 'Açık hava', 1: 'Az bulutlu', 2: 'Parçalı bulutlu', 3: 'Bulutlu', 45: 'Sisli', 48: 'Sisli',
            51: 'Hafif çisenti', 53: 'Çisenti', 55: 'Yoğun çisenti', 61: 'Hafif yağmur', 63: 'Yağmur', 65: 'Kuvvetli yağmur',
            71: 'Hafif kar', 73: 'Kar', 75: 'Kuvvetli kar', 80: 'Hafif sağanak', 81: 'Sağanak', 82: 'Kuvvetli sağanak',
            95: 'Gök gürültülü', 96: 'Dolu', 99: 'Kuvvetli dolu' };
        const format = new Intl.DateTimeFormat(locale, { hour: '2-digit', minute: '2-digit' });
        const date = new Intl.DateTimeFormat(locale, { day: '2-digit', month: 'short' });
        let city = 'İstanbul';
        function clock() {
            const now = new Date();
            timestamp.textContent = format.format(now) + ' · ' + date.format(now) + ' · ' + city;
            chip.dataset.tip = value.textContent + '\n' + timestamp.textContent;
        }
        function showWeather(current) {
            if (!Number.isFinite(current?.temperature_2m)) return;
            value.textContent = Math.round(current.temperature_2m) + '°C · ' + panelText(conditions[current.weather_code] || 'Hava durumu');
            clock();
        }
        async function weather(latitude, longitude) {
            if (signal.aborted) return;
            const url = new URL('https://api.open-meteo.com/v1/forecast');
            url.search = new URLSearchParams({ latitude, longitude, current: 'temperature_2m,weather_code', timezone: 'auto' });
            try {
                const { current } = await json(url, { signal });
                if (!signal.aborted) showWeather(current);
            } catch {}
        }
        clock();
        const timer = setInterval(clock, 30_000);
        signal.addEventListener('abort', () => clearInterval(timer), { once: true });
        if (root.hasAttribute('data-local-preview')) {
            showWeather({ temperature_2m: 24, weather_code: 1 });
        } else {
            weather(41.0082, 28.9784);
        }
        chip.addEventListener('click', () => {
            if (root.hasAttribute('data-local-preview') || !navigator.geolocation) return;
            navigator.geolocation.getCurrentPosition(({ coords }) => {
                city = panelText('Konumunuz');
                weather(coords.latitude, coords.longitude);
            }, () => {}, { maximumAge: 600_000, timeout: 4_000 });
        });
    }

    function mountDashboardLayout(root) {
        const grids = Array.from(root.querySelectorAll('[data-layout-grid]'));
        const template = select(root, 'layout-tools');
        const changed = select(root, 'layout-status');
        const widthKey = 'zn26PanelSizes';
        const heightKey = 'zn26PanelHeights';
        let widths = stored(widthKey, {});
        let heights = stored(heightKey, {});
        const originals = new Map(grids.map(grid => [grid, Array.from(grid.children)]));
        let drag;

        function applySize(card) {
            const id = card.dataset.cardKey;
            const columns = Number(widths[id]);
            const height = Number(heights[id]);
            if (columns >= 2 && columns <= 12) card.style.setProperty('--za-custom-columns', columns);
            else card.style.removeProperty('--za-custom-columns');
            if (height >= 90 && height <= 960) card.style.setProperty('--za-custom-height', height + 'px');
            else card.style.removeProperty('--za-custom-height');
        }
        function saveOrder(grid) {
            store(grid.dataset.layoutGrid, Array.from(grid.children, card => card.dataset.cardKey));
        }
        function showMenu(button, opened) {
            const menu = select(button.parentElement, 'layout-menu');
            button.setAttribute('aria-expanded', String(opened));
            menu.hidden = !opened;
        }
        function closeMenus(except) {
            for (const button of root.querySelectorAll('[data-layout-handle][aria-expanded="true"]')) {
                if (button !== except) showMenu(button, false);
            }
        }
        function move(card, command) {
            const grid = card.parentElement;
            const neighbor = command === 'previous' ? card.previousElementSibling : card.nextElementSibling;
            if (!neighbor) return;
            if (command === 'previous') neighbor.before(card);
            else neighbor.after(card);
            saveOrder(grid);
        }
        for (const [grid, cards] of originals) {
            const order = stored(grid.dataset.layoutGrid, []);
            if (Array.isArray(order)) {
                for (const id of order) {
                    const card = cards.find(item => item.dataset.cardKey === id);
                    if (card) grid.append(card);
                }
            }
            for (const card of cards) {
                const content = card.firstElementChild;
                const head = content.querySelector('.za-card-head, .za-kpi-head');
                head.append(template.content.cloneNode(true));
                const handle = select(head, 'layout-handle');
                const label = head.querySelector('h2, span').textContent.trim();
                handle.setAttribute('aria-label', root.dataset.cardMoveLabel + ' · ' + label);
                applySize(card);
                handle.addEventListener('click', () => {
                    closeMenus(handle);
                    showMenu(handle, handle.getAttribute('aria-expanded') !== 'true');
                });
                handle.addEventListener('dragstart', event => {
                    drag = card;
                    closeMenus();
                    card.classList.add('za-card-dragging');
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('text/plain', card.dataset.cardKey);
                });
                handle.addEventListener('dragend', () => {
                    drag = null;
                    card.classList.remove('za-card-dragging');
                    grid.querySelector('.za-card-drop')?.classList.remove('za-card-drop');
                });
                card.addEventListener('dragover', event => {
                    if (!drag || drag === card || drag.parentElement !== grid) return;
                    event.preventDefault();
                    grid.querySelector('.za-card-drop')?.classList.remove('za-card-drop');
                    card.classList.add('za-card-drop');
                });
                card.addEventListener('drop', event => {
                    if (!drag || drag === card || drag.parentElement !== grid) return;
                    event.preventDefault();
                    const slots = Array.from(grid.children);
                    if (slots.indexOf(drag) < slots.indexOf(card)) card.after(drag);
                    else card.before(drag);
                    card.classList.remove('za-card-drop');
                    saveOrder(grid);
                    changed.textContent = 'Kart konumu kaydedildi.';
                });
                select(handle.parentElement, 'layout-menu').addEventListener('click', event => {
                    const command = event.target.closest('[data-layout-command]')?.dataset.layoutCommand;
                    if (!command) return;
                    const id = card.dataset.cardKey;
                    if (command === 'previous' || command === 'next') move(card, command);
                    else if (command === 'wider' || command === 'narrower') {
                        widths[id] = Math.max(2, Math.min(12, (Number(widths[id]) || Number(card.dataset.cardColumns)) + (command === 'wider' ? 1 : -1)));
                        store(widthKey, widths);
                    } else {
                        heights[id] = Math.max(90, Math.min(960, (Number(heights[id]) || content.offsetHeight) + (command === 'taller' ? 24 : -24)));
                        store(heightKey, heights);
                    }
                    applySize(card);
                    showMenu(handle, false);
                    handle.focus({ preventScroll: true });
                    changed.textContent = panelText('Kart düzeni kaydedildi.');
                });
            }
        }
        root.addEventListener('click', event => { if (!event.target.closest('.za-layout-tools')) closeMenus(); });
        root.addEventListener('keydown', event => { if (event.key === 'Escape') closeMenus(); });
        select(root, 'layout-reset').addEventListener('click', () => {
            widths = {};
            heights = {};
            store(widthKey, widths);
            store(heightKey, heights);
            for (const [grid, cards] of originals) {
                grid.append(...cards);
                saveOrder(grid);
                cards.forEach(applySize);
            }
            changed.textContent = panelText('Kart düzeni ilk hâline döndü.');
        });
    }

    function dashboardRows(payload) {
        if (Array.isArray(payload)) return payload;
        return [payload?.data, payload?.items, payload?.rows].find(Array.isArray) || [];
    }

    function chartDate(value) {
        const raw = String(value || '').trim();
        const dotted = raw.match(/^(\d{2})\.(\d{2})\.(\d{4})(.*)$/);
        const date = new Date(dotted ? dotted[3] + '-' + dotted[2] + '-' + dotted[1] + dotted[4].replace(' ', 'T') : raw.replace(' ', 'T'));
        return Number.isNaN(date.getTime()) ? null : date;
    }

    function localDateKey(date) {
        return [date.getFullYear(), String(date.getMonth() + 1).padStart(2, '0'), String(date.getDate()).padStart(2, '0')].join('-');
    }

    function renderDashboardList(host, rows, toEntry, empty) {
        host.replaceChildren(...(rows.length ? rows.map(toEntry) : [element('p', 'za-list-empty', empty)]));
    }

    function dashboardEntry(label, sublabel, detail, href) {
        const row = element(href ? 'a' : 'div', 'za-dashboard-list-row');
        if (href) {
            row.href = href;
            if (href.startsWith('/admin/')) row.setAttribute('data-panel-link', '');
        }
        const copy = element('span', 'za-list-copy');
        copy.append(element('strong', '', label));
        if (sublabel) copy.append(element('small', '', sublabel));
        row.append(copy);
        if (detail) row.append(element('span', 'za-list-detail', detail));
        return row;
    }

    function dashboardUserUrl(value) {
        return /^[1-9]\d{0,17}$/.test(String(value ?? ''))
            ? '/admin/users/forms/users-view/' + value
            : '/admin/users';
    }

    function dashboardTextFromMarkup(value) {
        const template = document.createElement('template');
        template.innerHTML = String(value || '');
        return template.content.textContent.trim();
    }

    function staffMember(user, adminId) {
        const flags = [user.is_online, user.online, user.is_logged, user.logged, user.session_active, user.active_session];
        const active = flags.some(flag => flag === true || /^(1|true|yes|online)$/i.test(String(flag)));
        const expiry = chartDate(user.session_expiry || user.session_expiry_at || user.expiry_at);
        const lastSeen = chartDate(user.last_seen || user.last_activity || user.lastlogin || user.last_login);
        const recentlySeen = lastSeen && lastSeen.getTime() <= Date.now() && Date.now() - lastSeen.getTime() <= 900_000;
        const online = Number(user.id || user.userid || user.user_id || user.mcid) === adminId || active ||
            (expiry && expiry.getTime() > Date.now()) || recentlySeen;
        const roles = (Array.isArray(user.roles) ? user.roles : []).map(role => typeof role === 'string' ? { name: role } : role)
            .filter(role => {
                if (!role?.name || /^default$/i.test(role.name) || /^(1|true)$/i.test(String(role.default_role))) return false;
                const expiry = role.expiry || role.expires_at || role.expiresAt;
                if (!expiry || expiry === '0') return true;
                const numeric = Number(expiry);
                return numeric ? (numeric < 100_000_000_000 ? numeric * 1000 : numeric) > Date.now()
                    : (chartDate(expiry)?.getTime() ?? Infinity) > Date.now();
            });
        roles.sort((first, second) => Number(second.name === user.top_role) - Number(first.name === user.top_role) ||
            (Number(second.weight) || 0) - (Number(first.weight) || 0));
        return { user, online: Boolean(online), role: roles[0] };
    }

    function dashboardRoleLabel(role) {
        const prefix = role?.prefix || role?.pfxOverride;
        if (prefix?.text) return prefix.text;
        return role?.name === 'sahip' ? panelText('Site Sahibi') : role?.name;
    }

    function dashboardAvatar(row, url) {
        if (typeof url !== 'string' || !/^(?:\/(?!\/)|https?:\/\/)/i.test(url)) return row;
        const avatar = element('img', 'za-dashboard-avatar');
        avatar.src = url;
        avatar.alt = '';
        avatar.loading = 'lazy';
        avatar.addEventListener('error', () => avatar.remove(), { once: true });
        row.prepend(avatar);
        return row;
    }

    function mountDashboardWorkspace(root, signal) {
        function get(endpoint, params = {}) {
            const url = new URL(endpoint, location.origin);
            for (const [key, value] of Object.entries(params)) url.searchParams.set(key, value);
            return json(url, { signal });
        }
        function analytics(action, params) {
            return get(root.dataset.endpoint, { action, ...params });
        }
        function appear(node, load, margin = '60px') {
            if (!node) return;
            if (!window.IntersectionObserver) { load(); return; }
            const observer = new IntersectionObserver(entries => {
                if (!entries.some(entry => entry.isIntersecting) || signal.aborted) return;
                observer.disconnect();
                load();
            }, { rootMargin: margin });
            observer.observe(node);
            signal.addEventListener('abort', () => observer.disconnect(), { once: true });
        }
        function consume(promise, host, render) {
            promise.then(data => { if (!signal.aborted) render(data); }).catch(() => {
                if (!signal.aborted) host.replaceChildren(element('p', 'za-list-empty', panelText('Veri yüklenemedi.')));
            });
        }
        const orders = select(root, 'orders');
        const orderList = select(orders, 'order-list');
        const geo = select(root, 'dashboard-traffic');
        const agenda = select(root, 'agenda');
        const activity = select(root, 'dashboard-activity');
        const calendar = mountDashboardAgenda(agenda);
        mountDashboardNotes(select(root, 'notes'));
        mountDashboardEvents(root);
        appear(geo, () => {
            Promise.allSettled([
                analytics('traffic'),
                get('/Files/Assets/admin-panel/dashboard-world.json')
            ]).then(([waf, shapes]) => {
                if (!signal.aborted) renderDashboardTraffic(geo, waf.value, shapes.value, signal);
            });
        });
        appear(agenda, () => consume(get(root.dataset.scheduleEndpoint, {
            ...(root.hasAttribute('data-local-preview') ? {} : { action: 'list' }),
            draw: 1, start: 0, length: 50, 'order[0][column]': 3, 'order[0][dir]': 'asc'
        }), select(agenda, 'agenda-list'), calendar));
        appear(orders, () => consume(analytics('orders'), orderList, data => renderOrderFlow(orders, data)));
        appear(activity, () => {
            const top = select(root, 'top-users');
            const staff = select(root, 'staff-users');
            const users = select(root, 'recent-users');
            const tickets = select(root, 'recent-tickets');
            consume(analytics('top-users'), top, data => renderDashboardList(top, dashboardRows(data).slice(0, 6), row =>
                dashboardEntry(dashboardTextFromMarkup(row.user_html) || '#' + row.user_id,
                    panelText('%s işlem').replace('%s', number.format(row.total_count || 0)), row.total_revenue_formatted, dashboardUserUrl(row.user_id)),
            panelText('Henüz işlem kaydı yok.')));
            consume(get(root.dataset.roleEndpoint, { start: 0, length: 100, page: 1, size: 100 }), staff, data => {
                const ranked = dashboardRows(data).map(user => staffMember(user, Number(root.dataset.accountId))).filter(item => item.role);
                ranked.sort((first, second) => Number(second.online) - Number(first.online) ||
                    (second.role.weight || 0) - (first.role.weight || 0));
                renderDashboardList(staff, ranked.slice(0, 6), ({ user, role, online }) => {
                    const prefix = role.prefix || role.pfxOverride;
                    const row = dashboardEntry(user.username || user.name, online ? panelText('Çevrimiçi') : (user.lastlogin || panelText('Çevrimdışı')),
                        dashboardRoleLabel(role), dashboardUserUrl(user.mcid || user.user_id || user.userid || user.id));
                    row.lastElementChild.classList.add('za-role-chip');
                    const color = prefix?.color;
                    if (/^#[a-f0-9]{6}$/i.test(color || '')) row.lastElementChild.style.color = color;
                    return dashboardAvatar(row, user.avatar_url || user.avatar);
                }, panelText('Yetkili kullanıcı bulunamadı.'));
            });
            consume(analytics('users', { length: 5 }), users, data => renderDashboardList(users, dashboardRows(data), row => {
                const item=dashboardEntry(row.username || dashboardTextFromMarkup(row.profile_link), row.created_at, '',
                    dashboardUserUrl(row.user_id || row.mcid || row.id));
                const flag=countryFlag(row.registration_country,true);
                if (flag) item.querySelector('strong').append(flag);
                return dashboardAvatar(item,row.avatar_url || row.avatar);
            }, panelText('Yeni kullanıcı yok.')));
            consume(analytics('supports', { length: 5 }), tickets, data => renderDashboardList(tickets, dashboardRows(data), row =>
                dashboardEntry(row.title || row.name || row.subject || panelText('Destek Talebi #%s').replace('%s', row.id), row.username, row.status_text, /^[1-9]\d{0,17}$/.test(String(row.id ?? row.ticket_id ?? ''))
                    ? '/admin/supports/ticket/' + (row.id ?? row.ticket_id) : '/admin/supports'),
            panelText('Destek talebi yok.')));
        });
        appear(select(root, 'dashboard-chat'), () => mountDashboardChat(root, signal), '100px');

    }

    function renderDashboardTraffic(root, waf, shapes, signal) {
        const chart = select(root, 'traffic-chart');
        const map = select(root, 'geo-map');
        const list = select(root, 'geo-ledger');
        const regions = new Intl.DisplayNames([locale], { type: 'region', fallback: 'none' });
        const names = row => row.name || row.label || row.country_code || row.country || '—';
        const coordinates = countryMeta.positions;
        const english = new Intl.DisplayNames(['en'], { type: 'region' });
        const aliases = Object.fromEntries(Object.keys(coordinates).flatMap(code =>
            [[english.of(code).toLowerCase(), code], [(regions.of(code) || code).toLowerCase(), code]]));
        aliases.turkey = 'TR';
        const count = value => {
            const parsed = Number(value);
            return Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
        };
        const requestCount = row => count(row.count ?? row.total ?? (count(row.allowed) + count(row.blocked)));
        const countryCounts = Object.entries(waf?.country_counts || {})
            .map(([country_code, value]) => typeof value === 'object' && value !== null
                ? { ...value, country_code } : { country_code, count: value })
            .filter(row => requestCount(row) > 0);
        const countryRows = countryCounts.length ? countryCounts : (Array.isArray(waf?.top_countries) ? waf.top_countries : []);
        const countries = countryRows.filter(Boolean).map(row => {
            const country = String(row.country_code || row.code || names(row)).trim();
            const code = aliases[country.toLowerCase()] || country.toUpperCase();
            const label = /^[A-Z]{2}$/.test(code) ? (regions.of(code) || code) : names(row);
            return { code, label, count: requestCount(row) };
        }).filter(row => row.count > 0).sort((left, right) => right.count - left.count);
        if (Array.isArray(shapes)) {
            const pins = countries.slice(0, 20).filter(country => coordinates[country.code])
                .map(country => ({ ...country, position: coordinates[country.code] }));
            renderDashboardGlobe(map, shapes, pins, signal);
        } else {
            map.textContent = panelText('Harita yüklenemedi.');
        }
        list.style.maxHeight='min(360px, 45vh)';
        list.style.overflowY='auto';
        renderDashboardList(list, countries, row => {
            const item=dashboardEntry(row.label, '', number.format(row.count));
            const flag=countryFlag(row.code);
            if (flag) item.querySelector('strong').prepend(flag);
            return item;
        }, panelText(waf ? 'Ülke verisi bulunamadı.' : 'Veri yüklenemedi.'));

        const series = Array.isArray(waf?.timeseries) ? waf.timeseries.filter(Boolean) : [];
        const rows = series.map(row => {
            const label = String(row.label || row.date || row.timestamp || '').trim();
            const day = String(row.date || label).trim();
            const date = /^(?:\d{4}-\d{2}-\d{2}|\d{2}\.\d{2}\.\d{4})$/.test(day) ? chartDate(day) : null;
            const blocked = count(row.blocked);
            return { label: date ? date.toLocaleDateString(locale, { timeZone: 'UTC' }) : label,
                daily: Boolean(date), requests: Math.max(blocked, requestCount(row)), blocked };
        }).filter(row => row.label);
        const daily = rows.length > 0 && rows.every(row => row.daily);
        const hourly = rows.length > 0 && rows.every(row => /^\d{1,2}:\d{2}$/.test(row.label));
        const period = select(root, 'traffic-period');
        if (period) {
            period.hidden = !daily && !hourly;
            period.textContent = panelText(daily ? 'Son 14 gün' : 'Son 24 saat');
        }
        const visibleRows = rows.slice(daily ? -14 : -24);
        if (!visibleRows.length || !visibleRows.some(row => row.requests > 0)) {
            chart.replaceChildren(element('p', 'za-list-empty align-self-center text-center w-100',
                panelText(waf ? 'Trafik verisi yok' : 'Veri yüklenemedi.')));
            return;
        }
        const peak = Math.max(1, ...visibleRows.map(row => row.requests));
        chart.replaceChildren(...visibleRows.map(row => {
            const point = chartPoint(row.label + '\n' + panelText('İstekler') + ': ' + number.format(row.requests) +
                ' · ' + panelText('Engellenen') + ': ' + number.format(row.blocked), 'za-traffic-point');
            const bar = element('i');
            bar.style.height = Math.max(1, row.requests / peak * 100) + '%';
            if (row.blocked) bar.style.setProperty('--za-blocked', 100 * row.blocked / row.requests + '%');
            point.append(bar);
            return point;
        }));
        enableChartKeyboard(chart);
    }

    function renderDashboardGlobe(host, shapes, countries, signal) {
        const canvas = element('canvas');
        canvas.setAttribute('aria-hidden', 'true');
        const context = canvas.getContext('2d');
        if (!context) return;
        const pins = countries.map(country => ({
            country, button: chartPoint(country.label + ' · ' + number.format(country.count), 'za-map-pin')
        }));
        host.replaceChildren(canvas, ...pins.map(pin => pin.button));
        host.tabIndex = 0;
        let longitude = countries[0]?.position[1] ?? -20;
        let tilt = countries.length ? Math.max(-65, countries[0].position[0]-28) : 19;
        let pointer;
        let frame;
        const radians = Math.PI / 180;

        function draw() {
            frame = 0;
            if (signal.aborted) return;
            const width = host.clientWidth;
            const height = host.clientHeight;
            if (!width || !height) return;
            const scale = Math.min(devicePixelRatio || 1, 2);
            if (canvas.width !== Math.round(width * scale)) canvas.width = Math.round(width * scale);
            if (canvas.height !== Math.round(height * scale)) canvas.height = Math.round(height * scale);
            context.setTransform(scale, 0, 0, scale, 0, 0);
            context.clearRect(0, 0, width, height);
            const center = [width * .46, height * .98];
            const radius = Math.min(width * .46, height * .82);
            const sinTilt = Math.sin(tilt * radians);
            const cosTilt = Math.cos(tilt * radians);
            const color = getComputedStyle(host).getPropertyValue('--za-muted').trim();
            function project(lat, lon) {
                const phi = lat * radians;
                const theta = (lon - longitude) * radians;
                const sine = Math.sin(phi);
                const cosine = Math.cos(phi);
                const depth = cosine * Math.cos(theta);
                return [center[0] + radius * cosine * Math.sin(theta),
                    center[1] - radius * (sine * cosTilt - depth * sinTilt), depth * cosTilt + sine * sinTilt > 0];
            }
            function trace(points) {
                let visible = false;
                for (const [lon, lat] of points) {
                    const [x, y, front] = project(lat, lon);
                    if (front) {
                        if (visible) context.lineTo(x, y);
                        else context.moveTo(x, y);
                    }
                    visible = front;
                }
            }
            const sphere = context.createRadialGradient(center[0], center[1] - radius * .7, radius * .1, center[0], center[1], radius);
            sphere.addColorStop(0, color + '17');
            sphere.addColorStop(1, color + '03');
            context.beginPath();
            context.arc(center[0], center[1], radius, 0, Math.PI * 2);
            context.fillStyle = sphere;
            context.strokeStyle = color + '48';
            context.fill();
            context.stroke();
            context.beginPath();
            for (let lat = -60; lat <= 60; lat += 30) {
                trace(Array.from({ length: 73 }, (_, index) => [index * 5 - 180, lat]));
            }
            for (let lon = -180; lon < 180; lon += 30) {
                trace(Array.from({ length: 37 }, (_, index) => [lon, index * 5 - 90]));
            }
            context.strokeStyle = color + '26';
            context.lineWidth = .6;
            context.stroke();
            context.beginPath();
            for (const polygon of shapes) trace(polygon);
            context.strokeStyle = color + '96';
            context.stroke();
            for (const { country, button } of pins) {
                const [x, y, visible] = project(...country.position);
                button.hidden = !visible || y < 8 || y > height - 8;
                button.tabIndex = button.hidden ? -1 : 0;
                button.style.left = x + 'px';
                button.style.top = y + 'px';
            }
        }
        function refresh() { if (!frame) frame = requestAnimationFrame(draw); }
        const observer = new ResizeObserver(refresh);
        observer.observe(host);
        host.addEventListener('pointerdown', event => {
            if (event.target !== canvas || event.button !== 0) return;
            pointer = { x: event.clientX, y: event.clientY, longitude, tilt };
            host.setPointerCapture(event.pointerId);
            host.dataset.dragging = '';
        });
        host.addEventListener('pointermove', event => {
            if (!pointer) return;
            longitude = pointer.longitude - (event.clientX - pointer.x) * .6;
            tilt = Math.max(-60, Math.min(60, pointer.tilt + (event.clientY - pointer.y) * .35));
            refresh();
        });
        const finish = () => { pointer = null; host.removeAttribute('data-dragging'); };
        host.addEventListener('pointerup', finish);
        host.addEventListener('pointercancel', finish);
        host.addEventListener('keydown', event => {
            if (event.target !== host || (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight')) return;
            event.preventDefault();
            longitude += event.key === 'ArrowLeft' ? -15 : 15;
            refresh();
        });
        const theme = new MutationObserver(refresh);
        theme.observe(panel, { attributes: true, attributeFilter: ['data-bs-theme'] });
        signal.addEventListener('abort', () => {
            observer.disconnect();
            theme.disconnect();
            if (frame) cancelAnimationFrame(frame);
        }, { once: true });
        refresh();
    }

    function mountDashboardAgenda(root) {
        const days = select(root, 'calendar-days');
        const monthLabel = select(root, 'calendar-month');
        const weekday = new Intl.DateTimeFormat(locale, { weekday: 'short', timeZone: 'UTC' });
        select(root, 'calendar-weekdays').replaceChildren(...Array.from({ length: 7 }, (_, index) =>
            element('span', '', weekday.format(Date.UTC(2024, 0, 1 + index)))));
        const list = select(root, 'agenda-list');
        const title = select(root, 'agenda-title');
        const today = new Date();
        const base = new Date(today.getFullYear(), today.getMonth(), 1);
        let month = base;
        let chosen = '';
        let events = [];
        function render() {
            monthLabel.textContent = month.toLocaleDateString(locale, { month: 'long', year: 'numeric' });
            const offset = (month.getDay() + 6) % 7;
            days.replaceChildren(...Array.from({ length: 42 }, (_, index) => {
                const date = new Date(month.getFullYear(), month.getMonth(), index + 1 - offset);
                const key = localDateKey(date);
                const count = events.filter(item => item.key === key).length;
                const button = chartPoint(date.toLocaleDateString(locale) + (count ? ' · ' + panelText('%s görev').replace('%s', number.format(count)) : ''), 'za-calendar-day');
                button.textContent = date.getDate();
                button.dataset.calendarDay = key;
                button.toggleAttribute('data-outside', date.getMonth() !== month.getMonth());
                button.toggleAttribute('data-event', count > 0);
                button.setAttribute('aria-pressed', String(chosen === key));
                if (key === localDateKey(today)) button.setAttribute('aria-current', 'date');
                return button;
            }));
            enableChartKeyboard(days);
            const selected = chosen ? events.filter(item => item.key === chosen) : events.filter(item =>
                item.date.getTime() >= Date.now() - 60_000 && item.row.status !== 'completed');
            title.textContent = panelText(chosen ? 'Seçilen gün' : 'Yaklaşan görevler');
            renderDashboardList(list, selected.slice(0, 5), ({ row, date }) => dashboardEntry(row.name || row.title || row.action_label || panelText('Planlı görev'),
                date.toLocaleString(locale, { dateStyle: 'short', timeStyle: 'short' }), '', '/admin/schedules'),
            chosen ? panelText('Bu gün için görev yok.') : panelText('Yaklaşan planlı görev yok.'));
        }
        root.addEventListener('click', event => {
            const step = event.target.closest('[data-calendar-step]');
            const day = event.target.closest('[data-calendar-day]');
            if (step) {
                month = new Date(month.getFullYear(), month.getMonth() + Number(step.dataset.calendarStep), 1);
                chosen = '';
                render();
            } else if (day) {
                chosen = chosen === day.dataset.calendarDay ? '' : day.dataset.calendarDay;
                render();
                const current = days.querySelector('[data-calendar-day="' + day.dataset.calendarDay + '"]');
                current?.focus({ preventScroll: true });
            }
        });
        render();
        return payload => {
            events = dashboardRows(payload).map(row => ({
                row, date: chartDate(row.next_run_at || row.nextRunAt || row.run_at || row.start_at || row.finish_at || row.created_at)
            })).filter(item => item.date).map(item => ({ ...item, key: localDateKey(item.date) })).sort((a, b) => a.date - b.date);
            render();
        };
    }

    function renderOrderFlow(root, payload) {
        const rows = dashboardRows(payload);
        const states = rows.map(row => {
            const status = String(row.status_text || row.status_label || row.status || '').toLocaleLowerCase(locale);
            if (Number(row.is_expired) === 1 || /expire|süresi|tamam|closed|kapal/.test(status)) return 'closed';
            if (Number(row.can_process) === 1 || /pending|wait|bekle|process/.test(status)) return 'pending';
            return 'active';
        });
        const counts = new Map();
        for (const row of rows) {
            const date = chartDate(row.created_at || row.tarih);
            if (date) {
                const key = localDateKey(date);
                counts.set(key, (counts.get(key) || 0) + 1);
            }
        }
        select(root, 'order-total').textContent = number.format(payload.recordsTotal ?? rows.length);
        select(root, 'order-active').textContent = number.format(states.filter(state => state === 'active').length);
        select(root, 'order-pending').textContent = number.format(states.filter(state => state === 'pending').length);
        const chart = select(root, 'order-chart');
        const latest = new Date();
        const peak = Math.max(1, ...counts.values());
        chart.replaceChildren(...Array.from({ length: 7 }, (_, index) => {
            const date = new Date(latest.getFullYear(), latest.getMonth(), latest.getDate() + index - 6);
            const count = counts.get(localDateKey(date)) || 0;
            const point = chartPoint(date.toLocaleDateString(locale) + ' · ' + number.format(count) + ' ' + panelText('sipariş'), 'za-order-point');
            const bar = element('i');
            bar.style.height = Math.max(4, count / peak * 100) + '%';
            const column = element('span');
            column.append(element('b', '', count), bar);
            point.append(column, element('small', '', date.toLocaleDateString(locale, { weekday: 'short' })));
            return point;
        }));
        enableChartKeyboard(chart);
        renderDashboardList(select(root, 'order-list'), rows.slice(0, 4), row => dashboardEntry(dashboardTextFromMarkup(row.product_title || row.productName) || panelText('Sipariş #%s').replace('%s', row.id),
            row.status_text, row.amount || row.total, '/admin/licenses'), panelText('Sipariş kaydı yok.'));
    }

    function mountDashboardNotes(root) {
        const key = 'zn26DashboardNotes:v1:' + location.host;
        const rows = stored(key, []);
        let notes = Array.isArray(rows) ? rows.filter(note => typeof note?.text === 'string' && note.text.trim()).slice(0, 12) : [];
        const form = select(root, 'note-form');
        const list = select(root, 'note-list');
        function render() {
            renderDashboardList(list, notes, note => {
                const entry = dashboardEntry(note.text, chartDate(note.createdAt)?.toLocaleString(locale), '');
                entry.classList.add('za-note-entry');
                const remove = titled(element('button', 'btn za-icon-button', '×'), panelText('Notu sil'));
                remove.type = 'button';
                remove.dataset.noteId = note.id;
                remove.setAttribute('aria-label', panelText('Notu sil'));
                entry.append(remove);
                return entry;
            }, panelText('Henüz not yok.'));
            if (!notes.length) {
                const empty = list.firstElementChild;
                empty.classList.add('za-notes-empty');
                empty.append(element('small', '', panelText('Yukarıdan hızlıca bir not ekleyebilirsin.')));
            }
        }
        form.addEventListener('submit', event => {
            event.preventDefault();
            const text = form.elements.note.value.trim();
            if (!text) return;
            notes = [{ id: String(Date.now()), text, createdAt: new Date().toISOString() }, ...notes].slice(0, 12);
            store(key, notes);
            form.reset();
            render();
        });
        list.addEventListener('click', event => {
            const id = event.target.closest('[data-note-id]')?.dataset.noteId;
            if (!id) return;
            closeTooltip();
            notes = notes.filter(note => String(note.id) !== id);
            store(key, notes);
            render();
        });
        render();
    }

    function mountDashboardEvents(root) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const calendarLocale = new Intl.Locale(locale);
        const country = calendarLocale.region || calendarLocale.maximize().region;
        const regionalDays = {
            TR: [
                [0,1,'Yılbaşı'], [3,23,'Ulusal Egemenlik ve Çocuk Bayramı'],
                [4,19,'Atatürk’ü Anma, Gençlik ve Spor Bayramı'], [7,30,'Zafer Bayramı'],
                [9,29,'Cumhuriyet Bayramı'], [10,10,'Atatürk’ü Anma Günü'], [10,24,'Öğretmenler Günü']
            ],
            US: [[0,1,"New Year's Day"],[5,19,'Juneteenth'],[6,4,'Independence Day'],[10,11,'Veterans Day']],
            GB: [[0,1,"New Year's Day"],[11,25,'Christmas Day'],[11,26,'Boxing Day']],
            CZ: [[0,1,'Nový rok'],[9,28,'Den vzniku samostatného československého státu']],
            DE: [[0,1,'Neujahr'],[9,3,'Tag der Deutschen Einheit'],[11,25,'Erster Weihnachtstag']],
            ES: [[0,1,'Año Nuevo'],[9,12,'Fiesta Nacional de España'],[11,6,'Día de la Constitución']],
            FR: [[0,1,'Jour de l’An'],[6,14,'Fête nationale'],[10,11,'Armistice']],
            IN: [[0,26,'गणतंत्र दिवस'],[7,15,'स्वतंत्रता दिवस'],[9,2,'गांधी जयंती']],
            HU: [[0,1,'Újév'],[2,15,'Nemzeti ünnep'],[7,20,'Az államalapítás ünnepe']],
            IT: [[0,1,'Capodanno'],[3,25,'Festa della Liberazione'],[5,2,'Festa della Repubblica']],
            JP: [[0,1,'元日'],[1,11,'建国記念の日'],[10,3,'文化の日']],
            NO: [[0,1,'Første nyttårsdag'],[4,17,'Grunnlovsdagen'],[11,25,'Første juledag']],
            NL: [[0,1,'Nieuwjaarsdag'],[3,27,'Koningsdag'],[11,25,'Eerste kerstdag']],
            PL: [[0,1,'Nowy Rok'],[4,3,'Święto Konstytucji 3 Maja'],[10,11,'Narodowe Święto Niepodległości']],
            BR: [[0,1,'Confraternização Universal'],[8,7,'Independência do Brasil'],[10,15,'Proclamação da República']],
            RO: [[0,1,'Anul Nou'],[0,24,'Ziua Unirii Principatelor Române'],[11,1,'Ziua Națională']],
            RU: [[0,1,'Новый год'],[4,9,'День Победы'],[5,12,'День России']],
            SE: [[0,1,'Nyårsdagen'],[5,6,'Sveriges nationaldag'],[11,25,'Juldagen']],
            VN: [[0,1,'Tết Dương lịch'],[3,30,'Ngày Thống nhất'],[8,2,'Quốc khánh']],
            CN: [[0,1,'元旦'],[4,1,'劳动节'],[9,1,'国庆节']]
        };
        const regionalCalendar = regionalDays[country] || regionalDays[new Intl.Locale(calendarLocale.language).maximize().region] || regionalDays.US;
        const entries = regionalCalendar.map(([month, day, label]) => {
            let date = new Date(today.getFullYear(), month, day);
            if (date < today) date = new Date(today.getFullYear() + 1, month, day);
            return { date, label };
        }).sort((a, b) => a.date - b.date);
        const entry = item => {
            const row = dashboardEntry(item.label, '', '');
            const date = element('span', 'za-event-date');
            date.append(element('b', '', item.date.getDate()),
                element('small', '', item.date.toLocaleDateString(locale, { month: 'short' }).toLocaleUpperCase(locale)));
            row.prepend(date);
            return row;
        };
        select(root, 'event-current').replaceChildren(entry(entries[0]));
        select(root, 'event-list').replaceChildren(...entries.slice(1).map(entry));
    }

    function mountBulkDiscount(page, signal) {
        const form = select(page, 'discount-form');
        const notice = select(page, 'discount-status');
        const treeHost = select(form, 'discount-tree');
        const search = select(form, 'discount-search');
        const save = form.querySelector('button[type="submit"]');
        const fields = form.elements;
        const expiry = fields.globaldiscountsDuration;
        const productTypes = ['normal', 'plugin_data', 'skin_data', 'cosmetic_data'];
        const savedTypes = new Map();
        const $ = window.jQuery;
        const calendar = window.ZonelyDatePicker?.attach(expiry, {
            enableTime: true,
            enableSeconds: true,
            dateFormat: 'Y-m-d H:i:S',
        });
        const $tree = $?.fn.jstree ? $(treeHost) : null;
        let tree;
        let treeReady = false;
        let searchTimer;
        let allLoaded;
        let busy = false;

        try {
            const saved = JSON.parse(fields.globaldiscountsProducts.value);
            for (const type of productTypes) {
                for (const product of saved?.[type] || []) {
                    const id = String(product.product_id) + (product.order == null ? '' : ':' + product.order);
                    if (/^[1-9]\d*(?::\d+)?$/.test(id)) savedTypes.set(id, type);
                }
            }
        } catch {}

        const selectedOnly = () => fields.globaldiscountsProductStatus.value === '1';

        function mountTree() {
            if (tree || !$tree) return;
            $tree.one('ready.jstree.zaBulkDiscount', () => {
                if (signal.aborted) return;
                const renderedIds = Array.from(treeHost.querySelectorAll('[data-ze-tree-id]'), row => row.dataset.zeTreeId);
                for (const id of savedTypes.keys()) {
                    const variants = !id.includes(':') && !tree.get_node(id)
                        ? renderedIds.filter(candidate => candidate.startsWith(id + ':'))
                        : [];
                    for (const selection of variants.length ? variants : [id]) tree.select_node(selection);
                }
                const firstGroup = treeHost.querySelector('[data-ze-tree-group]')?.closest('[data-ze-tree-id]');
                if (firstGroup) tree.open_node(firstGroup.dataset.zeTreeId);
                treeReady = true;
                save.disabled = busy;
            });
            $tree.jstree({
                core: {
                    data: { url: form.dataset.productsUrl, data: node => ({ parent: node.id }) },
                },
                plugins: ['wholerow', 'checkbox', 'types', 'search'],
                checkbox: { cascade: 'down', tie_selection: true },
            });
            tree = $tree.jstree(true);
        }

        function sync() {
            const rate = fields.globaldiscountsStatus.value === '1';
            const duration = fields.globaldiscountsDurationStatus.value === '1';
            const products = selectedOnly();
            select(form, 'discount-rate').hidden = !rate;
            select(form, 'discount-date').hidden = !duration;
            select(form, 'discount-products').hidden = !products;
            fields.globaldiscounts.required = rate;
            expiry.required = duration;
            if (!duration) calendar?.close();
            if (products) mountTree();
            save.disabled = busy || (products && !treeReady);
            if (products && !$tree) status(notice, 'Ürün seçici yüklenemedi. Sayfayı yenileyin.', 'error');
        }

        select(form, 'discount-calendar').addEventListener('click', () => {
            expiry.focus();
            calendar?.open();
        });
        search.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(async () => {
                if (!tree) return;
                if (search.value.trim()) {
                    allLoaded ??= Promise.resolve(tree.open_all());
                    await allLoaded;
                }
                if (!signal.aborted) tree.search(search.value);
            }, 140);
        });
        form.addEventListener('change', sync);
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (save.disabled) return;
            const selected = selectedOnly() ? tree.get_selected().filter(id => /^[1-9]\d*(?::\d+)?$/.test(id)) : [];
            if (selectedOnly() && !selected.length) {
                status(notice, 'En az bir ürün seçin.', 'error');
                return;
            }
            const parsed = Object.fromEntries(productTypes.map(type => [type, []]));
            for (const id of selected) {
                const [product, order] = id.split(':').map(Number);
                const type = savedTypes.get(id) || (Number.isFinite(order) ? 'plugin_data' : 'skin_data');
                parsed[type].push(Number.isFinite(order) ? { product_id: product, order } : { product_id: product });
            }
            const data = new FormData(form);
            data.set('globaldiscountsProducts', selectedOnly() ? JSON.stringify(parsed) : '0');
            busy = true;
            sync();
            status(notice, 'Kaydediliyor…');
            try {
                const result = await json(form.action, { method: 'POST', body: data });
                if (!signal.aborted) status(notice, result.message || 'Toplu indirim kaydedildi.', 'success');
            } catch (error) {
                if (!signal.aborted) status(notice, error.message, 'error');
            } finally {
                busy = false;
                if (!signal.aborted) sync();
            }
        });
        signal.addEventListener('abort', () => {
            clearTimeout(searchTimer);
            calendar?.destroy();
            $tree?.off('.zaBulkDiscount');
            tree?.destroy();
        }, { once: true });
        sync();
    }

    function mountDashboardChat(root, signal) {
        const panel = select(root, 'dashboard-chat');
        const host = select(panel, 'chat-messages');
        const unread = select(panel, 'chat-unread');
        const preview = select(panel, 'chat-attachment');
        const notice = select(panel, 'chat-status');
        const form = select(panel, 'chat-form');
        const submit = form.querySelector('button[type="submit"]');
        const image = form.elements.image;
        let pending = false;
        let reading = false;
        let file;
        let uploaded;
        let previewUrl;
        let signature;
        function validImage(value) {
            try {
                const url = new URL(value, location.origin);
                return /^(https?):$/.test(url.protocol) ? url.href : '';
            } catch { return ''; }
        }
        function request(action, params = {}) {
            return json(root.dataset.chatEndpoint, { method: 'POST', signal, body: new URLSearchParams({ action, ...params }) });
        }
        function update(data) {
            const rows = Array.isArray(data.messages) ? data.messages : [];
            const unreadCount = Number(data.unread) || 0;
            unread.textContent = panelText('%s yeni').replace('%s', number.format(unreadCount));
            unread.hidden = unreadCount < 1;
            const currentSignature = rows.map(row => row.id).join(',');
            if (currentSignature === signature) return;
            signature = currentSignature;
            const scrollEnd = host.scrollHeight - host.scrollTop - host.clientHeight < 100;
            renderDashboardList(host, rows, row => {
                const entry = element('article', 'za-chat-message');
                entry.toggleAttribute('data-own-message', row.is_mine === true || row.is_mine === 1);
                const author = element('header', 'za-chat-message-head');
                author.append(element('strong', '', row.user_name || row.username || panelText('Yetkili')));
                const role = dashboardRoleLabel(row.role);
                if (role) author.append(element('span', 'za-role-chip', role));
                author.append(element('time', 'za-muted', row.created_at_label || row.created_at));
                entry.append(author);
                if (row.message) entry.append(renderChatMessage(row.message));
                const url = row.attachment_url || row.attachment;
                if (url && validImage(url)) {
                    const attachment = element('img');
                    attachment.src = validImage(url);
                    attachment.alt = panelText('Sohbet görseli');
                    attachment.loading = 'lazy';
                    entry.append(attachment);
                }
                return entry;
            }, panelText('Henüz mesaj yok.'));
            if (scrollEnd) host.scrollTop = host.scrollHeight;
        }
        async function refresh() {
            const rect = panel.getBoundingClientRect();
            if (reading || document.hidden || signal.aborted || rect.bottom < 0 || rect.top > innerHeight + 100) return;
            reading = true;
            try {
                const data = await request('fetch');
                if (signal.aborted) return;
                update(data);
                if (Number(data.unread) > 0) await request('read');
            } catch (error) {
                if (!signal.aborted && signature == null) status(notice, error.message, 'error');
            } finally {
                reading = false;
            }
        }
        function clearAttachment() {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = null;
            file = null;
            uploaded = null;
            image.value = '';
            preview.hidden = true;
            preview.replaceChildren();
        }
        select(form, 'chat-attach').addEventListener('click', () => image.click());
        image.addEventListener('change', () => {
            const selected = image.files[0];
            clearAttachment();
            if (!selected || !selected.type.startsWith('image/')) return;
            file = selected;
            previewUrl = URL.createObjectURL(file);
            const thumbnail = element('img');
            thumbnail.src = previewUrl;
            thumbnail.alt = panelText('Gönderilecek görsel');
            const remove = titled(element('button', 'btn btn-outline-secondary', panelText('Kaldır')), panelText('Görseli kaldır'));
            remove.type = 'button';
            remove.addEventListener('click', clearAttachment);
            preview.replaceChildren(thumbnail, element('span', '', file.name), remove);
            preview.hidden = false;
        });
        form.elements.message.addEventListener('keydown', event => {
            if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') form.requestSubmit();
        });
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const message = form.elements.message.value.trim();
            if (pending || (!message && !file)) return;
            pending = true;
            submit.disabled = true;
            status(notice, panelText('Gönderiliyor…'));
            try {
                if (file && !uploaded) {
                    const body = new FormData();
                    body.append('upload', file);
                    const result = await json(root.dataset.chatUpload, { method: 'POST', signal, body });
                    uploaded = validImage(result.url || result.location || result.path || result.data?.url);
                    if (!uploaded) throw new Error(panelText('Görsel yüklenemedi.'));
                }
                await request('send', { message, attachment: uploaded || '' });
                if (signal.aborted) return;
                form.elements.message.value = '';
                clearAttachment();
                status(notice, '');
                const data = await request('fetch');
                if (!signal.aborted) {
                    update(data);
                    host.scrollTop = host.scrollHeight;
                }
            } catch (error) {
                if (!signal.aborted) status(notice, error.message, 'error');
            } finally {
                pending = false;
                submit.disabled = false;
            }
        });
        refresh();
        const timer = setInterval(refresh, 10_000);
        signal.addEventListener('abort', () => {
            clearInterval(timer);
            clearAttachment();
        }, { once: true });
    }

    function renderChatMessage(message) {
        const line = element('p');
        const colors = ['#000000', '#0000aa', '#00aa00', '#00aaaa', '#aa0000', '#aa00aa', '#ffaa00', '#aaaaaa',
            '#555555', '#5555ff', '#55ff55', '#55ffff', '#ff5555', '#ff55ff', '#ffff55', '#ffffff'];
        const tokens = String(message).split(/([&§][0-9a-flmnor])/gi);
        let format = {};
        for (const token of tokens) {
            if (!token) continue;
            if (/^[&§][0-9a-flmnor]$/i.test(token)) {
                const code = token[1].toLowerCase();
                const color = parseInt(code, 16);
                if (!Number.isNaN(color)) format = { color: colors[color] };
                else if (code === 'r') format = {};
                else format[code] = true;
                continue;
            }
            const text = element('span', '', token);
            if (format.color) text.style.color = format.color;
            if (format.l) text.style.fontWeight = '700';
            if (format.o) text.style.fontStyle = 'italic';
            if (format.m || format.n) text.style.textDecoration = [format.m ? 'line-through' : '', format.n ? 'underline' : ''].filter(Boolean).join(' ');
            line.append(text);
        }
        return line;
    }

    function mountPlayerPulse(root, signal) {
        const { game, server, hytale } = root.dataset;
        if (!server) return;
        const time = new Intl.DateTimeFormat(locale, { hour: '2-digit', minute: '2-digit' });
        const storage = 'zn26PlayerPulseV1:' + game + ':' + server;
        const graph = select(root, 'player-history');
        const fill = select(root, 'player-fill');
        const needle = select(root, 'player-needle');
        const cutoff = () => Date.now() - 86_400_000;
        let samples = [];
        let timer;
        try {
            const saved = JSON.parse(localStorage.getItem(storage) || '[]');
            if (Array.isArray(saved)) samples = saved.filter(item => item.ts >= cutoff() && Number.isFinite(item.online)).slice(-144);
        } catch {}

        function renderPulse() {
            if (!samples.length) return;
            const last = samples.at(-1);
            const capacity = last.max > 0 ? last.max : null;
            const ratio = capacity ? Math.min(1, last.online / capacity) : 0;
            const peak = Math.max(1, ...samples.map(sample => sample.online));
            const delta = last.online - (samples.at(-2)?.online ?? last.online);
            select(root, 'player-online').textContent = number.format(last.online);
            select(root, 'player-capacity').textContent = capacity ? number.format(capacity) : '—';
            select(root, 'player-load').textContent = capacity ? percent.format(ratio) : '—';
            select(root, 'player-peak').textContent = number.format(Math.max(...samples.map(sample => sample.online)));
            select(root, 'player-delta').textContent = (delta > 0 ? '+' : '') + number.format(delta);
            select(root, 'player-updated').textContent = time.format(last.ts);
            fill.style.strokeDasharray = ratio * 100 + ' 100';
            needle.setAttribute('transform', 'rotate(' + (ratio * 180 - 90) + ' 110 110)');
            graph.replaceChildren(...samples.slice(-48).map(sample => {
                const bar = chartPoint(time.format(sample.ts) + ' · ' + panelText('%s çevrimiçi').replace('%s', number.format(sample.online)), 'za-player-bar');
                bar.style.height = Math.max(12, sample.online / peak * 100) + '%';
                return bar;
            }));
            enableChartKeyboard(graph);
        }

        async function samplePlayers() {
            if (document.hidden || signal.aborted) return;
            try {
                let online;
                let max;
                if (game === 'hytale') {
                    const url = new URL(hytale, location.origin);
                    url.searchParams.set('addr', server);
                    const data = await json(url, { signal });
                    online = data.currentPlayers;
                    max = data.maxPlayers;
                } else if (game === 'fivem') {
                    const code = server.match(/(?:^|\/)([a-z0-9]{4,12})\/?$/i)?.[1];
                    if (!code) return;
                    const data = (await json('https://servers-frontend.fivem.net/api/servers/single/' + encodeURIComponent(code), { signal })).Data;
                    online = data?.clients ?? data?.selfReportedClients ?? data?.players?.length;
                    max = data?.sv_maxclients ?? data?.vars?.sv_maxclients ?? data?.maxClients;
                } else if (game === 'roblox') {
                    if (!/^\d+$/.test(server)) return;
                    const data = await json('https://games.roblox.com/v1/games?universeIds=' + encodeURIComponent(server), { signal });
                    online = data.data?.[0]?.playing;
                } else if (game === 'minecraft') {
                    const data = await json('https://api.mcsrvstat.us/2/' + encodeURIComponent(server), { signal });
                    online = data.online ? data.players?.online : 0;
                    max = data.players?.max;
                }
                if (!Number.isFinite(Number(online)) || signal.aborted) return;
                samples = samples.filter(item => item.ts >= cutoff()).slice(-143);
                samples.push({ ts: Date.now(), online: Math.max(0, Number(online)), max: Number(max) || null });
                try { localStorage.setItem(storage, JSON.stringify(samples)); } catch {}
                renderPulse();
            } catch {}
        }

        renderPulse();
        if (!root.hasAttribute('data-local-preview')) {
            samplePlayers();
            timer = window.setInterval(samplePlayers, 30_000);
            signal.addEventListener('abort', () => window.clearInterval(timer), { once: true });
        }
    }

    function mountSettings(form) {
        const notice = select(form, 'form-status');
        const button = form.querySelector('button[type="submit"]');
        const search = select(form, 'settings-search');
        const empty = select(form, 'settings-empty');
        const normalize = value => value.toLocaleLowerCase(locale).normalize('NFD').replace(/\p{Mark}/gu, '').replace(/ı/g, 'i');
        const sections = Array.from(form.querySelectorAll('[data-setting-field]'), row => {
            const name = row.dataset.settingField;
            const control = form.elements.namedItem(name);
            return { row, name, control, parent: row.dataset.settingDependent, label: normalize(row.textContent + ' ' + (control.placeholder || '')) };
        });
        const normalizeGuest = () => {
            if (!form.elements.directPurchaseStatus.checked) form.elements.guestDirectPurchaseStatus.checked = false;
        };
        const isEnabled = section => !section.parent || form.elements[section.parent].checked;
        form.noValidate = true;

        function sync() {
            const term = normalize(search.value.trim());
            const matches = sections.filter(section => section.label.includes(term));
            const names = new Set(matches.flatMap(section => [section.name, section.parent]));
            const matchedNames = new Set(matches.map(section => section.name));
            let visible = 0;
            for (const section of sections) {
                const enabled = isEnabled(section);
                if (section.control.hasAttribute('data-setting-required')) section.control.required = enabled;
                section.row.hidden = !enabled || (!names.has(section.name) && !matchedNames.has(section.parent));
                if (!section.row.hidden) visible++;
            }
            empty.hidden = visible > 0;
        }

        form.addEventListener('change', sync);
        search.addEventListener('input', sync);
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (button.disabled) return;
            const invalid = sections.find(section => {
                const input = section.control;
                if (!isEnabled(section) || input.validity.valid) return false;
                const retainedCount = input.hasAttribute('max') && input.value === input.defaultValue;
                return !retainedCount;
            });
            if (invalid) {
                if (invalid.row.hidden) {
                    search.value = '';
                    sync();
                }
                closeTooltip();
                status(notice, 'İşaretli alanı kontrol edin.', 'error');
                invalid.control.reportValidity();
                return;
            }
            const data = new FormData(form, event.submitter || button);
            for (const control of form.querySelectorAll('input[type="checkbox"][name]')) {
                data.set(control.name, control.checked ? '1' : '0');
            }
            if (data.get('directPurchaseStatus') === '0') data.set('guestDirectPurchaseStatus', '0');
            button.disabled = true;
            form.setAttribute('aria-busy', 'true');
            status(notice, 'Kaydediliyor…');
            try {
                const result = await json(form.action, { method: 'POST', body: data });
                if (result.status !== 'success') throw new Error(result.message || requestError);
                if (data.get('directPurchaseStatus') === '0') normalizeGuest();
                status(notice, result.message || 'Ayarlar kaydedildi.', 'success');
            } catch (error) {
                status(notice, error.message, 'error');
            } finally {
                button.disabled = false;
                form.removeAttribute('aria-busy');
            }
        });
        sync();
    }

    function mountRoutes(root, signal) {
        const scope = select(root, 'route-scope');
        const search = select(root, 'route-search');
        const limit = select(root, 'route-limit');
        const rows = select(root, 'route-rows');
        const template = select(root, 'route-row');
        const notice = select(root, 'route-status');
        const retry = select(root, 'route-retry');
        const add = select(root, 'route-add');
        const previous = select(root, 'route-prev');
        const next = select(root, 'route-next');
        const list = select(root, 'route-list');
        const editor = select(root, 'route-editor');
        const confirm = select(root, 'route-confirm');
        const remove = select(confirm, 'route-delete-submit');
        const deleteNotice = select(confirm, 'route-delete-status');
        const form = select(root, 'route-form');
        const formNotice = select(root, 'route-form-status');
        const save = form.querySelector('button[type="submit"]');
        let catalog;
        let routeByKey = new Map();
        let filterByPath = new Map();
        const searchToggle = select(root, 'route-search-toggle');
        const sortButtons = [...root.querySelectorAll('[data-route-sort]')];
        const savedList = history.state?.routeList;
        let page = Number.isInteger(savedList?.page) && savedList.page >= 0 ? savedList.page : 0;
        let sortKey = sortButtons.some(button => button.dataset.routeSort === savedList?.sortKey) ? savedList.sortKey : 'name';
        let sortDescending = savedList?.sortDescending === true;
        let pending = false;
        let stale = false;
        let trigger;
        let deleteId;
        const addTitle = editor.querySelector('h1').textContent;
        const normalize = value => String(value).toLocaleLowerCase(locale).normalize('NFD').replace(/\p{Mark}/gu, '').replace(/ı/g, 'i');
        const emptyText = root.dataset.emptyText || 'Rota bulunamadı.';
        if (savedList) {
            if (savedList.scope === 'admin') scope.value = 'admin';
            if ([10, 25, 50, 100].includes(savedList.limit)) limit.value = String(savedList.limit);
            if (typeof savedList.search === 'string') search.value = savedList.search;
            setSearchOpen(savedList.searchOpen === true || Boolean(search.value));
        }

        function rememberList() {
            const routeList = { scope: scope.value, limit: Number(limit.value), page, search: search.value,
                searchOpen: !search.parentElement.hidden, sortKey, sortDescending };
            history.replaceState({ ...history.state, routeList }, '', location.href);
        }

        function setSearchOpen(open) {
            search.parentElement.hidden = !open;
            searchToggle.setAttribute('aria-expanded', String(open));
        }

        function api(action, payload) {
            const url = new URL(root.dataset.endpoint, location.origin);
            url.searchParams.set('action', action);
            if (!payload) return json(url, { signal });
            return json(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ...payload, csrf: catalog.csrf })
            });
        }

        async function refresh() {
            const result = await api('catalog');
            if (signal.aborted) return;
            catalog = result;
            routeByKey = new Map(catalog.routes.map(route => [route.key, route]));
            filterByPath = new Map(catalog.filters.map(filter => [filter.lastUrl, filter]));
            stale = false;
        }

        function render() {
            if (!catalog) return;
            const term = normalize(search.value.trim());
            const filtered = catalog.routes.filter(route => route.scope === scope.value &&
                [route.name, route.path, route.canonical].some(value => normalize(value).includes(term)));
            filtered.sort((first, second) => {
                const left = String(first[sortKey]).toLocaleLowerCase(locale);
                const right = String(second[sortKey]).toLocaleLowerCase(locale);
                return (left < right ? -1 : Number(left > right)) * (sortDescending ? -1 : 1);
            });
            for (const button of sortButtons) {
                if (button.dataset.routeSort === sortKey) button.parentElement.setAttribute('aria-sort', sortDescending ? 'descending' : 'ascending');
                else button.parentElement.removeAttribute('aria-sort');
            }
            const size = Number(limit.value);
            const count = filtered.length;
            const pages = Math.max(1, Math.ceil(count / size));
            page = Math.max(0, Math.min(page, pages - 1));
            const start = page * size;
            const fragment = document.createDocumentFragment();
            filtered.slice(start, start + size).forEach(route => {
                const row = template.content.firstElementChild.cloneNode(true);
                row.dataset.key = route.key;
                select(row, 'route-name').textContent = route.name;
                select(row, 'route-canonical').textContent = route.canonical;
                select(row, 'route-path').textContent = route.path;
                const control = select(row, 'route-toggle');
                control.setAttribute('aria-label', route.name + ' · ' + route.canonical);
                control.checked = route.enabled;
                control.disabled = !route.canToggle || pending || stale;
                select(row, 'route-status-control').hidden = !route.canToggle;
                select(row, 'route-enabled').hidden = !route.enabled;
                select(row, 'route-disabled').hidden = route.enabled;
                const filter = filterByPath.get(route.canonical);
                const edit = select(row, 'route-edit');
                edit.disabled = pending || stale;
                const deletion = select(row, 'route-delete');
                deletion.hidden = !filter || filter.origin === 'default';
                deletion.disabled = pending || stale;
                fragment.append(row);
            });
            if (!count) {
                const empty = element('td', 'za-route-empty', emptyText);
                empty.colSpan = 5;
                const row = element('tr');
                row.append(empty);
                fragment.append(row);
            }
            rows.replaceChildren(fragment);
            add.hidden = scope.value !== 'theme';
            add.disabled = pending || stale;
            previous.disabled = page === 0;
            next.disabled = page + 1 >= pages;
            select(root, 'route-page').textContent = String(page + 1);
            select(root, 'route-count').textContent = count ? (start + 1) + ' - ' + Math.min(start + size, count) + ' / ' + count + ' kayıt' : '';
            const first = Math.max(0, Math.min(page - 2, pages - 5));
            const numbers = Array.from({ length: Math.min(pages, 5) }, (_, index) => {
                const indexPage = first + index;
                const button = document.createElement('button');
                button.type = 'button';
                button.dataset.routeNumber = String(indexPage);
                button.textContent = String(indexPage + 1);
                if (indexPage === page) button.setAttribute('aria-current', 'page');
                return button;
            });
            select(root, 'route-page-links').replaceChildren(...numbers);
        }

        function openEditor(route) {
            form.reset();
            const fields = form.elements;
            const filter = route && filterByPath.get(route.canonical);
            const redirect = !route || route.kind === 'redirect';
            editor.querySelector('h1').textContent = route ? root.dataset.messageEdit : addTitle;
            fields.id.value = filter?.id || 0;
            fields.kind.value = redirect ? 'redirect' : 'alias';
            fields.origin.value = filter?.origin || (route ? 'default' : 'custom');
            fields.lastUrl.value = route?.canonical || '';
            fields.redirectPath.value = redirect ? fields.lastUrl.value : '';
            fields.redirectPath.required = redirect;
            fields.redirectPath.disabled = !redirect;
            fields.name.value = filter?.name ?? route?.name ?? '';
            fields.newUrl.value = filter?.newUrl ?? route?.canonical ?? '';
            fields.newUrl.placeholder = redirect ? 'https://ornek.com/sayfa' : '/magaza';
            select(form, 'route-source').hidden = !redirect;
            select(form, 'route-context').hidden = redirect;
            select(form, 'route-current').textContent = route?.canonical || '';
            select(form, 'route-target').textContent = redirect ? root.dataset.messageRedirect : root.dataset.messageAlias;
            const parameters = route?.parameters || [];
            select(form, 'route-hint').textContent = redirect ? root.dataset.messageRedirectHint : parameters.length ?
                root.dataset.messageParams.replace('%1$s', parameters.map(key => '{' + key + '}').join(', ')) : root.dataset.messageAliasHint;
            status(formNotice, '');
            list.hidden = true;
            confirm.hidden = true;
            editor.hidden = false;
            (redirect ? fields.redirectPath : fields.name).focus({ preventScroll: true });
            window.scrollTo(0, 0);
        }

        function openDelete(route, filter) {
            deleteId = Number(filter.id);
            select(confirm, 'route-delete-name').textContent = route.name;
            select(confirm, 'route-delete-path').textContent = route.canonical;
            const description = select(confirm, 'route-delete-description');
            description.textContent = filter.kind === 'redirect' ? description.dataset.routeRedirectCopy : description.dataset.routeDeleteCopy;
            status(deleteNotice, '');
            list.hidden = true;
            editor.hidden = true;
            confirm.hidden = false;
            select(confirm, 'route-return').focus({ preventScroll: true });
            window.scrollTo(0, 0);
        }

        function routeEditorPath(mode, key) {
            if (mode === 'ekle') return '/admin/route-filters/new';
            const boundary = key.indexOf(':');
            const scope = key.slice(0, boundary);
            const path = key.slice(boundary + 1).split('/').filter(Boolean).map(encodeURIComponent).join('/');
            return '/admin/route-filters/' + (mode === 'sil' ? 'remove' : 'edit') + '/' + scope + (path ? '/' + path : '');
        }

        function restore(url = new URL(location.href)) {
            if (!catalog) return;
            const match = /^\/admin\/route-filters\/(new|edit|remove)(?:\/(theme|admin)(?:\/(.*))?)?\/?$/.exec(url.pathname);
            const legacyMode = url.searchParams.get('islem');
            const mode = match ? {new:'ekle',edit:'duzenle',remove:'sil'}[match[1]] : legacyMode;
            let key = url.searchParams.get('rota');
            if (match?.[2]) {
                try { key = match[2] + ':/' + (match[3] || '').split('/').map(decodeURIComponent).join('/'); }
                catch { key = null; }
            }
            const route = routeByKey.get(key);
            if (legacyMode && (legacyMode === 'ekle' || route)) {
                url.pathname = routeEditorPath(legacyMode, key);
                url.searchParams.delete('islem');
                url.searchParams.delete('rota');
                history.replaceState(history.state, '', url);
            }
            const filter = route && filterByPath.get(route.canonical);
            if (mode === 'ekle' || (mode === 'duzenle' && route)) {
                openEditor(route);
                return;
            }
            if (mode === 'sil' && filter && filter.origin !== 'default') {
                openDelete(route, filter);
                return;
            }
            if (mode) {
                url.searchParams.delete('islem');
                url.searchParams.delete('rota');
                const state = { ...history.state };
                delete state.routeEditor;
                history.replaceState(state, '', url);
                status(notice, root.dataset.messageMissing, 'error');
            }
            if (editor.hidden && confirm.hidden) return;
            editor.hidden = true;
            confirm.hidden = true;
            list.hidden = false;
            rememberList();
            const current = trigger?.key && Array.from(rows.children).find(item => item.dataset.key === trigger.key);
            const anchor = current && select(current, trigger.action);
            (anchor && !anchor.hidden && !anchor.disabled ? anchor : (add.hidden || add.disabled ? scope : add)).focus({ preventScroll: true });
        }

        function editPage(mode, route, action) {
            trigger = route ? { key: route.key, action } : null;
            const url = new URL(location.href);
            url.pathname = routeEditorPath(mode, route?.key);
            url.searchParams.delete('islem');
            url.searchParams.delete('rota');
            rememberList();
            history.pushState({ ...history.state, zonelyPanel: true, routeEditor: true }, '', url);
            restore(url);
        }

        function returnToList() {
            if (history.state?.routeEditor) {
                history.back();
                return;
            }
            const url = new URL(location.href);
            url.searchParams.delete('islem');
            url.searchParams.delete('rota');
            url.pathname = '/admin/route-filters';
            history.replaceState({ ...history.state, zonelyPanel: true }, '', url);
            restore(url);
        }

        async function write(action, body, feedback = notice, onSuccess = () => {}) {
            if (pending || stale) return;
            pending = true;
            save.disabled = true;
            remove.disabled = true;
            add.disabled = true;
            status(feedback, 'Kaydediliyor…');
            let saved = false;
            try {
                await api(action, body);
                saved = true;
                if (signal.aborted) return;
                status(feedback, '');
                await refresh();
                status(notice, root.dataset.messageUpdated, 'success');
            } catch (error) {
                if (!signal.aborted) {
                    stale = saved;
                    retry.hidden = !stale;
                    status(saved ? notice : feedback, saved ? root.dataset.messageSavedStale : error.message, 'error');
                }
            } finally {
                pending = false;
                save.disabled = stale;
                remove.disabled = stale;
                if (!signal.aborted) {
                    render();
                    rememberList();
                    if (saved) onSuccess();
                }
            }
        }

        for (const [control, event] of [[scope, 'change'], [search, 'input'], [limit, 'change']]) {
            control.addEventListener(event, () => { page = 0; render(); rememberList(); });
        }
        for (const button of sortButtons) button.addEventListener('click', () => {
            const key = button.dataset.routeSort;
            sortDescending = key === sortKey && !sortDescending;
            sortKey = key;
            page = 0;
            render();
            rememberList();
        });
        previous.addEventListener('click', () => { page--; render(); rememberList(); });
        next.addEventListener('click', () => { page++; render(); rememberList(); });
        add.addEventListener('click', () => { if (!pending && !stale) editPage('ekle'); });
        select(root, 'route-page-links').addEventListener('click', event => {
            const button = event.target.closest('[data-route-number]');
            if (!button) return;
            page = Number(button.dataset.routeNumber);
            render();
            rememberList();
            select(root, 'route-page-links').querySelector('[aria-current="page"]')?.focus();
        });
        searchToggle.addEventListener('click', () => {
            const open = search.parentElement.hidden;
            setSearchOpen(open);
            rememberList();
            if (open) search.focus();
        });
        root.querySelectorAll('[data-route-return]').forEach(button => {
            button.addEventListener('click', () => { if (!pending) returnToList(); });
        });
        root.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !pending && list.hidden) returnToList();
        });
        rows.addEventListener('click', event => {
            const button = event.target.closest('button');
            if (!button || pending || stale) return;
            const route = routeByKey.get(button.closest('tr').dataset.key);
            if (button.hasAttribute('data-route-edit')) editPage('duzenle', route, 'route-edit');
            if (button.hasAttribute('data-route-delete')) {
                editPage('sil', route, 'route-delete');
            }
        });
        remove.addEventListener('click', () => write('filter-delete', { id: deleteId }, deleteNotice, returnToList));
        rows.addEventListener('change', async event => {
            const control = event.target;
            if (!control.hasAttribute('data-route-toggle')) return;
            const row = control.closest('tr');
            const route = routeByKey.get(row.dataset.key);
            const enabled = control.checked;
            control.checked = route.enabled;
            if (!route.canToggle || pending || stale) return;
            control.disabled = true;
            await write('filter-toggle', { canonical: route.canonical, enabled });
            const focusRow = Array.from(rows.children).find(item => item.dataset.key === route.key);
            if (focusRow) select(focusRow, 'route-toggle').focus({ preventScroll: true });
        });
        form.addEventListener('submit', event => {
            event.preventDefault();
            const body = Object.fromEntries(new FormData(form));
            body.id = Number(body.id);
            if (body.kind === 'redirect') body.lastUrl = body.redirectPath;
            delete body.redirectPath;
            write('filter-save', body, formNotice, returnToList);
        });
        async function load() {
            retry.hidden = true;
            try {
                await refresh();
                if (signal.aborted) return;
                save.disabled = false;
                remove.disabled = false;
                status(notice, '');
                render();
                restore();
            } catch (error) {
                if (signal.aborted) return;
                stale = true;
                retry.hidden = false;
                status(notice, error.message, 'error');
            }
        }
        retry.addEventListener('click', load);
        load();
        return restore;
    }

    menu.addEventListener('click', () => {
        const open = !sidebar.hasAttribute('data-open');
        showMenu(open);
        if (open) groupSelect.focus();
    });
    for (const button of groupButtons) {
        button.addEventListener('click', () => {
            showGroup(button.dataset.panelGroupChoice);
            sidebar.setAttribute('data-desktop-open', '');
            sidebar.removeAttribute('data-desktop-collapsed');
            if (window.matchMedia('(max-width: 991px)').matches) {
                showMenu(true);
                sidebar.querySelector('.za-section-links:not([hidden]) a')?.focus();
            }
        });
    }
    groupSelect.addEventListener('change', () => showGroup(groupSelect.value));
    groupCrumb.addEventListener('click', () => {
        showGroup(main.dataset.group);
        sidebar.setAttribute('data-desktop-open', '');
        sidebar.removeAttribute('data-desktop-collapsed');
        if (window.matchMedia('(max-width: 991px)').matches) showMenu(true);
    });
    select(document, 'panel-collapse').addEventListener('click', () => {
        sidebar.removeAttribute('data-desktop-open');
        sidebar.setAttribute('data-desktop-collapsed', '');
        showMenu(false);
    });
    function searchMenu() {
        const query = searchInput.value.trim().toLocaleLowerCase(locale);
        const matches = searchLinks.filter(link => (link.textContent + ' ' + link.pathname).toLocaleLowerCase(locale).includes(query));
        searchResults.replaceChildren(...matches.slice(0, 16).map(link => {
            const result = link.cloneNode(true);
            result.removeAttribute('aria-current');
            result.classList.remove('active');
            return result;
        }));
    }
    function openSearch() {
        if (searchDialog.open) return;
        searchInput.value = '';
        searchMenu();
        searchDialog.showModal();
    }
    document.querySelectorAll('[data-panel-search]').forEach(button => button.addEventListener('click', openSearch));
    searchInput.addEventListener('input', searchMenu);
    select(document, 'panel-search-close').addEventListener('click', () => searchDialog.close());
    backdrop.addEventListener('click', () => { showMenu(false); menu.focus(); });
    document.addEventListener('keydown', event => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            openSearch();
        }
        if (event.key === 'Escape' && searchDialog.open) {
            event.preventDefault();
            searchDialog.close();
            return;
        }
        if (event.key === 'Escape' && sidebar.hasAttribute('data-open')) {
            showMenu(false);
            menu.focus();
        }
    });
    select(document, 'panel-theme').addEventListener('click', () => {
        panel.dataset.bsTheme = panel.dataset.bsTheme === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem('zonely-admin-panel-theme', panel.dataset.bsTheme); } catch {}
    });

    function mountOperationUserSearch(field) {
        const $ = window.jQuery;
        if (!$?.fn.select2 || $(field).data('select2')) return;
        const $field = $(field);
        $field.select2({
            width: '100%',
            placeholder: field.dataset.placeholder,
            minimumInputLength: 1,
            dropdownParent: $field.parent(),
            templateResult: user => renderUserPickerOption(user),
            templateSelection: user => renderUserPickerOption(user),
            ajax: {
                url: '/Files/Src/MVC/Http/Endpoints/user-search.php',
                dataType: 'json',
                delay: 250,
                data: ({ term }) => ({ q: term }),
                processResults: data => ({
                    results: (data.users || []).map(userPickerOption),
                }),
            },
        });
        pageRequest.signal.addEventListener('abort', () => {
            if ($field.data('select2')) $field.select2('destroy');
        }, { once: true });
    }

    async function loadCreditOptions(form, signal) {
        const notice = select(form, 'panel-credit-status');
        try {
            const result = await json(form.dataset.optionsUrl, { signal });
            if (signal.aborted) return;
            for (const [name, key] of [['api', 'payment_apis_html'], ['type', 'payment_methods_html']]) {
                const markup = document.createElement('template');
                markup.innerHTML = String(result.data?.[key] ?? '');
                const options = Array.from(markup.content.querySelectorAll('option'), option =>
                    new Option(option.textContent.trim(), option.value, option.defaultSelected));
                if (options.length) form.elements[name].replaceChildren(...options);
            }
        } catch (error) {
            if (!signal.aborted) status(notice, error.message || requestError, 'error');
        }
    }

    document.addEventListener('click', event => {
        if (main.dataset.parentPath !== '/admin/banneds' || !event.target.closest('#drawer_banneds_add_button')) return;
        event.preventDefault();
        void window.zonelyAdminSpaNavigate('/admin/banneds/forms/drawer_banneds_add');
    });

    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!form.matches('[data-panel-user-operation]')) return;
        event.preventDefault();
        const submit = form.querySelector('[type="submit"]');
        if (submit.disabled) return;
        submit.disabled = true;
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') throw new Error(result.message || requestError);
            if (form.isConnected) {
                if (result.message) notify(result.message, 'success');
                await (window.zonelyAdminSpaNavigate?.(form.dataset.returnUrl) ?? navigate(form.dataset.returnUrl, true));
            }
        } catch (error) {
            if (form.isConnected) notify(error instanceof SyntaxError ? requestError : error.message, 'error');
        } finally {
            submit.disabled = false;
        }
    });

    const appearanceDrawer = select(document, 'panel-appearance-drawer');
    const appearanceButton = select(document, 'panel-appearance-open');
    const appearanceOptions = [
        {
            attribute: 'panelPreset',
            current: 'panelAppearance',
            fallback: 'graphite',
            storageKey: 'zonely-admin-panel-appearance',
            buttons: Array.from(appearanceDrawer.querySelectorAll('[data-panel-preset]')),
        },
        {
            attribute: 'panelNavChoice',
            current: 'panelNavigation',
            fallback: 'rail-compact',
            storageKey: 'zonely-admin-panel-navigation',
            buttons: Array.from(appearanceDrawer.querySelectorAll('[data-panel-nav-choice]')),
        },
        {
            attribute: 'panelSecondaryChoice',
            current: 'panelSecondary',
            fallback: 'show',
            storageKey: 'zonely-admin-panel-secondary',
            buttons: Array.from(appearanceDrawer.querySelectorAll('[data-panel-secondary-choice]')),
        },
    ];
    const appearanceScroll = appearanceDrawer.querySelector('.za-appearance-scroll');
    const railLinks = Array.from(mainNavigation.querySelectorAll('.za-top-link'));

    function syncNavigationTooltips() {
        const rail = panel.dataset.panelNavigation === 'rail' || panel.dataset.panelNavigation === 'rail-compact';
        for (const link of railLinks) {
            if (rail) link.dataset.tip = link.textContent.trim();
            else delete link.dataset.tip;
        }
    }
    syncNavigationTooltips();

    function syncAppearanceOptions() {
        for (const option of appearanceOptions) {
            const value = panel.dataset[option.current] || option.fallback;
            for (const button of option.buttons) {
                button.setAttribute('aria-pressed', String(button.dataset[option.attribute] === value));
            }
        }
    }

    appearanceButton.addEventListener('click', () => {
        syncAppearanceOptions();
        appearanceDrawer.showModal();
        appearanceScroll.scrollTop = 0;
    });
    select(appearanceDrawer, 'panel-appearance-close').addEventListener('click', () => appearanceDrawer.close());
    appearanceDrawer.addEventListener('click', event => {
        if (event.target === appearanceDrawer) {
            appearanceDrawer.close();
            return;
        }
        const button = event.target.closest('button');
        const option = appearanceOptions.find(item => item.buttons.includes(button));
        if (!option) return;
        const value = button.dataset[option.attribute];
        panel.dataset[option.current] = value;

        if (option.current === 'panelSecondary') {
            sidebar.removeAttribute('data-desktop-collapsed');
            sidebar.toggleAttribute('data-desktop-open', value === 'show');
        }
        if (option.current === 'panelNavigation') {
            closeTooltip();
            syncNavigationTooltips();
            queueCompactDock();
            keepDockSelectionVisible(mainNavigation.querySelector('[aria-expanded="true"], [aria-current="page"]'));
        }

        syncAppearanceOptions();
        try { localStorage.setItem(option.storageKey, value); } catch {}
    });

    const language = select(document, 'panel-language');
    language?.addEventListener('change', async () => {
        const url = new URL(location.href);
        if (language.hasAttribute('data-demo')) {
            url.searchParams.set('zsd_lang', language.value);
            location.assign(url);
            return;
        }
        language.disabled = true;
        try {
            const response = await fetch(language.dataset.endpoint, {
                method: 'POST',
                body: new URLSearchParams({ lang: language.value }),
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') throw new Error(result.message || requestError);
            location.reload();
        } catch (error) {
            language.selectedIndex = Array.from(language.options).findIndex(option => option.defaultSelected);
            language.disabled = false;
            notify(error.message, 'error');
        }
    });

    const activityMenus = Array.from(document.querySelectorAll('[data-panel-activity]'));
    for (const dropdown of activityMenus) {
        let pending = false;
        const summary = dropdown.querySelector('summary');
        const list = select(dropdown, 'panel-activity-list');
        const listUrl = dropdown.dataset.listUrl;
        const loading = list.textContent.trim();
        dropdown.addEventListener('toggle', async () => {
            summary.setAttribute('aria-expanded', String(dropdown.open));
            if (!dropdown.open) return;
            activityMenus.filter(menu => menu !== dropdown).forEach(menu => { menu.open = false; });
            if (pending) return;
            pending = true;
            if (!list.querySelector('a')) list.replaceChildren(element('p', '', loading));
            try {
                const response = await fetch(dropdown.dataset.endpoint, {
                    method: 'POST',
                    body: new URLSearchParams({ view: 'yes' }),
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });
                if (!response.ok) throw new Error();
                const result = await response.json();
                const doc = new DOMParser().parseFromString(String(result[dropdown.dataset.field] ?? ''), 'text/html');
                const items = [];
                for (const row of doc.querySelectorAll('a[href]')) {
                    const label = row.textContent.replace(/\s+/g, ' ').trim();
                    const href = row.getAttribute('href').trim();
                    if (!label || !href) continue;
                    const id = row.dataset.id ?? '';
                    const url = new URL(listUrl, location.origin);
                    if (row.matches('.edit-supports-notification') && /^[1-9]\d{0,17}$/.test(id)) {
                        url.pathname = '/admin/supports/ticket/' + id;
                    } else if (href.startsWith('/admin/') && !href.includes('\\')) {
                        const target = new URL(href, location.origin);
                        if (target.origin !== location.origin) continue;
                        url.pathname = target.pathname;
                        for (const [key, value] of target.searchParams) {
                            if (key !== 'panel' && key !== 'current') url.searchParams.set(key, value);
                        }
                        url.hash = target.hash;
                    }
                    const link = element('a', '', label);
                    link.href = url.href;
                    if (dropdown.hasAttribute('data-activity-panel-links')) link.setAttribute('data-panel-link', '');
                    items.push(link);
                    if (items.length === 5) break;
                }
                list.replaceChildren(...(items.length ? items : [element('p', '', dropdown.dataset.emptyLabel)]));
            } catch {
                list.replaceChildren(element('p', '', dropdown.dataset.errorLabel));
            } finally {
                pending = false;
            }
        });
    }
    if (activityMenus.length) {
        document.addEventListener('click', event => {
            const closestMenu = event.target.closest('[data-panel-activity]');
            for (const dropdown of activityMenus) {
                if (dropdown !== closestMenu || event.target.closest('.za-activity-menu a')) dropdown.open = false;
            }
        });
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            for (const dropdown of activityMenus) {
                if (!dropdown.open) continue;
                dropdown.open = false;
                dropdown.querySelector('summary').focus();
            }
        });
    }

    document.addEventListener('click', event => {
        const link = event.target.closest('a[data-panel-link]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey ||
            event.shiftKey || event.altKey || link.target || link.origin !== location.origin) return;
        event.preventDefault();
        if (link.href === location.href) {
            if (navigation) navigation.abort();
            window.NProgress?.remove();
            showMenu(false);
            if (searchDialog.open) searchDialog.close();
            return;
        }
        if (restorePage && link.pathname === main.dataset.path && !link.hasAttribute('data-panel-product-form') &&
            !link.hasAttribute('data-order-detail-link')) {
            navigation?.abort();
            showMenu(false);
            if (searchDialog.open) searchDialog.close();
            if (history.state?.routeEditor || history.state?.panelEditor) history.back();
            else {
                history.replaceState({ ...history.state, zonelyPanel: true }, '', link.href);
                restorePage(new URL(link.href));
            }
            return;
        }
        const productReturn = main.dataset.panelPage === 'products' && link.hasAttribute('data-panel-product-form');
        navigate(link.href, true, productReturn ? { productReturn: true } : {});
    });
    history.replaceState({ ...history.state, zonelyPanel: true }, '', location.href);
    window.addEventListener('popstate', event => {
        const url = new URL(location.href);
        if (window.ZonelyBootstrapCurrent?.owns(url)) return;
        const productEditor = main.dataset.panelPage === 'products' &&
            /^(?:kategori-)?(?:ekle|duzenle|kopyala)$/.test(url.searchParams.get('islem') ?? '');
        const orderDetail = main.dataset.panelPage === 'orders-list' && (url.searchParams.has('siparis') || url.searchParams.has('islem'));
        if (restorePage && url.pathname === main.dataset.path && url.searchParams.get('panel') === 'bootstrap' && !productEditor && !orderDetail) {
            navigation?.abort();
            restorePage(url);
        } else if (event.state?.zonelyPanel) navigate(location.href, false);
        else location.reload();
    });
    if (window.ZonelyBootstrapCurrent) {
        document.addEventListener('spa:before-swap', () => {
            closeTooltip();
            activityMenus.forEach(dropdown => { dropdown.open = false; });
            if (appearanceDrawer.open) appearanceDrawer.close();
            if (searchDialog.open) searchDialog.close();
            sidebar.removeAttribute('data-desktop-open');
            showMenu(false);
            pageRequest.abort();
            pageRequest = new AbortController();
        });
        document.addEventListener('spa:loaded', () => {
            main = select(document, 'panel-page');
            mount();
        });
    }
    window.ZonelyUIComponents?.scroll.mount({ scrollbar: 'auto-hide' });
    mount();
})();
