<?php

namespace Zonely\MVC\Services;

final class SupportReplyRuntime
{
    public static function script(string $source): string
    {
        $source = self::conversation($source);
        if (strpos($source, "$('#supportsEditForm').submit(function(e)") === false)
            return $source;
        $count = 0;
        $source = preg_replace(
            '~^    \$\(\'#closeButton_\[% server:[^%]+ %\]\'\)\.click\(function\(e\) \{.*?^    \}\);\R~ms',
            '',
            $source,
            1,
            $count
        );
        if ($count !== 1)
            throw new \RuntimeException('Support close handler could not be prepared.');
        $source = str_replace(
            'if (String(data.statusText).indexOf("%support_update_message%") !== -1) {',
            "if (data.closed === true || String(data.statusText).indexOf(\"%support_update_message%\") !== -1) {\n"
                . "                        supportReplyShowClosed();",
            $source
        );
        $source = str_replace(['new FormData(this)', "new FormData($('#supportsEditForm')[0])"],
            ['supportReplyFormData(this)', "supportReplyFormData($('#supportsEditForm')[0])"], $source);
        $source = preg_replace('~\s*var csrfToken\s*=\s*\$\(\'input\[name="csrf_token"\]\'\)\.val\(\);\s*formData\.append\(\'csrf_token\', csrfToken\);~', '', $source);
        $source = str_replace('var data = JSON.parse(response);', 'var data = supportReplyResponse(response);', $source);
        $source = preg_replace('~var oTable\s*=\s*\$\(\'\#sondestekler\'\)\.DataTable\(\);\s*var oTable2\s*=\s*\$\(\'\#sonpremiumdestekler\'\)\.DataTable\(\);\s*oTable\.ajax\.reload\(\);\s*oTable2\.ajax\.reload\(\);~', 'supportReplyReloadLists();', $source);
        $replacement = file_get_contents(__DIR__ . '/../Views/Account/support-reply.js');
        $count = 0;
        $source = preg_replace_callback('~    \$\(\'\#supportsEditForm\'\)\.submit\(function\(e\) \{.*?\n    \}\);(?=\s*\}\);)~s',
            static function () use ($replacement) {
                return $replacement;
            }, $source, 1, $count);
        if ($count !== 1)
            throw new \RuntimeException('Support reply handler could not be prepared.');
        return $source;
    }

    private static function conversation(string $source): string
    {
        $source = str_replace("$('#firstMessageContainer2 [data-message-id], #messagesContainer2 [data-message-id]')",
            "$(supportRoot).find('[id=\"messagesContainer2\"] [data-message-id]')", $source);
        $duplicateCheck = <<<'JS'
                            $('#messagesContainer2 [data-message-id="' + mid + '"]').length > 0 ||
                            $('#firstMessageContainer2 [data-message-id="' + mid + '"]').length > 0;
JS;
        $source = str_replace($duplicateCheck,
            "                            $(supportRoot).find('[id=\"messagesContainer2\"] [data-message-id=\"' + mid + '\"]').length > 0;", $source);
        foreach (['firstMessageContainer2', 'messagesContainer2'] as $id) {
            $source = str_replace("$('#" . $id . "')", "$(supportRoot).find('[id=\"" . $id . "\"]')", $source);
            $source = str_replace("document.getElementById('" . $id . "')", "supportRoot.querySelector('[id=\"" . $id . "\"]')", $source);
        }
        $source = str_replace("var \$messageScroll = $('#zonely_drawer_chat_messenger_body');",
            "var \$messageScroll = $(supportRoot).find('.support-messages-scroll').first();", $source);
        $source = str_replace('var isLoadingMessages = false;',
            "var isLoadingMessages = false;\n    var supportReloadPending = false;", $source);
        $source = str_replace('if (isLoadingMessages) return;',
            'if (isLoadingMessages) { if (options.forceScroll) supportReloadPending = true; return; }', $source);
        $source = str_replace('var forceBottomNow = forceScrollAfterNextLoad || shouldKeepAtBottom;',
            'var forceBottomNow = forceScrollAfterNextLoad || (shouldKeepAtBottom && userPinnedToBottom);', $source);
        $source = str_replace('if (forceBottom || initialBottomLock || userPinnedToBottom) {',
            'if (initialBottomLock || userPinnedToBottom) {', $source);
        $source = str_replace("function setMessageScrollToBottom() {\n        if (!messageScrollElement) return;",
            "function setMessageScrollToBottom() {\n        if (!messageScrollElement || (!initialBottomLock && !userPinnedToBottom)) return;", $source);
        $source = str_replace("function runInitialBottomSequence() {\n        if (!messageScrollElement) return;",
            "function runInitialBottomSequence() {\n        if (!messageScrollElement) return;\n"
                . "        if (supportRoot.matches('.developer-support-ticket')) {\n"
                . "            messageScrollElement.scrollIntoView({block: 'nearest', inline: 'nearest', behavior: 'instant'});\n"
                . "        }", $source);
        $source = str_replace("                isLoadingMessages = false;\n            }",
            "                isLoadingMessages = false;\n                if (supportReloadPending) {\n                    supportReloadPending = false;\n                    loadMessages({ forceScroll: true });\n                }\n            }", $source);
        $source = str_replace("url: '[% server:controller_url_supports_supports_nemessages_fetch %]',\n            method: 'GET',",
            "url: '[% server:controller_url_supports_supports_nemessages_fetch %]',\n            method: 'GET', cache: false, dataType: 'json', timeout: 15000,", $source);
        $source = str_replace("messageRefreshInterval = setInterval(function() {\n            loadMessages();\n        }, 5000);",
            "messageRefreshInterval = setInterval(function() {\n            if (!supportRoot || !supportRoot.isConnected) { clearInterval(messageRefreshInterval); stopPresenceLoops(); return; }\n            if (supportRoot.matches('.developer-support-ticket, .drawer-on, .zonely-drawer-on, .show')) loadMessages();\n        }, 1500);", $source);
        return $source;
    }
}
