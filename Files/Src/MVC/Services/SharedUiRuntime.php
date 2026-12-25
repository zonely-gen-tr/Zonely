<?php

namespace Zonely\MVC\Services;

final class SharedUiRuntime
{
    public static function script(string $relative, string $bundle, string $source): string
    {
        $source = str_replace("\r\n", "\n", $source);
        $source = preg_replace('~    var proofRow = document\.createElement\("div"\);.*?    proofRow\.appendChild\(proofFullBtn\);\n~s', '', $source);
        $source = str_replace('    content.appendChild(proofRow);', '', $source);
        $hydratorPattern = <<<'REGEX'
~\$\(document\)\.off\('ajaxComplete\.zonelyMvcHydrator377'\)\.on\('ajaxComplete\.zonelyMvcHydrator377', function\(\) \{\s*window\.setTimeout\(function\(\) \{ refreshWidgets\(document\); \}, 0\);\s*window\.setTimeout\(function\(\) \{ refreshWidgets\(document\); \}, 180\);\s*\}\);~
REGEX;
        $source = preg_replace(
            $hydratorPattern,
            "$(document).off('ajaxComplete.zonelyMvcHydrator377');", $source
        );
        $source = preg_replace('~\s*window\.setTimeout\(function\(\) \{ refreshWidgets\(root\); \}, (?:80|320)\);~', '', $source);

        foreach (['o', 'opts'] as $options) {
            $needle = $options . '.quickInsertEnabled = false;';
            $source = str_replace($needle, $needle . "\n            if (!(Number(" . $options
                . '.charCounterMax) >= 0)) ' . $options . '.charCounterCount = false;', $source);
        }
        $source = str_replace('if (ed.opts) ed.opts.quickInsertEnabled = false;',
            'if (ed.opts) { ed.opts.quickInsertEnabled = false; if (!(Number(ed.opts.charCounterMax) >= 0)) ed.opts.charCounterCount = false; }', $source);

        $placeholderPattern = '~(var syncEditorPlaceholder = function\(\) \{)\s*var hasContent = false;.*?(?=\s*box\.setAttribute\(\s*"data-zonely-editor-has-content")~s';
        $source = preg_replace($placeholderPattern, '$1' . "\n        var editable = ed && ed.\$el && ed.\$el.get ? ed.\$el.get(0) : null;\n"
            . "        var textValue = editable ? String(editable.textContent || '').replace(/[\\u00a0\\u200B-\\u200D\\uFEFF]/g, '').trim() : '';\n"
            . "        var hasContent = !!textValue || !!(editable && editable.querySelector('img,video,audio,iframe,table,hr,details,pre,blockquote'));\n", $source);
        $source = str_replace('        box.setAttribute(' . "\n        \"data-zonely-editor-has-content\",\n        hasContent ? \"1\" : \"0\"\n        );",
            '        if (box.getAttribute("data-zonely-editor-has-content") !== (hasContent ? "1" : "0")) box.setAttribute("data-zonely-editor-has-content", hasContent ? "1" : "0");', $source);

        $source = str_replace('ed.events.on("keyup", function() {' . "\n            refreshBtns(shell, ed);\n        });",
            'var toolbarFrame = 0;' . "\n        ed.events.on(\"keyup\", function() {\n"
                . "            if (toolbarFrame) return;\n            toolbarFrame = requestAnimationFrame(function() {\n"
                . "                toolbarFrame = 0; if (shell.isConnected) refreshBtns(shell, ed);\n            });\n        });", $source);

        if ($relative === 'Scripts/Profiles/profiles.livesupports.php') {
            $source = str_replace('if (api && api.ajax) {',
                "if (document.visibilityState === 'visible' && api && api.ajax && !(api.settings && api.settings()[0].jqXHR && api.settings()[0].jqXHR.readyState !== 4)) {", $source);
            if ($bundle === 'actions') {
                $source .= <<<'JS'

(function($) {
    if (!$) return;
    function configure(root) {
            if (!root) return;
            if (!$.fn.select2) return;
            $(root).find('select[name="categoryID"]').each(function() {
                var select = $(this), existing = select.data('select2');
                var placeholder = select.attr('data-placeholder') || '';
                if (existing && typeof existing.options.get !== 'function' && typeof existing.refresh === 'function') {
                    existing.options.placeholder = placeholder;
                    existing.options.dropdownParent = $(root);
                    existing.refresh();
                    this.dataset.zonelySupportSelect = '1';
                    return;
                }
                if (existing && existing.options.get('placeholder') === placeholder && existing.options.get('dropdownParent') && existing.options.get('dropdownParent')[0] === root) return;
                // Both Zonely's lightweight adapter and native Select2 are used.
                var config = existing ? Object.assign({}, existing.options.options || existing.options) : {};
                var value = select.val();
                if (existing) select.select2('destroy');
                config.dropdownParent = $(root);
                config.placeholder = placeholder;
                config.width = '100%';
                config.allowClear = true;
                select.select2(config).val(value).trigger('change.select2');
                this.dataset.zonelySupportSelect = '1';
            });
    }
    var listener = function(event) { if (event.target && event.target.id === 'support_create') { configure(event.target); setTimeout(function() { configure(event.target); }, 0); } };
    if (window.__zonelySupportSelectListener) {
        document.removeEventListener('shown.bs.offcanvas', window.__zonelySupportSelectListener);
        document.removeEventListener('shown.bs.offcanvas', window.__zonelySupportSelectListener, true);
    }
    window.__zonelySupportSelectListener = listener;
    document.addEventListener('shown.bs.offcanvas', listener, true);
    $(document).off('shown.bs.offcanvas.zonelySupportSelect', '#support_create')
        .on('shown.bs.offcanvas.zonelySupportSelect', '#support_create', function() { configure(this); });
    configure(document.getElementById('support_create'));
})(window.jQuery);
JS;
            }
        }
        if (strpos($relative, 'Scripts/Supports/support') === 0 && strpos($source, 'var support_id') !== false) {
            $source = str_replace('    var lastMessageId',
                "    var supportRoot = document.getElementById('drawer_supports_edit');\n    var supportPollingTimer;\n    var lastMessageId", $source);
            $source = str_replace('        options = options || {};',
                "        options = options || {};\n        if (!supportRoot || !supportRoot.isConnected || document.visibilityState === 'hidden') return;", $source);
            $source = str_replace("    setInterval(function() {\n        loadMessages();\n    }, 5000);",
                "    supportPollingTimer = setInterval(function() {\n        if (!supportRoot || !supportRoot.isConnected) { clearInterval(supportPollingTimer); stopPresenceLoops(); return; }\n        if (supportRoot.matches('.developer-support-ticket, .drawer-on, .zonely-drawer-on, .show')) loadMessages();\n    }, 1500);", $source);
            $source = str_replace('    function presenceBeacon(exitFlag) {',
                "    function presenceBeacon(exitFlag) {\n        if (!exitFlag && (!supportRoot || !supportRoot.isConnected || document.visibilityState === 'hidden')) return;", $source);
            $source = str_replace('        stopPresenceLoops();' . "\n    });\n    window.addEventListener('beforeunload'",
                '        clearInterval(supportPollingTimer);' . "\n        stopPresenceLoops();\n    });\n    window.addEventListener('beforeunload'", $source);
            require_once __DIR__ . '/SupportReplyRuntime.php';
            $source = SupportReplyRuntime::script($source);
            if ($relative === 'Scripts/Supports/support_user_update.php') {
                $source = str_replace(
                    ['d.typingUsersHtml', 'd.typingUsersAvatarsHtml', 'd.typingUsers'],
                    ['d.typingAgentsHtml', 'd.typingAgentsAvatarsHtml', 'd.typingAgents'],
                    $source
                );
            }
        }
        return $source;
    }
}
