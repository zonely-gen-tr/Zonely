<?php

require_once __DIR__ . '/CommunityTerminology.php';
require_once __DIR__ . '/SiteLocale.php';
require_once __DIR__ . '/DisplayCurrency.php';
require_once __DIR__ . '/LocalePreference.php';
ZonelySiteLocale::bootstrap();
require_once __DIR__ . '/InstallSeedLocale.php';

if (!function_exists('mvc_translate')) {
    function mvc_translate($message, $context = ''): string
    {
        static $active = null, $catalog = [];
        $locale = $_SESSION['countryFlags'] ?? $_COOKIE['zonely_ui_locale'] ?? $_SESSION['language'] ?? null;
        $message = (string) $message;
        if (!is_string($locale) || !isset(ZonelySiteLocale::locales()[$locale])) {
            return function_exists('_') ? (string) _($message) : $message;
        }
        if ($locale === 'tr_TR') return $message;
        if ($active !== $locale) {
            $catalog = ZonelyInstallSeedLocale::catalog($locale, true);
            $upgrade = require __DIR__ . '/upgrade-labels.php';
            $catalog = ($upgrade[$locale] ?? []) + $catalog;
            $active = $locale;
        }
        if ($context !== '' && isset($catalog[$context . "\004" . $message])) {
            return $catalog[$context . "\004" . $message];
        }
        return $catalog[$message] ?? $message;
    }
}

if (!function_exists('mvc_i18n_context')) {
    function mvc_i18n_context($context, $message)
    {
        return mvc_translate($message, (string) $context);
    }
}

if (!function_exists('mvc_ui_messages')) {
    function mvc_ui_messages(): array
    {
        static $messages, $language;
        $locale = mvc_i18n_language_tag();
        if ($language !== $locale) {
            $messages = array_map('mvc_translate', (array) require __DIR__ . '/ui-texts.php');
            $language = $locale;
        }
        return $messages;
    }
}

if (!function_exists('mvc_i18n_language_tag')) {
    function mvc_i18n_language_tag()
    {
        $locale = '';
        $selected = $_SESSION['countryFlags'] ?? '';
        if (is_string($selected) && preg_match('/^[a-z]{2}_[A-Z]{2}$/D', $selected))
            return str_replace('_', '-', $selected);
        $header = function_exists('_') ? (string) _('') : '';
        if (preg_match('/^Language:\s*([a-z]{2,3}(?:[_-][A-Za-z0-9]{2,8})?)/mi', $header, $m))
            $locale = $m[1];
        if ($locale === '')
            foreach ([$_SESSION['countryFlags'] ?? '', $_SESSION['language'] ?? '', $_SESSION['lang'] ?? '', $_COOKIE['language'] ?? ''] as $candidate) {
                if (is_string($candidate) && preg_match('/^[a-z]{2,3}(?:[_-][A-Za-z0-9]{2,8})?$/D', $candidate)) {
                    $locale = $candidate;
                    break;
                }
            }
        return str_replace('_', '-', $locale !== '' ? $locale : 'tr_TR');
    }
}

