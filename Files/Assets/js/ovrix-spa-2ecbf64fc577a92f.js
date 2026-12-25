(function() {
    "use strict";
    if (window.__ZNX_SPA_V2__) return;
    window.__ZNX_SPA_V2__ = true;
    const shellScriptKey = script => (script.getAttribute('data-zonely-source') || '') + ':' + (script.getAttribute('data-zonely-bundle') || '');
    const installedShellScripts = new Set();
    const sharedShellDigests = new Set();

    function rememberShellScript(script) {
        installedShellScripts.add(shellScriptKey(script));
        const digest = script.dataset.zonelyShellDigest;
        if (/^[a-f0-9]{64}$/.test(digest || '') && sharedShellDigests.size < 24) sharedShellDigests.add(digest);
    }

    document.querySelectorAll('script[data-zonely-theme-script]').forEach(script => {
        if (!script.closest('#zonely_content') && (!script.type || ['text/javascript', 'application/javascript'].includes(script.type))) rememberShellScript(script);
    });

    function applySharedShellHeaders(headers) {
        const sharedHead = document.querySelector('meta[name="zonely-shared-head"]')?.content;
        if (!sharedHead) return;
        headers['X-Zonely-Shared-Head'] = sharedHead;
        if (document.readyState !== 'loading' && sharedShellDigests.size) {
            headers['X-Zonely-Shared-Shell'] = Array.from(sharedShellDigests).join(',');
        }
    }
    window.__zonelySpaShellRuntimeReady = installedShellScripts.has('Scripts/Global/scripts.php:icons-item') && typeof window.ZonelyShopInteractionBridge === 'object';


    function $(sel, root) {
        return (root || document).querySelector(sel);
    }

    function $all(sel, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(sel));
    }

    function safeCall(fnName, ...args) {
        try {
            const fn = window[fnName];
            if (typeof fn === "function") return fn(...args);
        } catch (e) {
            if (window.ZonelyDebug === true && window.console && console.warn) console.warn("[ZNX] " + fnName + " failed:", e);
        }
    }

    function isExternalUrl(url) {
        try {
            const u = new URL(url, window.location.href);
            return u.origin !== window.location.origin;
        } catch (e) {
            return true;
        }
    }

    function isIgnorableHref(href) {
        if (!href) return true;
        if (href === "#") return true;
        if (href.startsWith("#")) return true;
        if (href.startsWith("mailto:")) return true;
        if (href.startsWith("tel:")) return true;
        if (href.startsWith("javascript:")) return true;
        return false;
    }

    function requiresFullNavigation(href) {
        try {
            const u = new URL(href, window.location.href);
            if (u.origin !== window.location.origin) return true;
            const p = (u.pathname || "/").replace(/\/+$/, "") || "/";
            return /(?:^|\/)web-join$/.test(p) || p === "/logout"
                || p.indexOf("/mail/verify") === 0
                || p.indexOf("/verify/mail") === 0;
        } catch (e) {
            return true;
        }
    }

    function getContentRootSelectorFromDoc(doc) {
        if (doc && doc.querySelector("#zonely_content")) return "#zonely_content";
        if (doc && doc.querySelector("#zonely_wrapper")) return "#zonely_wrapper";
        return null;
    }

    function parseHTML(htmlText) {
        const parser = new DOMParser();
        return parser.parseFromString(htmlText, "text/html");
    }

    const __spaPrefetchCache = new Map();
    const spaPrefetchMaxAge = 2000;
    let __spaPrefetchController = null;
    let __spaPrefetchUrl = "";
    document.addEventListener('zonely:account-invalidated', function() {
        __spaPrefetchCache.clear();
        if (__spaPrefetchController) __spaPrefetchController.abort();
    });
    document.addEventListener('zonely:auth-changed', function() {
        __spaPrefetchCache.clear();
        if (__spaPrefetchController) __spaPrefetchController.abort();
    });

    function spaAbsoluteUrl(input) {
        try {
            return new URL(String(input || ""), window.location.href);
        } catch (e) {
            return null;
        }
    }

    function spaPrefetchKey(url) {
        if (!url || url.origin !== window.location.origin) return "";
        if (window.ZonelyAccountState && window.ZonelyAccountState.isDynamic(url)) return "";
        return url.origin + url.pathname + url.search;
    }

    function pruneSpaPrefetchCache() {
        if (__spaPrefetchCache.size <= 12) return;
        const entries = Array.from(__spaPrefetchCache.entries()).sort((a, b) => {
            return (a[1].createdAt || 0) - (b[1].createdAt || 0);
        });
        while (entries.length > 12) {
            const stale = entries.shift();
            if (stale) __spaPrefetchCache.delete(stale[0]);
        }
    }

    function prefetchSpaPage(input, keepCompleted = false) {
        if (document.documentElement.classList.contains('zn-auth-route')) return Promise.resolve(null);
        const url = spaAbsoluteUrl(input);
        if (!url || url.origin !== window.location.origin) return Promise.resolve(null);
        if (requiresFullNavigation(url.href)) return Promise.resolve(null);

        const prefetchPath = (url.pathname || '/').replace(/^\/(?:default|brivn|norix|velux)(?=\/)/i, '');
        if (/^\/shop\/(?:gold\/)?[^/]+\/[1-9]\d*\/[^/]+(?:\/compare)?\/?$/i.test(prefetchPath)) {
            return Promise.resolve(null);
        }

        const key = spaPrefetchKey(url);
        const currentKey = spaPrefetchKey(spaAbsoluteUrl(window.location.href));
        if (!key || key === currentKey) return Promise.resolve(null);

        const now = Date.now();
        for (const [cachedKey, entry] of __spaPrefetchCache) {
            if (now - entry.createdAt >= spaPrefetchMaxAge) __spaPrefetchCache.delete(cachedKey);
        }
        const cached = __spaPrefetchCache.get(key);
        if (cached && now - cached.createdAt < spaPrefetchMaxAge) {
            return cached.promise;
        }

        if (__spaPrefetchController && __spaPrefetchUrl && __spaPrefetchUrl !== key) {
            try { __spaPrefetchController.abort(); } catch (e) {}
            __spaPrefetchController = null;
            __spaPrefetchUrl = "";
        }

        const controller = typeof AbortController !== "undefined" ? new AbortController() : null;
        __spaPrefetchController = controller;
        __spaPrefetchUrl = key;

        const headers = {
            "X-Requested-With": "XMLHttpRequest",
            "X-Zonely-SPA": window.__zonelySpaShellRuntimeReady ? "1" : "0",
            "X-Zonely-Prefetch": "1"
        };
        applySharedShellHeaders(headers);

        const promise = fetch(key, {
            method: "GET",
            credentials: "same-origin",
            cache: "no-store",
            signal: controller ? controller.signal : undefined,
            headers: headers
        }).then(response => {
            if (!response.ok || response.redirected) throw new Error("Uncacheable SPA response: " + response.status);
            return response.text();
        }).catch(() => {
            if (__spaPrefetchCache.get(key)?.promise === promise) __spaPrefetchCache.delete(key);
            return null;
        }).finally(() => {
            if (!keepCompleted && __spaPrefetchCache.get(key)?.promise === promise) __spaPrefetchCache.delete(key);
            if (__spaPrefetchController === controller) {
                __spaPrefetchController = null;
                __spaPrefetchUrl = "";
            }
        });

        __spaPrefetchCache.set(key, { createdAt: now, promise: promise });
        pruneSpaPrefetchCache();
        return promise;
    }

    function ensureDynamicScriptBucket() {
        let bucket = document.getElementById("znx-dynamic-scripts");
        if (!bucket) {
            bucket = document.createElement("div");
            bucket.id = "znx-dynamic-scripts";
            bucket.style.display = "none";
            document.body.appendChild(bucket);
        }
        return bucket;
    }

    function clearDynamicScriptBucket() {
        const bucket = ensureDynamicScriptBucket();
        bucket.innerHTML = "";
    }

    function setDocumentTitleFromDoc(doc) {
        const t = doc && doc.querySelector("title");
        const txt = t ? (t.innerText || t.textContent || "").trim() : "";
        if (txt) {
            if (window.zonelySetPageTitle) window.zonelySetPageTitle(txt, t.dataset);
            else document.title = txt;
        }
        return txt;
    }

    function extractContentFromResponse(responseText, selector) {
        try {
            const doc = parseHTML(responseText);
            const el = doc.querySelector(selector);
            return el ? el.innerHTML : "";
        } catch (e) {
            if (window.ZonelyDebug === true && window.console && console.warn) console.warn("[ZNX] extractContentFromResponse failed:", e);
            return "";
        }
    }

    const __loadedScriptSrc = new Set();
    const __loadedStyleHref = new Set();

    function normalizeAssetUrl(src) {
        try {
            return new URL(src, window.location.href).toString();
        } catch (e) {
            return src || "";
        }
    }

    function scriptAlreadyPresent(srcAbs, ignoredRoot) {
        if (!srcAbs) return false;
        if (__loadedScriptSrc.has(srcAbs)) return true;
        return Array.from(document.querySelectorAll("script[src]")).some(function(script) {
            if (ignoredRoot && ignoredRoot.contains && ignoredRoot.contains(script)) return false;
            return script.src === srcAbs;
        });
    }

    function markScriptLoaded(srcAbs) {
        if (srcAbs) __loadedScriptSrc.add(srcAbs);
    }

    function loadExternalScript(srcAbs) {
        return new Promise((resolve, reject) => {
            const s = document.createElement("script");
            s.src = srcAbs;
            s.async = false;
            s.onload = () => resolve(true);
            s.onerror = () => reject(new Error("Script load failed: " + srcAbs));
            document.head.appendChild(s);
        });
    }

    function shouldReplaySpaScript(sourceScript) {
        if (!sourceScript || !sourceScript.getAttribute) return false;
        if (sourceScript.getAttribute("data-zonely-runtime-client") === "1") return false;
        if (sourceScript.getAttribute("data-zonely-spa-replay") === "1") return true;
        return sourceScript.getAttribute("data-zonely-theme-script") === "1";
    }

    async function replaySpaExternalScript(sourceScript, srcAbs, bucket) {
        try {
            const response = await fetch(srcAbs, {
                method: "GET",
                credentials: "same-origin",
                cache: "force-cache",
                headers: { "X-Requested-With": "XMLHttpRequest" }
            });
            if (!response.ok || response.redirected) throw new Error("Uncacheable SPA response: " + response.status);
            let code = await response.text();
            code += "\n//# sourceURL=" + srcAbs.replace(/\s/g, "%20");
            executeSpaInlineScript(bucket, sourceScript, code);
            markScriptLoaded(srcAbs);
            return true;
        } catch (error) {
            const replay = document.createElement("script");
            replay.src = srcAbs;
            replay.async = false;
            replay.setAttribute("data-zonely-spa-replayed", "1");
            return new Promise(function(resolve, reject) {
                replay.onload = function() {
                    markScriptLoaded(srcAbs);
                    if (replay.parentNode) replay.parentNode.removeChild(replay);
                    resolve(true);
                };
                replay.onerror = function() {
                    if (replay.parentNode) replay.parentNode.removeChild(replay);
                    reject(new Error("SPA script replay failed: " + srcAbs));
                };
                document.head.appendChild(replay);
            });
        }
    }

    function stylesheetAlreadyPresent(hrefAbs) {
        if (!hrefAbs) return false;



        const present = Array.from(document.head.querySelectorAll('link[rel="stylesheet"][href]'))
        .some(link => link.href === hrefAbs && !link.__zonelySpaPending);

        if (!present) {
            __loadedStyleHref.delete(hrefAbs);
        }

        return present;
    }

    function loadExternalStylesheet(hrefAbs, sourceLink, beforeNode) {
        return new Promise((resolve, reject) => {
            const link = document.createElement("link");
            link.rel = "stylesheet";
            link.href = hrefAbs;

            if (sourceLink && sourceLink.attributes) {
                Array.from(sourceLink.attributes).forEach(attribute => {
                    const name = String(attribute.name || "").toLowerCase();
                    if (name.startsWith("data-") || ["id", "media", "crossorigin", "integrity", "referrerpolicy"].includes(name)) {
                        link.setAttribute(attribute.name, attribute.value);
                    }
                });
            }

            if (sourceLink && link.media === "print" && /this\.media\s*=\s*['"]all['"]/.test(sourceLink.getAttribute("onload") || "")) {
                link.media = "all";
            }
            link.dataset.zonelySpaAsset = "1";
            link.__zonelySpaMedia = link.media;
            link.__zonelySpaPending = true;
            link.media = "not all";
            link.onload = () => resolve(link);
            link.onerror = () => {
                link.remove();
                if (sourceLink?.hasAttribute('data-zonely-dependency-style')) resolve(null);
                else reject(new Error("Stylesheet load failed: " + hrefAbs));
            };
            document.head.insertBefore(link, beforeNode || null);
        });
    }

    function syncThemeIdentityFromDoc(doc) {
        if (!doc || !doc.documentElement) return { incoming: "", changed: false };
        const sourceHtml = doc.documentElement;
        const targetHtml = document.documentElement;
        const incoming = String(sourceHtml.getAttribute("data-zonely-theme") || sourceHtml.getAttribute("data-theme-name") || "").trim();
        const current = String(targetHtml.getAttribute("data-zonely-theme") || targetHtml.getAttribute("data-theme-name") || "").trim();
        const changed = !!(incoming && current && incoming.toLowerCase() !== current.toLowerCase());

        if (changed) {
            document.head.querySelectorAll('[data-zonely-theme-owner]').forEach(node => {
                const owner = String(node.getAttribute('data-zonely-theme-owner') || '').trim();
                if (!owner || owner.toLowerCase() === incoming.toLowerCase()) return;
                if (node.tagName === 'LINK' && node.href) __loadedStyleHref.delete(normalizeAssetUrl(node.getAttribute('href')));
                try { node.remove(); } catch (e) {}
            });
            if (window.__ZonelyProtectedStyles) {
                try {
                    const protectedStyles = window.__ZonelyProtectedStyles;
                    if (typeof protectedStyles.removeAll === "function") protectedStyles.removeAll();
                    else if (typeof protectedStyles.remove === "function" && protectedStyles.items) {
                        Object.keys(protectedStyles.items).forEach(key => protectedStyles.remove(key));
                    }
                } catch (e) {}
            }
        }
        if (incoming) {
            targetHtml.setAttribute("data-zonely-theme", incoming);
            targetHtml.setAttribute("data-theme-name", incoming);
        }
        return { incoming, changed };
    }

    function copyStyleNode(sourceStyle, extraSpaFlag) {
        const style = document.createElement("style");
        Array.from(sourceStyle.attributes || []).forEach(attribute => {
            try { style.setAttribute(attribute.name, attribute.value); } catch (e) {}
        });
        if (extraSpaFlag) style.dataset.zonelySpaHeadStyle = "1";
        style.textContent = sourceStyle.textContent || "";
        return style;
    }

    async function syncHeadAssetsFromDoc(doc, beforeCommit) {
        if (!doc || !doc.head) return;
        const themeSync = syncThemeIdentityFromDoc(doc);
        const spaPartialHead = !!doc.head.querySelector('meta[name="zonely-spa-partial"][content="1"]');

        const sourceStyles = Array.from(doc.querySelectorAll(
        'link[rel="stylesheet"][href], link[rel="preload"][as="style"][href]'
        ));
        const stylesByHref = new Map();

        sourceStyles.forEach(sourceLink => {
            const hrefAbs = normalizeAssetUrl(sourceLink.getAttribute("href"));
            const current = stylesByHref.get(hrefAbs);
            const isStylesheet = String(sourceLink.getAttribute("rel") || "").toLowerCase() === "stylesheet";
            const currentIsPreload = current && String(current.getAttribute("rel") || "").toLowerCase() === "preload";
            if (hrefAbs && (!current || (isStylesheet && currentIsPreload))) {
                stylesByHref.set(hrefAbs, sourceLink);
            }
        });

        const styleHrefs = Array.from(stylesByHref.keys());
        const stagedStyles = [];

         
        const styleLoads = styleHrefs.filter(hrefAbs => !stylesheetAlreadyPresent(hrefAbs)).map(hrefAbs => {
            const nextHrefs = styleHrefs.slice(styleHrefs.indexOf(hrefAbs) + 1);
            const existingLinks = Array.from(document.head.querySelectorAll('link[rel="stylesheet"][href]'));
            const nextHref = nextHrefs.find(href => existingLinks.some(link => link.href === href));
            const sourceLink = stylesByHref.get(hrefAbs);
            const inlineBase = sourceLink.hasAttribute('data-zonely-cached-base')
                ? document.head.querySelector('style#zonely-developer-ui') : null;
            return loadExternalStylesheet(hrefAbs, sourceLink, inlineBase || existingLinks.find(link => link.href === nextHref));
        });
         
        const styleResults = await Promise.allSettled(styleLoads);
        styleResults.forEach(result => { if (result.status === "fulfilled" && result.value) stagedStyles.push(result.value); });
        const failedStyle = styleResults.find(result => result.status === "rejected");
        if (failedStyle) {
            stagedStyles.forEach(link => link.remove());
            throw failedStyle.reason;
        }
        stagedStyles.forEach(link => __loadedStyleHref.add(normalizeAssetUrl(link.getAttribute("href"))));

        try {
            if (beforeCommit) await beforeCommit();
        } catch (error) {
            stagedStyles.forEach(link => link.remove());
            throw error;
        }
        stagedStyles.forEach(link => {
            link.media = link.__zonelySpaMedia;
            delete link.__zonelySpaMedia;
            delete link.__zonelySpaPending;
            if (link.hasAttribute('data-zonely-cached-base')) {
                document.head.querySelector('style#zonely-developer-ui')?.remove();
            }
        });
        const incomingStyles = new Set(styleHrefs);
        const removableStyleLinks = spaPartialHead
            ? 'link[data-zonely-spa-page-bundle="1"][href], link[data-zonely-page-style][data-zonely-source][href]'
            : 'link[data-zonely-page-style][href], link[data-zonely-volatile-style="1"][href]';
        document.head.querySelectorAll(removableStyleLinks).forEach(link => {
            const hrefAbs = normalizeAssetUrl(link.getAttribute("href"));
            if (!incomingStyles.has(hrefAbs)) {
                __loadedStyleHref.delete(hrefAbs);
                link.remove();
            }
        });

        if (window.__ZonelyProtectedStyles && typeof window.__ZonelyProtectedStyles.removePage === "function") {
            try { window.__ZonelyProtectedStyles.removePage(); } catch (e) {}
        }
        document.head.querySelectorAll('style[data-zonely-page-style]').forEach(style => style.remove());
        document.head.querySelectorAll('link[data-zonely-protected-style-link="1"][data-zonely-page-style]').forEach(link => link.remove());
        document.head.querySelectorAll('style[data-zonely-spa-head-style="1"]').forEach(style => style.remove());

        const managedInlineStyles = Array.from(doc.head.querySelectorAll('style[data-zonely-theme-inline="1"], style[data-zonely-static-style="1"][data-zonely-volatile-style="1"]'));
        if (managedInlineStyles.length) {
            if (!spaPartialHead) document.head.querySelectorAll('style[data-zonely-theme-inline="1"]').forEach(style => style.remove());
            managedInlineStyles.forEach(sourceStyle => document.head.appendChild(copyStyleNode(sourceStyle, false)));
        } else if (themeSync.changed && !spaPartialHead) {
            if (!spaPartialHead) document.head.querySelectorAll('style[data-zonely-theme-inline="1"]').forEach(style => style.remove());
        }

        const palette = doc.head.querySelector('#zonely-saved-theme-palette');
        if (palette || !spaPartialHead) {
            document.head.querySelectorAll('#zonely-saved-theme-palette').forEach(style => style.remove());
            if (palette) document.head.appendChild(copyStyleNode(palette, false));
        }
        Array.from(doc.head.querySelectorAll("style")).filter(sourceStyle => {
            if (sourceStyle === palette) return false;
            return sourceStyle.getAttribute('data-zonely-theme-inline') !== '1'
                && sourceStyle.getAttribute('data-zonely-static-style') !== '1'
                && sourceStyle.getAttribute('data-zonely-volatile-style') !== '1';
        }).forEach(sourceStyle => {
            document.head.appendChild(copyStyleNode(sourceStyle, true));
        });

        const scriptSrcs = Array.from(doc.head.querySelectorAll("script[src]"))
        .map(script => normalizeAssetUrl(script.getAttribute("src")))
        .filter(Boolean);

        for (const srcAbs of Array.from(new Set(scriptSrcs))) {
            if (scriptAlreadyPresent(srcAbs)) continue;
            try {
                await loadExternalScript(srcAbs);
                markScriptLoaded(srcAbs);
            } catch (error) {
                if (window.ZonelyDebug === true && window.console && console.warn) console.warn("[ZNX] head script failed:", error);
            }
        }

        const inlineHeadScripts = Array.from(doc.head.querySelectorAll("script:not([src])"))
            .filter(sourceScript => shouldReplaySpaScript(sourceScript));
        if (inlineHeadScripts.length) {
            const bucket = ensureDynamicScriptBucket();
            for (const sourceScript of inlineHeadScripts) {
                if (!(await ensureScriptRequirements(sourceScript))) continue;
                const code = (sourceScript.textContent || sourceScript.innerText || "").trim();
                if (!code) continue;
                executeSpaInlineScript(bucket, sourceScript, code);
            }
        }
    }

    function executeSpaInlineScript(bucket, sourceScript, code) {
        const originalDocumentAdd = document.addEventListener;
        const originalWindowAdd = window.addEventListener;

        function callListener(target, listener, eventName) {
            Promise.resolve().then(function() {
                try {
                    const event = new Event(eventName);
                    if (typeof listener === "function") {
                        listener.call(target, event);
                    } else if (listener && typeof listener.handleEvent === "function") {
                        listener.handleEvent.call(listener, event);
                    }
                } catch (error) {
                    if (window.ZonelyDebug === true && window.console && console.warn) console.warn("[ZNX] deferred ready listener failed:", error);
                }
            });
        }

        try {
            document.addEventListener = function(type, listener, options) {
                if (type === "DOMContentLoaded" && document.readyState !== "loading") {
                    callListener(document, listener, "DOMContentLoaded");
                    return;
                }

                return originalDocumentAdd.call(document, type, listener, options);
            };

            window.addEventListener = function(type, listener, options) {
                if (type === "load" && document.readyState === "complete") {
                    callListener(window, listener, "load");
                    return;
                }

                return originalWindowAdd.call(window, type, listener, options);
            };

            const inline = document.createElement("script");
            inline.type = sourceScript.type || "text/javascript";
            inline.text = code;
            bucket.appendChild(inline);
        } finally {
            document.addEventListener = originalDocumentAdd;
            window.addEventListener = originalWindowAdd;
        }
    }

    async function ensureScriptRequirements(sourceScript) {
        if (!sourceScript || !sourceScript.getAttribute) return true;

        var requires = String(sourceScript.getAttribute("data-zonely-requires") || "")
            .toLowerCase()
            .split(/\s+/)
            .filter(Boolean);

        var dependencyMode = String(sourceScript.getAttribute("data-zonely-dependency-mode") || "").toLowerCase();
        var softDependencyMode = dependencyMode === "soft";
        var bundle = String(sourceScript.getAttribute("data-zonely-bundle") || "").toLowerCase();
        var source = String(sourceScript.getAttribute("data-zonely-source") || "").toLowerCase();

        var dataTableProvider = /(?:^|\s)global-datatables-spa(?:\s|$)/.test(bundle) ||
            (/(?:^|\s)data-table-primary(?:\s|$)/.test(bundle) && /scripts\/global\/scripts\.php$/.test(source));
        if (!softDependencyMode && !dataTableProvider && /data[-_]?table|datatable/.test(bundle + " " + source) && requires.indexOf("datatables") === -1) {
            requires.push("datatables");
        }

        if (requires.indexOf("datatables") !== -1) {
            var dataTablesReady = !!(
                window.jQuery &&
                window.jQuery.fn &&
                typeof window.jQuery.fn.DataTable === "function"
            );
            if (!dataTablesReady) {
                if (typeof window.zonelyEnsureDataTablesAssets !== "function") return false;
                for (var dtAttempt = 0; dtAttempt < 3 && !dataTablesReady; dtAttempt += 1) {
                    try {
                        dataTablesReady = !!(await window.zonelyEnsureDataTablesAssets());
                    } catch (error) {
                        dataTablesReady = false;
                    }
                    if (!dataTablesReady && dtAttempt < 2) {
                        await new Promise(function(resolve) { window.setTimeout(resolve, 90 + (dtAttempt * 140)); });
                    }
                }
            }
            if (!dataTablesReady) return false;
        }

        if (requires.indexOf("froala") !== -1) {
            if (typeof window.zonelyEnsureFroalaAssets !== "function") {
                return !!(window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.froalaEditor === "function");
            }
            var froalaReady = false;
            for (var frAttempt = 0; frAttempt < 3 && !froalaReady; frAttempt += 1) {
                try {
                    froalaReady = !!(await window.zonelyEnsureFroalaAssets());
                } catch (error) {
                    froalaReady = false;
                }
                if (!froalaReady && frAttempt < 2) {
                    await new Promise(function(resolve) { window.setTimeout(resolve, 90 + (frAttempt * 140)); });
                }
            }
            if (!froalaReady) return false;
        }

        return true;
    }

    async function runScriptsInHTML(doc, contentSelector) {
        try {
            if (!doc) return;

            const contentEl = doc.querySelector(contentSelector);
            if (!contentEl) return;

            const liveRoot = document.querySelector(contentSelector) || document;
             
             
            const outsideContent = Array.from(doc.body.querySelectorAll('script')).filter(script =>
                !contentEl.contains(script) && (!script.type || ['text/javascript', 'application/javascript'].includes(script.type))
            );
            const shellConfigs = outsideContent.filter(script => !script.src && /^\s*window\.ZonelyScriptData\s*=/.test(script.textContent || ''));
            const missingShell = outsideContent.filter(script => script.getAttribute('data-zonely-theme-script') === '1'
                && script.getAttribute('data-zonely-runtime-client') !== '1' && !installedShellScripts.has(shellScriptKey(script)));
            const shellModules = new Set(missingShell);
            const scripts = shellConfigs.concat(missingShell, Array.from(contentEl.querySelectorAll("script")));

            if (typeof window.zonelyPrepareDataTablesPage === "function") {
                try {
                    await window.zonelyPrepareDataTablesPage(contentEl, doc, liveRoot);
                } catch (error) {}
            }

            clearDynamicScriptBucket();
            const bucket = ensureDynamicScriptBucket();

            const needsFroalaRuntime = !!contentEl.querySelector(
                "[data-toggle='textEditor'], [data-zonely-froala-id]"
            );

            if (needsFroalaRuntime) {
                const editorRuntimeBundles = [
                    { name: "icons-item", ready: function() { return typeof window.zonelyEnhanceFroalaInstance === "function"; } },
                    { name: "modal-alternate", ready: function() { return typeof window.zonelyInitFroalaEditors === "function"; } }
                ];

                for (const editorRuntimeBundle of editorRuntimeBundles) {
                    if (editorRuntimeBundle.ready()) continue;

                    const editorRuntimeScript = doc.querySelector(
                        'script[data-zonely-source="Scripts/Global/scripts.php"][data-zonely-bundle="' + editorRuntimeBundle.name + '"]'
                    );

                    if (!editorRuntimeScript) continue;

                    const runtimeSrc = editorRuntimeScript.getAttribute("src");
                    if (runtimeSrc) {
                        await replaySpaExternalScript(
                            editorRuntimeScript,
                            normalizeAssetUrl(runtimeSrc),
                            bucket
                        );
                    } else {
                        const runtimeCode = (editorRuntimeScript.textContent || editorRuntimeScript.innerText || "").trim();
                        if (runtimeCode) executeSpaInlineScript(bucket, editorRuntimeScript, runtimeCode);
                    }
                }
            }

            scripts.forEach(sc => sc.parentNode && sc.parentNode.removeChild(sc));

            for (const sc of scripts) {
                const src = sc.getAttribute("src");

                if (!(await ensureScriptRequirements(sc))) {
                    continue;
                }

                if (src) {
                    const abs = normalizeAssetUrl(src);

                    if (shouldReplaySpaScript(sc)) {
                        await replaySpaExternalScript(sc, abs, bucket);
                    } else if (!scriptAlreadyPresent(abs, liveRoot)) {
                        await loadExternalScript(abs);
                        markScriptLoaded(abs);
                    }

                    if (shellModules.has(sc)) rememberShellScript(sc);
                    continue;
                }

                const code = (sc.textContent || sc.innerText || "").trim();
                if (!code) continue;

                executeSpaInlineScript(bucket, sc, code);
                if (shellModules.has(sc)) rememberShellScript(sc);
            }

            window.__zonelySpaShellRuntimeReady = typeof window.ZonelyShopInteractionBridge === "object";
            if (typeof window.zonelyFinalizeDataTablesPage === "function") {
                try {
                    await window.zonelyFinalizeDataTablesPage(liveRoot);
                } catch (error) {}
            }
        } catch (e) {
            if (window.ZonelyDebug === true && window.console && console.warn) console.warn("[ZNX] runScriptsInHTML failed:", e);
        }
    }

    function installDisablePlusMinusDelegated() {
        if (document.__znxDisablePlusMinusInstalled) return;
        document.__znxDisablePlusMinusInstalled = true;

        function isNumberInput(el) {
            return el && el.tagName === "INPUT" && (el.type || "").toLowerCase() === "number";
        }

        document.addEventListener("keydown", function(e) {
            const t = e.target;
            if (!isNumberInput(t)) return;
            if (e.key === "+" || e.key === "-") e.preventDefault();
        }, true);

        document.addEventListener("paste", function(e) {
            const t = e.target;
            if (!isNumberInput(t)) return;
            const pasted = (e.clipboardData || window.clipboardData).getData("text") || "";
            if (/[+\-]/.test(pasted)) e.preventDefault();
        }, true);

        document.addEventListener("input", function(e) {
            const t = e.target;
            if (!isNumberInput(t)) return;
            const cleaned = String(t.value || "").replace(/[+\-]/g, "");
            if (t.value !== cleaned) t.value = cleaned;
        }, true);
    }

    function disablePlusMinusOnNumberInputs() {
        installDisablePlusMinusDelegated();
    }

    const __znxCache = window.__znxCache || (window.__znxCache = {
        discord: new Map(),
        players: new Map(),
        ttlMs: 60 * 1000
    });

    function cacheGet(map, key) {
        const v = map.get(key);
        if (!v) return null;
        if ((Date.now() - v.ts) > __znxCache.ttlMs) return null;
        return v;
    }

    function cacheSet(map, key, val) {
        map.set(key, {
            ts: Date.now(),
            ...val
        });
    }

    function initCopyAndStatusWidgets() {
        if (!document.__znxCopyIpDelegated) {
            document.__znxCopyIpDelegated = true;

            document.addEventListener("click", function(e) {
                const btn = e.target && e.target.closest && e.target.closest(".copy-ip");
                if (!btn) return;

                const ip = btn.getAttribute("data-ip") || (btn.dataset ? btn.dataset.ip : "");
                if (!ip) return;

                e.preventDefault();

                const launcherEnabled = window.ZonelyScript &&
                    typeof window.ZonelyScript.value === "function" &&
                    Number(window.ZonelyScript.value("navigations_scripts_login_form", "addons_launcher")) === 1;

                if (launcherEnabled && window.Swal && typeof window.Swal.fire === "function") {
                    Swal.fire({
                        title: '  Launcher İndir',
                        html: `
                        <div style="display:flex;gap:24px;justify-content:center;flex-wrap:wrap;">

                        <button type="button" id="launcher-download-windows"
                        style="
                        border:none;
                        cursor:pointer;
                        padding:32px 32px;
                        border-radius:22px;
                        background:#009912;
                        font-size:13px;
                        font-weight:600;
                        min-width:170px;
                        min-height:170px;
                        display:flex;
                        flex-direction:column;
                        align-items:center;
                        justify-content:center;
                        ">
                        <span>WINDOWS</span>
                        </button>

                        <div style="
                        padding:32px 32px;
                        border-radius:22px;
                        min-width:170px;
                        min-height:170px;
                        background:#9ca3af;
                        font-size:13px;
                        text-align:center;
                        display:flex;
                        flex-direction:column;
                        align-items:center;
                        justify-content:center;
                        ">
                        <span>MAC OS</span>
                        </div>

                        <div style="
                        padding:32px 32px;
                        border-radius:22px;
                        min-width:170px;
                        min-height:170px;
                        background:#9ca3af;
                        font-size:13px;
                        text-align:center;
                        display:flex;
                        flex-direction:column;
                        align-items:center;
                        justify-content:center;
                        ">
                        <span>LINUX/DEBIAN</span>
                        </div>

                        </div>
                        `,
                        showConfirmButton: false,
                        showCloseButton: true,
                        width: 700,
                        didOpen: function(popup) {
                            var w = popup.querySelector("#launcher-download-windows");
                            if (w) w.addEventListener("click", function() {
                                window.open("/launcher/windows/download", "_blank");
                            });
                        }
                    });
                    return;
                }

                const showCopied = () => window.ZonelyUIComponents?.copiedServerAddress(ip, btn.dataset.copyMessage || 'IP Adresi Kopyalandı!');

                const fallbackCopy = function() {
                    const tempInput = document.createElement("input");
                    tempInput.value = ip;
                    tempInput.setAttribute("readonly", "readonly");
                    tempInput.style.position = "fixed";
                    tempInput.style.opacity = "0";
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    let copied = false;
                    try { copied = document.execCommand("copy"); } catch (copyError) {}
                    document.body.removeChild(tempInput);
                    if (copied) showCopied();
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(ip).then(function() {
                        showCopied();
                    }).catch(function() {
                        fallbackCopy();
                    });
                } else {
                    fallbackCopy();
                }
            }, true);
        }

        $all("[data-discord-id]").forEach(function(el) {
            if (el.dataset.discordHeaderGuild) return;
            if (el.dataset && el.dataset.znxDiscordLoaded === "1") return;

            const guildId = (el.getAttribute("data-discord-id") || "").trim();
            if (!guildId) return;

            const cached = cacheGet(__znxCache.discord, guildId);
            if (cached) {
                el.innerHTML = String(cached.online ?? 0);
                el.dataset.znxDiscordLoaded = "1";
                return;
            }

            const apiUrl = "/Files/Src/MVC/Http/Endpoints/discord-widget.php?guild=" + encodeURIComponent(guildId);
            fetch(apiUrl, {
                headers: {
                    "Accept": "application/json"
                }
            })
            .then(res => {
                if (!res.ok) throw new Error("discord widget");
                return res.json();
            })
            .then(data => {
                if (data?.status !== "success" || !Number.isFinite(data.guild?.online)) return;
                const onlineCount = Math.max(0, data.guild.online);
                el.textContent = String(onlineCount);
                cacheSet(__znxCache.discord, guildId, {
                    online: onlineCount
                });
                el.dataset.znxDiscordLoaded = "1";
            })
            .catch(() => {   });
        });

        $all("[data-players]").forEach(function(el) {
            if (el.dataset && el.dataset.znxPlayersLoaded === "1") return;

            const keyRaw = (el.getAttribute("data-players") || "").toString().trim();
            const GAME = ZonelyScript.value("navigations_scripts_login_form", "json_addons_game");

            const setClosed = () => {
                el.innerHTML = "" + 'Kapalı' + "";
                el.dataset.znPlayersUnavailable = '1';
                el.dataset.znxPlayersLoaded = "1";
            };
            const setError = () => {
                el.innerHTML = "" + 'Erişilemedi' + "";
                el.dataset.znPlayersUnavailable = '1';
                el.dataset.znxPlayersLoaded = "1";
            };

            function normalizeJoin(input) {
                var s = String(input || "").trim();
                var m = s.match(/([a-z0-9]{6})$/i);
                return m ? m[1].toLowerCase() : "";
            }

            if (!keyRaw && GAME !== "minecraft") {
                el.innerHTML = "-";
                el.dataset.znxPlayersLoaded = "1";
                return;
            }

            const cacheKey = GAME + "::" + keyRaw;
            const cached = cacheGet(__znxCache.players, cacheKey);
            if (cached) {
                el.innerHTML = cached.text || "0";
                el.dataset.znxPlayersLoaded = "1";
                return;
            }

            if (GAME === "fivem") {
                var key = normalizeJoin(keyRaw);
                if (!key) {
                    setError();
                    return;
                }

                fetch("https://servers-frontend.fivem.net/api/servers/single/" + encodeURIComponent(key), {
                    headers: {
                        "Accept": "application/json"
                    }
                })
                .then(r => {
                    if (!r.ok) throw 0;
                    return r.json();
                })
                .then(j => {
                    var d = (j && j.Data) || {};
                    var clients =
                    (typeof d.clients === "number") ? d.clients :
                    (typeof d.selfReportedClients === "number") ? d.selfReportedClients :
                    (Array.isArray(d.players) ? d.players.length : null);

                    var max =
                    (d.sv_maxclients != null) ? d.sv_maxclients :
                    (d.vars && d.vars.sv_maxclients != null) ? d.vars.sv_maxclients :
                    (d.maxClients != null ? d.maxClients : null);

                    if (clients !== null) {
                        const txt = (max != null) ? (clients + "/" + max) : String(clients);
                        el.innerHTML = txt;
                        cacheSet(__znxCache.players, cacheKey, {
                            text: txt
                        });
                        el.dataset.znxPlayersLoaded = "1";
                    } else {
                        setClosed();
                    }
                })
                .catch(() => setError());

            } else if (GAME === "roblox") {
                fetch("https://games.roblox.com/v1/games?universeIds=" + encodeURIComponent(keyRaw), {
                    headers: {
                        "Accept": "application/json"
                    }
                })
                .then(r => {
                    if (!r.ok) throw 0;
                    return r.json();
                })
                .then(j => {
                    var g = j && j.data && j.data[0];
                    var playing = g && (typeof g.playing === "number") ? g.playing : null;
                    if (playing !== null) {
                        const txt = String(playing);
                        el.textContent = txt;
                        cacheSet(__znxCache.players, cacheKey, {
                            text: txt
                        });
                        el.dataset.znxPlayersLoaded = "1";
                    } else {
                        setClosed();
                    }
                })
                .catch(() => setError());

            } else if (GAME === "hytale") {
                const apiUrl = "/Files/Src/MVC/Http/Endpoints/hytale-status.php?addr=" + encodeURIComponent(keyRaw);

                fetch(apiUrl, {
                    headers: {
                        "Accept": "application/json"
                    }
                })
                .then(r => {
                    if (!r.ok) throw 0;
                    return r.json();
                })
                .then(j => {
                    if (j && j.ok) {
                        const cur = (typeof j.currentPlayers === "number") ? j.currentPlayers : null;
                        const max = (typeof j.maxPlayers === "number") ? j.maxPlayers : null;

                        if (cur !== null) {
                            const txt = (max !== null) ? (cur + "/" + max) : String(cur);
                            el.innerHTML = txt;
                            cacheSet(__znxCache.players, cacheKey, {
                                text: txt
                            });
                            el.dataset.znxPlayersLoaded = "1";
                        } else {
                            setClosed();
                        }
                    } else {
                        setClosed();
                    }
                })
                .catch(() => setError());

            } else {
                var apiUrl = "https://api.mcsrvstat.us/2/" + encodeURIComponent(keyRaw);
                fetch(apiUrl)
                .then(res => {
                    if (!res.ok) throw 0;
                    return res.json();
                })
                .then(data => {
                    if (data && data.online) {
                        var onlinePlayers = (data.players && data.players.online) || 0;
                        var maxPlayers = (data.players && data.players.max) || 0;
                        const txt = onlinePlayers + "/" + maxPlayers;
                        el.innerHTML = txt;
                        cacheSet(__znxCache.players, cacheKey, {
                            text: txt
                        });
                        el.dataset.znxPlayersLoaded = "1";
                    } else {
                        setClosed();
                    }
                })
                .catch(() => setError());
            }
        });
    }

    function initGlowEffect() {
        const images = document.querySelectorAll(".overlay-wrapper img.lozad");
        images.forEach((img) => {
            const shopContent = img.closest("#zonely_content");
            if (shopContent && shopContent.querySelector("[data-zl-shop-page-root]")) return;
            if (img.dataset && img.dataset.znxGlowBound === "1") return;
            img.dataset.znxGlowBound = "1";

            function applyGlow() {
                const wrapper = img.closest(".overlay-wrapper");
                if (!wrapper) return;

                if (wrapper.querySelector(":scope > img.auto-blur-glow")) {
                    const existing = wrapper.querySelector(":scope > img.auto-blur-glow");
                    existing.style.width = img.clientWidth + "px";
                    existing.style.height = img.clientHeight + "px";
                    return;
                }

                const glowImg = document.createElement("img");
                glowImg.src = img.dataset.src || img.src;
                glowImg.classList.add("auto-blur-glow");

                Object.assign(glowImg.style, {
                    position: "absolute",
                    top: "50%",
                    left: "50%",
                    transform: "translate(-50%, -50%) scale(2)",
                    zIndex: "-1",
                    filter: "blur(30px) brightness(1.3)",
                    opacity: "0.5",
                    pointerEvents: "none",
                    width: img.clientWidth + "px",
                    height: img.clientHeight + "px",
                    objectFit: "contain",
                    transition: "all 0.3s ease"
                });

                const container = wrapper.closest(".overlay");
                if (container && getComputedStyle(container).position === "static") container.style.position = "relative";
                if (getComputedStyle(wrapper).position === "static") wrapper.style.position = "relative";

                wrapper.insertBefore(glowImg, wrapper.firstChild);
            }

            img.addEventListener("load", applyGlow);
            if (img.complete) applyGlow();
        });
    }
    (function() {
        if (window.ZNX) return;

        function isOne(v) {
            return v === 1 || v === "1" || v === true;
        }

        function nInt(v, d) {
            v = (v == null ? d : v);
            var n = parseInt(v, 10);
            return isNaN(n) ? d : n;
        }

        function nFloat(v, d) {
            v = (v == null ? d : v);
            var n = parseFloat(v);
            return isNaN(n) ? d : n;
        }

        function qsa(root, sel) {
            return Array.prototype.slice.call((root || document).querySelectorAll(sel));
        }

        function inDrawer(el) {
            return !!(el && el.closest(".drawer"));
        }

        function noDrawer(el) {
            return el && !inDrawer(el);
        }

        function cfg() {
            var t = window.themesArray || {};
            var hasAnimKey = ("anim_cards_enable" in t);
            var animOff = (t.anim_cards_enable === 1) || !hasAnimKey;

            return {
                enabled: !animOff,
                type: (t.anim_cards_type || "fade"),
                easing: (t.anim_cards_easing || "cubic-bezier(0.22,1,0.36,1)"),
                duration: Math.max(0, nInt(t.anim_cards_duration, 420)),
                stagger: Math.max(0, nInt(t.anim_cards_stagger, 50)),

                hoverEnable: !animOff && isOne(t.anim_hover_enable ?? 1),
                hoverType: (t.anim_hover_type || "tilt"),
                hoverScale: Math.max(1, nFloat(t.anim_hover_scale, 1.02)),
                hoverDur: Math.max(40, nInt(t.anim_hover_duration, 110)),
                tiltMode: (t.anim_hover_tilt_mode || "follow"),
                tiltStrength: Math.max(0.1, nFloat(t.anim_hover_tilt_strength, 1.0)),
                tiltZ: Math.max(0, nInt(t.anim_hover_tilt_z, 0)),
                tiltAlt: isOne(t.anim_hover_tilt_alt ?? 1),
                hoverMasterOff: animOff || isOne(t.anim_hover_master_off ?? 0),

                tiltRespectsLocks: isOne(t.anim_tilt_respects_locks ?? 0),

                skEnable: isOne(t.skeleton_enable ?? 0),
                skImg: isOne(t.skeleton_for_images ?? 1),
                skText: isOne(t.skeleton_for_text ?? 1),
                skShimmer: isOne(t.skeleton_shimmer ?? 1),
                skRadius: Math.max(0, nInt(t.skeleton_radius, 10)),
                skDur: Math.max(300, nInt(t.skeleton_duration, 900)),

                reduce: isOne(t.reduce_motion ?? 0),
                animOff: animOff
            };
        }

        (function ensureStyles() {
            if (document.getElementById("znx-style-core")) return;
            var css = `
            :root{ --tf-ease:cubic-bezier(0.22,1,0.36,1); --tf-hover-dur:120ms; --tf-persp:1000px; --sk-dur:900ms; --sk-radius:10px; }
            .znx-tr{ transition-property:opacity,transform; transition-timing-function:var(--tf-ease); }
            .znx-init{ opacity:0; transform:translateZ(0); }
            .znx-vis{ opacity:1; transform:none; }
            .znx-type-fade.znx-init{ transform:none; }
            .znx-type-slide-up.znx-init{ transform:translateY(14px); }
            .znx-type-slide-right.znx-init{ transform:translateX(-14px); }
            .znx-type-zoom-in.znx-init{ transform:scale(0.97); }
            .znx-type-flip.znx-init{ transform:rotateX(5deg); transform-origin:top; }
            .znx-hover-lift{ transition: transform var(--tf-hover-dur) var(--tf-ease), box-shadow var(--tf-hover-dur) var(--tf-ease); }
            .znx-hover-lift:hover{ transform: translateY(-4px) scale(var(--znx-hover-scale,1.02)) !important; }
            .znx-hover-shadow{ transition: box-shadow var(--tf-hover-dur) var(--tf-ease); }
            .znx-hover-shadow:hover{ box-shadow:0 10px 24px rgba(0,0,0,.18) !important; }
            .znx-tilt{ transform-origin:center center; transition: transform var(--tf-hover-dur) var(--tf-ease); will-change: transform; }
            .hover-off .znx-tilt{ transform: perspective(var(--tf-persp)) rotateX(0) rotateY(0) rotate(0) translateZ(0) !important; }
            .znx-sk-wrap{ --sk-dur:var(--sk-dur); --sk-radius:var(--sk-radius); }
            .znx-sk-on .znx-sk-text, .znx-sk-on .znx-sk-img{ position:relative; overflow:hidden; border-radius:var(--sk-radius); }
            .znx-sk-on .znx-sk-text{ color:transparent !important; }
            .znx-sk-on .znx-sk-img>img{ visibility:hidden !important; }
            .znx-sk-on .znx-sk-text::after, .znx-sk-on .znx-sk-img::after{
                content:''; position:absolute; inset:0; transform:translateX(-100%);
                background:linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,.25) 50%, rgba(255,255,255,0) 100%);
                animation: znx-shimmer var(--sk-dur) infinite; pointer-events:none;
            }
            .znx-sk-no-shimmer .znx-sk-text::after, .znx-sk-no-shimmer .znx-sk-img::after{ display:none; }
            @keyframes znx-shimmer { 100%{ transform:translateX(100%); } }
            `;
            var s = document.createElement("style");
            s.id = "znx-style-core";
            s.textContent = css;
            document.head.appendChild(s);
        })();

        function scanSkeleton(root, C) {
            if (!C.skEnable) return;
            var scope = root || (document.getElementById("zonely_content") || document);
            var hosts = qsa(scope, ".card, .alert").filter(noDrawer);
            if (!hosts.length) return;
            hosts.forEach(function(host) {
                host.classList.add("znx-sk-wrap");
                host.style.setProperty("--sk-radius", C.skRadius + "px");
                host.style.setProperty("--sk-dur", C.skDur + "ms");
                if (!C.skShimmer) host.classList.add("znx-sk-no-shimmer");
                else host.classList.remove("znx-sk-no-shimmer");
                if (C.tiltRespectsLocks) host.setAttribute("data-hover-off", "");
                if (C.skImg) {
                    qsa(host, "img, .card-img, .card-img-top, .ratio-16x9, [data-img]").forEach(function(el) {
                        el.classList.add("znx-sk-img");
                    });
                }
                if (C.skText) {
                    qsa(host, "h1,h2,h3,h4,h5,h6,span,p,li,.card-title,.card-text,.small,.alert").forEach(function(el) {
                        el.classList.add("znx-sk-text");
                    });
                }
                var minMs = Math.max(240, Math.round(C.skDur * 0.5));
                setTimeout(function() {
                    qsa(host, ".znx-sk-img").forEach(function(w) {
                        w.classList.remove("znx-sk-img");
                    });
                    qsa(host, ".znx-sk-text").forEach(function(w) {
                        w.classList.remove("znx-sk-text");
                    });
                    host.classList.remove("znx-sk-on");
                    host.removeAttribute("data-hover-off");
                }, minMs);
                host.classList.add("znx-sk-on");
            });
        }

        function applyReveal(root, C) {
            if (!C.enabled) return;
            var scope = root || (document.getElementById("zonely_content") || document);
            var cards = qsa(scope, ".card").filter(noDrawer);
            var prefersReduce = (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);
            var dur = (C.reduce || prefersReduce) ? 0 : C.duration;
            document.documentElement.style.setProperty("--tf-ease", C.easing);
            cards.forEach(function(c, i) {
                c.classList.remove("znx-tr", "znx-init", "znx-vis", "znx-type-fade", "znx-type-slide-up", "znx-type-slide-right", "znx-type-zoom-in", "znx-type-flip");
                c.classList.add("znx-tr", "znx-init", "znx-type-" + C.type);
                c.style.transitionDuration = dur + "ms";
                c.style.transitionDelay = (i * C.stagger) + "ms";
                if (C.tiltRespectsLocks) c.setAttribute("data-hover-off", "");
            });
            requestAnimationFrame(function() {
                cards.forEach(function(c) {
                    c.classList.add("znx-vis");
                    c.classList.remove("znx-init");
                    setTimeout(function() {
                        c.removeAttribute("data-hover-off");
                    }, Math.min(120, Math.max(30, Math.round(dur * 0.25))));
                });
            });
        }

        var __znxCounter = 0;
        (function installInstantTilt() {
            var selector = ".card, .tilt-card, [data-tilt], .alert";
            var activeEl = null,
            raf = null,
            lastEvt = null;

            function isTiltTarget(el) {
                if (!el || el.nodeType !== 1) return null;
                var hit = el.closest(selector);
                if (!hit) return null;
                if (inDrawer(hit)) return null;
                if (hit.classList.contains("alert") && hit.closest(".card")) return null;
                return hit;
            }

            function zero(el) {
                if (!el) return;
                el.style.transform = "perspective(var(--tf-persp)) rotateX(0) rotateY(0) rotate(0) translateZ(0)";
            }

            function tick() {
                raf = null;
                var e = lastEvt;
                if (!e) return;
                var C = cfg();

                if (C.animOff || C.hoverMasterOff || !(C.hoverEnable || C.enabled)) {
                    if (activeEl) {
                        zero(activeEl);
                        activeEl = null;
                    }
                    document.documentElement.classList.add("hover-off");
                    return;
                }
                document.documentElement.classList.toggle("hover-off", !!C.hoverMasterOff);
                document.documentElement.style.setProperty("--tf-hover-dur", C.hoverDur + "ms");

                var el = isTiltTarget(e.target);
                if (activeEl && activeEl !== el) zero(activeEl);
                activeEl = el;
                if (!el) return;

                if (!C.hoverEnable) {
                    zero(el);
                    return;
                }

                if (C.hoverType !== "tilt") {
                    if (C.hoverType === "lift") el.classList.add("znx-hover-lift");
                    else if (C.hoverType === "shadow") el.classList.add("znx-hover-shadow");
                    return;
                }

                el.classList.add("znx-tilt");
                el.style.setProperty("--znx-hover-scale", C.hoverScale);
                if (C.tiltRespectsLocks && el.hasAttribute("data-hover-off")) {
                    zero(el);
                    return;
                }

                if (!el.dataset.znxI) {
                    el.dataset.znxI = (++__znxCounter) + "";
                }
                var idx = parseInt(el.dataset.znxI, 10) || 0;
                var invert = (C.tiltAlt && (idx % 2 === 1)) ? -1 : 1;
                var baseZ = (C.tiltZ || 0) * invert;

                if (C.tiltMode === "fixed") {
                    var rx = 6 * (C.tiltStrength || 1) * invert;
                    var ry = -6 * (C.tiltStrength || 1) * invert;
                    el.style.transform = "perspective(var(--tf-persp)) rotateX(" + rx + "deg) rotateY(" + ry + "deg) rotate(" + baseZ + "deg) translateZ(0) scale(" + C.hoverScale + ")";
                } else {
                    var r = el.getBoundingClientRect();
                    var cx = (e.clientX - r.left) / r.width;
                    var cy = (e.clientY - r.top) / r.height;
                    var strength = 20 * (C.tiltStrength || 1) * invert;
                    var rx2 = (0.5 - cy) * strength;
                    var ry2 = (cx - 0.5) * strength;
                    el.style.transform = "perspective(var(--tf-persp)) rotateX(" + rx2.toFixed(2) + "deg) rotateY(" + ry2.toFixed(2) + "deg) rotate(" + baseZ + "deg) translateZ(0) scale(" + C.hoverScale + ")";
                }
            }

            function onMove(e) {
                lastEvt = e;
                if (!raf) raf = requestAnimationFrame(tick);
            }

            function onLeave() {
                if (activeEl) {
                    zero(activeEl);
                    activeEl = null;
                }
                lastEvt = null;
                if (raf) {
                    cancelAnimationFrame(raf);
                    raf = null;
                }
            }

            document.removeEventListener("pointermove", document.__znxPtrMove, {
                passive: true
            });
            document.removeEventListener("pointerleave", document.__znxPtrLeave);
            window.removeEventListener("scroll", document.__znxPtrMove, {
                passive: true
            });
            window.removeEventListener("blur", document.__znxPtrLeave);

            document.__znxPtrMove = onMove;
            document.__znxPtrLeave = onLeave;

            document.addEventListener("pointermove", onMove, {
                passive: true
            });
            document.addEventListener("pointerleave", onLeave);
            window.addEventListener("scroll", onMove, {
                passive: true
            });
            window.addEventListener("blur", onLeave);
        })();

        function run(container) {
            var C = cfg();
            qsa(container || document, ".card").filter(noDrawer).forEach(function(card) {
                card.classList.add("show");
            });
            scanSkeleton(container, C);
            applyReveal(container, C);
        }

        window.ZNX = {
            run: run
        };
        window.ZNX.run();
    })();

    function refreshDynamicContent() {
        var t = window.themesArray || {};
        var hasKey = ("anim_cards_enable" in t);
        var animOff = (t.anim_cards_enable === 1) || !hasKey;

        safeCall("updateActiveLinks");
        safeCall("initializeUserMenu");
        safeCall("initGlowEffect");
        safeCall("disablePlusMinusOnNumberInputs");
        safeCall("initCopyAndStatusWidgets");
        safeCall("zonelyRefreshDbIcons");
        safeCall("zonelyInitFroalaEditors", document.getElementById("zonely_content") || document);
        safeCall("zonelyRefreshDataTablesUI", document.getElementById("zonely_content") || document);
        safeCall("zonelyEnsureDataTablesPage");

        safeCall("attachListeners");

        $all("#zonely_content .card").forEach(function(card) {
            if (!card.closest(".drawer")) card.classList.add("show");
        });

        if (typeof lozad !== "undefined") {
            window.__znxLozadObs = window.__znxLozadObs || lozad();
            window.__znxLozadObs.observe();
        }

        if (typeof window.ZonelyEnsureSkin3D === "function") {
            window.ZonelyEnsureSkin3D(document.getElementById("zonely_body") || document);
        }

        if (!animOff && window.ZNX) {
            window.ZNX.run(document.getElementById("zonely_content") || document);
        } else {
            document.documentElement.classList.add("hover-off");
        }

        try {
            if (window.jQuery) {
                $(".select2").each(function() {
                    try {
                        if (!$(this).data("select2")) $(this).select2();
                    } catch (e) {}
                });
            }
        } catch (e) {}

        try {
            if (window.KTDrawer && typeof window.KTDrawer.createInstances === "function") window.KTDrawer.createInstances();
        } catch (e) {}
        try {
            if (window.KTImageInput && typeof window.KTImageInput.createInstances === "function") window.KTImageInput.createInstances();
        } catch (e) {}

        try {
            if (window.ZonelyImageInput && typeof window.ZonelyImageInput.initAll === "function") {
                window.ZonelyImageInput.initAll(document.getElementById("zonely_body") || document.getElementById("zonely_content") || document);
            }
        } catch (e) {}

        safeCall("initializeSplideForShopPage");
    }

    function updateActiveLinks() {
        const normalizePath = (path) => {
            if (!path) return "/";
            if (path.length > 1 && path.endsWith("/")) return path.slice(0, -1);
            return path;
        };

        const normalizeRoute = (value) => {
            if (!value) return "";
            return value.replace(/^\/+/, "").replace(/\/+$/, "");
        };

        const getCurrentPath = () => {
            const params = new URLSearchParams(window.location.search);
            const route = normalizeRoute(params.get("route"));
            if (route) return "/" + route;
            return normalizePath(window.location.pathname);
        };

        const currentPath = getCurrentPath();
        const heroNav = document.querySelector('[data-nav-scope="hero"]');

        const headerSelector =
        "#zonely_header a, #zonely_content a, #zonely_wrapper a, #productInfo a";

        const getLinkPath = (link) => {
            const href = link.getAttribute("href");
            if (!href || isIgnorableHref(href)) return null;

            try {
                const url = new URL(href, window.location.origin);
                if (url.origin !== window.location.origin) return null;

                const route = normalizeRoute(url.searchParams.get("route"));
                if (route) return "/" + route;

                return normalizePath(url.pathname);
            } catch (e) {
                return null;
            }
        };

        const matchScore = (path) => {
            if (!path) return -1;
            if (path === "/") return currentPath === "/" ? 1 : -1;
            if (currentPath === path) return path.length;
            if (currentPath.startsWith(path + "/")) return path.length;
            return -1;
        };

        const pickBestLink = (links) => {
            let best = null;
            let bestScore = -1;

            links.forEach((link) => {
                const path = getLinkPath(link);
                const score = matchScore(path);
                if (score > bestScore) {
                    bestScore = score;
                    best = link;
                }
            });

            return best;
        };

        $all(headerSelector).forEach((link) => {
            if (heroNav && heroNav.contains(link)) return;
            link.classList.remove("active");
        });

        $all("#zonely_aside_wordspace a").forEach((link) => {
            link.classList.remove("active");
        });

        const sidebar = document.getElementById("navScrollWrapper");
        if (sidebar) {
            sidebar
            .querySelectorAll(".nav-pill-item, .nav-pill-item a")
            .forEach((el) => el.classList.remove("active"));
        }

        const headerLinks = $all("#zonely_header a").filter((link) => {
            if (heroNav && heroNav.contains(link)) return false;
            if (link.closest("#breadcrumbsLoad") || link.closest("#productInfo"))
            return false;
            return true;
        });

        const bestHeaderLink = pickBestLink(headerLinks);
        if (bestHeaderLink) bestHeaderLink.classList.add("active");

        if (heroNav) {
            heroNav
            .querySelectorAll(".nav-pill")
            .forEach((item) => item.classList.remove("active"));
            heroNav
            .querySelectorAll("a.nav-pill")
            .forEach((link) => link.classList.remove("active"));

            const heroLinks = Array.from(
            heroNav.querySelectorAll("a.nav-pill, .nav-dropdown-menu a")
            );

            const bestHeroLink = pickBestLink(heroLinks);
            if (bestHeroLink) {
                const dropdown = bestHeroLink.closest(".nav-dropdown");
                if (dropdown) {
                    dropdown.classList.add("active");
                } else if (bestHeroLink.classList.contains("nav-pill")) {
                    bestHeroLink.classList.add("active");
                }
            }
        }

        $all("#zonely_aside_wordspace a").forEach((link) => {
            const path = getLinkPath(link);
            if (matchScore(path) > -1) link.classList.add("active");
        });

        if (sidebar) {
            const sidebarLinks = Array.from(sidebar.querySelectorAll("a[href]"));

            const bestSidebarLink = pickBestLink(sidebarLinks);

            if (bestSidebarLink) {
                const item =
                bestSidebarLink.classList.contains("nav-pill-item") ?
                bestSidebarLink :
                bestSidebarLink.closest(".nav-pill-item");

                if (item) item.classList.add("active");
            }
        }
    }

    window.updateActiveLinks = window.updateActiveLinks || updateActiveLinks;
    window.refreshDynamicContent = window.refreshDynamicContent || refreshDynamicContent;
    window.extractContentFromResponse = window.extractContentFromResponse || extractContentFromResponse;
    window.runScriptsInHTML = window.runScriptsInHTML || runScriptsInHTML;
    window.disablePlusMinusOnNumberInputs = window.disablePlusMinusOnNumberInputs || disablePlusMinusOnNumberInputs;
    window.initCopyAndStatusWidgets = window.initCopyAndStatusWidgets || initCopyAndStatusWidgets;
    window.initGlowEffect = window.initGlowEffect || initGlowEffect;

    function updateBreadcrumbs(url, title) {
         
    }

    window.updateBreadcrumbs = window.updateBreadcrumbs || updateBreadcrumbs;

    function injectMaintenanceNoticeStyles() {
        if (document.getElementById("maintenanceSpaNoticeStyles")) return;

        const style = document.createElement("style");
        style.id = "maintenanceSpaNoticeStyles";

        style.innerHTML = `
        #maintenanceSpaNotice {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            max-width: 100%;
            z-index: 2147483647;
            background:
            linear-gradient(
            90deg,
            rgba(255,255,255,0.96) 0%,
            rgba(246,247,249,0.98) 18%,
            rgba(241,243,246,0.98) 50%,
            rgba(246,247,249,0.98) 82%,
            rgba(255,255,255,0.96) 100%
            );
            border-bottom: 0 !important;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.055);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            overflow: hidden;
            height: 0;
            opacity: 1;
            transform: translateY(-8px);
            transition:
            height 520ms cubic-bezier(0.22, 1, 0.36, 1),
            transform 520ms cubic-bezier(0.22, 1, 0.36, 1);
            font-family: inherit;
            pointer-events: none;
            will-change: height, transform;
        }

        #maintenanceSpaNotice.show {
            height: 62px;
            transform: translateY(0);
        }

        #maintenanceSpaNotice.hide {
            height: 0;
            transform: translateY(-8px);
        }

        #maintenanceSpaNotice.maintenance-notice-dark {
            background:
            linear-gradient(
            90deg,
            rgba(16, 18, 24, 0.96) 0%,
            rgba(24, 27, 36, 0.98) 18%,
            rgba(32, 36, 48, 0.98) 50%,
            rgba(24, 27, 36, 0.98) 82%,
            rgba(16, 18, 24, 0.96) 100%
            );
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
        }

        .maintenance-spa-notice-inner {
            position: relative;
            width: 100%;
            height: 62px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-sizing: border-box;
        }

        .maintenance-spa-notice-inner::before,
        .maintenance-spa-notice-inner::after {
            content: "";
            position: absolute;
            top: 0;
            width: 160px;
            height: 100%;
            pointer-events: none;
            z-index: 2;
        }

        .maintenance-spa-notice-inner::before {
            left: 0;
            background: linear-gradient(
            90deg,
            rgba(246,247,249,1) 0%,
            rgba(246,247,249,0) 100%
            );
        }

        .maintenance-spa-notice-inner::after {
            right: 0;
            background: linear-gradient(
            270deg,
            rgba(246,247,249,1) 0%,
            rgba(246,247,249,0) 100%
            );
        }

        #maintenanceSpaNotice.maintenance-notice-dark .maintenance-spa-notice-inner::before {
            background: linear-gradient(
            90deg,
            rgba(24, 27, 36, 1) 0%,
            rgba(24, 27, 36, 0) 100%
            );
        }

        #maintenanceSpaNotice.maintenance-notice-dark .maintenance-spa-notice-inner::after {
            background: linear-gradient(
            270deg,
            rgba(24, 27, 36, 1) 0%,
            rgba(24, 27, 36, 0) 100%
            );
        }

        .maintenance-spa-notice-content {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1200px;
            text-align: center;
            overflow: hidden;
        }

        .maintenance-spa-notice-message {
            display: block;
            width: 100%;
            color: #111827;
            font-size: 18px;
            font-weight: 500;
            line-height: 1.4;
            letter-spacing: 0.1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            opacity: 1;
            visibility: visible;
            mask-image: linear-gradient(
            90deg,
            transparent 0%,
            #000 8%,
            #000 92%,
            transparent 100%
            );
            -webkit-mask-image: linear-gradient(
            90deg,
            transparent 0%,
            #000 8%,
            #000 92%,
            transparent 100%
            );
        }

        #maintenanceSpaNotice.maintenance-notice-dark .maintenance-spa-notice-message {
            color: #f3f4f6;
        }

        @media (max-width: 768px) {
            #maintenanceSpaNotice.show {
                height: 74px;
            }

            .maintenance-spa-notice-inner {
                height: 74px;
                padding: 0 18px;
            }

            .maintenance-spa-notice-inner::before,
            .maintenance-spa-notice-inner::after {
                width: 42px;
            }

            .maintenance-spa-notice-message {
                white-space: normal;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                font-size: 13px;
                line-height: 1.45;
            }
        }
        `;

        document.head.appendChild(style);
    }

    function isMaintenanceDarkTheme() {
        return (
        document.documentElement.getAttribute("data-theme") === "dark" ||
        document.head.getAttribute("data-theme") === "dark" ||
        document.body.classList.contains("dark-theme") ||
        document.documentElement.classList.contains("dark-theme")
        );
    }

    function escapeMaintenanceHtml(value) {
        return String(value || "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
    }

    function getMaintenanceMessageFromResponse(htmlText) {
        const defaultMessage = "Sitemiz şu anda bakım modundadır. Lütfen daha sonra tekrar deneyiniz.";

        try {
            let doc;

            if (typeof parseHTML === "function") {
                doc = parseHTML(htmlText);
            } else {
                doc = new DOMParser().parseFromString(htmlText, "text/html");
            }

            const messageElement =
            doc.querySelector("[data-maintenance-message]") ||
            doc.querySelector(".maintenance-message-text") ||
            doc.querySelector(".maintenance-text") ||
            doc.querySelector(".fs-6.mb-8.text-dark");

            if (messageElement && messageElement.textContent.trim() !== "") {
                return messageElement.textContent.trim();
            }

            return defaultMessage;
        } catch (e) {
            return defaultMessage;
        }
    }

    function showMaintenanceSpaNotice(message) {
        injectMaintenanceNoticeStyles();

        const oldNotice = document.getElementById("maintenanceSpaNotice");

        if (oldNotice) {
            oldNotice.remove();
        }

        const notice = document.createElement("div");
        notice.id = "maintenanceSpaNotice";

        if (isMaintenanceDarkTheme()) {
            notice.classList.add("maintenance-notice-dark");
        }

        notice.innerHTML = `
        <div class="maintenance-spa-notice-inner">
        <div class="maintenance-spa-notice-content">
        <div class="maintenance-spa-notice-message">${escapeMaintenanceHtml(message).replace(/\n/g, "<br>")}</div>
        </div>
        </div>
        `;

        document.body.appendChild(notice);

        requestAnimationFrame(function() {
            notice.classList.add("show");
        });

        function closeNotice() {
            notice.classList.remove("show");
            notice.classList.add("hide");

            setTimeout(function() {
                if (notice && notice.parentNode) {
                    notice.parentNode.removeChild(notice);
                }
            }, 500);
        }

        setTimeout(function() {
            if (notice && notice.parentNode && notice.classList.contains("show")) {
                closeNotice();
            }
        }, 3000);
    }

    function injectSpaTransitionStyles() {
        if (document.getElementById("spaTransitionStyles")) return;

        const style = document.createElement("style");
        style.id = "spaTransitionStyles";

        style.innerHTML = `
        #zonely_content,
        #zonely_wrapper {
            transform-style: preserve-3d;
        }

        .spa-page-leave {
            opacity: 0 !important;
            filter: none;
            transform: translate3d(0, -14px, 0);
            transform-origin: top center;
            transition:
            opacity 180ms ease-in,
            transform 180ms ease-in;
            will-change: opacity, filter, transform;
            pointer-events: none;
        }

        .spa-page-enter {
            opacity: 0;
            filter: none;
            transform: translate3d(0, -14px, 0);
            transform-origin: top center;
            will-change: opacity, filter, transform;
        }

        .spa-page-enter.spa-page-enter-active {
            opacity: 1;
            filter: blur(0);
            transform: translate3d(0, 0, 0);
            transition:
            opacity 320ms cubic-bezier(.2, .7, .2, 1),
            transform 320ms cubic-bezier(.2, .7, .2, 1);
        }

        .spa-page-enter.spa-page-enter-active > :where(
            .container,
            .container-fluid,
            .card,
            .row,
            .content-card,
            .profile-card,
            .section-card,
            .zonely-card
        ) {
            animation: zonelyDefaultSpaBlockIn 320ms cubic-bezier(.2, .7, .2, 1) both;
        }

        @keyframes zonelyDefaultSpaBlockIn {
            from { opacity: .65; }
            to { opacity: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            .spa-page-leave,
            .spa-page-enter,
            .spa-page-enter.spa-page-enter-active,
            .spa-page-enter.spa-page-enter-active > * {
                opacity: 1 !important;
                filter: none !important;
                transform: none !important;
                transition: none !important;
                animation: none !important;
                pointer-events: auto !important;
            }
        }
        `;

        document.head.appendChild(style);
    }

    function isAuthSpaTarget(target) {
        return !!(target && (target.matches('.zn-auth-layout, [data-zonely-auth]') ||
            target.querySelector('.zn-auth-layout, [data-zonely-auth], #loginForm, #registerForm, #recoverForm, #recoveryForm')));
    }

    function animateSpaEnter(target) {
        if (!target) return;
        if (isAuthSpaTarget(target)) {
            restoreSpaTarget(target);
            return;
        }
        target.classList.remove("spa-page-leave", "spa-page-enter", "spa-page-enter-active");
        ["opacity", "transform", "filter", "pointer-events", "will-change"].forEach(function(property) {
            target.style.removeProperty(property);
        });

        if (target.id === "zonely_content") {
            const profileAside = target.querySelector(":scope > #zonely_aside");
            const profileBody = target.querySelector(":scope > #zonely_wrapper");
            if (profileAside && profileBody) target = profileBody;
        }

        injectSpaTransitionStyles();

        target.classList.remove("spa-page-leave");
        target.classList.remove("spa-page-enter");
        target.classList.remove("spa-page-enter-active");

        target.style.opacity = "";
        target.style.transform = "";
        target.style.filter = "";

        target.classList.add("spa-page-enter");

        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                target.classList.add("spa-page-enter-active");
            });
        });

        setTimeout(function() {
            target.classList.remove("spa-page-enter");
            target.classList.remove("spa-page-enter-active");

            target.style.opacity = "";
            target.style.transform = "";
            target.style.filter = "";
            target.style.pointerEvents = "";
        }, 380);
    }

    function animateSpaLeave(target) {
        if (!target) return;
        if (isAuthSpaTarget(target)) {
            restoreSpaTarget(target);
            return;
        }

        if (target.id === "zonely_content") {
            const profileAside = target.querySelector(":scope > #zonely_aside");
            const profileBody = target.querySelector(":scope > #zonely_wrapper");
            if (profileAside && profileBody) target = profileBody;
        }

        injectSpaTransitionStyles();

        target.classList.remove("spa-page-enter");
        target.classList.remove("spa-page-enter-active");

        target.classList.add("spa-page-leave");
    }

    function restoreSpaTarget(target) {
        if (!target) return;
        target.classList.remove("spa-page-leave", "spa-page-enter", "spa-page-enter-active");
        ["opacity", "transform", "filter", "pointer-events", "will-change"].forEach(function(property) {
            target.style.removeProperty(property);
        });

        if (target.id === "zonely_content") {
            const profileAside = target.querySelector(":scope > #zonely_aside");
            const profileBody = target.querySelector(":scope > #zonely_wrapper");
            if (profileAside && profileBody) target = profileBody;
        }

        target.classList.remove("spa-page-leave");
        target.classList.remove("spa-page-enter");
        target.classList.remove("spa-page-enter-active");

        target.style.opacity = "";
        target.style.transform = "";
        target.style.filter = "";
        target.style.pointerEvents = "";
        target.style.willChange = "";
    }

    const SPA = {
        isNavigating: false,
        navId: 0,
        controller: null,
        progressVisible: false,

        showLoading(navId) {},

        hideLoading(navId) {
            var overlay = document.getElementById('zonely-spa-loading');
            if (overlay) overlay.remove();
        },

        getSwapTarget() {
            return document.getElementById("zonely_content") || document.getElementById("zonely_wrapper");
        },

        delay(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        },

        cleanupModalStuff() {
            if (document.querySelector('.modal.show, .offcanvas.show, .offcanvas-xl.show')) return;
            try {
                document.querySelectorAll(".modal-backdrop").forEach(el => el.remove());
                document.querySelectorAll(".offcanvas-backdrop").forEach(el => el.remove());
            } catch (e) {}

            try {
                document.body.classList.remove("modal-open");
                document.body.classList.remove("offcanvas-open");
                document.body.classList.remove("overflow-hidden");

                document.body.style.removeProperty("overflow");
                document.body.style.removeProperty("padding-right");
                document.body.style.removeProperty("position");
                document.body.style.removeProperty("top");
                document.body.style.removeProperty("width");
            } catch (e) {}

            try {
                document.documentElement.classList.remove("overflow-hidden");
                document.documentElement.style.removeProperty("overflow");
            } catch (e) {}
        },

        cleanupTransientUi() {
            try {
                if (window.Swal && typeof window.Swal.close === "function") {
                    window.Swal.close();
                }
            } catch (e) {}

            try {
                if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
                    window.jQuery("select.select2-hidden-accessible").each(function() {
                        try { window.jQuery(this).select2("close"); } catch (e) {}
                    });
                }
            } catch (e) {}

            try {
                if (window.bootstrap) {
                    document.querySelectorAll('[data-bs-toggle="dropdown"][aria-expanded="true"]').forEach(function(trigger) {
                        try {
                            if (window.bootstrap.Dropdown) {
                                window.bootstrap.Dropdown.getOrCreateInstance(trigger).hide();
                            }
                        } catch (e) {}
                    });

                    document.querySelectorAll('.offcanvas.show, .offcanvas-xl.show').forEach(function(el) {
                        try {
                            if (window.bootstrap.Offcanvas) {
                                window.bootstrap.Offcanvas.getOrCreateInstance(el).hide();
                            }
                        } catch (e) {}
                    });

                    document.querySelectorAll('.modal.show').forEach(function(el) {
                        try {
                            if (window.bootstrap.Modal) {
                                window.bootstrap.Modal.getOrCreateInstance(el).hide();
                            }
                        } catch (e) {}
                    });
                }
            } catch (e) {}

            try {
                document.querySelectorAll('dialog[open]').forEach(function(dialog) {
                    try {
                        if (typeof dialog.close === "function") dialog.close();
                        else dialog.removeAttribute("open");
                    } catch (e) {
                        dialog.removeAttribute("open");
                    }
                });
            } catch (e) {}

            try {
                document.querySelectorAll(
                    '.dropdown-menu.show, .menu-sub-dropdown.show, .menu-sub-dropdown.hover, [data-kt-menu-placement].show'
                ).forEach(function(el) {
                    el.classList.remove("show", "hover");
                    el.style.removeProperty("display");
                    el.style.removeProperty("transform");
                    el.style.removeProperty("inset");
                });

                document.querySelectorAll('[data-bs-toggle="dropdown"][aria-expanded="true"]').forEach(function(trigger) {
                    trigger.setAttribute("aria-expanded", "false");
                    trigger.classList.remove("show");
                });
            } catch (e) {}

            try {
                document.querySelectorAll(
                    ".zonely-shop-fallback-overlay, body > .select2-container.select2-container--open, " +
                    ".tooltip, .popover, body > .flatpickr-calendar.open, body > .daterangepicker, " +
                    "#zonelyLightbox, .drawer-overlay, .menu-overlay"
                ).forEach(function(el) {
                    if (el && el.parentNode) el.parentNode.removeChild(el);
                });
            } catch (e) {}

            try {
                document.body.classList.remove(
                    "swal2-shown",
                    "swal2-height-auto",
                    "select2-container--open",
                    "drawer-on",
                    "offcanvas-open",
                    "menu-dropdown-on"
                );
            } catch (e) {}

            this.cleanupModalStuff();
        },

        scrollTop() {
            if (window.ZonelyUIComponents?.scroll.reset) window.ZonelyUIComponents.scroll.reset();
            else window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
        },


        getAnimItems() {
            const target = this.getSwapTarget();

            if (!target) return [];

            let items = target.querySelectorAll(
            ".card, .spa-animate, .content-card, .profile-card, .section-card, .table-responsive, .zonely-card"
            );

            if (!items.length) {
                items = target.children;
            }

            return Array.from(items);
        },

        fadeOutCards() {
            try {
                const items = this.getAnimItems();

                items.forEach((el, index) => {
                    el.style.willChange = "opacity, transform, filter";
                    el.style.transformOrigin = "center top";
                    el.style.transition = "opacity .22s ease, transform .22s ease, filter .22s ease";
                    el.style.transitionDelay = (index * 8) + "ms";
                    el.style.opacity = "0";
                    el.style.transform = "translateY(28px) scale(.965)";
                    el.style.filter = "blur(8px)";
                    el.style.pointerEvents = "none";
                });
            } catch (e) {}
        },

        waitForPageStyles(root) {
            const links = Array.from((root || document).querySelectorAll('link[data-zonely-page-style]'));
            if (!links.length) return Promise.resolve();

            return Promise.all(links.map(link => {
                if (link.sheet) return Promise.resolve();

                return new Promise(resolve => {
                    let finished = false;
                    const done = () => {
                        if (finished) return;
                        finished = true;
                        link.removeEventListener('load', done);
                        link.removeEventListener('error', done);
                        resolve();
                    };

                    link.addEventListener('load', done, { once: true });
                    link.addEventListener('error', done, { once: true });
                    window.setTimeout(done, 1200);
                });
            }));
        },

        fadeInCards() {
            try {
                const items = this.getAnimItems();

                items.forEach(el => {
                    el.style.willChange = "opacity, transform, filter";
                    el.style.transformOrigin = "center top";
                    el.style.transition = "none";
                    el.style.transitionDelay = "0ms";
                    el.style.opacity = "0";
                    el.style.transform = "translateY(32px) scale(.94)";
                    el.style.filter = "blur(10px)";
                    el.style.pointerEvents = "";
                });

                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        items.forEach((el, index) => {
                            el.style.transition = "opacity .34s cubic-bezier(.22, 1, .36, 1), transform .34s cubic-bezier(.22, 1, .36, 1), filter .34s ease";
                            el.style.transitionDelay = (index * 24) + "ms";
                            el.style.opacity = "1";
                            el.style.transform = "translateY(0) scale(1)";
                            el.style.filter = "blur(0)";
                            el.classList.add("show");
                        });
                    });
                });

                setTimeout(() => {
                    items.forEach(el => {
                        el.style.transitionDelay = "";
                        el.style.pointerEvents = "";
                        el.style.willChange = "";
                    });
                }, 760);
            } catch (e) {}
        },

        beforeSwap() {
            var target = this.getSwapTarget();

            try {
                document.dispatchEvent(new CustomEvent("spa:before-swap", {
                    detail: { target: target }
                }));
            } catch (e) {}

            safeCall("closeDrawers");
            safeCall("closeModals");

            this.cleanupTransientUi();

            try {
                $all(".user-menu").forEach(menu => menu.remove());
            } catch (e) {}

            animateSpaLeave(target);
        },

        finishProgress(myNavId) {
            if (myNavId !== this.navId || !this.progressVisible) return;
            this.progressVisible = false;
            try {
                window.NProgress?.done();
            } catch (e) {}
        },

        finishNavigation(myNavId) {
            if (myNavId !== this.navId) return;
            this.hideLoading(myNavId);
            this.finishProgress(myNavId);
            this.cleanupModalStuff();
            this.isNavigating = false;
        },

        async navigate(url, opts) {
            opts = opts || {};

            const push = (opts.push !== false);
            const postData = opts.postData || null;
            const sourceEl = opts.sourceEl || null;

            if (!url || isIgnorableHref(url)) return;

            if (isExternalUrl(url)) {
                window.location.href = url;
                return;
            }

            if (this.isNavigating) {
                try {
                    if (this.controller) this.controller.abort();
                } catch (e) {}
            }

            this.isNavigating = true;

            const myNavId = ++this.navId;

            this.controller = new AbortController();
            const signal = this.controller.signal;
            let progressStarted = false;
            if (window.NProgress && !this.progressVisible) {
                window.NProgress.start();
                this.progressVisible = true;
                progressStarted = true;
            }
            const progressTimer = window.setTimeout(() => {
                if (!signal.aborted && myNavId === this.navId) this.showLoading(myNavId);
            }, 150);

            try {
                const requestNeedsFullShell =
                    document.documentElement.classList.contains('zn-auth-route') ||
                    document.body.classList.contains('zn-auth-page') ||
                    !!document.querySelector('.zn-auth-layout, [data-zonely-auth], .zn-auth-login, .zn-auth-register');
                const fetchOptions = {
                    method: postData ? "POST" : "GET",
                    credentials: "same-origin",
                    cache: "no-store",
                    signal: signal,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                };
                if (!requestNeedsFullShell && window.__zonelySpaShellRuntimeReady) fetchOptions.headers["X-Zonely-SPA"] = "1";
                if (!requestNeedsFullShell && !postData) applySharedShellHeaders(fetchOptions.headers);

                if (postData) {
                    fetchOptions.headers["Content-Type"] = "application/x-www-form-urlencoded";
                    fetchOptions.body = new URLSearchParams(postData).toString();
                }

                const absolute = spaAbsoluteUrl(url);
                const prefetchedKey = !postData && !requestNeedsFullShell ? spaPrefetchKey(absolute) : "";
                let res = null;
                let htmlText = null;

                if (prefetchedKey) {
                    const cachedPage = __spaPrefetchCache.get(prefetchedKey);
                    
                    if (cachedPage && Date.now() - cachedPage.createdAt < spaPrefetchMaxAge) {
                        __spaPrefetchCache.delete(prefetchedKey);
                        htmlText = await cachedPage.promise;
                    }
                }

                if (htmlText === null) {
                    let requestUrl = absolute ? absolute.href : url;
                    if (!postData && absolute) {
                        const requestPath = (absolute.pathname || '/').replace(/^\/(?:default|brivn|norix|velux)(?=\/)/i, '');
                        if (/^\/shop\/(?:gold\/)?[^/]+\/[1-9]\d*\/[^/]+(?:\/compare)?\/?$/i.test(requestPath)) {
                            const freshUrl = new URL(absolute.href);
                            freshUrl.searchParams.set('__zn_spa', String(Date.now()));
                            requestUrl = freshUrl.href;
                        }
                    }
                    res = await fetch(requestUrl, fetchOptions);
                }

                if (res && res.status === 503) {
                    const maintenanceHtml = await res.text();

                    if (signal.aborted || myNavId !== this.navId) {
                        return;
                    }

                    const maintenanceMessage = getMaintenanceMessageFromResponse(maintenanceHtml);

                    restoreSpaTarget(this.getSwapTarget());

                    showMaintenanceSpaNotice(maintenanceMessage);

                    window.clearTimeout(progressTimer);
                    this.finishNavigation(myNavId);

                    return;
                }

                if (res && !res.ok) {
                    throw new Error("HTTP " + res.status);
                }

                if (htmlText === null && res) {
                    htmlText = await res.text();
                }

                if (signal.aborted || myNavId !== this.navId) {
                    return;
                }

                const doc = parseHTML(htmlText);
                const selector = getContentRootSelectorFromDoc(doc);

                let target = this.getSwapTarget();

                if (!target) {
                    throw new Error("Swap target not found");
                }

                if (!selector) {
                    throw new Error("No #zonely_content or #zonely_wrapper in response");
                }

                const newRoot = doc.querySelector(selector);

                if (!newRoot) {
                    throw new Error("Response selector not found: " + selector);
                }

                const currentAuthShell =
                    document.documentElement.classList.contains('zn-auth-route') ||
                    document.body.classList.contains('zn-auth-page') ||
                    !!document.querySelector('.zn-auth-layout, [data-zonely-auth], .zn-auth-login, .zn-auth-register');
                const nextAuthShell =
                    doc.documentElement.classList.contains('zn-auth-route') ||
                    doc.body.classList.contains('zn-auth-page') ||
                    !!newRoot.querySelector('.zn-auth-layout, [data-zonely-auth], .zn-auth-login, .zn-auth-register');
                const currentHasSiteShell = !!document.querySelector('#zonely_header, .zn-navbar, #footer');
                const nextHasSiteShell = !!doc.querySelector('#zonely_header, .zn-navbar, #footer');
                const replaceDocumentShell =
                    (!doc.querySelector('meta[name="zonely-spa-partial"][content="1"]') && currentAuthShell !== nextAuthShell) ||
                    (!currentHasSiteShell && nextHasSiteShell);

                let preservedProfileAside = null;
                let keepProfileAside = false;

                try {
                    const currentProfileAside = target.querySelector("#zonely_aside");
                    const responseProfileAside = newRoot.querySelector("#zonely_aside");
                    const nextPath = new URL(url, window.location.href).pathname.toLowerCase();
                    const creditStoreRoute = /^\/credit\/go(?:\/|$)/.test(nextPath) || !!newRoot.querySelector('.zn-credit-store');
                    const profileRoute =
                        /^\/profile(?:\/|$)/.test(nextPath) ||
                        /^\/credit\/load(?:\/|$)/.test(nextPath);
                    const profileContent = !!newRoot.querySelector(
                        '#profileMainTabs, [data-profile-tab], [data-profile-panel], .gp-container, .zn-profile-page, .profile-page'
                    );
                    const sidebarNavigation = !!(
                        sourceEl &&
                        sourceEl.closest &&
                        sourceEl.closest("#zonely_aside")
                    );
                    let sidebarDestination = false;

                    if (currentProfileAside) {
                        sidebarDestination = Array.from(currentProfileAside.querySelectorAll('a[href]')).some(function(link) {
                            try {
                                const linkPath = new URL(link.getAttribute('href'), window.location.href).pathname.toLowerCase();
                                if (!linkPath || linkPath === '/') return false;
                                return nextPath === linkPath || nextPath.indexOf(linkPath.replace(/\/$/, '') + '/') === 0;
                            } catch (e) {
                                return false;
                            }
                        });
                    }

                    keepProfileAside = !creditStoreRoute && (profileRoute || profileContent || sidebarNavigation || sidebarDestination);
                    if (creditStoreRoute) window.__zonelyPersistentProfileAside = null;

                    if (currentProfileAside) {
                        window.__zonelyPersistentProfileAside = creditStoreRoute ? null : currentProfileAside;

                        if (keepProfileAside) {
                            preservedProfileAside = currentProfileAside;

                            if (responseProfileAside && responseProfileAside.parentNode) {
                                responseProfileAside.parentNode.removeChild(responseProfileAside);
                            }
                        }
                    }

                    if (keepProfileAside && !preservedProfileAside && !responseProfileAside) {
                        preservedProfileAside =
                            currentProfileAside ||
                            window.__zonelyPersistentProfileAside ||
                            null;
                    }
                } catch (e) {}




                newRoot.querySelectorAll(
                'link[data-zonely-page-style], link[data-zonely-static-style], link[data-zonely-style-preload], style[data-zonely-page-style], style[data-zonely-static-style], style[data-zonely-theme-inline]'
                ).forEach(asset => asset.remove());

                const newHTML = newRoot.innerHTML;

                await syncHeadAssetsFromDoc(doc, async () => {
                    if (signal.aborted || myNavId !== this.navId) throw new DOMException("Navigation superseded", "AbortError");
                    this.beforeSwap();
                    await this.delay(0);
                    if (signal.aborted || myNavId !== this.navId) throw new DOMException("Navigation superseded", "AbortError");
                });
                if (signal.aborted || myNavId !== this.navId) return;
                if (replaceDocumentShell) {
                    const bodyClone = doc.body.cloneNode(true);
                    bodyClone.querySelectorAll('script').forEach(function(script) { script.remove(); });
                    Array.from(document.body.attributes).forEach(function(attr) {
                        document.body.removeAttribute(attr.name);
                    });
                    Array.from(doc.body.attributes).forEach(function(attr) {
                        document.body.setAttribute(attr.name, attr.value);
                    });
                    const overlays = document.querySelectorAll('#zonelyProgress, body > .zonely-toast');
                    document.body.innerHTML = bodyClone.innerHTML;
                    document.body.append(...overlays);
                    target = this.getSwapTarget();
                    if (!target) throw new Error("Swap target missing after shell sync");
                } else {
                    target.innerHTML = newHTML;
                }

                document.documentElement.dataset.zonelyPageLayout = doc.documentElement.dataset.zonelyPageLayout ||
                    (newRoot.querySelector('[data-zonely-home-main]') ? 'home' : 'inner');

                if (push) {
                    const nextUrl = (res && res.redirected ? spaAbsoluteUrl(res.url) : null) || absolute || spaAbsoluteUrl(url);
                    const nextPath = nextUrl
                        ? (nextUrl.pathname + nextUrl.search + nextUrl.hash)
                        : url;
                    if ((window.location.pathname + window.location.search + window.location.hash) !== nextPath) {
                        window.history.pushState({ path: nextPath }, "", nextPath);
                    }
                }

                if (preservedProfileAside && !target.querySelector("#zonely_aside")) {
                    target.insertBefore(preservedProfileAside, target.firstChild);
                }

                try {
                    const mountedProfileAside = target.querySelector("#zonely_aside");
                    if (mountedProfileAside) {
                        window.__zonelyPersistentProfileAside = mountedProfileAside;
                    }
                    if (keepProfileAside && typeof window.updateActiveLinks === "function") {
                        window.updateActiveLinks();
                    }
                } catch (e) {}

                try {
                    var __znAuthNow = !!target.querySelector('.zn-auth-layout, [data-zonely-auth], .zn-auth-login, .zn-auth-register');
                    document.documentElement.classList.toggle('zn-auth-route', __znAuthNow);
                    if (document.body) document.body.classList.toggle('zn-auth-page', __znAuthNow);
                } catch (__znAuthSyncError) {}

                if (replaceDocumentShell && !nextAuthShell) {
                    window.zonelyRefreshHeaderAccount?.();
                }

                await this.waitForPageStyles(target);

                if (typeof window.zonelyNormalizePageFlow === "function") {
                    window.zonelyNormalizePageFlow();
                }

                this.cleanupTransientUi();

                this.scrollTop();
                if (replaceDocumentShell) {
                    restoreSpaTarget(target);
                } else {
                    animateSpaEnter(target);
                }



                await runScriptsInHTML(doc, replaceDocumentShell ? "body" : selector);

                if (typeof window.zonelyRehydrateSpaRuntime === "function") {
                    try { await window.zonelyRehydrateSpaRuntime(target, false); } catch (e) {}
                }


                if (typeof window.zonelyEnsureDataTablesPage === "function") {
                    try {
                        window.zonelyEnsureDataTablesPage();
                    } catch (e) {}
                }

                try {
                    if (window.feather && typeof window.feather.replace === "function") {
                        window.feather.replace({ "stroke-width": 1.8 });
                    }
                } catch (error) {}

                this.cleanupModalStuff();

                const pageTitle = setDocumentTitleFromDoc(doc);

                try {
                    const titleFromLink = sourceEl ? (sourceEl.innerText || "").trim() : "";

                    if (!url.includes("/profile") && url !== "/") {
                        updateBreadcrumbs(url, pageTitle || titleFromLink || "");
                    }
                } catch (e) {}

                try {
                    refreshDynamicContent();
                } catch (e) {}

                try {
                    document.dispatchEvent(new CustomEvent("spa:loaded", {
                        detail: {
                            target: target,
                            url: url,
                            navId: myNavId
                        }
                    }));
                } catch (e) {}

                this.cleanupModalStuff();

                window.clearTimeout(progressTimer);
                this.finishNavigation(myNavId);

            } catch (e) {
                window.clearTimeout(progressTimer);
                if(myNavId!==this.navId)return;
                this.hideLoading(myNavId);
                if (e && e.name === "AbortError") {
                    if (myNavId === this.navId) {
                        restoreSpaTarget(this.getSwapTarget());
                        this.isNavigating = false;
                    }

                    try {
                        this.finishProgress(myNavId);
                    } catch (x) {}

                    this.cleanupModalStuff();

                    return;
                }

                if (window.ZonelyDebug === true && window.console && console.warn) console.warn("[ZNX] navigate error:", e);

                try {
                    this.finishProgress(myNavId);
                } catch (x) {}

                this.isNavigating = false;

                this.cleanupModalStuff();
                restoreSpaTarget(this.getSwapTarget());

                try {
                    if (window.toastr) {
                        toastr.error('Sayfa yüklenirken hata oluştu.');
                    }
                } catch (x) {}
            }
        }
    };

    window.ZonelySPA = SPA;

    function delegatedClickInterceptor(e) {
        if (e.defaultPrevented) return;
        if (e.button !== 0) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        const a = e.target && e.target.closest ? e.target.closest("a") : null;
        if (!a) return;

        const target = a.getAttribute("target");
        if (target === "_blank") return;

        if (a.hasAttribute("download")) return;
        if (a.dataset && (a.dataset.noSpa === "1" || a.dataset.noSpa === "true")) return;

        const href = a.getAttribute("href");
        if (!href || isIgnorableHref(href)) return;

        if (href.startsWith("https://") || href.startsWith("http://")) {
            if (isExternalUrl(href)) return;
        }

        if (requiresFullNavigation(href)) return;
        if (a.closest("#breadcrumbsLoad")) return;
        if (a.closest("#productInfo")) return;

        e.preventDefault();

        SPA.navigate(href, {
            push: true,
            sourceEl: a
        });
    }

    document.addEventListener("click", delegatedClickInterceptor, true);

    function scheduleSpaPrefetch(event) {
        if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const a = event.target && event.target.closest ? event.target.closest("a[href]") : null;
        if (!a || a.target === "_blank" || a.hasAttribute("download")) return;
        if (a.dataset && (a.dataset.noSpa === "1" || a.dataset.noSpa === "true")) return;
        if (a.matches('[data-bs-toggle],[data-bs-dismiss],[data-toggle]')) return;
        if (a.closest("#breadcrumbsLoad") || a.closest("#productInfo")) return;

        const href = (a.getAttribute("href") || "").trim();
        if (!href || isIgnorableHref(href) || requiresFullNavigation(href)) return;
        if (isExternalUrl(href)) return;

        prefetchSpaPage(href);
    }

    document.addEventListener("pointerdown", scheduleSpaPrefetch, { passive: true, capture: true });
    window.zonelySpaPrefetch = window.zonelySpaPrefetch || prefetchSpaPage;

    window.onpopstate = function(event) {
        if (event && event.state && event.state.path) {
            SPA.navigate(event.state.path, {
                push: false
            });
        }
    };

    function handleClick(event) {
        if (!event || event.defaultPrevented) return;
        const link = this && this.getAttribute ? this : (event.target && event.target.closest ? event.target.closest("a") : null);
        if (!link) return;
        if (link.dataset && (link.dataset.noSpa === "1" || link.dataset.noSpa === "true")) return;

        const url = link.getAttribute("href");
        const target = link.getAttribute("target");
        if (target === "_blank") return;
        if (link.hasAttribute("download")) return;
        if (!url || isIgnorableHref(url)) return;

        if (url.startsWith("https://") || url.startsWith("http://")) {
            if (isExternalUrl(url)) return;
        }

        if (requiresFullNavigation(url)) return;

        event.preventDefault();
        SPA.navigate(url, {
            push: true,
            sourceEl: link
        });
    }

    function attachListeners() {
        $all("#zonely_header a, [data-nav-scope=\"hero\"] a, #zonely_aside_wordspace a, #zonely_content a, #zonely_wrapper a, #productInfo a, #footer a, .dmca a")
        .forEach(link => link.removeEventListener("click", handleClick));
    }

    window.handleClick = window.handleClick || handleClick;
    window.attachListeners = window.attachListeners || attachListeners;

    function loadPage(url, postData = null) {
        if (!url) return;
        return SPA.navigate(url, {
            push: true,
            postData: postData
        });
    }
    window.loadPage = window.loadPage || loadPage;
    window.loadPageFull = window.loadPageFull || loadPage;

    function znxScrollTop() {
        try {
            window.scrollTo({
                top: 0,
                left: 0,
                behavior: "smooth"
            });
        } catch (e) {
            window.scrollTo(0, 0);
        }

        const candidates = [
        document.querySelector(".login-login-root"),
        document.getElementById("zonely_body"),
        document.getElementById("zonely_wrapper"),
        document.getElementById("zonely_content")
        ].filter(Boolean);

        candidates.forEach(el => {
            try {
                el.scrollTo({
                    top: 0,
                    left: 0,
                    behavior: "smooth"
                });
            } catch (e) {
                try {
                    el.scrollTop = 0;
                } catch (x) {}
            }
        });

    }

    function smoothScrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }
    window.smoothScrollToTop = window.smoothScrollToTop || smoothScrollToTop;

    disablePlusMinusOnNumberInputs();
    refreshDynamicContent();

})();
