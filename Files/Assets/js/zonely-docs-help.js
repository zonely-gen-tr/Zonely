/* Admin header help. The destination contains a documentation route only. */
(function (w, d) {
  'use strict';
  if (w.__zonelyDocumentationHelp?.version === 4) return;
  w.__zonelyDocumentationHelp = {version: 4};
  const labels = {
    tr_TR: 'Bu nedir?', en_US: "What's this?", cs_CZ: 'Co je to?',
    de_DE: 'Was ist das?', es_ES: '¿Qué es esto?', fr_FR: 'Qu’est-ce que c’est ?',
    hi_IN: 'यह क्या है?', hu_HU: 'Mi ez?', it_IT: 'Che cos’è?', ja_JP: 'これは何ですか？',
    nb_NO: 'Hva er dette?', nl_NL: 'Wat is dit?', pl_PL: 'Co to jest?',
    pt_BR: 'O que é isto?', ro_RO: 'Ce este asta?', ru_RU: 'Что это?',
    sv_SE: 'Vad är detta?', vi_VN: 'Đây là gì?', zh_CN: '这是什么？'
  };
  let config, pending = false, queued = false;
  function language() {
    const raw = String(w.ZonelyI18n?.locale || d.documentElement.lang || 'tr-TR').replace('-', '_').toLowerCase();
    const keys = Object.keys(labels);
    return keys.find(k => k.toLowerCase() === raw) || keys.find(k => k.slice(0, 2) === raw.slice(0, 2)) || 'en_US';
  }
  function route() {
    const url = new URL(w.location.href);
    let value = url.searchParams.get('route') || url.pathname.replace(/^\/admin\/?/i, '');
    value = value.replace(/^(?:main|admin)\./, '').replace(/\/+$/, '');
    if (value === 'addons' && url.searchParams.get('target')) value += '/' + url.searchParams.get('target');
    if (value === 'seasons' && /^(?:pass|season-pass)$/.test(url.searchParams.get('tab') || '')) value = 'seasons/pass';
    return value;
  }
  function destination() {
    const key = route();
    const ancestor = Object.keys(config.routes).filter(k => k && (key.startsWith(k + '/') || key.startsWith(k + '.'))).sort((a, b) => b.length - a.length)[0];
    const canonical = config.routes[key] || config.routes[key.replace(/\//g, '.')] || config.routes[ancestor] || config.routes[key.split('/')[0]] || 'guides/dashboard';
    const paths = config.docs[language()] || config.docs.en_US;
    return 'https://docs.zonely.gen.tr/' + (paths.pages[canonical] || paths.landing);
  }
  function update() {
    d.getElementById('zonely-page-guide')?.remove();
    const panelLink = d.querySelector('[data-panel-docs]');
    const parent = d.querySelector('.sq-header-actions');
    const existing = d.getElementById('zonely-context-help');
    if (!/^\/admin(?:\/|$)/i.test(w.location.pathname) || (!parent && !panelLink)) { existing?.remove(); return; }
    if (!config) {
      if (!pending) {
        pending = true;
        fetch('/Files/Assets/js/zonely-panel-docs.json?v=20261107-header', {credentials: 'same-origin', cache: 'force-cache'})
          .then(r => { if (!r.ok) throw Error('Documentation map unavailable'); return r.json(); })
          .then(value => { config = value; update(); })
          .catch(() => { pending = false; });
      }
      return;
    }
    if (panelLink) {
      panelLink.href = destination();
      const text = labels[language()];
      panelLink.setAttribute('aria-label', text);
      panelLink.dataset.tip = text;
      return;
    }
    let link = existing;
    if (!link) {
      link = d.createElement('a');
      link.id = 'zonely-context-help';
      link.className = 'sq-icon-btn zn-header-help';
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
      link.referrerPolicy = 'no-referrer';
      link.setAttribute('aria-describedby', 'zonely-help-tooltip');
      link.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-help-circle" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg><span id="zonely-help-tooltip" class="zn-help-tooltip" role="tooltip"></span>';
    }
    const support = parent.querySelector('#support-btn');
    if (link.parentNode !== parent || (support && link.nextElementSibling !== support)) parent.insertBefore(link, support);
    const text = labels[language()];
    for (const node of link.querySelectorAll('span')) if (node.textContent !== text) node.textContent = text;
    if (link.getAttribute('aria-label') !== text) link.setAttribute('aria-label', text);
    const href = destination();
    if (link.href !== href) link.href = href;
  }
  function schedule() {
    if (queued) return;
    queued = true;
    queueMicrotask(() => { queued = false; update(); });
  }
  function start() {
    let style = d.getElementById('zonely-docs-help-style');
    if (!style) { style = d.createElement('style'); style.id = 'zonely-docs-help-style'; d.head.appendChild(style); }
    style.textContent = '.zn-header-help,.zn-header-support{position:relative;display:inline-flex!important;align-items:center;justify-content:center;width:34px!important;height:34px;flex-shrink:0;padding:7px;text-decoration:none!important}.zn-header-help svg,.zn-header-support svg{width:18px;height:18px}.zn-help-tooltip{display:none;position:absolute;top:calc(100% + 8px);right:0;z-index:2000;padding:6px 9px;border-radius:6px;background:var(--sq-text,#182230);color:var(--sq-card-bg,#fff);font-size:12px;font-weight:500;line-height:1.5;white-space:nowrap;pointer-events:none;box-shadow:0 3px 12px #0002}.zn-header-help:hover .zn-help-tooltip,.zn-header-help:focus-visible .zn-help-tooltip,.zn-header-support:hover .zn-help-tooltip,.zn-header-support:focus-visible .zn-help-tooltip{display:block}.zn-header-help:focus-visible,.zn-header-support:focus-visible{outline:2px solid var(--sq-primary,#2873cf);outline-offset:2px}';
    update();
    if (!d.querySelector('[data-panel-docs]')) new MutationObserver(schedule).observe(d.body, {childList: true, subtree: true});
    new MutationObserver(schedule).observe(d.documentElement, {attributes: true, attributeFilter: ['lang']});
    w.addEventListener('popstate', schedule);
    ['spa:loaded', 'zonely:page-loaded', 'zonely:admin-ready', 'zonely:content-ready'].forEach(name => d.addEventListener(name, schedule));
    // Resolve again before following the link, including URL-only tab changes.
    ['click', 'focusin', 'pointerover'].forEach(name => d.addEventListener(name, event => {
      if (event.target.closest?.('#zonely-context-help, [data-panel-docs]')) update();
    }, true));
  }
  if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})(window, document);