if (!function_exists('mvc_i18n_label')) {
    function mvc_i18n_label($key)
    {
        $labels = mvc_ui_messages();
        return $labels[(string) $key] ?? (string) $key;
    }
}
if (!function_exists('mvc_i18n_js_runtime')) {
    function mvc_i18n_js_catalogue(array $labels): string
    {
        $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE;
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' &&
                in_array($path, ['/', '/shop', '/broadcasts'], true) &&
                function_exists('mvc_request_domain') &&
                mvc_request_domain() === 'ghostcraft.com.tr' &&
                function_exists('mvc_theme_current_name') &&
                mvc_theme_current_name() === 'Ovrix') {
            $keys = '';
            $texts = [];
            $metadata = [];
            foreach ($labels as $key => $text) {
                if (preg_match('/^ui_([a-f0-9]{16})$/D', (string) $key, $match)) {
                    $keys .= $match[1];
                    $texts[] = $text;
                } else {
                    $metadata[$key] = $text;
                }
            }
            $packed = json_encode([base64_encode(hex2bin($keys)), $texts, (object) $metadata], $flags);
            if ($packed !== false) {
                return '(function(data){'
                    . 'const bytes=atob(data[0]),texts=data[1],labels=data[2];'
                    . 'const hex=Array.from({length:256},(_,n)=>n.toString(16).padStart(2,"0"));'
                    . 'for(let i=0;i<texts.length;i++){let key="ui_";for(let j=i*8;j<i*8+8;j++)key+=hex[bytes.charCodeAt(j)];labels[key]=texts[i];}'
                    . 'return labels;})(' . $packed . ')';
            }
        }
        return json_encode($labels, $flags) ?: '{}';
    }

    function mvc_i18n_js_runtime()
    {
        $labels = mvc_ui_messages();
        $editorKeys = ['Type something' => 'ui_7142a290e54b37bf', 'Bold' => 'ui_b3965e30fa4da018', 'Italic' => 'ui_701d94d4e2efd0a3', 'Underline' => 'ui_c920546e9a86b77e', 'Strikethrough' => 'ui_c1cd52c41b57531c', 'Insert' => 'ui_35eba18bedf1b2ce', 'Delete' => 'ui_5a41b0dcbfa61feb', 'Cancel' => 'ui_f5e80783366cc0ce', 'OK' => 'ui_f1bda4b44e84abfd', 'Back' => 'ui_0da320eebcf9f5a8', 'Remove' => 'ui_610eacd789fc1c72', 'More' => 'ui_aceb3466aebcbc9b', 'Update' => 'ui_1fed7d2d7dde301e', 'Style' => 'ui_11b937502f974c37', 'Font Family' => 'ui_ca111c27eb7ed0ea', 'Font Size' => 'ui_4d3fcedc7420bcd2', 'Colors' => 'ui_fb18a2d751333caf', 'Background' => 'ui_97b6e7dad6b3fbb4', 'Text' => 'ui_d0687aae77d14385', 'HEX Color' => 'ui_1322ebb06c0ab39d', 'Paragraph Format' => 'ui_e4d320684d393aa1', 'Normal' => 'ui_d4ff47d30eff9836', 'Code' => 'ui_2c5cc4b78e5bd555', 'Heading 1' => 'ui_cede9959ed8f0d43', 'Heading 2' => 'ui_2d4b3ad4c19b3db1', 'Heading 3' => 'ui_fbcb217135402662', 'Heading 4' => 'ui_5d51da0f2d191ec3', 'Paragraph Style' => 'ui_27b30a84405225a5', 'Inline Style' => 'ui_d03fceb4541827da', 'Align' => 'ui_69614bae963f6bd0', 'Align Left' => 'ui_15732da7ed30543a', 'Align Center' => 'ui_1696f6694f72d0c3', 'Align Right' => 'ui_65077deb6a6799ba', 'Align Justify' => 'ui_3112fb19cea5aaf0', 'None' => 'ui_b59043dcefe83228', 'Ordered List' => 'ui_94e54a5792cedb57', 'Unordered List' => 'ui_143457665c39b49a', 'Decrease Indent' => 'ui_66108e0097629f5f', 'Increase Indent' => 'ui_2a1fea293cd5bb7c', 'Insert Link' => 'ui_2dad7a60f9c14534', 'Open in new tab' => 'ui_d67b6f8f40c5ddd8', 'Open Link' => 'ui_5226f8bb029192f8', 'Edit Link' => 'ui_e34550af704ce833', 'Unlink' => 'ui_b95a1db1571a9602', 'Choose Link' => 'ui_fc2d9e07087e37ad', 'Insert Image' => 'ui_ebb9f51676d62b84', 'Upload Image' => 'ui_39fc816c2ca741e9', 'By URL' => 'ui_733213f2579723a2', 'Browse' => 'ui_00a25ada33ae99f9', 'Drop image' => 'ui_654ee5c405444810', 'or click' => 'ui_df95f77e972cc460', 'Manage Images' => 'ui_c284c2902fd7c3ed', 'Loading' => 'ui_ede21abf8f1fb521', 'Deleting' => 'ui_1339c7c56c395eae', 'Tags' => 'ui_4b2f71981bcf3d9d', 'Are you sure? Image will be deleted.' => 'ui_575bd50b6b81a53a', 'Replace' => 'ui_528965a655bf70b5', 'Uploading' => 'ui_209b8dec1a1eaecc', 'Loading image' => 'ui_15abd5d706af14ad', 'Display' => 'ui_b171ba834c67e5ae', 'Inline' => 'ui_7e6c2a41c80d2974', 'Break Text' => 'ui_a8abc3206ae6e559', 'Alternative Text' => 'ui_541876ebd44c564e', 'Change Size' => 'ui_dea701a212a49f66', 'Width' => 'ui_c55232b0934ac213', 'Height' => 'ui_b85505086141f6fd', 'Something went wrong. Please try again.' => 'ui_ec77a01e914634bd', 'Image Caption' => 'ui_ca71a1f04e931001', 'Advanced Edit' => 'ui_0098d8698f079d06', 'Insert Video' => 'ui_3ecd3a8375525463', 'Embedded Code' => 'ui_1a16c2f9346d0de2', 'Paste in a video URL' => 'ui_00ef33cefc2238c5', 'Drop video' => 'ui_0d429c6086cd75c5', 'Your browser does not support HTML5 video.' => 'ui_4a95f014f5a2d3df', 'Upload Video' => 'ui_8e3da6b6f97a733c', 'Insert Table' => 'ui_099256c0df99020c', 'Table Header' => 'ui_eeb1c0a5ab57c5e1', 'Remove Table' => 'ui_32fcf180a439d703', 'Table Style' => 'ui_df621ebacf824143', 'Horizontal Align' => 'ui_652a7cd658faa337', 'Row' => 'ui_7aa4b4dff354a4db', 'Insert row above' => 'ui_8c0b9b125ddf3b0b', 'Insert row below' => 'ui_34e5193650da1f80', 'Delete row' => 'ui_404ee96407a85c5b', 'Column' => 'ui_1a271759d487fe10', 'Insert column before' => 'ui_687c6f362f8b66da', 'Insert column after' => 'ui_6c8d03008b088cff', 'Delete column' => 'ui_424f462e1fddbf4f', 'Cell' => 'ui_0759f1d73515fa1a', 'Merge cells' => 'ui_8507924c575d3f53', 'Horizontal split' => 'ui_47696f4f9ac68160', 'Vertical split' => 'ui_c11f6a0892ab6be0', 'Cell Background' => 'ui_a2d8f4adcfe81d79', 'Vertical Align' => 'ui_e59cdcb1ab3fbe41', 'Top' => 'ui_e8571fa656f7fb1a', 'Middle' => 'ui_7adb01dfbeb92b85', 'Bottom' => 'ui_bef52274496d2e78', 'Align Top' => 'ui_bbd3f56ce5367abc', 'Align Middle' => 'ui_4edbfe63bb6451e8', 'Align Bottom' => 'ui_e057d07df15680e0', 'Cell Style' => 'ui_ca81f83b5c827dfa', 'Upload File' => 'ui_2e6645b90c53a0a3', 'Drop file' => 'ui_d90a320f35c7f391', 'Emoticons' => 'ui_5dc160d6419210c9', 'Grinning face' => 'ui_cb93075009456339', 'Grinning face with smiling eyes' => 'ui_aca9c14ba62cae3b', 'Face with tears of joy' => 'ui_33455cf7bd0960e9', 'Smiling face with open mouth' => 'ui_780201b16840638d', 'Smiling face with open mouth and smiling eyes' => 'ui_4b922a47cacaa5b1', 'Smiling face with open mouth and cold sweat' => 'ui_def936c7a34abc65', 'Smiling face with open mouth and tightly-closed eyes' => 'ui_6795273806b66839', 'Smiling face with halo' => 'ui_9ef4101e3cba1dc5', 'Smiling face with horns' => 'ui_e646c9aaca417763', 'Winking face' => 'ui_5100b83b805218b5', 'Smiling face with smiling eyes' => 'ui_e1cd26a9ca6ef5b4', 'Face savoring delicious food' => 'ui_7a69a2ec9f100aad', 'Relieved face' => 'ui_8905ecc6394943c9', 'Smiling face with heart-shaped eyes' => 'ui_1c962df01d7e55ab', 'Smiling face with sunglasses' => 'ui_e1ee6d0270ed2665', 'Smirking face' => 'ui_d9adaaefe4604bae', 'Neutral face' => 'ui_80f086c522859ff3', 'Expressionless face' => 'ui_f9da9e486e932d65', 'Unamused face' => 'ui_87840a4f2be5991d', 'Face with cold sweat' => 'ui_f048dc603ed3c540', 'Pensive face' => 'ui_ef13c6b791816193', 'Confused face' => 'ui_e55eb13b0de03330', 'Confounded face' => 'ui_962d323ad6bb6560', 'Kissing face' => 'ui_682eded24b0f9804', 'Face throwing a kiss' => 'ui_d3e8b24abed9e946', 'Kissing face with smiling eyes' => 'ui_1cab77ffb83fcbdc', 'Kissing face with closed eyes' => 'ui_3fef269207f0a3b5', 'Face with stuck out tongue' => 'ui_d9dc70e78dc0c441', 'Face with stuck out tongue and winking eye' => 'ui_1163dcced733c76d', 'Face with stuck out tongue and tightly-closed eyes' => 'ui_58bda3839d913578', 'Disappointed face' => 'ui_252bc94539854c04', 'Worried face' => 'ui_f981993d026264f9', 'Angry face' => 'ui_0cc437ca67ed5bea', 'Pouting face' => 'ui_8884ac48cd6fe7a0', 'Crying face' => 'ui_41eccb7710ffcaa5', 'Persevering face' => 'ui_00131bf39ba9a78e', 'Face with look of triumph' => 'ui_bb2092351421e663', 'Disappointed but relieved face' => 'ui_8f05b61403a2ee9e', 'Frowning face with open mouth' => 'ui_a4917d407c8b2d77', 'Anguished face' => 'ui_88b4be54997ee133', 'Fearful face' => 'ui_7bfc5c79cfebcb35', 'Weary face' => 'ui_1fb11c54095312bf', 'Sleepy face' => 'ui_ac4eb4150b67ada8', 'Tired face' => 'ui_5c89db453db7040b', 'Grimacing face' => 'ui_8542214bfd295f69', 'Loudly crying face' => 'ui_b4787b439ef39943', 'Face with open mouth' => 'ui_5af811feb4fa92a0', 'Hushed face' => 'ui_531bb0e7bfe7f018', 'Face with open mouth and cold sweat' => 'ui_c3cbcde0073164a4', 'Face screaming in fear' => 'ui_653884c49a6546ef', 'Astonished face' => 'ui_dfb598bd84231735', 'Flushed face' => 'ui_53c3af566ae96a82', 'Sleeping face' => 'ui_f091d758a32b5f97', 'Dizzy face' => 'ui_52b78be79b7116d0', 'Face without mouth' => 'ui_28f3b799d7f507a8', 'Face with medical mask' => 'ui_13ba4d10a80211f4', 'Break' => 'ui_94bb89042f34e479', 'Subscript' => 'ui_bf840d12850d2546', 'Superscript' => 'ui_31871327dd9112ed', 'Fullscreen' => 'ui_e6f80f2150d1cd91', 'Insert Horizontal Line' => 'ui_75328ee98311bbb3', 'Clear Formatting' => 'ui_69316f9136afc79d', 'Save' => 'ui_72b694e2c8bc4f7b', 'Undo' => 'ui_5879ac9db6cb77c3', 'Redo' => 'ui_8c0a1651ac225622', 'Select All' => 'ui_b0634ca94346130e', 'Code View' => 'ui_6b9e139fc688d19b', 'Quote' => 'ui_a00de702d610a2c3', 'Increase' => 'ui_02698774f7aa5edc', 'Decrease' => 'ui_bc8d69e4e867e1ca', 'Quick Insert' => 'ui_617c82a808d916ff', 'Special Characters' => 'ui_66b2b33395a8bdab', 'Latin' => 'ui_e999060983858f78', 'Greek' => 'ui_bb8f1b572c2f5ad2', 'Cyrillic' => 'ui_ddadc0d777a07123', 'Punctuation' => 'ui_882572a7175c10e1', 'Currency' => 'ui_26bc1e3c6641b89a', 'Arrows' => 'ui_64bc2ad36944470a', 'Math' => 'ui_bd3f84a683941463', 'Misc' => 'ui_57b4e927a6bb9b53', 'Print' => 'ui_a88d63f66a00eba2', 'Spell Checker' => 'ui_978c9fb5897ea9e6', 'Help' => 'ui_949a9992cb9bf1a2', 'Shortcuts' => 'ui_41e14c19729d7b68', 'Inline Editor' => 'ui_d27e10872bc272e7', 'Show the editor' => 'ui_7fb0611d8d93e673', 'Common actions' => 'ui_6956f4a7ddc6e623', 'Copy' => 'ui_084ca47bcea946cc', 'Cut' => 'ui_1e192545f336dd89', 'Paste' => 'ui_b1cbfcfce47f287b', 'Basic Formatting' => 'ui_7bf0493289bdd858', 'Increase quote level' => 'ui_8a518433d7d449f2', 'Decrease quote level' => 'ui_d5059f550bf2afb3', 'Image / Video' => 'ui_68791e9e997ba080', 'Resize larger' => 'ui_7d8a1480fe333e1c', 'Resize smaller' => 'ui_7b861270f4c1be14', 'Table' => 'ui_1787852b5b4431e5', 'Select table cell' => 'ui_559bdb8290389160', 'Extend selection one cell' => 'ui_e7b00198b66a6207', 'Extend selection one row' => 'ui_9d7764d489f69a00', 'Navigation' => 'ui_def58524332e7c68', 'Focus popup / toolbar' => 'ui_533d02f76cc9b9b7', 'Return focus to previous position' => 'ui_708e07a9edf4f354', 'Embed URL' => 'ui_291deecd538f446e', 'Paste in a URL to embed' => 'ui_050bf980bcd4be37', 'The pasted content is coming from a Microsoft Word document. Do you want to keep the format or clean it up?' => 'ui_39875bb7154b111f', 'Keep' => 'ui_1d23ea6e50b4f117', 'Clean' => 'ui_a489a30b583287f9', 'Word Paste Detected' => 'ui_25a06fb40b2630c0'];
        $editor = [];
        foreach ($editorKeys as $source => $key)
            $editor[$source] = $labels[$key] ?? $source;
        $labels['__editor'] = $editor;
        $labels['__locale'] = mvc_i18n_language_tag();
        $json = mvc_i18n_js_catalogue($labels);
        return '<script data-zonely-ui-i18n="1">(function(T){"use strict";function t(k){return Object.prototype.hasOwnProperty.call(T,k)?T[k]:undefined;}function h(k){var s=t(k);return s===undefined?s:String(s).replace(/[&<>\x22\x27]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;","\x22":"&quot;","\x27":"&#039;"}[c];});}function f(k,a){var s=t(k);return s===undefined?s:String(s).replace(/%(\d+)\$s/g,function(_,n){return String(a[Number(n)-1]);});}function editorLanguage(){var L=String(T.__locale||"en-US").split("-")[0],Q=window.jQuery;if(Q&&Q.FE){Q.FE.LANGUAGE=Q.FE.LANGUAGE||{};Q.FE.LANGUAGE[L]={translation:T.__editor||{},direction:"ltr"};}return L;}function calendar(kind,width,start){try{var opts={timeZone:"UTC"};opts[kind]=width;var F=new Intl.DateTimeFormat(T.__locale||"en-US",opts);return Array.from({length:kind==="month"?12:7},function(_,i){return F.format(kind==="month"?new Date(Date.UTC(2020,i,1)):new Date(Date.UTC(2020,7,2+i+(start||0))));});}catch(e){return undefined;}}window.ZonelyI18n={t:t,h:h,f:f,calendar:calendar,editorLanguage:editorLanguage,locale:T.__locale};})(' . $json . ');</script>' . ZonelyDisplayCurrency::script() . mvc_i18n_control_labels_script() . ZonelyLocalePreference::script();
    }
}
if (!function_exists('mvc_i18n_literals')) {
    function mvc_i18n_literals($value)
    {
        if (is_array($value)) {
            foreach ($value as &$item)
                $item = mvc_i18n_literals($item);
            unset($item);
            return $value;
        }
        if (!is_string($value))
            return $value;
        $context = in_array($value, ['Kod Editörü', 'Ziyaretçiler', 'Zamanlayıcı', 'Zamanlayıcılar', 'Timer'], true) ? 'ui-label' : '';
        $key = 'ui_' . substr(hash('sha256', $context . "\0" . $value), 0, 16);
        $translated = mvc_i18n_label($key);
        return $translated === $key ? $value : $translated;
    }
}

