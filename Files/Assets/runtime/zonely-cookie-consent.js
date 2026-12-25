(function (window, document) {
    'use strict';

    if (window.ZonelyCookieConsent) return;

  var COOKIE_NAME = 'zn_privacy_v3';
  var revision = document.currentScript?.dataset.revision || '';
  var local = document.currentScript?.dataset.traffic || '';
  var id = (document.currentScript?.dataset.analytics || '').trim();
  if (!revision || !/^(?:G-[A-Z0-9]{4,24}|UA-\d+-\d+)$/i.test(id)) id = '';
  var optional=!!(id||local);
  var LEVELS=['strictly-necessary'];
  if(id) LEVELS.push('tracking');
  if(local) LEVELS.push('local');
  var active = false;
  var privateVisit = document.currentScript?.dataset.private === '1';
  var publicPath = /^\/(?:(?:ar|cs|de|en|es|fr|hi|hu|it|ja|nb|nl|pl|pt-br|ro|ru|sv|tr|vi|zh-cn)\/)?(?:home|blog|news|announcements|rules|store|shop|forum|help|updates|leaderboard)?\/?$/i;
  function measurable(url) {
    return !privateVisit && url.origin === location.origin && !url.search && !url.hash && publicPath.test(url.pathname);
  }
  var publicDocument = measurable(location);
  function separatePage(url) {
    return !!id && !privateVisit && publicDocument!==measurable(url);
  }
    var enabled = false;
    var current = null;
    var copy = null;
    var observer = null;

    var language = {
        tr: {
            title: 'Çerez tercihleri',
      notice:'Oturum ve güvenlik çerezleri gereklidir. İzin verirseniz Google Analytics ile site kullanımını ölçeriz.',
            accept: 'Tümünü kabul et', reject: 'Tümünü reddet', preferences: 'Tercihler',
            info: 'Çerezler hakkında', save: 'Tercihleri kaydet', cancel: 'Vazgeç',
            privacy: 'Gizlilik metni', required: 'Zorunlu çerezler',
            requiredText: 'Oturum, güvenlik ve temel site işlevleri için gereklidir. Kapatılamaz.',
            functionality: 'İşlevsel çerezler',
            functionalityText: 'Dil ve görünüm gibi seçimlerinizi hatırlayarak site kullanımını kolaylaştırır.',
            tracking: 'Analitik çerezler',
      trackingText:'Google Analytics, oturum açmadan gezdiğiniz belirli tanıtım sayfalarını ölçer. Veriler yurt dışında işlenebilir. Tercihinizi ve analiz çerezlerini en fazla 180 gün saklarız.',
            targeting: 'Pazarlama çerezleri',
            targetingText: 'İlgi alanlarına uygun içerik ve kampanya ölçümü için kullanılabilir.',
            infoIntro: 'Zorunlu çerezler her zaman açıktır. Diğer kategorileri yalnızca seçiminize göre kullanırız.'
        },
        en: {
            title: 'Cookie preferences',
      notice:'Session and security cookies are essential. With your permission we use Google Analytics to measure site usage.',
            accept: 'Accept all', reject: 'Reject all', preferences: 'Preferences',
            info: 'About cookies', save: 'Save preferences', cancel: 'Cancel',
            privacy: 'Privacy policy', required: 'Necessary cookies',
            requiredText: 'Required for sessions, security, and core site features. They cannot be disabled.',
            functionality: 'Functional cookies',
            functionalityText: 'Remember choices such as language and appearance to make the site easier to use.',
            tracking: 'Analytics cookies',
      trackingText:'Google Analytics measures selected public pages while you are signed out. Processing may take place abroad. Preferences and analytics cookies last up to 180 days.',
            targeting: 'Marketing cookies',
            targetingText: 'May be used for relevant content and campaign measurement.',
            infoIntro: 'Necessary cookies are always on. We use other categories only when you choose them.'
        }
    };

    function readCookie() {
        var match = document.cookie.match(/(?:^|;\s*)zn_privacy_v3=([^;]*)/);
        if (!match) return null;
        try {
            var saved = JSON.parse(decodeURIComponent(match[1]));
            if(!optional || saved.id !== id || (saved.local||"")!==local || saved.revision !== revision) return null;
            var levels = saved.levels;
            if (!Array.isArray(levels) || levels.some(function (level) { return LEVELS.indexOf(level) === -1; })) return null;
            return LEVELS.filter(function (level) { return level === 'strictly-necessary' || levels.indexOf(level) !== -1; });
        } catch (error) {
            return null;
        }
    }

    function saveCookie(levels) {
        if(!optional)return;
        var value = encodeURIComponent(JSON.stringify({id:id,revision:revision,local:local,levels:levels}));
        var secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = COOKIE_NAME + '=' + value + '; Path=/; Max-Age=15552000; SameSite=Lax' + secure;
        current = readCookie();
    }

    function permitted(category) {
        return category === 'strictly-necessary' || (!!current && LEVELS.includes(category) && current.indexOf(category) !== -1);
    }

    function clearAnalyticsCookies() {
        var host = window.location.hostname;
        var domains = ['', '; Domain=' + host];
        var parts = host.split('.');
        if (parts.length > 2 && !/^\d+$/.test(parts[parts.length - 1])) domains.push('; Domain=.' + parts.slice(1).join('.'));
        document.cookie.split(';').forEach(function (entry) {
            var name = entry.trim().split('=')[0];
            if (!/^(_ga(?:_|$)|_gid$|_gat(?:_|$)|_gcl_au$)/.test(name)) return;
            domains.forEach(function (domain) {
                document.cookie = name + '=; Max-Age=0; Path=/' + domain + '; SameSite=Lax';
            });
        });
    }

    function releaseScripts() {
        document.querySelectorAll('script[data-zonely-cookie-category]').forEach(function (blocked) {
            var category = blocked.getAttribute('data-zonely-cookie-category');
            if (!permitted(category) || blocked.dataset.zonelyCookieReleased === '1') return;
            if (category === 'tracking' && (!publicDocument || !measurable(location))) return;
            blocked.dataset.zonelyCookieReleased = '1';
            var script = document.createElement('script');
            Array.prototype.forEach.call(blocked.attributes, function (attribute) {
                if (attribute.name === 'type' || attribute.name === 'data-zonely-cookie-category' || attribute.name === 'data-zonely-cookie-released' || attribute.name === 'data-zonely-cookie-src') return;
                script.setAttribute(attribute.name, attribute.value);
            });
            script.type = 'text/javascript';
            if (blocked.dataset.zonelyCookieSrc) script.src = blocked.dataset.zonelyCookieSrc;
            if (!script.src) script.textContent = blocked.textContent;
            blocked.parentNode.insertBefore(script, blocked.nextSibling);
        });
    }

    function watchScripts() {
        if (observer) return;
        observer = new MutationObserver(function (records) {
            if (records.some(function (record) { return record.addedNodes.length > 0; })) releaseScripts();
        });
        observer.observe(document.documentElement, { childList: true, subtree: true });
    }

    function node(tag, className, content) {
        var element = document.createElement(tag);
        if (className) element.className = className;
        if (content) element.textContent = content;
        return element;
    }

    function hideNotice() {
        var notice = document.getElementById('zonely-cookie-notice');
        if (notice) notice.remove();
    }

    function pauseNotice(paused) {
        var notice = document.getElementById('zonely-cookie-notice');
        if (notice) notice.hidden = paused;
    }

  function loadAnalytics() {
    if (!id || !permitted('tracking') || active || !publicDocument || !measurable(location)) return;
    active = true;
    window['ga-disable-' + id] = false;
    window.dataLayer = window.dataLayer || [];
    function analytics() { window.dataLayer.push(arguments); }
    analytics('consent','default',{analytics_storage:'granted',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});
    analytics('js', new Date());
    analytics('config', id, {allow_google_signals:false, allow_ad_personalization_signals:false,
      cookie_expires:15552000, cookie_update:false, cookie_domain:location.hostname,
      page_location:location.origin + location.pathname, page_referrer:'', page_title:location.pathname});
    // Keep the analytics script in public documents only.
    let leaving = false;
    function stopTracking() {
      if (leaving) return;
      leaving = true;
      window['ga-disable-' + id] = true;
    }
    for (const key of ['pushState', 'replaceState']) {
      const previous = history[key];
      history[key] = function (state, title, href) {
        if (href != null && !leaving) {
          const target = new URL(href, location.href);
          if (target.origin === location.origin && !measurable(target)) {
            const onlyHash = target.pathname === location.pathname && target.search === location.search;
            if (onlyHash) previous.apply(this, arguments);
            stopTracking();
            if (onlyHash) location.reload();
            else if (key === 'replaceState') location.replace(target.href);
            else location.assign(target.href);
            return;
          }
        }
        return previous.apply(this, arguments);
      };
    }
    function verifyRoute(event) {
      if (leaving && event.type === 'pageshow' && event.persisted) {
        location.reload();
      } else if (!leaving && !measurable(location)) {
        stopTracking();
        location.reload();
      }
    }
    for (const evt of ['popstate','hashchange','pageshow']) window.addEventListener(evt, verifyRoute, true);
    var tag = document.createElement('script');
    tag.referrerPolicy = 'no-referrer';
    tag.async = true;
    tag.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    document.head.appendChild(tag);
  }
  var channel = null;
  function synchronizeConsent() {
    var wasGranted = permitted('tracking');
    current = readCookie();
    if (!permitted('tracking')) {
      if (id) window['ga-disable-' + id] = true;
      clearAnalyticsCookies();
      if (wasGranted && active) { location.reload(); return; }
    }
    if (current) hideNotice();
    var toggle = document.querySelector('#zn-privacy-dialog input[type="checkbox"]');
    if (toggle && !toggle.dataset.local && wasGranted!==permitted('tracking')) toggle.checked = permitted('tracking');
    var meter = document.querySelector('#zn-privacy-dialog input[data-local]');
    if(meter)meter.checked=permitted('local');
  }
  function setConsent(levels) {
    var hadAnalytics = permitted('tracking');
    var hadLocal=permitted('local');
    saveCookie(LEVELS.filter(function (level) { return level === 'strictly-necessary' || levels.indexOf(level) !== -1; }));
    if (!current) return;
    if (channel) channel.postMessage('changed');
    hideNotice();
    if (!permitted('tracking')) {
      if (id) window['ga-disable-' + id] = true;
      clearAnalyticsCookies();
    }
    window.dispatchEvent(new CustomEvent('zonely:cookie-consent-changed', { detail: { levels: current.slice() } }));
    if ((!hadLocal && permitted('local') && measurable(location)) || (hadAnalytics && !permitted('tracking') && active)) { window.location.reload(); return; }
    loadAnalytics();
    releaseScripts();
  }
  function openPreferences() {
    if (document.getElementById('zn-privacy-dialog')) return;
    var dialog = node('dialog', 'zn-privacy-dialog');
    dialog.id = 'zn-privacy-dialog';
    dialog.setAttribute('aria-labelledby','zn-pref-title');
    var title = node('h2','',copy.title);
    title.id = 'zn-pref-title';
    var label = node('label','');
    var input = node('input','');
    input.type = 'checkbox';
    input.checked = permitted('tracking');
    label.append(input, 'Google Analytics');
    const localLabel=node('label','');
    const localInput=node('input','');
    localInput.type='checkbox';
    localInput.checked=permitted('local');
    localInput.dataset.local='1';
    localLabel.append(localInput,copy===language.tr?'Yerel ziyaret sayacı':'Local visit counter');
    var info = node('a','',copy.privacy);
    info.href = '/terms/privacy'; info.target = '_blank'; info.rel = 'noopener';
    var save = node('button','',copy.save);
    var cancel = node('button','',copy.cancel);
    save.type = cancel.type = 'button';
    save.addEventListener('click', function () { dialog.close();
      setConsent(['strictly-necessary',...(id&&input.checked?['tracking']:[]),...(local&&localInput.checked?['local']:[])]); });
    cancel.addEventListener('click', function () { dialog.close(); });
    dialog.append(title,node('p','',copy.requiredText));
    if(id)dialog.append(label,node('p','',copy.trackingText));
    if(local)dialog.append(localLabel,node('p','',copy===language.tr?'Oturum açmadan gezdiğiniz belirli sayfalar, tarayıcı türü ve ziyaret zamanı bu sitede kaydedilir.':'This site records selected public pages, browser family and visit time while you are signed out.'));
    if(optional)dialog.append(info,save,cancel);
    else {
      cancel.textContent = copy === language.tr ? 'Kapat' : 'Close';
      dialog.append(info,cancel);
    }
    dialog.addEventListener('close',function () { dialog.remove(); });
    document.body.appendChild(dialog);
    dialog.showModal();
  }
    function showNotice() {
        if (document.getElementById('zonely-cookie-notice')) return;
        var root = node('section', 'zn-cookie-notice');
        root.id = 'zonely-cookie-notice';
        root.setAttribute('role', 'region');
        root.setAttribute('aria-label', copy.title);
        var title = node('strong', 'zn-cookie-title', copy.title);
        var purpose = copy.notice;
        if(local) purpose=copy===language.tr?
          'Oturum ve güvenlik çerezleri gereklidir. İzin verirseniz '+(id?'Google Analytics ve yerel sayaçla':'yerel sayaçla')+' ziyaretleri ölçeriz.':
          'Session and security cookies are required. With your permission we measure visits using '+(id?'Google Analytics and ':'')+'our local counter.';
        var text = node('p', 'zn-cookie-text', purpose);
    var info = node('a', 'zn-cookie-info', copy.info);
    info.href = '/terms/privacy'; info.target = '_blank'; info.rel = 'noopener';
        var actions = node('div', 'zn-cookie-actions');
        var accept = node('button', 'zn-cookie-accept', copy.accept);
        var reject = node('button', 'zn-cookie-reject', copy.reject);
        var preferences = node('button', 'zn-cookie-preferences', copy.preferences);
        [accept, reject, preferences].forEach(function (button) { button.type = 'button'; actions.appendChild(button); });
        accept.addEventListener('click', function () { setConsent(LEVELS); });
        reject.addEventListener('click', function () { setConsent(['strictly-necessary']); });
        preferences.addEventListener('click', openPreferences);
        root.append(title, text, info, actions);
        document.body.appendChild(root);
    }

    function addFooterControl() {
        if (document.getElementById('zonely-cookie-settings')) return;
    var footer = document.querySelector('.zn-cookie-settings-slot, #footer, footer, .footer');
        if (!footer) return;
        var slot = footer.querySelector('.zn-cookie-settings-slot') || footer;
        var button = node('button', 'zn-cookie-settings', copy.preferences);
        button.id = 'zonely-cookie-settings';
        button.type = 'button';
        button.addEventListener('click', openPreferences);
        slot.appendChild(button);
    }

    function init(config) {
        if (enabled) return;
        enabled = true;
        copy = language[(config && config.language) === 'tr' ? 'tr' : 'en'];
        document.cookie = 'zn_privacy_v2=; Max-Age=0; Path=/; SameSite=Lax';
        if(!optional)document.cookie = COOKIE_NAME + '=; Max-Age=0; Path=/; SameSite=Lax';
        current = readCookie();
        function ready() {
            try {
                channel = new BroadcastChannel('zn-consent');
                channel.addEventListener('message', synchronizeConsent);
            } catch (ignored) {}
            window.addEventListener('pageshow',synchronizeConsent);
            window.addEventListener('focus',synchronizeConsent);
            document.addEventListener('visibilitychange',function(){
                if (!document.hidden) synchronizeConsent();
            });
            addFooterControl();
      if (!permitted('tracking')) clearAnalyticsCookies();
      if (current) loadAnalytics();
      else if (optional && measurable(location)) showNotice();
      releaseScripts();
            watchScripts();
        }
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready, { once: true });
        else ready();
    }

    window.ZonelyCookieConsent = {
        init: init,
        openPreferences: openPreferences,
        separatePage: separatePage,
        getLevels: function () { return current ? current.slice() : null; },
        hasConsent: function (category) { return permitted(category); }
    };

  document.addEventListener('click', function (event) {
    if (event.target.closest?.('[data-zonely-privacy-preferences]')) { event.preventDefault(); openPreferences(); }
  });
  init({language: /^en/i.test(document.documentElement.lang) ? 'en' : 'tr'});
})(window, document);
