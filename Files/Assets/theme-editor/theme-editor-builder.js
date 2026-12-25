'use strict';

(function () {
  var app = document.getElementById('themeEditorApp');
  if (!app) {
    return;
  }

  var config = window.zonelyThemeEditorConfig || {};
  var dataset = app.dataset || {};
  var endpoints = {
    domains: dataset.domainsUrl || '',
    templates: dataset.templatesUrl || '',
    bootstrap: dataset.bootstrapUrl || '',
    load: dataset.loadUrl || '',
    save: dataset.saveUrl || ''
  };

  var state = {
    domain: config.initialDomain || dataset.initialDomain || '',
    path: config.initialPath || dataset.initialPath || '',
    layout: null,
    html: '',
    editorReady: false,
    loading: false,
    dirty: false,
    templateGroups: [],
    domainOptions: []
  };

  var selectors = {
    domainSelect: document.getElementById('teDomainSelect'),
    templateList: document.getElementById('teTemplateList'),
    templateFilter: document.getElementById('teTemplateFilter'),
    templateInfo: document.getElementById('teTemplateMeta'),
    previewFrame: document.getElementById('tePreviewFrame'),
    previewButton: document.getElementById('tePreviewButton'),
    saveButton: document.getElementById('teSaveButton'),
    reloadButton: document.getElementById('teReloadTemplate'),
    editorShell: document.querySelector('.te-editor-shell'),
    csrfInput: document.querySelector('#themeEditorCsrfForm input[name=\"csrf-token\"], #themeEditorCsrfForm input[name=\"csrf_token\"]')
  };

  var texts = Object.assign({
    domainPlaceholder: 'Alan adı seçiniz',
    templateSearchPlaceholder: 'Şablon ara',
    selectTemplate: 'Şablon seç',
    loading: 'Yükleniyor...',
    loadFailed: 'İçerik yüklenemedi.',
    previewEmpty: 'Henüz içerik yok.',
    previewUpdated: 'Önizleme güncellendi.',
    saved: 'Layout kaydedildi.',
    saveFailed: 'Layout kaydedilemedi.',
    domainRequired: 'Lütfen bir alan adı seçiniz.',
    templateRequired: 'Lütfen bir şablon seçiniz.',
    editorNotReady: 'Editör hazırlanıyor, lütfen bekleyin.',
    exportFailed: 'Tasarım dışa aktarılamadı.'
  }, config.texts || {});

  function notify(type, message) {
    if (!message) {
      return;
    }
    if (window.toastr && typeof window.toastr[type] === 'function') {
      window.toastr[type](message);
    } else if (type === 'error') {
      console.error(message);
    } else {
      console.log(message);
    }
  }

  function buildUrl(base, params) {
    var url = new URL(base, window.location.origin);
    if (params) {
      Object.keys(params).forEach(function (key) {
        if (params[key] === undefined || params[key] === null) {
          return;
        }
        url.searchParams.set(key, params[key]);
      });
    }
    return url.toString();
  }

  function requestJson(url, options) {
    var requestOptions = Object.assign({ credentials: 'same-origin' }, options || {});
    return fetch(url, requestOptions).then(function (response) {
      if (!response.ok) {
        var error = new Error('HTTP ' + response.status);
        error.status = response.status;
        throw error;
      }
      return response.json();
    });
  }

  function escapeHtml(value) {
    return String(value || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function setBusy(isBusy) {
    state.loading = !!isBusy;
    if (selectors.editorShell) {
      selectors.editorShell.classList.toggle('loading', state.loading);
      selectors.editorShell.setAttribute('data-loading-text', texts.loading);
    }
  }

  function setButtonBusy(button, busy) {
    if (!button) {
      return;
    }
    button.classList.toggle('loading', !!busy);
    var indicator = button.querySelector('.indicator-progress');
    var label = button.querySelector('.indicator-label');
    if (indicator) {
      indicator.style.display = busy ? 'inline-flex' : 'none';
    }
    if (label) {
      label.style.display = busy ? 'none' : 'inline-flex';
    }
  }

  function markDirty() {
    state.dirty = true;
    app.classList.add('te-dirty');
  }

  function resetDirty() {
    state.dirty = false;
    app.classList.remove('te-dirty');
  }

  function renderDomainOptions(domains, current) {
    if (!selectors.domainSelect) {
      return;
    }
    selectors.domainSelect.innerHTML = '';
    var placeholderOption = document.createElement('option');
    placeholderOption.value = '';
    placeholderOption.textContent = texts.domainPlaceholder;
    selectors.domainSelect.appendChild(placeholderOption);

    domains.forEach(function (domain) {
      var option = document.createElement('option');
      option.value = domain.id;
      option.textContent = domain.label || domain.id;
      if (domain.id === current) {
        option.selected = true;
      }
      selectors.domainSelect.appendChild(option);
    });
  }

  function renderTemplateGroups(groups) {
    if (!selectors.templateList) {
      return;
    }

    selectors.templateList.innerHTML = '';

    groups.forEach(function (group) {
      var wrapper = document.createElement('div');
      wrapper.className = 'te-template-group card card-bordered';
      wrapper.innerHTML = '' +
        '<div class=\"card-header\" data-group-id=\"' + escapeHtml(group.id) + '\">' +
        '  <div class=\"card-title fw-bold fs-6\">' + escapeHtml(group.title) + '</div>' +
        '  <div class=\"card-toolbar\"><span class=\"badge badge-light\">' + group.items.length + '</span></div>' +
        '</div>' +
        '<div class=\"card-body p-0\">' +
        '  <div class=\"te-template-list list-group list-group-flush\"></div>' +
        '</div>';

      var listContainer = wrapper.querySelector('.te-template-list');
      group.items.forEach(function (item) {
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'list-group-item list-group-item-action te-template-item';
        button.setAttribute('data-template', item.path);
        button.setAttribute('data-scope', item.scope);
        button.innerHTML = '' +
          '<span>' + escapeHtml(item.label) + '</span>' +
          '<small>' + escapeHtml(item.path) + '</small>';

        if (item.path === state.path) {
          button.classList.add('active');
        }

        listContainer.appendChild(button);
      });

      selectors.templateList.appendChild(wrapper);
    });
  }

  function highlightActiveTemplate() {
    if (!selectors.templateList) {
      return;
    }
    var items = selectors.templateList.querySelectorAll('.te-template-item');
    items.forEach(function (item) {
      if (item.getAttribute('data-template') === state.path) {
        item.classList.add('active');
        item.scrollIntoView({ block: 'nearest' });
      } else {
        item.classList.remove('active');
      }
    });
  }

  function updateTemplateMeta(payload) {
    if (!selectors.templateInfo) {
      return;
    }
    if (!payload || typeof payload !== 'object') {
      selectors.templateInfo.textContent = '';
      return;
    }

    var meta = payload.meta || {};
    var parts = [];
    if (state.domain) {
      parts.push(state.domain);
    }
    if (meta.relative) {
      parts.push(meta.relative);
    }
    if (payload.layoutVersion) {
      parts.push('v' + payload.layoutVersion);
    }
    if (payload.layoutUpdatedAt) {
      parts.push(payload.layoutUpdatedAt);
    }

    selectors.templateInfo.textContent = parts.join(' • ');
  }

  function renderPreview(htmlContent, cssAsset) {
    if (!selectors.previewFrame) {
      return;
    }

    var html = htmlContent || '';
    var themeCss = config.themeCss || '';
    var extraCss = cssAsset ? '<link rel=\"stylesheet\" href=\"' + cssAsset + '\">' : '';

    var doc = '<!DOCTYPE html>' +
      '<html lang=\"tr\">' +
      '<head>' +
      '<meta charset=\"utf-8\">' +
      '<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">' +
      '<style>body{margin:0;padding:48px;background:#0f172a;font-family:Poppins,system-ui,sans-serif;color:#e2e8f0;}a{color:#60a5fa;}h1,h2,h3{color:#f8fafc;}</style>' +
      themeCss +
      extraCss +
      '</head>' +
      '<body>' +
      (html !== '' ? html : '<div class=\"te-preview-placeholder\">' + escapeHtml(texts.previewEmpty) + '</div>') +
      '</body>' +
      '</html>';

    selectors.previewFrame.srcdoc = doc;
  }

  function applyTemplateFilter(term) {
    if (!selectors.templateList) {
      return;
    }
    var lowered = term.toLowerCase();
    var items = selectors.templateList.querySelectorAll('.te-template-item');
    items.forEach(function (item) {
      var label = (item.querySelector('span') || { textContent: '' }).textContent.toLowerCase();
      var path = (item.querySelector('small') || { textContent: '' }).textContent.toLowerCase();
      var match = !lowered || label.indexOf(lowered) !== -1 || path.indexOf(lowered) !== -1;
      item.classList.toggle('d-none', !match);
    });
  }

  function handleDomainChange(event) {
    var value = event.target.value || '';
    state.domain = value;
    state.path = '';
    state.layout = null;
    state.html = '';
    resetDirty();
    if (value) {
      fetchTemplates().then(function () {
        renderPreview('', null);
      });
    } else {
      selectors.templateList.innerHTML = '';
      renderPreview('', null);
    }
  }

  function handleTemplateClick(event) {
    var button = event.target.closest('.te-template-item');
    if (!button) {
      return;
    }
    if (!state.domain) {
      notify('warning', texts.domainRequired);
      return;
    }
    var path = button.getAttribute('data-template');
    if (!path) {
      return;
    }
    state.path = path;
    highlightActiveTemplate();
    fetchBootstrap();
  }

  function loadDesignIntoEditor(design) {
    if (!window.unlayer || !state.editorReady) {
      return;
    }
    try {
      window.unlayer.loadDesign(design);
    } catch (error) {
      console.error('Design load failed', error);
      notify('error', texts.loadFailed);
    }
  }

  function fetchDomains() {
    if (!endpoints.domains) {
      return Promise.resolve();
    }
    return requestJson(buildUrl(endpoints.domains, { domain: state.domain }))
      .then(function (response) {
        if ((response.status || '') !== 'success') {
          throw new Error(response.message || texts.loadFailed);
        }
        state.domainOptions = response.domains || [];
        state.domain = response.current || state.domain;
        renderDomainOptions(state.domainOptions, state.domain);
      })
      .catch(function (error) {
        notify('error', error.message || texts.loadFailed);
      });
  }

  function fetchTemplates() {
    if (!endpoints.templates) {
      return Promise.resolve();
    }
    return requestJson(endpoints.templates)
      .then(function (response) {
        if ((response.status || '') !== 'success') {
          throw new Error(response.message || texts.loadFailed);
        }
        state.templateGroups = response.groups || [];
        renderTemplateGroups(state.templateGroups);
        if (!state.path && state.templateGroups.length > 0) {
          var firstGroup = state.templateGroups[0];
          if (firstGroup.items && firstGroup.items.length > 0) {
            state.path = firstGroup.items[0].path;
            highlightActiveTemplate();
            fetchBootstrap();
          }
        } else {
          highlightActiveTemplate();
        }
      })
      .catch(function (error) {
        notify('error', error.message || texts.loadFailed);
      });
  }

  function fetchBootstrap() {
    if (!state.domain || !state.path || !endpoints.bootstrap) {
      return;
    }
    setBusy(true);
    requestJson(buildUrl(endpoints.bootstrap, { domain: state.domain, path: state.path }))
      .then(function (response) {
        if ((response.status || '') !== 'success') {
          throw new Error(response.message || texts.loadFailed);
        }
        state.layout = response.layout || {};
        state.html = response.html || (response.template && response.template.html) || '';
        updateTemplateMeta(response);
        renderPreview(state.html, response.assets && response.assets.css);
        if (state.editorReady && state.layout) {
          loadDesignIntoEditor(state.layout);
        }
        resetDirty();
      })
      .catch(function (error) {
        notify('error', error.message || texts.loadFailed);
      })
      .finally(function () {
        setBusy(false);
      });
  }

  function exportDesign() {
    return new Promise(function (resolve, reject) {
      if (!window.unlayer || !state.editorReady) {
        reject(new Error(texts.editorNotReady));
        return;
      }
      try {
        window.unlayer.exportHtml(function (data) {
          if (!data || !data.design) {
            reject(new Error(texts.exportFailed));
            return;
          }
          resolve(data);
        });
      } catch (error) {
        reject(error);
      }
    });
  }

  function handlePreview() {
    if (!state.domain || !state.path) {
      notify('warning', texts.templateRequired);
      return;
    }
    exportDesign()
      .then(function (result) {
        state.layout = result.design;
        state.html = result.html;
        renderPreview(state.html, null);
        notify('success', texts.previewUpdated);
      })
      .catch(function (error) {
        notify('error', error.message || texts.previewUpdated);
      });
  }

  function handleSave() {
    if (!state.domain) {
      notify('warning', texts.domainRequired);
      return;
    }
    if (!state.path) {
      notify('warning', texts.templateRequired);
      return;
    }
    setButtonBusy(selectors.saveButton, true);
    exportDesign()
      .then(function (result) {
        state.layout = result.design;
        state.html = result.html;

        var payload = new FormData();
        payload.append('domain', state.domain);
        payload.append('path', state.path);
        payload.append('layout', JSON.stringify(result.design));
        if (typeof result.html === 'string') {
          payload.append('html', result.html);
        }
        if (selectors.csrfInput) {
          payload.append(selectors.csrfInput.name, selectors.csrfInput.value);
        }

        return fetch(endpoints.save, {
          method: 'POST',
          credentials: 'same-origin',
          body: payload
        }).then(function (response) {
          if (!response.ok) {
            var error = new Error('HTTP ' + response.status);
            error.status = response.status;
            throw error;
          }
          return response.json();
        });
      })
      .then(function (response) {
        if ((response.status || '') !== 'success') {
          throw new Error(response.message || texts.saveFailed);
        }
        renderPreview(state.html, response.assets && response.assets.css);
        updateTemplateMeta(response);
        resetDirty();
        notify('success', response.message || texts.saved);
      })
      .catch(function (error) {
        notify('error', error.message || texts.saveFailed);
      })
      .finally(function () {
        setButtonBusy(selectors.saveButton, false);
      });
  }

  function initEditor() {
    if (!window.unlayer) {
      notify('error', 'Unlayer kütüphanesi yüklenemedi.');
      return;
    }
    window.unlayer.init({
      id: 'teEditor',
      displayMode: 'web',
      locale: config.locale || 'tr',
      appearance: {
        theme: 'dark',
        panels: {
          tools: {
            dock: 'left'
          }
        }
      },
      projectId: config.projectId || 0,
      tools: {
        social: { enabled: false }
      }
    });

    window.unlayer.addEventListener('editor:ready', function () {
      state.editorReady = true;
      if (state.layout) {
        loadDesignIntoEditor(state.layout);
      } else if (config.defaultLayout) {
        state.layout = config.defaultLayout;
        loadDesignIntoEditor(state.layout);
      }
    });

    window.unlayer.addEventListener('design:updated', function () {
      markDirty();
    });
  }

  function initEvents() {
    if (selectors.domainSelect) {
      selectors.domainSelect.addEventListener('change', handleDomainChange);
    }

    if (selectors.templateList) {
      selectors.templateList.addEventListener('click', handleTemplateClick);
    }

    if (selectors.templateFilter) {
      selectors.templateFilter.addEventListener('input', function (event) {
        applyTemplateFilter(event.target.value || '');
      });
    }

    if (selectors.previewButton) {
      selectors.previewButton.addEventListener('click', handlePreview);
    }

    if (selectors.saveButton) {
      selectors.saveButton.addEventListener('click', handleSave);
    }

    if (selectors.reloadButton) {
      selectors.reloadButton.addEventListener('click', fetchBootstrap);
    }

    window.addEventListener('beforeunload', function (event) {
      if (state.dirty) {
        event.preventDefault();
        event.returnValue = '';
      }
    });
  }

  function bootstrap() {
    initEditor();
    initEvents();
    fetchDomains()
      .then(fetchTemplates)
      .then(function () {
        if (state.domain && state.path) {
          fetchBootstrap();
        }
      });
  }

  bootstrap();
})();