ZonelyDisplayCurrency::syncLocale();

function mvc_i18n_control_labels_script()
{
    return '<script data-zonely-control-labels="1">(function(){var previous=window.__zonelyControlLabels;if(previous)previous.disconnect();var labels={\'Kopyala\':\'ui_f64494527f12220b\',\'Normal\':\'ui_240eeeb440d67d84\',\'Varsayılan\':\'ui_d18a500cc947d8c4\',\'Denetim\':\'ui_8945966f75b74d49\',\'Düzenle\':\'ui_ab6f541f10055a62\',\'Sil\':\'ui_dd122751482c26c6\'};var notes={"tr":"Hızlı bir not yaz...","en":"Write a quick note...","de":"Eine kurze Notiz schreiben...","cs":"Napište krátkou poznámku...","es":"Escribe una nota rápida...","fr":"Écrivez une note rapide...","hi":"एक छोटा नोट लिखें...","hu":"Írjon egy gyors jegyzetet...","it":"Scrivi una nota veloce...","ja":"簡単なメモを入力...","nb":"Skriv et kort notat...","nl":"Schrijf een korte notitie...","pl":"Napisz krótką notatkę...","pt":"Escreva uma nota rápida...","ro":"Scrie o notă rapidă...","ru":"Напишите короткую заметку...","sv":"Skriv en snabb anteckning...","vi":"Viết ghi chú nhanh...","zh":"写一条简短备注..."};function refresh(root){if(!root||!root.querySelectorAll)return;root.querySelectorAll(\'#zn-note-input\').forEach(function(e){e.placeholder=notes[String(window.ZonelyI18n?.locale||\'en\').slice(0,2)]||notes.en;});root.querySelectorAll(\'button,[role="menuitem"],.dropdown-item,.products-hierarchy-action-item,.ze-bulk-eyebrow,[role="tab"]\').forEach(function(e){var walk=document.createTreeWalker(e,NodeFilter.SHOW_TEXT),n;while((n=walk.nextNode())){var key=n.nodeValue.trim();if(labels[key]){var next=window.ZonelyI18n?.t(labels[key]);if(next&&next!==key)n.nodeValue=n.nodeValue.replace(key,next);}}});}function boot(){refresh(document);var o=new MutationObserver(function(rows){rows.forEach(function(r){if(r.target.nodeType===1)refresh(r.target);});});o.observe(document.body,{childList:true,subtree:true});window.__zonelyControlLabels=o;}if(document.readyState===\'loading\')document.addEventListener(\'DOMContentLoaded\',boot,{once:true});else boot();})();</script>';
}
