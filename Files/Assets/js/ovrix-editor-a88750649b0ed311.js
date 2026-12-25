(function() {
    if (window.__AI_ED_V4__) return;
    window.__AI_ED_V4__ = true;

    var EMOJIS = [
    "😀", "😁", "😂", "🤣", "😃", "😄", "😅", "😆", "😉", "😊", "😋", "😎", "😍", "😘", "🥰", "😗", "😙", "😚",
    "🙂", "🤗", "🤩", "🤔", "🤨", "😐", "😑", "😶", "🙄", "😏", "😣", "😥", "😮", "🤐", "😯", "😪", "😫", "🥱",
    "😴", "😌", "😛", "😜", "😝", "🤤", "😒", "😓", "😔", "😕", "🙃", "🫠", "🫡", "😲", "☹️", "🙁", "😖", "😞",
    "😟", "😤", "😢", "😭", "😦", "😧", "😨", "😩", "🤯", "😬", "😰", "😱", "🥵", "🥶", "😳", "🤪", "😵", "😵‍💫",
    "🥴", "😠", "😡", "🤬", "😷", "🤒", "🤕", "🤢", "🤮", "🤧", "😇", "🥳", "🥺", "🫣", "🫢", "🫡",

    "❤️", "🧡", "💛", "💚", "💙", "💜", "🖤", "🤍", "🤎", "💔", "❣️", "💕", "💞", "💓", "💗", "💖", "💘", "💝",
    "💟", "♥️", "💋", "💯", "💢", "💥", "💫", "💦", "💨", "🕳️", "💬", "🗨️", "🗯️", "💭", "💤",

    "👋", "🤚", "🖐️", "✋", "🖖", "👌", "🤌", "🤏", "✌️", "🤞", "🫰", "🤟", "🤘", "🤙", "👈", "👉", "👆", "🖕",
    "👇", "☝️", "👍", "👎", "✊", "👊", "🤛", "🤜", "👏", "🙌", "🫶", "👐", "🤲", "🤝", "🙏", "✍️", "💅",

    "👶", "🧒", "👦", "👧", "🧑", "👨", "👩", "🧔", "👱", "👴", "👵", "🙍", "🙎", "🙅", "🙆", "💁", "🙋", "🧏",
    "🙇", "🤦", "🤷", "👮", "🕵️", "💂", "🥷", "👷", "🧑‍⚕️", "🧑‍🎓", "🧑‍🏫", "🧑‍⚖️", "🧑‍🌾", "🧑‍🍳", "🧑‍🔧",
    "🧑‍🏭", "🧑‍💼", "🧑‍🔬", "🧑‍💻", "🧑‍🎤", "🧑‍🎨", "🧑‍✈️", "🧑‍🚀", "🧑‍🚒",

    "🐶", "🐱", "🐭", "🐹", "🐰", "🦊", "🐻", "🐼", "🐻‍❄️", "🐨", "🐯", "🦁", "🐮", "🐷", "🐸", "🐵", "🙈", "🙉",
    "🙊", "🐔", "🐧", "🐦", "🐤", "🦆", "🦅", "🦉", "🦇", "🐺", "🐗", "🐴", "🦄", "🐝", "🪲", "🐞", "🦋", "🐌",
    "🐢", "🐍", "🦎", "🦂", "🦀", "🐙", "🦑", "🐠", "🐟", "🐬", "🦈", "🐳", "🐋",

    "🌱", "🌿", "☘️", "🍀", "🎍", "🪴", "🌵", "🌴", "🌳", "🌲", "🌷", "🌸", "🌺", "🌻", "🌼", "🌹", "🥀", "🍁",
    "🍂", "🍃", "🌍", "🌎", "🌏", "🌕", "🌖", "🌗", "🌘", "🌑", "🌒", "🌓", "🌔", "🌙", "⭐", "🌟", "✨", "⚡",
    "☄️", "🔥", "💧", "🌈", "☀️", "🌤️", "⛅", "🌥️", "☁️", "🌦️", "🌧️", "⛈️", "🌩️", "🌨️", "❄️", "☃️", "🌪️",

    "🍎", "🍏", "🍊", "🍋", "🍌", "🍉", "🍇", "🍓", "🫐", "🍒", "🍑", "🥭", "🍍", "🥥", "🥝", "🍅", "🥑", "🍆",
    "🥔", "🥕", "🌽", "🌶️", "🫑", "🥒", "🥬", "🥦", "🧄", "🧅", "🍄", "🥜", "🍞", "🥐", "🥖", "🥨", "🧀", "🥚",
    "🍳", "🧈", "🥞", "🧇", "🥓", "🍗", "🍖", "🌭", "🍔", "🍟", "🍕", "🥪", "🌮", "🌯", "🥗", "🍝", "🍜", "🍣",
    "🍤", "🍩", "🍪", "🎂", "🍰", "🧁", "🍫", "🍬", "🍭", "🍯", "☕", "🍵", "🥤", "🧃", "🍺", "🍻", "🍷", "🥂",

    "⚽", "🏀", "🏈", "⚾", "🎾", "🏐", "🏉", "🥏", "🎱", "🪀", "🏓", "🏸", "🥅", "🥊", "🥋", "🎽", "🛹", "🛼",
    "⛸️", "🥌", "🎿", "⛷️", "🏂", "🏋️", "🤸", "⛹️", "🤾", "🏌️", "🏇", "🧘", "🏄", "🏊", "🚴", "🎯", "🎳", "🎮",
    "🕹️", "🎲", "♟️", "🎨", "🎭", "🎤", "🎧", "🎼", "🎵", "🎶", "🎬", "📷", "📹", "📸",

    "💡", "🔦", "📱", "☎️", "💻", "⌨️", "🖥️", "🖨️", "🖱️", "💾", "💿", "📀", "🧠", "🫀", "🫁", "🦴", "👀", "👓",
    "🕶️", "🥽", "👕", "👗", "👟", "🧢", "🎒", "👜", "💼", "🛍️", "🎁", "📦", "📌", "📍", "📎", "🖊️", "✏️", "📝",
    "📚", "📖", "🗂️", "📅", "📆", "🗓️", "📈", "📉", "📊", "✅", "❌", "⭕", "⚠️", "🚫",

    "🚗", "🚕", "🚙", "🚌", "🚎", "🏎️", "🚓", "🚑", "🚒", "🚐", "🚚", "🚜", "🏍️", "🚲", "✈️", "🛫", "🛬", "🚀",
    "🛸", "⛵", "🚤", "🛥️", "🚢", "⚓", "⛽", "🚧", "🗺️", "🗿", "🗽", "🗼", "🏰", "🏯", "🏟️", "🎡", "🎢", "⛲",
    "🏖️", "🏝️", "🏜️", "🌋", "⛰️", "🏔️", "🛤️", "🌁", "🏙️", "🌃", "🌆", "🌇", "🌉",

    "✔️", "☑️", "✅", "❎", "❌", "➕", "➖", "➗", "✖️", "♾️", "‼️", "⁉️", "❓", "❔", "❕", "❗", "〰️", "©️", "®️", "™️",
    "#️⃣", "*️⃣", "0️⃣", "1️⃣", "2️⃣", "3️⃣", "4️⃣", "5️⃣", "6️⃣", "7️⃣", "8️⃣", "9️⃣", "🔟",

    "🏳️", "🏴", "🏁", "🚩", "🏳️‍🌈", "🏳️‍⚧️", "🇹🇷", "🇺🇸", "🇬🇧", "🇩🇪", "🇫🇷", "🇪🇸", "🇮🇹", "🇯🇵", "🇰🇷", "🇷🇺"
    ];

    var UPLOAD_URL = "/Files/Src/MVC/Http/Endpoints/froalaeditor.php?target=image&action=upload";
    var AI_ENDPOINT = "/Files/Src/MVC/Http/Endpoints/ai.php?action=ask";
    var SPELLCHECK_ENDPOINT = "/Files/Src/MVC/Http/Endpoints/spellcheck.php";
    var KLIPY_ENDPOINT = "/Files/Src/MVC/Http/Endpoints/klipy.php";
    var AI_SESSION_KEY = "ai_sess_" + location.host;

    var FI = {
        bold: "bold",
        italic: "italic",
        underline: "underline",
        strike: "minus",
        alignL: "align-left",
        alignC: "align-center",
        alignR: "align-right",
        ul: "list",
        ol: "hash",
        quote: "message-square",
        hr: "minus",
        emoji: "smile",
        table: "grid",
        undo: "rotate-ccw",
        redo: "rotate-cw",
        clear: "x-circle",
        link: "link-2",
        image: "image",
        video: "video",
        code: "code",
        heading: "type",
        font: "at-sign",
        fontSize: "maximize-2",
        color: "droplet",
        ai: "zap",
        discord: "message-circle",
        klipy: "film",
        spoiler: "eye-off",
        draft: "save",
        bbcode: "terminal",
        fullscreen: "maximize",
        featherIcons: "feather",
        music: "music"
    };

    var I18N = {
        emojiFaces: 'Yüzler',
        emojiHearts: 'Kalpler',
        emojiHands: 'Eller',
        emojiPeople: 'Kişiler',
        emojiAnimals: 'Hayvanlar',
        emojiNature: 'Doğa',
        emojiFood: 'Yiyecek',
        emojiSports: 'Spor',
        emojiObjects: 'Nesneler',
        emojiTravel: 'Ulaşım',
        emojiSymbols: 'Semboller',
        emojiFlags: 'Bayraklar',

        tableSizeChoose: 'Tablo boyutu seçin',
        tableLabel: 'Tablo',

        imgTabUpload: 'Dosya Yükle',
        imgTabUrl: 'URL ile Ekle',
        imgDropHint: 'Sürükle & bırak veya tıkla',
        add: 'Ekle',

        linkUrl: 'URL',
        linkTitle: 'Başlık',
        linkTitlePlaceholder: 'Link başlığı',
        linkNewTab: 'Yeni sekmede aç',

        color: 'Renk',
        text: 'Metin',
        bg: 'Arkaplan',
        customColorSelect: 'Özel renk seç',
        custom: 'Özel',
        colorClear: 'Rengi Kaldır',
        reset: 'Sıfırla',

        videoTabUrl: 'URL',
        videoTabEmbed: 'Gömülü Kod',
        videoTabUpload: 'Yükle',
        videoUrlLabel: 'Video URL (YouTube, Vimeo vb.)',
        videoEmbedLabel: 'Gömülü Kod (iframe / embed)',

        bold: 'Kalın',
        italic: 'İtalik',
        underline: 'Altı Çizili',
        strike: 'Üstü Çizili',
        heading: 'Paragraf / Başlık',
        headingTitle: 'Başlık',
        paragraph: 'Paragraf',
        heading1: 'Başlık 1',
        heading2: 'Başlık 2',
        heading3: 'Başlık 3',
        heading4: 'Başlık 4',
        codeBlock: 'Kod Bloğu',
        fontFamily: 'Font Ailesi',
        fontTitle: 'Font',
        fontSize: 'Yazı Boyutu',
        sizeTitle: 'Boyut',
        align: 'Hizalama',
        alignLeft: 'Sola Yasla',
        alignCenter: 'Ortala',
        alignRight: 'Sağa Yasla',
        alignJustify: 'İki Yana Yasla',
        ul: 'Sırasız Liste',
        ol: 'Sıralı Liste',
        default: 'Varsayılan',
        hr: 'Yatay Çizgi',
        link: 'Bağlantı',
        image: 'Resim',
        video: 'Video',
        html: 'HTML',
        emoji: 'Emoji',
        undo: 'Geri Al',
        redo: 'İleri Al',
        ai: 'Yapay Zeka',
        proofFast: 'Hızlı denetle',
        proofFull: 'Tam denetle',
        proofReady: 'İmla denetimi hazır.',
        proofEmpty: 'Denetlenecek metin bulunamadı.',
        proofFastLoading: 'Hızlı imla denetimi yapılıyor…',
        proofFullLoading: 'Tam imla ve dil bilgisi denetimi yapılıyor…',
        proofApplied: 'Düzeltilen metin editöre uygulandı.',
        proofNoChange: 'Metinde düzeltilecek bir sorun bulunmadı.',
        proofPartial: 'Biçimlendirme korundu; bazı düzeltmeler otomatik uygulanamadı.',

        discord: 'Discord Biçimlendirme',
        discordConvert: 'Discord metnini HTML\'e dönüştür',
        discordBold: '**Kalın**',
        discordItalic: '*İtalik*',
        discordUnderline: '__Altı çizili__',
        discordStrike: '~~Üstü çizili~~',
        discordSpoiler: '||Satır içi spoiler||',
        discordInlineCode: '\`Satır içi kod\`',
        discordCodeBlock: '\`\`\`Kod bloğu\`\`\`',
        discordQuote: '> Alıntı',
        discordMultiQuote: '>>> Çok satırlı alıntı',
        discordHeading1: '# Başlık 1',
        discordHeading2: '## Başlık 2',
        discordHeading3: '### Başlık 3',
        discordSubtext: '-# Alt metin',
        discordBullets: '- Madde listesi',
        discordNumbers: '1. Numaralı liste',
        discordMaskedLink: '[Başlık](bağlantı)',
        klipy: 'GIF',
        klipySearch: 'ara',
        klipyType: 'arayın',
        klipyEmpty: 'GIF bulunamadı.',
        klipyLoading: 'GIF\'ler yükleniyor…',
        klipyDiscover: 'Keşfet',
        klipyFavorites: 'Favoriler',
        klipyNoFavorites: 'Henüz favori GIF eklenmemiş.',
        klipyFavoriteAdd: 'Favorilere ekle',
        klipyFavoriteRemove: 'Favorilerden çıkar',
        spoiler: 'Spoiler',
        spoilerTitle: 'Spoiler buton başlığı',
        spoilerContent: 'Spoiler içeriği',
        spoilerDefault: 'Spoileri görüntüle',
        drafts: 'Taslaklar',
        draftSave: 'Taslağı Şimdi Kaydet',
        draftRestore: 'Kaydedilen taslağı getir',
        draftClear: 'Taslağı Sil',
        draftSaved: 'Taslak kaydedildi.',
        draftRestored: 'Taslak geri yüklendi.',
        draftDeleted: 'Taslak silindi.',
        draftMissing: 'Kaydedilmiş taslak bulunamadı.',
        bbcode: 'BBCode görünümü',
        fullscreen: 'Tam ekran',
        featherIcons: 'Feather ikonları',
        iconSearch: 'İkon ara',
        music: 'Müzik ekle',
        musicUrl: 'Müzik dosyası URL\'si',
        musicTitle: 'Müzik başlığı (isteğe bağlı)',

        invalidResponse: 'Geçersiz yanıt',
        connectionError: 'Bağlantı hatası'    };

    var savedRange = null;

    function saveSelection() {
        try {
            var s = window.getSelection();
            if (s.rangeCount > 0) savedRange = s.getRangeAt(0).cloneRange();
        } catch (e) {}
    }

    function restoreSelection() {
        try {
            if (savedRange) {
                var s = window.getSelection();
                s.removeAllRanges();
                s.addRange(savedRange);
            }
        } catch (e) {}
    }

    function restorePopupHome(pop) {
        if (!pop || !pop.__aiPopupHome) return;
        var home = pop.__aiPopupHome;
        var next = pop.__aiPopupNext;
        pop.classList.remove("ai-ed-global-pop");
        pop.style.removeProperty("left");
        pop.style.removeProperty("top");
        pop.style.removeProperty("right");
        pop.style.removeProperty("bottom");
        pop.style.removeProperty("max-height");
        pop.__aiPopupOpener = null;
        pop.__aiPopupBar = null;
        pop.__aiPopupMode = null;
        if (home && home.isConnected) {
            if (next && next.parentNode === home) home.insertBefore(pop, next);
            else home.appendChild(pop);
        }
    }

    function closeAll(root) {
        var selector = ".ai-ed-dd.show,.ai-ed-emoji-pop.show,.ai-ed-tbl-pop.show,.ai-ed-img-pop.show,.ai-ed-link-pop.show,.ai-ed-color-pop.show,.ai-ed-vid-pop.show,.ai-ed-feature-pop.show";
        var found = [];
        if (root && root.querySelectorAll) {
            Array.prototype.forEach.call(root.querySelectorAll(selector), function(p) {
                found.push(p);
            });
        }
        Array.prototype.forEach.call(document.querySelectorAll(".ai-ed-global-pop.show"), function(p) {
            if (found.indexOf(p) === -1) found.push(p);
        });
        found.forEach(function(p) {
            p.classList.remove("show");
            restorePopupHome(p);
        });
    }

    function insertHtml(ed, html) {
        try {
            ed.events.focus(true);
            ed.html.insert(html, true);
        } catch (e) {}
    }

    function portalPopup(pop) {
        if (!pop) return;
        if (!pop.__aiPopupHome) {
            pop.__aiPopupHome = pop.parentNode;
            pop.__aiPopupNext = pop.nextSibling;
            pop.addEventListener("click", function(ev) {
                ev.stopPropagation();
            });
            pop.addEventListener("mousedown", function(ev) {
                ev.stopPropagation();
            });
        }
        if (pop.parentNode !== document.body) document.body.appendChild(pop);
        pop.classList.add("ai-ed-global-pop");
    }

    function placePopup(pop, bar, opener, mode) {
        if (!pop || !bar || !opener || !opener.isConnected) return;

        portalPopup(pop);
        pop.__aiPopupOpener = opener;
        pop.__aiPopupBar = bar;
        pop.__aiPopupMode = mode || "center";

        var margin = 8;
        var gap = 8;
        var openerRect = opener.getBoundingClientRect();
        var viewportWidth = window.innerWidth || document.documentElement.clientWidth || 0;
        var viewportHeight = window.innerHeight || document.documentElement.clientHeight || 0;
        var popRect = pop.getBoundingClientRect();
        var popWidth = Math.min(popRect.width || pop.offsetWidth || 260, viewportWidth - (margin * 2));
        var popHeight = Math.min(popRect.height || pop.offsetHeight || 180, viewportHeight - (margin * 2));
        var left;

        if (mode === "right") left = openerRect.right - popWidth;
        else if (mode === "left") left = openerRect.left;
        else left = openerRect.left + (openerRect.width / 2) - (popWidth / 2);

        left = Math.max(margin, Math.min(viewportWidth - margin - popWidth, left));

        var spaceAbove = openerRect.top - margin;
        var spaceBelow = viewportHeight - openerRect.bottom - margin;
        var openAbove = spaceAbove >= Math.min(popHeight, 220) || spaceAbove >= spaceBelow;
        var top = openAbove ? openerRect.top - popHeight - gap : openerRect.bottom + gap;

        if (top < margin) top = margin;
        if (top + popHeight > viewportHeight - margin) top = Math.max(margin, viewportHeight - margin - popHeight);

        pop.style.setProperty("left", Math.round(left) + "px", "important");
        pop.style.setProperty("top", Math.round(top) + "px", "important");
        pop.style.setProperty("right", "auto", "important");
        pop.style.setProperty("bottom", "auto", "important");
        pop.style.setProperty("max-height", Math.max(120, viewportHeight - (margin * 2)) + "px", "important");
    }

    function repositionOpenPopups() {
        Array.prototype.forEach.call(document.querySelectorAll(".ai-ed-global-pop.show"), function(pop) {
            if (pop.__aiPopupOpener && pop.__aiPopupOpener.isConnected) {
                placePopup(pop, pop.__aiPopupBar, pop.__aiPopupOpener, pop.__aiPopupMode);
            }
        });
    }

    if (!window.__AI_ED_POPUP_REPOSITION_V4__) {
        window.__AI_ED_POPUP_REPOSITION_V4__ = true;
        var aiPopupFrame = 0;
        var queuePopupReposition = function() {
            if (aiPopupFrame) cancelAnimationFrame(aiPopupFrame);
            aiPopupFrame = requestAnimationFrame(function() {
                aiPopupFrame = 0;
                repositionOpenPopups();
            });
        };
        window.addEventListener("resize", queuePopupReposition, {
            passive: true
        });
        document.addEventListener("scroll", queuePopupReposition, true);
    }

    if (!window.__AI_ED_OUTSIDE_POPUP_CLOSE_V5__) {
        window.__AI_ED_OUTSIDE_POPUP_CLOSE_V5__ = true;
        document.addEventListener("pointerdown", function(ev) {
            var openPops = document.querySelectorAll(".ai-ed-global-pop.show");
            if (!openPops.length) return;

            for (var i = 0; i < openPops.length; i++) {
                var currentPop = openPops[i];
                var currentOpener = currentPop.__aiPopupOpener;
                if (currentPop.contains(ev.target)) return;
                if (currentOpener && currentOpener.contains && currentOpener.contains(ev.target)) return;
            }

            closeAll(document);
        }, true);
    }

    function mkBtn(featherName, cmd, tip, hasDD) {
        var b = document.createElement("button");
        b.type = "button";
        b.className = "ai-ed-b";
        b.setAttribute("data-cmd", cmd);
        if (tip) {
            b.setAttribute("data-tip", tip);
            b.setAttribute("aria-label", tip);
        }
        if (hasDD) b.setAttribute("data-has-dd", "1");
        b.innerHTML = '<i data-feather="' + featherName + '" data-developer-action-icon aria-hidden="true"></i>';
        return b;
    }

    function mkSep() {
        var d = document.createElement("div");
        d.className = "ai-ed-sep";
        return d;
    }

    function mkDropdown(bar, opener, items, onPick) {
        var dd = document.createElement("div");
        dd.className = "ai-ed-dd";

        items.forEach(function(it) {
            if (it.title) {
                var t = document.createElement("div");
                t.className = "ai-ed-dd-title";
                t.textContent = it.title;
                dd.appendChild(t);
                return;
            }
            var b = document.createElement("button");
            b.type = "button";
            b.className = "ai-ed-dd-item";
            b.textContent = it.label;
            b.setAttribute("data-val", it.value);
            b.addEventListener("click", function() {
                onPick(it.value);
                dd.classList.remove("show");
            });
            dd.appendChild(b);
        });

        bar.appendChild(dd);

        opener.addEventListener("click", function(ev) {
            ev.stopPropagation();
            var wasOpen = dd.classList.contains("show");
            closeAll(bar.closest(".ai-ed-shell") || bar);
            if (!wasOpen) {
                dd.classList.add("show");
                placePopup(dd, bar, opener, "center");
            }
        });

        return dd;
    }

    var EMOJI_CATS = [{
        icon: "😀",
        name: I18N.emojiFaces,
        start: 0,
        end: 86
    },
    {
        icon: "\u2764\ufe0f",
        name: I18N.emojiHearts,
        start: 86,
        end: 119
    },
    {
        icon: "\ud83d\udc4b",
        name: I18N.emojiHands,
        start: 119,
        end: 154
    },
    {
        icon: "\ud83d\udc68",
        name: I18N.emojiPeople,
        start: 154,
        end: 189
    },
    {
        icon: "\ud83d\udc36",
        name: I18N.emojiAnimals,
        start: 189,
        end: 242
    },
    {
        icon: "\ud83c\udf31",
        name: I18N.emojiNature,
        start: 242,
        end: 293
    },
    {
        icon: "\ud83c\udf4e",
        name: I18N.emojiFood,
        start: 293,
        end: 357
    },
    {
        icon: "\u26bd",
        name: I18N.emojiSports,
        start: 357,
        end: 399
    },
    {
        icon: "\ud83d\udca1",
        name: I18N.emojiObjects,
        start: 399,
        end: 453
    },
    {
        icon: "\ud83d\ude97",
        name: I18N.emojiTravel,
        start: 453,
        end: 505
    },
    {
        icon: "\u2714\ufe0f",
        name: I18N.emojiSymbols,
        start: 505,
        end: 538
    },
    {
        icon: "\ud83c\udff3\ufe0f",
        name: I18N.emojiFlags,
        start: 538,
        end: EMOJIS.length
    }
    ];

    function mkEmojiPop(bar, ed, opener) {
        var pop = document.createElement("div");
        pop.className = "ai-ed-emoji-pop";

        var tabBar = document.createElement("div");
        tabBar.className = "ai-ed-emoji-tabs";

        var scrollWrap = document.createElement("div");
        scrollWrap.className = "ai-ed-emoji-scroll";

        var grid = document.createElement("div");
        grid.className = "ai-ed-emoji-grid";
        scrollWrap.appendChild(grid);

        function renderCat(catIdx) {
            grid.innerHTML = "";
            var cat = EMOJI_CATS[catIdx];
            var slice = EMOJIS.slice(cat.start, cat.end);
            slice.forEach(function(em) {
                var b = document.createElement("button");
                b.type = "button";
                b.className = "ai-ed-emoji-btn";
                b.textContent = em;
                b.addEventListener("click", function() {
                    insertHtml(ed, em);
                    pop.classList.remove("show");
                });
                grid.appendChild(b);
            });
            scrollWrap.scrollTop = 0;
            tabBar.querySelectorAll(".ai-ed-emoji-tab").forEach(function(t, i) {
                t.classList.toggle("active", i === catIdx);
            });
        }

        EMOJI_CATS.forEach(function(cat, idx) {
            var tab = document.createElement("button");
            tab.type = "button";
            tab.className = "ai-ed-emoji-tab" + (idx === 0 ? " active" : "");
            tab.textContent = cat.icon;
            tab.setAttribute("data-tip", cat.name);
            tab.addEventListener("click", function(e) {
                e.stopPropagation();
                renderCat(idx);
            });
            tabBar.appendChild(tab);
        });

        pop.appendChild(tabBar);
        pop.appendChild(scrollWrap);
        bar.appendChild(pop);

        renderCat(0);

        opener.addEventListener("click", function(ev) {
            ev.stopPropagation();
            var wasOpen = pop.classList.contains("show");
            closeAll(bar.closest(".ai-ed-shell") || bar);
            if (!wasOpen) {
                pop.classList.add("show");
                placePopup(pop, bar, opener, "center");
                requestAnimationFrame(function() {
                    if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
                });
            }
        });
    }

    function mkTablePop(bar, ed, opener) {
        var MAX_R = 10,
        MAX_C = 10;
        var pop = document.createElement("div");
        pop.className = "ai-ed-tbl-pop";

        var label = document.createElement("div");
        label.className = "ai-ed-tbl-label";
        label.textContent = I18N.tableSizeChoose;

        var grid = document.createElement("div");
        grid.className = "ai-ed-tbl-grid";

        var cells = [];
        for (var r = 0; r < MAX_R; r++) {
            for (var c = 0; c < MAX_C; c++) {
                var cell = document.createElement("div");
                cell.className = "ai-ed-tbl-cell";
                cell.setAttribute("data-r", r);
                cell.setAttribute("data-c", c);
                cells.push(cell);
                grid.appendChild(cell);
            }
        }

        function highlight(hr, hc) {
            cells.forEach(function(cl) {
                var cr = parseInt(cl.getAttribute("data-r"));
                var cc = parseInt(cl.getAttribute("data-c"));
                cl.classList.toggle("hl", cr <= hr && cc <= hc);
            });
            label.textContent = (hr + 1) + " × " + (hc + 1) + " " + I18N.tableLabel;
        }

        grid.addEventListener("mouseover", function(ev) {
            var t = ev.target;
            if (!t.classList.contains("ai-ed-tbl-cell")) return;
            highlight(parseInt(t.getAttribute("data-r")), parseInt(t.getAttribute("data-c")));
        });

        grid.addEventListener("click", function(ev) {
            var t = ev.target;
            if (!t.classList.contains("ai-ed-tbl-cell")) return;
            var rows = parseInt(t.getAttribute("data-r")) + 1;
            var cols = parseInt(t.getAttribute("data-c")) + 1;

            try {
                ed.events.focus(true);
            } catch (e) {}
            try {
                if (ed.table && ed.table.insert) {
                    ed.table.insert(rows, cols);
                } else {
                    var h = '<table><tbody>';
                    for (var r = 0; r < rows; r++) {
                        h += '<tr>';
                        for (var c = 0; c < cols; c++) h += '<td>&nbsp;</td>';
                        h += '</tr>';
                    }
                    h += '</tbody></table><p><br></p>';
                    insertHtml(ed, h);
                }
            } catch (e) {}

            pop.classList.remove("show");
            label.textContent = I18N.tableSizeChoose;
            cells.forEach(function(cl) {
                cl.classList.remove("hl");
            });
        });

        grid.addEventListener("mouseleave", function() {
            cells.forEach(function(cl) {
                cl.classList.remove("hl");
            });
            label.textContent = I18N.tableSizeChoose;
        });

        pop.appendChild(label);
        pop.appendChild(grid);
        bar.appendChild(pop);

        opener.addEventListener("click", function(ev) {
            ev.stopPropagation();
            var wasOpen = pop.classList.contains("show");
            closeAll(bar.closest(".ai-ed-shell") || bar);
            if (!wasOpen) {
                pop.classList.add("show");
                placePopup(pop, bar, opener, "center");
                requestAnimationFrame(function() {
                    if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
                });
            }
        });
    }

    function mkImagePop(bar, shell, ed, opener) {
        var pop = document.createElement("div");
        pop.className = "ai-ed-img-pop";
        pop.innerHTML =
        '<div class="ai-ed-img-tabs">' +
        '<button type="button" class="ai-ed-img-tab active" data-tab="upload">' + I18N.imgTabUpload + '</button>' +
        '<button type="button" class="ai-ed-img-tab" data-tab="url">' + I18N.imgTabUrl + '</button>' +
        '</div>' +
        '<div class="ai-ed-img-panel active" data-panel="upload">' +
        '<div class="ai-ed-img-drop"><input type="file" accept="image/*" multiple>' + I18N.imgDropHint + '</div>' +
        '</div>' +
        '<div class="ai-ed-img-panel" data-panel="url">' +
        '<div class="ai-ed-img-url-row"><input type="text" class="ai-ed-img-url-input" placeholder="https://..."><button type="button" class="ai-ed-img-url-btn">' + I18N.add + '</button></div>' +
        '</div>' +
        '<div class="ai-ed-img-progress"><div class="ai-ed-img-progress-bar"></div></div>';
        bar.appendChild(pop);

        pop.querySelectorAll(".ai-ed-img-tab").forEach(function(tab) {
            tab.addEventListener("click", function() {
                pop.querySelectorAll(".ai-ed-img-tab").forEach(function(t) {
                    t.classList.remove("active");
                });
                pop.querySelectorAll(".ai-ed-img-panel").forEach(function(p) {
                    p.classList.remove("active");
                });
                tab.classList.add("active");
                pop.querySelector('[data-panel="' + tab.getAttribute("data-tab") + '"]').classList.add("active");
            });
        });

        var progWrap = pop.querySelector(".ai-ed-img-progress");
        var progBar = pop.querySelector(".ai-ed-img-progress-bar");
        var fileInput = pop.querySelector('input[type="file"]');
        var dropZone = pop.querySelector(".ai-ed-img-drop");

        function uploadFile(file) {
            var fd = new FormData();
            fd.append("file", file);
            var xhr = new XMLHttpRequest();

            var uid = "ai_up_" + Date.now() + "_" + Math.random().toString(36).substr(2, 5);
            var reader = new FileReader();
            reader.onload = function(ev) {
                try {
                    ed.events.focus(true);
                } catch (e) {}
                insertHtml(ed,
                '<span id="' + uid + '" class="ai-ed-upload-wrap" contenteditable="false">' +
                '<img src="' + ev.target.result + '">' +
                '<span class="ai-ed-upload-overlay">' +
                '<span class="ai-ed-upload-spinner"></span>' +
                '<span class="ai-ed-upload-pct">0%</span>' +
                '</span>' +
                '<span class="ai-ed-upload-bar" style="width:0%"></span>' +
                '</span>'
                );
            };
            reader.readAsDataURL(file);

            progWrap.classList.add("active");
            progBar.style.width = "0%";
            xhr.upload.addEventListener("progress", function(e) {
                if (e.lengthComputable) {
                    var pct = Math.round(e.loaded / e.total * 100);
                    progBar.style.width = pct + "%";
                    try {
                        var wrap = ed.$el.get(0).querySelector("#" + uid);
                        if (wrap) {
                            var pctEl = wrap.querySelector(".ai-ed-upload-pct");
                            var barEl = wrap.querySelector(".ai-ed-upload-bar");
                            if (pctEl) pctEl.textContent = pct + "%";
                            if (barEl) barEl.style.width = pct + "%";
                        }
                    } catch (e) {}
                }
            });
            xhr.addEventListener("load", function() {
                progBar.style.width = "100%";
                setTimeout(function() {
                    progWrap.classList.remove("active");
                    progBar.style.width = "0%";
                }, 600);
                try {
                    var res = JSON.parse(xhr.responseText);
                    var url = res.link || res.url || res.src || "";
                    try {
                        var wrap = ed.$el.get(0).querySelector("#" + uid);
                        if (wrap) {
                            var img = document.createElement("img");
                            img.src = url;
                            img.style.maxWidth = "100%";
                            wrap.parentNode.replaceChild(img, wrap);
                        } else if (url) {
                            try {
                                ed.events.focus(true);
                            } catch (e) {}
                            insertHtml(ed, '<img src="' + url + '" style="max-width:100%;" />');
                        }
                    } catch (e) {
                        if (url) {
                            try {
                                ed.events.focus(true);
                            } catch (e) {}
                            insertHtml(ed, '<img src="' + url + '" style="max-width:100%;" />');
                        }
                    }
                } catch (e) {}
                pop.classList.remove("show");
            });
            xhr.addEventListener("error", function() {
                progWrap.classList.remove("active");
                try {
                    var wrap = ed.$el.get(0).querySelector("#" + uid);
                    if (wrap) wrap.remove();
                } catch (e) {}
            });
            xhr.open("POST", UPLOAD_URL, true);
            xhr.send(fd);
        }

        fileInput.addEventListener("change", function() {
            for (var i = 0; i < fileInput.files.length; i++) uploadFile(fileInput.files[i]);
            fileInput.value = "";
        });
        dropZone.addEventListener("dragover", function(e) {
            e.preventDefault();
            dropZone.classList.add("drag-over");
        });
        dropZone.addEventListener("dragleave", function() {
            dropZone.classList.remove("drag-over");
        });
        dropZone.addEventListener("drop", function(e) {
            e.preventDefault();
            dropZone.classList.remove("drag-over");
            for (var i = 0; i < e.dataTransfer.files.length; i++)
            if (e.dataTransfer.files[i].type.indexOf("image") === 0) uploadFile(e.dataTransfer.files[i]);
        });

        pop.querySelector(".ai-ed-img-url-btn").addEventListener("click", function() {
            var inp = pop.querySelector(".ai-ed-img-url-input"),
            url = inp.value.trim();
            if (!url) return;
            try {
                ed.events.focus(true);
            } catch (e) {}
            insertHtml(ed, '<img src="' + url + '" style="max-width:100%;" />');
            inp.value = "";
            pop.classList.remove("show");
        });

        try {
            var edEl = ed.$el.get(0);
            edEl.addEventListener("dragover", function(e) {
                e.preventDefault();
                shell.classList.add("drag-active");
            });
            edEl.addEventListener("dragleave", function() {
                shell.classList.remove("drag-active");
            });
            edEl.addEventListener("drop", function(e) {
                e.preventDefault();
                e.stopPropagation();
                shell.classList.remove("drag-active");
                for (var i = 0; i < e.dataTransfer.files.length; i++)
                if (e.dataTransfer.files[i].type.indexOf("image") === 0) uploadFile(e.dataTransfer.files[i]);
            });
        } catch (e) {}

        opener.addEventListener("click", function(ev) {
            ev.stopPropagation();
            var was = pop.classList.contains("show");
            closeAll(bar.closest(".ai-ed-shell") || bar);
            if (!was) {
                pop.classList.add("show");
                placePopup(pop, bar, opener, "center");
                requestAnimationFrame(function() {
                    if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
                });
            }
        });
    }

    function mkLinkPop(bar, shell, ed, opener) {
        var pop = document.createElement("div");
        pop.className = "ai-ed-link-pop";
        pop.innerHTML =
        '<label>' + I18N.linkUrl + '</label>' +
        '<input type="text" class="ai-ed-link-url" placeholder="https://...">' +
        '<label>' + I18N.linkTitle + '</label>' +
        '<input type="text" class="ai-ed-link-text" placeholder="' + I18N.linkTitlePlaceholder + '">' +
        '<label style="display:flex;align-items:center;gap:6px;margin-top:10px;cursor:pointer;font-size:12px;color:var(--bs-body-color)">' +
        '<input type="checkbox" class="ai-ed-link-blank" checked style="accent-color:var(--ed-accent)"> ' + I18N.linkNewTab + '</label>' +
        '<button type="button" class="ai-ed-link-submit">' + I18N.add + '</button>';
        bar.appendChild(pop);

        pop.querySelector(".ai-ed-link-submit").addEventListener("click", function() {
            var url = pop.querySelector(".ai-ed-link-url").value.trim();
            if (!url) return;
            var text = pop.querySelector(".ai-ed-link-text").value.trim() || url;
            var blank = pop.querySelector(".ai-ed-link-blank").checked;
            var attrs = blank ? {
                target: "_blank"
            } : {};
            restoreSelection();
            try {
                ed.events.focus(true);
            } catch (e) {}
            try {
                if (ed.link && ed.link.insert) ed.link.insert(url, text, attrs);
                else insertHtml(ed, '<a href="' + url + '"' + (blank ? ' target="_blank"' : '') + '>' + text + '</a>');
            } catch (e) {}
            pop.querySelector(".ai-ed-link-url").value = "";
            pop.querySelector(".ai-ed-link-text").value = "";
            pop.classList.remove("show");
        });

        pop.querySelectorAll('input[type="text"]').forEach(function(inp) {
            inp.addEventListener("keydown", function(e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    pop.querySelector(".ai-ed-link-submit").click();
                }
            });
        });

        pop.addEventListener("click", function(e) {
            e.stopPropagation();
        });

        opener.addEventListener("click", function(ev) {
            ev.stopPropagation();
            saveSelection();
            var was = pop.classList.contains("show");
            closeAll(bar.closest(".ai-ed-shell") || bar);
            if (!was) {
                pop.classList.add("show");
                placePopup(pop, bar, opener, "center");
                requestAnimationFrame(function() {
                    if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
                });
                setTimeout(function() {
                    pop.querySelector(".ai-ed-link-url").focus();
                }, 50);
            }
        });
    }

    var COLOR_PALETTE = [
    "#ff6b6b", "#ee5a24", "#f9ca24", "#6ab04c", "#58a6ff", "#be2edd",
    "#ff9ff3", "#feca57", "#48dbfb", "#1dd1a1", "#c8d6e5", "#ffffff",
    "#636e72", "#2d3436", "#d63031", "#e17055", "#00b894", "#0984e3"
    ];

    function mkColorPop(bar, ed) {
        var currentColor = "#58a6ff";
        var colorMode = "text";
        var wrap = document.createElement("div");
        wrap.className = "ai-ed-color-wrap";
        var btn = mkBtn(FI.color, "textColor", I18N.color, true);
        var swatch = document.createElement("div");
        swatch.className = "ai-ed-color-swatch";
        swatch.style.background = currentColor;
        wrap.appendChild(btn);
        wrap.appendChild(swatch);
        bar.appendChild(wrap);

        var pop = document.createElement("div");
        pop.className = "ai-ed-color-pop";

        var tabs = document.createElement("div");
        tabs.className = "ai-ed-img-tabs";
        tabs.style.marginBottom = "8px";
        var tabText = document.createElement("button");
        tabText.type = "button";
        tabText.className = "ai-ed-img-tab active";
        tabText.textContent = I18N.text;
        var tabBg = document.createElement("button");
        tabBg.type = "button";
        tabBg.className = "ai-ed-img-tab";
        tabBg.textContent = I18N.bg;
        tabs.appendChild(tabText);
        tabs.appendChild(tabBg);
        pop.appendChild(tabs);
        tabText.addEventListener("click", function(e) {
            e.preventDefault();
            e.stopPropagation();
            colorMode = "text";
            tabText.classList.add("active");
            tabBg.classList.remove("active");
        });
        tabBg.addEventListener("click", function(e) {
            e.preventDefault();
            e.stopPropagation();
            colorMode = "bg";
            tabBg.classList.add("active");
            tabText.classList.remove("active");
        });

        var body = document.createElement("div");
        body.className = "ai-ed-color-pop-body";
        var grid = document.createElement("div");
        grid.className = "ai-ed-color-grid";
        var right = document.createElement("div");
        right.className = "ai-ed-color-right";

        var cells = [];
        COLOR_PALETTE.forEach(function(c) {
            var cell = document.createElement("div");
            cell.className = "ai-ed-color-cell";
            cell.style.background = c;
            cell.setAttribute("data-color", c);
            if (c === currentColor) cell.classList.add("active");
            cell.addEventListener("mousedown", function(e) {
                e.preventDefault();
                e.stopPropagation();
            });
            cell.addEventListener("click", function(e) {
                e.preventDefault();
                e.stopPropagation();
                applyColor(c);
                cells.forEach(function(cl) {
                    cl.classList.remove("active");
                });
                cell.classList.add("active");
            });
            cells.push(cell);
            grid.appendChild(cell);
        });

        var preview = document.createElement("div");
        preview.className = "ai-ed-color-preview";
        preview.style.background = currentColor;
        preview.title = I18N.customColorSelect;
        var label = document.createElement("div");
        label.className = "ai-ed-color-label";
        label.textContent = I18N.custom;

        var inp = document.createElement("input");
        inp.type = "text";
        inp.className = "ai-ed-color-input coloris";
        inp.value = currentColor;
        inp.id = "ai-ed-clr-" + Date.now() + "_" + Math.floor(Math.random() * 1000);
        wrap.appendChild(inp);

        function initEditorColoris() {
            if (!window.Coloris) return;
            if (typeof Coloris.setInstance === 'function') {
                Coloris.setInstance("#" + inp.id, {
                    theme: 'pill',
                    themeMode: 'dark',
                    wrap: false,
                    margin: 6,
                    formatToggle: true,
                    selectInput: true,
                    clearButton: true,
                    clearLabel: I18N.reset,
                    swatches: ['#264653', '#2a9d8f', '#e9c46a', '#f4a261', '#e76f51', '#d62828', '#023e8a', '#0077b6', '#0096c7', '#00b4d8', '#48cae4']
                });
            } else {
                Coloris({
                    el: '#' + inp.id,
                    theme: 'pill',
                    themeMode: 'dark',
                    wrap: false,
                    margin: 6,
                    formatToggle: true,
                    selectInput: true,
                    clearButton: true,
                    clearLabel: I18N.reset
                });
            }
        }

        setTimeout(initEditorColoris, 200);

        inp.addEventListener("input", function() {
            applyColor(inp.value);
            cells.forEach(function(cl) {
                cl.classList.remove("active");
            });
        });
        inp.addEventListener("change", function() {
            applyColor(inp.value);
            cells.forEach(function(cl) {
                cl.classList.remove("active");
            });
        });

        preview.addEventListener("mousedown", function(e) {
            e.preventDefault();
            e.stopPropagation();
        });
        preview.addEventListener("click", function(ev) {
            ev.preventDefault();
            ev.stopPropagation();
            saveSelection();
            initEditorColoris();
            setTimeout(function() {
                inp.click();
            }, 50);
        });

        right.appendChild(preview);
        right.appendChild(label);
        body.appendChild(grid);
        body.appendChild(right);
        pop.appendChild(body);

        var erase = document.createElement("button");
        erase.type = "button";
        erase.className = "ai-ed-color-erase";
        erase.innerHTML = '<i data-feather="x" style="width:12px;height:12px;"></i> ' + I18N.colorClear;
        erase.addEventListener("mousedown", function(e) {
            e.preventDefault();
        });
        erase.addEventListener("click", function() {
            restoreSelection();
            try {
                ed.events.focus(true);
                document.execCommand("removeFormat", false, null);
                document.execCommand("hiliteColor", false, "transparent");
            } catch (e) {}
            pop.classList.remove("show");
        });
        pop.appendChild(erase);

        pop.addEventListener("mousedown", function(e) {
            if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'BUTTON') {
                e.preventDefault();
            }
        });
        pop.addEventListener("click", function(e) {
            e.stopPropagation();
        });
        bar.appendChild(pop);

        function applyColor(color) {
            currentColor = color;
            swatch.style.background = color;
            preview.style.background = color;
            inp.value = color;
            restoreSelection();
            try {
                ed.events.focus(true);
            } catch (e) {}
            try {
                var sel = window.getSelection();
                if (!sel || sel.rangeCount === 0) {
                    restoreSelection();
                }
                if (colorMode === "bg") {
                    document.execCommand("hiliteColor", false, color);
                } else {
                    document.execCommand("foreColor", false, color);
                }
            } catch (e) {}
            saveSelection();
        }

        btn.addEventListener("click", function(ev) {
            ev.stopPropagation();
            saveSelection();
            var was = pop.classList.contains("show");
            closeAll(bar.closest(".ai-ed-shell") || bar);
            if (!was) {
                pop.classList.add("show");
                placePopup(pop, bar, btn, "center");
                if (window.feather) try {
                    feather.replace({
                        width: 12,
                        height: 12
                    });
                } catch (e) {}
            }
        });
        return wrap;
    }

    function mkVideoPop(bar, shell, ed, opener) {
        var pop = document.createElement("div");
        pop.className = "ai-ed-vid-pop";
        pop.innerHTML =
        '<div class="ai-ed-img-tabs">' +
        '<button type="button" class="ai-ed-img-tab active" data-tab="vurl">' + I18N.videoTabUrl + '</button>' +
        '<button type="button" class="ai-ed-img-tab" data-tab="vembed">' + I18N.videoTabEmbed + '</button>' +
        '<button type="button" class="ai-ed-img-tab" data-tab="vupload">' + I18N.videoTabUpload + '</button>' +
        '</div>' +
        '<div class="ai-ed-img-panel active" data-panel="vurl">' +
        '<label>' + I18N.videoUrlLabel + '</label>' +
        '<input type="text" class="ai-ed-vid-url" placeholder="https://www.youtube.com/watch?v=...">' +
        '<button type="button" class="ai-ed-vid-submit" style="margin-top:8px;width:100%;height:34px;border:none;border-radius:8px;background:var(--bs-primary-bg-subtle);color:var(--bs-primary-text-emphasis);font-size:12px;font-weight:600;cursor:pointer">' + I18N.add + '</button>' +
        '</div>' +
        '<div class="ai-ed-img-panel" data-panel="vembed">' +
        '<label>' + I18N.videoEmbedLabel + '</label>' +
        '<textarea class="ai-ed-vid-embed" placeholder="<iframe src=...></iframe>" style="width:100%;min-height:80px;border:1px solid var(--bs-border-color);border-radius:8px;background:var(--bs-body-bg);color:var(--bs-body-color);font-size:12px;padding:8px;resize:none;outline:none;box-sizing:border-box"></textarea>' +
        '<button type="button" class="ai-ed-vid-embed-btn" style="margin-top:8px;width:100%;height:34px;border:none;border-radius:8px;background:var(--bs-primary-bg-subtle);color:var(--bs-primary-text-emphasis);font-size:12px;font-weight:600;cursor:pointer">' + I18N.add + '</button>' +
        '</div>' +
        '<div class="ai-ed-img-panel" data-panel="vupload">' +
        '<div class="ai-ed-img-drop"><input type="file" accept="video/*">' + I18N.imgDropHint + '</div>' +
        '<div class="ai-ed-img-progress"><div class="ai-ed-img-progress-bar"></div></div>' +
        '</div>';
        bar.appendChild(pop);

        pop.querySelectorAll(".ai-ed-img-tab").forEach(function(tab) {
            tab.addEventListener("click", function() {
                pop.querySelectorAll(".ai-ed-img-tab").forEach(function(t) {
                    t.classList.remove("active");
                });
                pop.querySelectorAll(".ai-ed-img-panel").forEach(function(p) {
                    p.classList.remove("active");
                });
                tab.classList.add("active");
                pop.querySelector('[data-panel="' + tab.getAttribute("data-tab") + '"]').classList.add("active");
            });
        });

        pop.querySelector(".ai-ed-vid-submit").addEventListener("click", function() {
            var url = pop.querySelector(".ai-ed-vid-url").value.trim();
            if (!url) return;
            try {
                ed.events.focus(true);
            } catch (e) {}
            var m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w-]+)/);
            var vm = url.match(/vimeo\.com\/(\d+)/);
            if (m) insertHtml(ed, '<iframe src="https://www.youtube.com/embed/' + m[1] + '" frameborder="0" allowfullscreen style="width:100%;height:400px"></iframe>');
            else if (vm) insertHtml(ed, '<iframe src="https://player.vimeo.com/video/' + vm[1] + '" frameborder="0" allowfullscreen style="width:100%;height:400px"></iframe>');
            else {
                try {
                    if (ed.video && ed.video.insertByURL) ed.video.insertByURL(url);
                    else insertHtml(ed, '<iframe src="' + url + '" frameborder="0" allowfullscreen style="width:100%;height:400px"></iframe>');
                } catch (e) {}
            }
            pop.querySelector(".ai-ed-vid-url").value = "";
            pop.classList.remove("show");
        });

        pop.querySelector(".ai-ed-vid-embed-btn").addEventListener("click", function() {
            var code = pop.querySelector(".ai-ed-vid-embed").value.trim();
            if (!code) return;
            try {
                ed.events.focus(true);
            } catch (e) {}
            insertHtml(ed, code);
            pop.querySelector(".ai-ed-vid-embed").value = "";
            pop.classList.remove("show");
        });

        var vFileInput = pop.querySelector('[data-panel="vupload"] input[type="file"]');
        var vProgWrap = pop.querySelector('[data-panel="vupload"] .ai-ed-img-progress');
        var vProgBar = pop.querySelector('[data-panel="vupload"] .ai-ed-img-progress-bar');
        if (vFileInput) {
            vFileInput.addEventListener("change", function() {
                if (!vFileInput.files.length) return;
                var fd = new FormData();
                fd.append("file", vFileInput.files[0]);
                var xhr = new XMLHttpRequest();
                if (vProgWrap) {
                    vProgWrap.classList.add("active");
                    vProgBar.style.width = "0%";
                }
                xhr.upload.addEventListener("progress", function(e) {
                    if (e.lengthComputable && vProgBar) vProgBar.style.width = Math.round(e.loaded / e.total * 100) + "%";
                });
                xhr.addEventListener("load", function() {
                    if (vProgWrap) {
                        vProgBar.style.width = "100%";
                        setTimeout(function() {
                            vProgWrap.classList.remove("active");
                        }, 600);
                    }
                    try {
                        var res = JSON.parse(xhr.responseText);
                        var url = res.link || res.url || res.src || "";
                        if (url) {
                            try {
                                ed.events.focus(true);
                            } catch (e) {}
                            insertHtml(ed, '<video src="' + url + '" controls style="max-width:100%"></video>');
                        }
                    } catch (e) {}
                    pop.classList.remove("show");
                });
                xhr.addEventListener("error", function() {
                    if (vProgWrap) vProgWrap.classList.remove("active");
                });
                xhr.open("POST", UPLOAD_URL.replace("image", "video"), true);
                xhr.send(fd);
                vFileInput.value = "";
            });
        }

        pop.querySelectorAll('input[type="text"]').forEach(function(i) {
            i.addEventListener("keydown", function(e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    pop.querySelector(".ai-ed-vid-submit").click();
                }
            });
        });
        pop.addEventListener("click", function(e) {
            e.stopPropagation();
        });

        opener.addEventListener("click", function(ev) {
            ev.stopPropagation();
            var was = pop.classList.contains("show");
            closeAll(bar.closest(".ai-ed-shell") || bar);
            if (!was) {
                pop.classList.add("show");
                placePopup(pop, bar, opener, "center");
                requestAnimationFrame(function() {
                    if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
                });
                setTimeout(function() {
                    try {
                        pop.querySelector(".ai-ed-vid-url").focus();
                    } catch (e) {}
                }, 50);
            }
        });
    }

    function refreshBtns(shell, ed) {
        if (!ed.$el?.[0]?.contains(document.activeElement) || shell.__formatFrame) return;
        shell.__formatFrame = requestAnimationFrame(function() {
            shell.__formatFrame = 0;
            if (!shell.isConnected || !ed.$el[0].contains(document.activeElement)) return;
            for (const command of ["bold", "italic", "underline", "strikeThrough"]) {
                const button = shell.querySelector('[data-cmd="' + (command === "strikeThrough" ? "strike" : command) + '"]');
                button?.classList.toggle("is-on", document.queryCommandState(command));
            }
        });
    }

    function proofEscapeHtml(value) {
        return String(value == null ? "" : value).replace(/[&<>"']/g, function(ch) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        } [ch];
    });
}

function proofPlainToHtml(text, inlineMode) {
    var safe = proofEscapeHtml(String(text == null ? "" : text))
    .replace(/\r\n?/g, "\n");

    if (inlineMode) {
        return safe.replace(/\n/g, "<br>");
    }

    return safe
    .split(/\n{2,}/)
    .map(function(block) {
        return "<p>" + block.replace(/\n/g, "<br>") + "</p>";
    })
    .join("");
}

function proofHtmlToText(html) {
    var root = document.createElement("div");
    root.innerHTML = String(html || "");

    root.querySelectorAll("br").forEach(function(br) {
        br.replaceWith(document.createTextNode("\n"));
    });

    root.querySelectorAll("p,div,h1,h2,h3,h4,h5,h6,li,blockquote,pre,tr").forEach(function(el) {
        if (el.lastChild && el.lastChild.nodeType === 3 && /\n$/.test(el.lastChild.nodeValue || "")) return;
        el.appendChild(document.createTextNode("\n"));
    });

    return (root.textContent || "")
    .replace(/\u00a0/g, " ")
    .replace(/[ \t]+\n/g, "\n")
    .replace(/\n{3,}/g, "\n\n")
    .trim();
}

function proofEditorElement(ed) {
    try {
        if (ed.el) return ed.el;
        if (ed.$el && ed.$el.get) return ed.$el.get(0);
    } catch (e) {}
    return null;
}

function proofHasFormatting(ed) {
    var el = proofEditorElement(ed);
    if (!el) return false;
    return !!el.querySelector(
    "strong,b,em,i,u,s,strike,a,span[style],font,h1,h2,h3,h4,h5,h6," +
    "ul,ol,li,blockquote,pre,code,table,img,video,iframe,embed"
    );
}

function proofGetTarget(ed) {
    var selected = "";

    try {
        if (ed.selection && ed.selection.restore) ed.selection.restore();
    } catch (e) {}

    try {
        if (ed.selection && ed.selection.text) selected = String(ed.selection.text() || "");
    } catch (e) {}

    if (selected.trim()) {
        try {
            if (ed.selection && ed.selection.save) ed.selection.save();
        } catch (e) {}

        return {
            text: selected.trim(),
            selected: true,
            formatted: false
        };
    }

    var html = "";
    try {
        html = ed.html && ed.html.get ? ed.html.get() : "";
    } catch (e) {}

    return {
        text: proofHtmlToText(html),
        selected: false,
        formatted: proofHasFormatting(ed)
    };
}

function proofSetStatus(statusEl, message, state) {
    if (!statusEl) return;
    statusEl.className = "ai-ed-proof-status" + (state ? " is-" + state : "");
    statusEl.textContent = message;
}

function proofNotify(type, message) {
    try {
        if (window.toastr && typeof window.toastr[type] === "function") {
            window.toastr[type](message);
            return;
        }
    } catch (e) {}

    if (type === "error") {
        try {
            console.error(message);
        } catch (e) {}
    }
}

function proofApplyIssueReplacements(ed, issues) {
    var root = proofEditorElement(ed);
    if (!root || !Array.isArray(issues) || !issues.length) return 0;

    var walker = document.createTreeWalker(
    root,
    NodeFilter.SHOW_TEXT, {
        acceptNode: function(node) {
            if (!node.nodeValue) return NodeFilter.FILTER_REJECT;
            var p = node.parentNode;
            if (!p || /^(SCRIPT|STYLE|TEXTAREA)$/i.test(p.nodeName)) {
                return NodeFilter.FILTER_REJECT;
            }
            return NodeFilter.FILTER_ACCEPT;
        }
    }
    );

    var nodes = [];
    var combined = "";
    var node;

    while ((node = walker.nextNode())) {
        nodes.push({
            node: node,
            start: combined.length,
            end: combined.length + node.nodeValue.length
        });
        combined += node.nodeValue;
    }

    var cursor = 0;
    var operations = [];

    issues.forEach(function(issue) {
        var original = String(issue && issue.original != null ? issue.original : "");
        var replacement = String(issue && issue.replacement != null ? issue.replacement : "");

        if (!original || original === replacement) return;

        var at = combined.indexOf(original, cursor);
        if (at < 0) at = combined.indexOf(original);
        if (at < 0) return;

        operations.push({
            start: at,
            end: at + original.length,
            replacement: replacement
        });
        cursor = at + original.length;
    });

    operations.sort(function(a, b) {
        return b.start - a.start;
    });

    var applied = 0;

    operations.forEach(function(op) {
        var first = null;
        var last = null;

        for (var i = 0; i < nodes.length; i++) {
            var seg = nodes[i];
            if (!first && op.start >= seg.start && op.start <= seg.end) first = seg;
            if (op.end >= seg.start && op.end <= seg.end) {
                last = seg;
                break;
            }
        }

        if (!first || !last) return;

        var startOffset = Math.max(0, op.start - first.start);
        var endOffset = Math.max(0, op.end - last.start);

        if (first === last) {
            first.node.nodeValue =
            first.node.nodeValue.slice(0, startOffset) +
            op.replacement +
            first.node.nodeValue.slice(endOffset);
            applied++;
            return;
        }

        first.node.nodeValue =
        first.node.nodeValue.slice(0, startOffset) + op.replacement;
        last.node.nodeValue = last.node.nodeValue.slice(endOffset);

        var clearing = false;
        for (var j = 0; j < nodes.length; j++) {
            if (nodes[j] === first) {
                clearing = true;
                continue;
            }
            if (nodes[j] === last) break;
            if (clearing) nodes[j].node.nodeValue = "";
        }

        applied++;
    });

    return applied;
}

function proofApplyResult(ed, target, data) {
    var corrected = String(data && data.corrected_text != null ? data.corrected_text : "");
    var issues = Array.isArray(data && data.issues) ? data.issues : [];

    try {
        if (ed.undo && ed.undo.saveStep) ed.undo.saveStep();
    } catch (e) {}

    if (target.selected) {
        try {
            if (ed.selection && ed.selection.restore) ed.selection.restore();
            ed.events.focus(true);
            ed.html.insert(proofPlainToHtml(corrected, true), true);
            if (ed.undo && ed.undo.saveStep) ed.undo.saveStep();
            return {
                applied: issues.length || (corrected !== target.text ? 1 : 0),
                total: issues.length,
                exact: true
            };
        } catch (e) {
            return {
                applied: 0,
                total: issues.length,
                exact: false
            };
        }
    }

    if (!target.formatted) {
        try {
            ed.html.set(proofPlainToHtml(corrected, false));
            if (ed.undo && ed.undo.saveStep) ed.undo.saveStep();
            return {
                applied: issues.length || (corrected !== target.text ? 1 : 0),
                total: issues.length,
                exact: true
            };
        } catch (e) {
            return {
                applied: 0,
                total: issues.length,
                exact: false
            };
        }
    }

    var applied = proofApplyIssueReplacements(ed, issues);

    try {
        if (ed.undo && ed.undo.saveStep) ed.undo.saveStep();
        if (ed.events && ed.events.trigger) ed.events.trigger("contentChanged");
    } catch (e) {}

    return {
        applied: applied,
        total: issues.length,
        exact: applied === issues.length
    };
}

function callProofAPI(text, useGrammar, cb) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", SPELLCHECK_ENDPOINT, true);
    xhr.setRequestHeader("Content-Type", "application/json");
    xhr.setRequestHeader("Accept", "application/json");
    xhr.timeout = useGrammar ? 55000 : 18000;

    xhr.onload = function() {
        var data = null;

        try {
            data = xhr.responseText ? JSON.parse(xhr.responseText) : {};
        } catch (e) {
            cb(I18N.invalidResponse);
            return;
        }

        if (xhr.status < 200 || xhr.status >= 300) {
            cb(data.error || data.detail || ("HTTP " + xhr.status));
            return;
        }

        if (!data || typeof data.corrected_text !== "string") {
            cb(I18N.invalidResponse);
            return;
        }

        cb(null, data);
    };

    xhr.onerror = function() {
        cb(I18N.connectionError);
    };

    xhr.ontimeout = function() {
        cb(I18N.connectionError);
    };

    xhr.send(JSON.stringify({
        text: text,
        mode: useGrammar ? "full" : "fast"
    }));
}

function runProofread(ed, useGrammar, fastBtn, fullBtn, statusEl) {
    var target = proofGetTarget(ed);

    if (!target.text) {
        proofSetStatus(statusEl, I18N.proofEmpty, "error");
        proofNotify("error", I18N.proofEmpty);
        return;
    }

    fastBtn.disabled = true;
    fullBtn.disabled = true;

    proofSetStatus(
    statusEl,
    useGrammar ? I18N.proofFullLoading : I18N.proofFastLoading,
    "loading"
    );

    callProofAPI(target.text, useGrammar, function(err, data) {
        fastBtn.disabled = false;
        fullBtn.disabled = false;

        if (err) {
            proofSetStatus(statusEl, String(err), "error");
            proofNotify("error", String(err));
            return;
        }

        var issueCount = data && data.stats && typeof data.stats.issue_count === "number" ?
        data.stats.issue_count :
        (Array.isArray(data.issues) ? data.issues.length : 0);

        if (!data.changed && data.corrected_text === target.text) {
            proofSetStatus(statusEl, I18N.proofNoChange, "success");
            proofNotify("success", I18N.proofNoChange);
            return;
        }

        var result = proofApplyResult(ed, target, data);

        if (result.exact) {
            var successMessage = I18N.proofApplied + " (" + issueCount + ")";
            proofSetStatus(statusEl, successMessage, "success");
            proofNotify("success", successMessage);
        } else {
            var partialMessage =
            I18N.proofPartial + " (" + result.applied + "/" + result.total + ")";
            proofSetStatus(statusEl, partialMessage, "error");
            proofNotify("warning", partialMessage);
        }

        try {
            ed.events.focus(true);
        } catch (e) {}
    });
}

function editorNotify(type, message) {
    try {
        if (window.toastr && typeof toastr[type] === "function") {
            toastr[type](message);
            return;
        }
    } catch (e) {}
    try {
        console.log(message);
    } catch (e) {}
}

function editorSafeUrl(value) {
    try {
        var parsed = new URL(String(value || "").trim(), location.href);
        if (parsed.protocol === "http:" || parsed.protocol === "https:") return parsed.href;
    } catch (e) {}
    return "";
}

function editorEscapeAttr(value) {
    return proofEscapeHtml(value).replace(/`/g, "&#096;");
}

function editorSelectedText(ed) {
    try {
        if (ed.selection && ed.selection.text) return String(ed.selection.text() || "");
    } catch (e) {}
    try {
        return String(window.getSelection ? window.getSelection().toString() : "");
    } catch (e) {}
    return "";
}

function editorSelectedHtml(ed) {
    try {
        if (ed && ed.selection && typeof ed.selection.html === "function") {
            var html = ed.selection.html();
            if (typeof html === "string" && html) return html;
        }
    } catch (e) {}
    try {
        var selection = window.getSelection();
        if (!selection || !selection.rangeCount || selection.isCollapsed) return "";
        var holder = document.createElement("div");
        holder.appendChild(selection.getRangeAt(0).cloneContents());
        return holder.innerHTML;
    } catch (e) {}
    return "";
}

function editorGetBBCodeArea(shell) {
    return shell ? shell.querySelector(".ai-ed-bbcode-area") : null;
}

function editorInsertTextarea(area, value, selectInserted) {
    if (!area) return;
    var start = typeof area.selectionStart === "number" ? area.selectionStart : area.value.length;
    var end = typeof area.selectionEnd === "number" ? area.selectionEnd : start;
    area.setRangeText(value, start, end, "end");
    if (selectInserted) {
        area.selectionStart = start;
        area.selectionEnd = start + value.length;
    }
    area.dispatchEvent(new Event("input", {
        bubbles: true
    }));
    area.focus();
}

function editorInsertActive(shell, ed, html, bbcode) {
    var area = editorGetBBCodeArea(shell);
    if (shell.classList.contains("ai-ed-bbcode-mode") && area) {
        editorInsertTextarea(area, bbcode == null ? htmlToBBCode(html) : bbcode, false);
        return;
    }
    insertHtml(ed, html);
}

function editorWrapActive(shell, ed, htmlOpen, htmlClose, bbOpen, bbClose, placeholder) {
    var area = editorGetBBCodeArea(shell);
    placeholder = placeholder || I18N.text;
    if (shell.classList.contains("ai-ed-bbcode-mode") && area) {
        var start = area.selectionStart || 0;
        var end = area.selectionEnd || start;
        var selected = area.value.slice(start, end) || placeholder;
        var value = bbOpen + selected + bbClose;
        area.setRangeText(value, start, end, "end");
        area.dispatchEvent(new Event("input", {
            bubbles: true
        }));
        area.focus();
        return;
    }
    var selectedHtml = proofEscapeHtml(editorSelectedText(ed) || placeholder);
    editorInsertActive(shell, ed, htmlOpen + selectedHtml + htmlClose, bbOpen + (editorSelectedText(ed) || placeholder) + bbClose);
}

function discordInlineToHtml(value) {
    var tokens = [];
    var source = String(value == null ? "" : value);

    source = source.replace(/`([^`\n]+)`/g, function(_, code) {
    var token = "\u0000DI" + tokens.length + "\u0000";
    tokens.push("<code>" + proofEscapeHtml(code) + "</code>");
    return token;
});

var safe = proofEscapeHtml(source);

safe = safe.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/gi, function(_, label, url) {
    var clean = editorSafeUrl(String(url).replace(/&amp;/g, "&"));
    if (!clean) return label;
    return '<a href="' + editorEscapeAttr(clean) + '" target="_blank" rel="noopener noreferrer">' + label + "</a>";
});

safe = safe
.replace(/\|\|(.+?)\|\|/g, '<span class="ai-ed-inline-spoiler" data-ai-spoiler="1">$1</span>')
.replace(/__\*\*\*(.+?)\*\*\*__/g, "<u><strong><em>$1</em></strong></u>")
.replace(/\*\*\*(.+?)\*\*\*/g, "<strong><em>$1</em></strong>")
.replace(/__\*\*(.+?)\*\*__/g, "<u><strong>$1</strong></u>")
.replace(/__\*(.+?)\*__/g, "<u><em>$1</em></u>")
.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
.replace(/__(.+?)__/g, "<u>$1</u>")
.replace(/~~(.+?)~~/g, "<s>$1</s>")
.replace(/(^|[^*])\*([^*\n]+)\*/g, "$1<em>$2</em>")
.replace(/(^|[^_])_([^_\n]+)_/g, "$1<em>$2</em>");

safe = safe.replace(/\u0000DI(\d+)\u0000/g, function(_, idx) {
    return tokens[Number(idx)] || "";
});
return safe;
}

function discordMarkdownToHtml(markdown) {
    var source = String(markdown == null ? "" : markdown).replace(/\r\n?/g, "\n");
    var blocks = [];
    source = source.replace(/```(?:[a-z0-9_+.-]+)?\n?([\s\S]*?)```/gi, function(_, code) {
        var token = "\u0000DB" + blocks.length + "\u0000";
        blocks.push("<pre><code>" + proofEscapeHtml(code.replace(/^\n|\n$/g, "")) + "</code></pre>");
        return token;
    });

    var lines = source.split("\n");
    var html = [];
    var i = 0;
    while (i < lines.length) {
        var line = lines[i];
        var blockMatch = line.match(/^\u0000DB(\d+)\u0000$/);
        if (blockMatch) {
            html.push(blocks[Number(blockMatch[1])] || "");
            i++;
            continue;
        }
        if (!line.trim()) {
            i++;
            continue;
        }
        if (/^>>>\s?/.test(line)) {
            var multi = [line.replace(/^>>>\s?/, "")];
            i++;
            while (i < lines.length) multi.push(lines[i++]);
            html.push("<blockquote>" + multi.map(discordInlineToHtml).join("<br>") + "</blockquote>");
            continue;
        }
        var heading = line.match(/^(#{1,3})\s+(.+)$/);
        if (heading) {
            var level = heading[1].length;
            html.push("<h" + level + ">" + discordInlineToHtml(heading[2]) + "</h" + level + ">");
            i++;
            continue;
        }
        var sub = line.match(/^-#\s+(.+)$/);
        if (sub) {
            html.push('<p class="ai-ed-discord-subtext"><small>' + discordInlineToHtml(sub[1]) + "</small></p>");
            i++;
            continue;
        }
        if (/^>\s?/.test(line)) {
            var quote = [];
            while (i < lines.length && /^>\s?/.test(lines[i])) quote.push(lines[i++].replace(/^>\s?/, ""));
            html.push("<blockquote>" + quote.map(discordInlineToHtml).join("<br>") + "</blockquote>");
            continue;
        }
        if (/^[-*]\s+/.test(line)) {
            var ul = [];
            while (i < lines.length && /^[-*]\s+/.test(lines[i])) ul.push(lines[i++].replace(/^[-*]\s+/, ""));
            html.push("<ul>" + ul.map(function(item) {
                return "<li>" + discordInlineToHtml(item) + "</li>";
            }).join("") + "</ul>");
            continue;
        }
        if (/^\d+\.\s+/.test(line)) {
            var ol = [];
            while (i < lines.length && /^\d+\.\s+/.test(lines[i])) ol.push(lines[i++].replace(/^\d+\.\s+/, ""));
            html.push("<ol>" + ol.map(function(item) {
                return "<li>" + discordInlineToHtml(item) + "</li>";
            }).join("") + "</ol>");
            continue;
        }
        var paragraph = [line];
        i++;
        while (i < lines.length && lines[i].trim() && !/^(?:\u0000DB\d+\u0000|>>>\s?|#{1,3}\s+|-#\s+|>\s?|[-*]\s+|\d+\.\s+)/.test(lines[i])) {
            paragraph.push(lines[i++]);
        }
        html.push("<p>" + paragraph.map(discordInlineToHtml).join("<br>") + "</p>");
    }
    return html.join("");
}

function discordLiveFragmentHtml(markdown) {
    var value = String(markdown || "");
    if (/^```[\s\S]*```$/.test(value)) {
        return "<pre><code>" + proofEscapeHtml(value.slice(3, -3)) + "</code></pre>";
    }
    return discordInlineToHtml(value);
}

function placeCaretAfterNode(node) {
    try {
        var range = document.createRange();
        var selection = window.getSelection();
        range.setStartAfter(node);
        range.collapse(true);
        selection.removeAllRanges();
        selection.addRange(range);
    } catch (e) {}
}

function applyLiveDiscordPreview(ed) {
    try {
        var selection = window.getSelection();
        if (!selection || !selection.rangeCount || !selection.isCollapsed) return false;
        var range = selection.getRangeAt(0);
        var node = range.startContainer;
        var offset = range.startOffset;
        if (!node || node.nodeType !== 3) return false;

        var parent = node.parentElement;
        if (!parent || parent.closest("code,pre,a,svg,.ai-ed-inline-spoiler,.ai-ed-bbcode-area")) return false;

        var before = node.nodeValue.slice(0, offset);
        var patterns = [
        /__\*\*\*([^\n]+?)\*\*\*__$/,
        /\*\*\*([^\n]+?)\*\*\*$/,
        /__\*\*([^\n]+?)\*\*__$/,
        /__\*([^\n]+?)\*__$/,
        /\*\*([^\n]+?)\*\*$/,
        /__([^\n_]+?)__$/,
        /~~([^\n~]+?)~~$/,
        /\|\|([^\n|]+?)\|\|$/,
        /`([^\n`]+?)`$/,
        /(^|[^*])\*([^\n*]+?)\*$/,
        /(^|[^_])_([^\n_]+?)_$/
        ];

        var match = null;
        for (var i = 0; i < patterns.length; i++) {
            var candidate = before.match(patterns[i]);
            if (candidate) {
                match = candidate;
                break;
            }
        }
        if (!match) return false;

        var raw = match[0];
        var leading = "";
        if ((patterns[i].source.indexOf('(^|[^*])') === 0 || patterns[i].source.indexOf('(^|[^_])') === 0) && match[1]) {
            leading = match[1];
            raw = raw.slice(leading.length);
        }
        var start = offset - raw.length;
        if (start > 0 && node.nodeValue.charAt(start - 1) === "\\") return false;

        var replacementRange = document.createRange();
        replacementRange.setStart(node, start);
        replacementRange.setEnd(node, offset);
        replacementRange.deleteContents();

        var holder = document.createElement("div");
        holder.innerHTML = discordLiveFragmentHtml(raw);
        var fragment = document.createDocumentFragment();
        var last = null;
        while (holder.firstChild) {
            last = holder.firstChild;
            fragment.appendChild(last);
        }
        replacementRange.insertNode(fragment);
        if (last) placeCaretAfterNode(last);

        try {
            if (ed && ed.events && ed.events.trigger) ed.events.trigger("contentChanged");
        } catch (e) {}
        return true;
    } catch (e) {}
    return false;
}

function setupLiveDiscordPreview(ed) {
    var editorElement = null;
    try {
        editorElement = ed.$el && ed.$el.get ? ed.$el.get(0) : null;
    } catch (e) {}
    if (!editorElement || editorElement.dataset.aiDiscordLive === "1") return;
    editorElement.dataset.aiDiscordLive = "1";
    editorElement.addEventListener("keyup", function(event) {
        if (!event || ["*", "_", "~", "|", "`"].indexOf(event.key) === -1) return;
        applyLiveDiscordPreview(ed);
    });
}

function openMaskedLinkPrompt(shell, ed) {
    var selected = editorSelectedText(ed);

    function insertLink(title, url) {
        var safeUrl = editorSafeUrl(url);
        if (!safeUrl) return;
        title = title || safeUrl;
        editorInsertActive(
        shell,
        ed,
        '<a href="' + editorEscapeAttr(safeUrl) + '" target="_blank" rel="noopener noreferrer">' + proofEscapeHtml(title) + "</a>",
        "[URL=" + safeUrl + "]" + title + "[/URL]"
        );
    }
    if (window.Swal) {
        Swal.fire({
            title: I18N.discordMaskedLink,
            html: '<input id="aiDiscordLinkText" class="swal2-input" value="' + editorEscapeAttr(selected) + '" placeholder="' + editorEscapeAttr(I18N.linkTitle) + '"><input id="aiDiscordLinkUrl" class="swal2-input" placeholder="https://...">',
            showCancelButton: true,
            confirmButtonText: I18N.add,
            cancelButtonText: '' + 'Kapat' + '',
            customClass: {
                container: "ai-swal-container",
                popup: "ai-swal"
            },
            preConfirm: function() {
                var title = document.getElementById("aiDiscordLinkText").value.trim();
                var url = document.getElementById("aiDiscordLinkUrl").value.trim();
                if (!editorSafeUrl(url)) {
                    Swal.showValidationMessage(I18N.linkUrl);
                    return false;
                }
                return {
                    title: title,
                    url: url
                };
            }
        }).then(function(result) {
            if (result.isConfirmed && result.value) insertLink(result.value.title, result.value.url);
        });
    } else {
        var url = prompt(I18N.linkUrl, "https://");
        if (url) insertLink(selected, url);
    }
}

function applyDiscordAction(action, shell, ed) {
    var area = editorGetBBCodeArea(shell);
    if (action === "convert") {
        if (shell.classList.contains("ai-ed-bbcode-mode") && area) {
            var bStart = area.selectionStart || 0;
            var bEnd = area.selectionEnd || bStart;
            var bText = area.value.slice(bStart, bEnd) || area.value;
            var convertedBB = htmlToBBCode(discordMarkdownToHtml(bText));
            if (bStart !== bEnd) area.setRangeText(convertedBB, bStart, bEnd, "end");
            else area.value = convertedBB;
            area.dispatchEvent(new Event("input", {
                bubbles: true
            }));
            return;
        }
        var selected = editorSelectedText(ed);
        if (selected) editorInsertActive(shell, ed, discordMarkdownToHtml(selected), selected);
        else {
            var plain = proofHtmlToText(ed.html.get());
            ed.html.set(discordMarkdownToHtml(plain));
        }
        return;
    }
    if (action === "bold") {
        if (shell.classList.contains("ai-ed-bbcode-mode")) editorWrapActive(shell, ed, "<strong>", "</strong>", "[B]", "[/B]", I18N.text);
        else ed.commands.bold();
    } else if (action === "italic") {
        if (shell.classList.contains("ai-ed-bbcode-mode")) editorWrapActive(shell, ed, "<em>", "</em>", "[I]", "[/I]", I18N.text);
        else ed.commands.italic();
    } else if (action === "underline") {
        if (shell.classList.contains("ai-ed-bbcode-mode")) editorWrapActive(shell, ed, "<u>", "</u>", "[U]", "[/U]", I18N.text);
        else ed.commands.underline();
    } else if (action === "strike") {
        if (shell.classList.contains("ai-ed-bbcode-mode")) editorWrapActive(shell, ed, "<s>", "</s>", "[S]", "[/S]", I18N.text);
        else ed.commands.strikeThrough();
    } else if (action === "inlineSpoiler") {
        editorWrapActive(shell, ed, '<span class="ai-ed-inline-spoiler" data-ai-spoiler="1">', "</span>", "[ISPOILER]", "[/ISPOILER]", I18N.text);
    } else if (action === "inlineCode") {
        editorWrapActive(shell, ed, "<code>", "</code>", "[ICODE]", "[/ICODE]", "code");
    } else if (action === "codeBlock") {
        editorWrapActive(shell, ed, "<pre><code>", "</code></pre>", "[CODE]", "[/CODE]", "code");
    } else if (action === "quote" || action === "multiQuote") {
        editorWrapActive(shell, ed, "<blockquote>", "</blockquote>", "[QUOTE]", "[/QUOTE]", I18N.text);
    } else if (action === "h1" || action === "h2" || action === "h3") {
        var level = action.slice(1);
        editorWrapActive(shell, ed, "<h" + level + ">", "</h" + level + ">", "[SIZE=" + (8 - Number(level)) + "][B]", "[/B][/SIZE]", I18N.headingTitle);
    } else if (action === "subtext") {
        editorWrapActive(shell, ed, '<small class="ai-ed-discord-subtext">', "</small>", "[SIZE=1]", "[/SIZE]", I18N.text);
    } else if (action === "bullets") {
        editorWrapActive(shell, ed, "<ul><li>", "</li></ul>", "[LIST][*]", "[/LIST]", I18N.text);
    } else if (action === "numbers") {
        editorWrapActive(shell, ed, "<ol><li>", "</li></ol>", "[LIST=1][*]", "[/LIST]", I18N.text);
    } else if (action === "maskedLink") {
        openMaskedLinkPrompt(shell, ed);
    }
}

function mkDiscordMenu(bar, shell, ed, opener) {
    mkDropdown(bar, opener, [{
        title: I18N.discord
    },
    {
        label: I18N.discordConvert,
        value: "convert"
    },
    {
        label: I18N.discordBold,
        value: "bold"
    },
    {
        label: I18N.discordItalic,
        value: "italic"
    },
    {
        label: I18N.discordUnderline,
        value: "underline"
    },
    {
        label: I18N.discordStrike,
        value: "strike"
    },
    {
        label: I18N.discordSpoiler,
        value: "inlineSpoiler"
    },
    {
        label: I18N.discordInlineCode,
        value: "inlineCode"
    },
    {
        label: I18N.discordCodeBlock,
        value: "codeBlock"
    },
    {
        label: I18N.discordQuote,
        value: "quote"
    },
    {
        label: I18N.discordMultiQuote,
        value: "multiQuote"
    },
    {
        label: I18N.discordHeading1,
        value: "h1"
    },
    {
        label: I18N.discordHeading2,
        value: "h2"
    },
    {
        label: I18N.discordHeading3,
        value: "h3"
    },
    {
        label: I18N.discordSubtext,
        value: "subtext"
    },
    {
        label: I18N.discordBullets,
        value: "bullets"
    },
    {
        label: I18N.discordNumbers,
        value: "numbers"
    },
    {
        label: I18N.discordMaskedLink,
        value: "maskedLink"
    }
    ], function(action) {
        applyDiscordAction(action, shell, ed);
    });
}

function openSpoilerPrompt(shell, ed) {
    var selectedText = editorSelectedText(ed);
    var selectedHtml = editorSelectedHtml(ed);
    var selectedBBCode = selectedHtml ? htmlToBBCode(selectedHtml) : selectedText;

    function insertSpoiler(title, content) {
        title = title || I18N.spoilerDefault;
        content = String(content || selectedBBCode || I18N.text);
        var bodyHtml = bbCodeToHtml(content);
        var html = '<details class="ai-ed-spoiler" open><summary>' + proofEscapeHtml(title) + '</summary><div class="ai-ed-spoiler-body">' + bodyHtml + "</div></details><p><br></p>";
        var bb = '[SPOILER="' + String(title).replace(/["\]]/g, "") + '"]' + content + "[/SPOILER]";
        editorInsertActive(shell, ed, html, bb);
        setTimeout(function() {
            if (window.feather && feather.replace) {
                try {
                    feather.replace({
                        width: 16,
                        height: 16,
                        "stroke-width": 2
                    });
                } catch (e) {}
            }
        }, 0);
    }

    if (window.Swal) {
        Swal.fire({
            title: I18N.spoiler,
            html: '<div class="ai-ed-spoiler-form">' +
            '<div class="ai-ed-spoiler-field">' +
            '<label for="aiSpoilerTitle">' + proofEscapeHtml(I18N.spoilerTitle) + '</label>' +
            '<input id="aiSpoilerTitle" class="ai-ed-spoiler-input" type="text" value="' + editorEscapeAttr(I18N.spoilerDefault) + '" autocomplete="off">' +
            '</div>' +
            '<div class="ai-ed-spoiler-field">' +
            '<label for="aiSpoilerContent">' + proofEscapeHtml(I18N.spoilerContent) + '</label>' +
            '<textarea id="aiSpoilerContent" class="ai-ed-spoiler-textarea">' + proofEscapeHtml(selectedBBCode) + '</textarea>' +
            '</div>' +
            '<div class="ai-ed-spoiler-help">İç içe spoiler eklemek için içerikte <code>[SPOILER=&quot;Başlık&quot;]...[/SPOILER]</code> kullanabilirsin.</div>' +
            '</div>',
            showCancelButton: true,
            buttonsStyling: false,
            confirmButtonText: I18N.add,
            cancelButtonText: '' + 'Kapat' + '',
            target: document.body,
            customClass: {
                container: "ai-swal-container",
                popup: "ai-swal ai-spoiler-swal",
                confirmButton: "ai-ed-swal-confirm",
                cancelButton: "ai-ed-swal-cancel"
            },
            didOpen: function() {
                var titleInput = document.getElementById("aiSpoilerTitle");
                if (titleInput) {
                    titleInput.focus();
                    titleInput.select();
                }
            },
            preConfirm: function() {
                var titleInput = document.getElementById("aiSpoilerTitle");
                var contentInput = document.getElementById("aiSpoilerContent");
                return {
                    title: titleInput ? titleInput.value.trim() : "",
                    content: contentInput ? contentInput.value : ""
                };
            }
        }).then(function(result) {
            if (result.isConfirmed && result.value) insertSpoiler(result.value.title, result.value.content);
        });
    } else {
        insertSpoiler(prompt(I18N.spoilerTitle, I18N.spoilerDefault), selectedBBCode);
    }
}

function mkKlipyPop(bar, shell, ed, opener) {
    var pop = document.createElement("div");
    pop.className = "ai-ed-feature-pop ai-ed-klipy-pop";
    pop.innerHTML =
    '<div class="ai-ed-klipy-tabs">' +
    '<button type="button" class="ai-ed-klipy-tab active" data-klipy-tab="discover"><i data-feather="compass"></i><span>' + proofEscapeHtml(I18N.klipyDiscover) + '</span></button>' +
    '<button type="button" class="ai-ed-klipy-tab" data-klipy-tab="favorites"><i data-feather="star"></i><span>' + proofEscapeHtml(I18N.klipyFavorites) + '</span><span class="ai-ed-klipy-count">0</span></button>' +
    '</div>' +
    '<div class="ai-ed-feature-search"><input type="search" class="ai-ed-feature-input ai-ed-klipy-query" placeholder="' + editorEscapeAttr(I18N.klipySearch) + '"><button type="button" class="ai-ed-feature-btn ai-ed-klipy-search">' + proofEscapeHtml(I18N.klipySearch) + '</button></div>' +
    '<div class="ai-ed-klipy-grid"><div class="ai-ed-klipy-status">' + proofEscapeHtml(I18N.klipyLoading) + '</div></div>';
    bar.appendChild(pop);

    var input = pop.querySelector(".ai-ed-klipy-query");
    var grid = pop.querySelector(".ai-ed-klipy-grid");
    var searchBtn = pop.querySelector(".ai-ed-klipy-search");
    var tabs = pop.querySelectorAll(".ai-ed-klipy-tab");
    var count = pop.querySelector(".ai-ed-klipy-count");
    var favoriteKey = "zonely_klipy_favorites_v1";
    var activeTab = "discover";
    var lastQuery = "";
    var firstLoadDone = false;
    var lastItems = [];

    function repositionPopup() {
        if (!pop.classList.contains("show")) return;
        setTimeout(function() {
            if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
        }, 0);
    }

    function normalizeFavorite(item) {
        if (!item || typeof item !== "object") return null;
        var url = editorSafeUrl(item.url);
        var preview = editorSafeUrl(item.preview_url || item.url);
        if (!url || !preview) return null;
        return {
            id: String(item.id || url).slice(0, 180),
            description: String(item.description || "GIF").slice(0, 180),
            url: url,
            preview_url: preview
        };
    }

    function readFavorites() {
        try {
            var parsed = JSON.parse(localStorage.getItem(favoriteKey) || "[]");
            if (!Array.isArray(parsed)) return [];
            return parsed.map(normalizeFavorite).filter(Boolean).slice(0, 100);
        } catch (e) {
            return [];
        }
    }

    function writeFavorites(items) {
        try {
            localStorage.setItem(favoriteKey, JSON.stringify(items.slice(0, 100)));
        } catch (e) {}
        updateFavoriteCount();
    }

    function favoriteId(item) {
        return String(item && (item.id || item.url) || "");
    }

    function isFavorite(item) {
        var id = favoriteId(item);
        return readFavorites().some(function(fav) {
            return favoriteId(fav) === id;
        });
    }

    function toggleFavorite(item) {
        var normalized = normalizeFavorite(item);
        if (!normalized) return false;
        var favorites = readFavorites();
        var id = favoriteId(normalized);
        var index = favorites.findIndex(function(fav) {
            return favoriteId(fav) === id;
        });
        if (index >= 0) favorites.splice(index, 1);
        else favorites.unshift(normalized);
        writeFavorites(favorites);
        return index < 0;
    }

    function updateFavoriteCount() {
        if (count) count.textContent = String(readFavorites().length);
    }

    function setActiveTab(tabName) {
        activeTab = tabName;
        Array.prototype.forEach.call(tabs, function(tab) {
            tab.classList.toggle("active", tab.getAttribute("data-klipy-tab") === tabName);
        });
        if (tabName === "favorites") renderResults(readFavorites(), true);
        else if (lastItems.length) renderResults(lastItems, false);
        else loadDiscover();
    }

    function refreshFeather() {
        if (window.feather && feather.replace) {
            try {
                feather.replace({
                    width: 14,
                    height: 14,
                    "stroke-width": 2
                });
            } catch (e) {}
        }
    }

    function insertGif(item) {
        var normalized = normalizeFavorite(item);
        if (!normalized) return;
        editorInsertActive(shell, ed,
        '<img src="' + editorEscapeAttr(normalized.url) + '" alt="' + editorEscapeAttr(normalized.description) + '" data-klipy-id="' + editorEscapeAttr(normalized.id) + '" style="max-width:100%;">',
        "[IMG]" + normalized.url + "[/IMG]"
        );
        pop.classList.remove("show");
        restorePopupHome(pop);
        if (normalized.id) {
            klipyRequest({
                action: "register",
                id: normalized.id,
                q: lastQuery
            }).catch(function() {});
        }
    }

    function renderResults(items, favoritesView) {
        grid.innerHTML = "";
        var cleaned = (items || []).map(normalizeFavorite).filter(Boolean);
        if (!cleaned.length) {
            grid.innerHTML = '<div class="ai-ed-klipy-status">' + proofEscapeHtml(favoritesView ? I18N.klipyNoFavorites : I18N.klipyEmpty) + "</div>";
            updateFavoriteCount();
            repositionPopup();
            return;
        }

        cleaned.forEach(function(item) {
            var card = document.createElement("div");
            card.className = "ai-ed-klipy-item";
            card.tabIndex = 0;
            card.setAttribute("role", "button");
            card.title = item.description || "GIF";
            card.innerHTML =
            '<img loading="lazy" alt="' + editorEscapeAttr(item.description || "GIF") + '" src="' + editorEscapeAttr(item.preview_url) + '">' +
            '<button type="button" class="ai-ed-klipy-favorite" aria-label="' + editorEscapeAttr(I18N.klipyFavoriteAdd) + '"><i data-feather="star"></i></button>';

            var favoriteButton = card.querySelector(".ai-ed-klipy-favorite");

            function syncFavoriteButton() {
                var active = isFavorite(item);
                favoriteButton.classList.toggle("is-favorite", active);
                favoriteButton.setAttribute("aria-label", active ? I18N.klipyFavoriteRemove : I18N.klipyFavoriteAdd);
                favoriteButton.innerHTML = '<i data-feather="star"></i>';
            }
            syncFavoriteButton();

            favoriteButton.addEventListener("click", function(ev) {
                ev.preventDefault();
                ev.stopPropagation();
                toggleFavorite(item);
                if (activeTab === "favorites") renderResults(readFavorites(), true);
                else {
                    syncFavoriteButton();
                    refreshFeather();
                }
            });
            card.addEventListener("click", function() {
                insertGif(item);
            });
            card.addEventListener("keydown", function(ev) {
                if (ev.key === "Enter" || ev.key === " ") {
                    ev.preventDefault();
                    insertGif(item);
                }
            });
            grid.appendChild(card);
        });
        updateFavoriteCount();
        refreshFeather();
        repositionPopup();
    }

    function parseKlipyResponse(response, body) {
        var text = String(body || "").replace(/^\uFEFF/, "").trim();
        if (!text) throw new Error("KLIPY API boş yanıt döndürdü.");
        var data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            throw new Error("KLIPY API JSON döndürmedi. Merkezi API adresi veya yönlendirme kuralı hatalı.");
        }
        if (!response.ok && (!data || !data.error)) throw new Error("KLIPY API HTTP " + response.status + " hatası döndürdü.");
        if (!data || data.ok !== true) throw new Error(data && data.error ? data.error : I18N.invalidResponse);
        return data;
    }

    function klipyRequest(params) {
        var url = new URL(KLIPY_ENDPOINT);
        Object.keys(params || {}).forEach(function(key) {
            if (params[key] !== undefined && params[key] !== null && params[key] !== "") url.searchParams.set(key, String(params[key]));
        });
        return fetch(url.toString(), {
            method: "GET",
            mode: "cors",
            credentials: "omit",
            cache: "no-store",
            headers: {
                "Accept": "application/json"
            }
        }).then(function(response) {
            return response.text().then(function(body) {
                return parseKlipyResponse(response, body);
            });
        });
    }

    function showLoading() {
        grid.innerHTML = '<div class="ai-ed-klipy-status">' + proofEscapeHtml(I18N.klipyLoading) + "</div>";
        repositionPopup();
    }

    function showError(error) {
        grid.innerHTML = '<div class="ai-ed-klipy-status">' + proofEscapeHtml(String(error && error.message ? error.message : I18N.connectionError)) + "</div>";
        repositionPopup();
    }

    function loadDiscover() {
        activeTab = "discover";
        Array.prototype.forEach.call(tabs, function(tab) {
            tab.classList.toggle("active", tab.getAttribute("data-klipy-tab") === "discover");
        });
        showLoading();
        var discoverQueries = ["komik", "tepki", "mutlu", "şaşkın", "oyun", "merhaba", "kahkaha", "dans", "meme"];
        var discoverQuery = discoverQueries[Math.floor(Math.random() * discoverQueries.length)];
        klipyRequest({
            q: discoverQuery,
            limit: 24
        }).then(function(data) {
            lastQuery = data.query || discoverQuery;
            lastItems = data.results || [];
            firstLoadDone = true;
            renderResults(lastItems, false);
        }).catch(showError);
    }

    function runSearch() {
        var q = input.value.trim();
        if (!q) {
            loadDiscover();
            return;
        }
        activeTab = "discover";
        Array.prototype.forEach.call(tabs, function(tab) {
            tab.classList.toggle("active", tab.getAttribute("data-klipy-tab") === "discover");
        });
        lastQuery = q;
        showLoading();
        klipyRequest({
            q: q,
            limit: 24
        }).then(function(data) {
            lastItems = data.results || [];
            firstLoadDone = true;
            renderResults(lastItems, false);
        }).catch(showError);
    }

    searchBtn.addEventListener("click", runSearch);
    input.addEventListener("keydown", function(e) {
        if (e.key === "Enter") {
            e.preventDefault();
            runSearch();
        }
    });
    Array.prototype.forEach.call(tabs, function(tab) {
        tab.addEventListener("click", function() {
            var name = tab.getAttribute("data-klipy-tab");
            if (name === "discover" && activeTab === "discover") loadDiscover();
            else setActiveTab(name);
        });
    });

    pop.addEventListener("click", function(e) {
        e.stopPropagation();
    });
    opener.addEventListener("click", function(ev) {
        ev.stopPropagation();
        var was = pop.classList.contains("show");
        closeAll(shell);
        if (!was) {
            pop.classList.add("show");
            placePopup(pop, bar, opener, "center");
            requestAnimationFrame(function() {
                if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
            });
            updateFavoriteCount();
            refreshFeather();
            if (!firstLoadDone) loadDiscover();
            setTimeout(function() {
                input.focus();
            }, 30);
        }
    });

    updateFavoriteCount();
    refreshFeather();
}

var FEATHER_ICONS = [
"activity", "airplay", "alert-circle", "alert-octagon", "alert-triangle", "align-center", "align-justify", "align-left", "align-right",
"anchor", "aperture", "archive", "arrow-down", "arrow-down-circle", "arrow-down-left", "arrow-down-right", "arrow-left", "arrow-left-circle",
"arrow-right", "arrow-right-circle", "arrow-up", "arrow-up-circle", "arrow-up-left", "arrow-up-right", "at-sign", "award", "bar-chart", "bar-chart-2",
"battery", "battery-charging", "bell", "bell-off", "bluetooth", "bold", "book", "book-open", "bookmark", "box", "briefcase", "calendar", "camera",
"cast", "check", "check-circle", "check-square", "chevron-down", "chevron-left", "chevron-right", "chevron-up", "chevrons-down", "chevrons-left",
"chevrons-right", "chevrons-up", "circle", "clipboard", "clock", "cloud", "cloud-drizzle", "cloud-lightning", "cloud-off", "cloud-rain", "cloud-snow",
"code", "codepen", "codesandbox", "coffee", "columns", "command", "compass", "copy", "corner-down-left", "corner-down-right", "corner-left-down",
"corner-left-up", "corner-right-down", "corner-right-up", "corner-up-left", "corner-up-right", "cpu", "credit-card", "crop", "crosshair", "database",
"delete", "disc", "divide", "dollar-sign", "download", "download-cloud", "droplet", "edit", "edit-2", "edit-3", "external-link", "eye", "eye-off",
"facebook", "fast-forward", "feather", "file", "file-minus", "file-plus", "file-text", "film", "filter", "flag", "folder", "folder-minus", "folder-plus",
"framer", "frown", "gift", "git-branch", "git-commit", "git-merge", "git-pull-request", "github", "gitlab", "globe", "grid", "hard-drive", "hash",
"headphones", "heart", "help-circle", "hexagon", "home", "image", "inbox", "info", "instagram", "italic", "key", "layers", "layout", "life-buoy",
"link", "link-2", "linkedin", "list", "loader", "lock", "log-in", "log-out", "mail", "map", "map-pin", "maximize", "maximize-2", "meh", "menu",
"message-circle", "message-square", "mic", "mic-off", "minimize", "minimize-2", "minus", "minus-circle", "minus-square", "monitor", "moon", "more-horizontal",
"more-vertical", "mouse-pointer", "move", "music", "navigation", "navigation-2", "octagon", "package", "paperclip", "pause", "pause-circle", "pen-tool",
"percent", "phone", "phone-call", "phone-forwarded", "phone-incoming", "phone-missed", "phone-off", "phone-outgoing", "pie-chart", "play", "play-circle",
"plus", "plus-circle", "plus-square", "pocket", "power", "printer", "radio", "refresh-ccw", "refresh-cw", "repeat", "rewind", "rotate-ccw", "rotate-cw",
"rss", "save", "scissors", "search", "send", "server", "settings", "share", "share-2", "shield", "shield-off", "shopping-bag", "shopping-cart", "shuffle",
"sidebar", "skip-back", "skip-forward", "slack", "slash", "sliders", "smartphone", "smile", "speaker", "square", "star", "stop-circle", "sun", "sunrise",
"sunset", "tablet", "tag", "target", "terminal", "thermometer", "thumbs-down", "thumbs-up", "toggle-left", "toggle-right", "tool", "trash", "trash-2",
"trello", "trending-down", "trending-up", "triangle", "truck", "tv", "twitch", "twitter", "type", "umbrella", "underline", "unlock", "upload",
"upload-cloud", "user", "user-check", "user-minus", "user-plus", "user-x", "users", "video", "video-off", "voicemail", "volume", "volume-1", "volume-2",
"volume-x", "watch", "wifi", "wifi-off", "wind", "x", "x-circle", "x-octagon", "x-square", "youtube", "zap", "zap-off", "zoom-in", "zoom-out"
];

function featherIconHtml(name, size) {
    name = String(name || "").toLowerCase();
    size = Number(size || 18);
    try {
        if (window.feather && feather.icons && feather.icons[name]) {
            return feather.icons[name].toSvg({
                width: size,
                height: size,
                "stroke-width": 2,
                "data-feather": name,
                class: "ai-ed-inline-feather"
            });
        }
    } catch (e) {}
    return '<i data-feather="' + editorEscapeAttr(name) + '" class="ai-ed-inline-feather" aria-hidden="true"></i>';
}

function mkFeatherIconsPop(bar, shell, ed, opener) {
    var pop = document.createElement("div");
    pop.className = "ai-ed-feature-pop ai-ed-fa-pop";
    pop.innerHTML = '<div class="ai-ed-feature-search"><input type="search" class="ai-ed-feature-input" placeholder="' + editorEscapeAttr(I18N.iconSearch) + '"></div><div class="ai-ed-fa-grid"></div>';
    bar.appendChild(pop);
    var input = pop.querySelector("input");
    var grid = pop.querySelector(".ai-ed-fa-grid");

    function render(filter) {
        filter = String(filter || "").toLowerCase();
        grid.innerHTML = "";
        FEATHER_ICONS.filter(function(name) {
            return !filter || name.indexOf(filter) >= 0;
        }).forEach(function(name) {
            if (!window.feather || !feather.icons || !feather.icons[name]) return;
            var button = document.createElement("button");
            button.type = "button";
            button.className = "ai-ed-fa-item";
            button.title = name;
            button.innerHTML = featherIconHtml(name, 17);
            button.addEventListener("click", function() {
                editorInsertActive(shell, ed, featherIconHtml(name, 18) + "&nbsp;", "[FEATHER=" + name + "]");
                pop.classList.remove("show");
            });
            grid.appendChild(button);
        });
    }
    render("");
    input.addEventListener("input", function() {
        render(input.value);
    });
    pop.addEventListener("click", function(e) {
        e.stopPropagation();
    });
    opener.addEventListener("click", function(ev) {
        ev.stopPropagation();
        var was = pop.classList.contains("show");
        closeAll(shell);
        if (!was) {
            pop.classList.add("show");
            placePopup(pop, bar, opener, "center");
            requestAnimationFrame(function() {
                if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
            });
            setTimeout(function() {
                input.focus();
            }, 30);
        }
    });
}

function mkMusicPop(bar, shell, ed, opener) {
    var pop = document.createElement("div");
    pop.className = "ai-ed-feature-pop ai-ed-music-pop";
    pop.innerHTML = '<label class="ai-ed-feature-label">' + proofEscapeHtml(I18N.musicUrl) + '</label><input type="url" class="ai-ed-feature-input ai-ed-music-url" placeholder="https://.../music.mp3"><label class="ai-ed-feature-label">' + proofEscapeHtml(I18N.musicTitle) + '</label><input type="text" class="ai-ed-feature-input ai-ed-music-title"><button type="button" class="ai-ed-feature-btn ai-ed-music-add" style="width:100%;margin-top:9px">' + proofEscapeHtml(I18N.add) + "</button>";
    bar.appendChild(pop);
    var urlInput = pop.querySelector(".ai-ed-music-url");
    var titleInput = pop.querySelector(".ai-ed-music-title");

    function addMusic() {
        var url = editorSafeUrl(urlInput.value);
        if (!url) return;
        var title = titleInput.value.trim();
        var caption = title ? "<figcaption>" + proofEscapeHtml(title) + "</figcaption>" : "";
        editorInsertActive(shell, ed, '<figure class="ai-ed-audio">' + caption + '<audio controls preload="metadata" src="' + editorEscapeAttr(url) + '"></audio></figure><p><br></p>', "[AUDIO=" + String(title).replace(/["\]]/g, "") + "]" + url + "[/AUDIO]");
        urlInput.value = "";
        titleInput.value = "";
        pop.classList.remove("show");
    }
    pop.querySelector(".ai-ed-music-add").addEventListener("click", addMusic);
    [urlInput, titleInput].forEach(function(input) {
        input.addEventListener("keydown", function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                addMusic();
            }
        });
    });
    pop.addEventListener("click", function(e) {
        e.stopPropagation();
    });
    opener.addEventListener("click", function(ev) {
        ev.stopPropagation();
        var was = pop.classList.contains("show");
        closeAll(shell);
        if (!was) {
            pop.classList.add("show");
            placePopup(pop, bar, opener, "center");
            requestAnimationFrame(function() {
                if (pop.classList.contains("show")) placePopup(pop, bar, opener, "center");
            });
            setTimeout(function() {
                urlInput.focus();
            }, 30);
        }
    });
}

function htmlToBBCode(html) {
    var root = document.createElement("div");
    root.innerHTML = String(html || "");

    function walk(node) {
        if (node.nodeType === 3) return node.nodeValue || "";
        if (node.nodeType !== 1) return "";
        var tag = node.tagName.toLowerCase();
        var children = "";
        Array.prototype.forEach.call(node.childNodes, function(child) {
            children += walk(child);
        });

        if (tag === "br") return "\n";
        if (tag === "p" || tag === "div") return children + "\n\n";
        if (tag === "strong" || tag === "b") return "[B]" + children + "[/B]";
        if (tag === "em" || tag === "i" && !node.className) return "[I]" + children + "[/I]";
        if (tag === "u") return "[U]" + children + "[/U]";
        if (tag === "s" || tag === "strike" || tag === "del") return "[S]" + children + "[/S]";
        if (tag === "small") return "[SIZE=1]" + children + "[/SIZE]";
        if (/^h[1-4]$/.test(tag)) return "[SIZE=" + (8 - Number(tag.slice(1))) + "][B]" + children + "[/B][/SIZE]\n\n";
        if (tag === "blockquote") return "[QUOTE]" + children.trim() + "[/QUOTE]\n\n";
        if (tag === "pre") return "[CODE]" + (node.textContent || "") + "[/CODE]\n\n";
        if (tag === "code" && node.parentElement && node.parentElement.tagName.toLowerCase() === "pre") return node.textContent || "";
        if (tag === "code") return "[ICODE]" + children + "[/ICODE]";
        if (tag === "a") {
            var href = editorSafeUrl(node.getAttribute("href"));
            return href ? "[URL=" + href + "]" + children + "[/URL]" : children;
        }
        if (tag === "img") {
            var src = editorSafeUrl(node.getAttribute("src"));
            return src ? "[IMG]" + src + "[/IMG]" : "";
        }
        if (tag === "iframe") {
            var frame = editorSafeUrl(node.getAttribute("src"));
            return frame ? "[MEDIA]" + frame + "[/MEDIA]" : "";
        }
        if (tag === "audio") {
            var audio = editorSafeUrl(node.getAttribute("src"));
            return audio ? "[AUDIO]" + audio + "[/AUDIO]" : "";
        }
        if (tag === "figure" && node.querySelector("audio")) {
            var audioNode = node.querySelector("audio");
            var captionNode = node.querySelector("figcaption");
            var audioUrl = editorSafeUrl(audioNode.getAttribute("src"));
            var title = captionNode ? captionNode.textContent.trim() : "";
            return audioUrl ? "[AUDIO=" + title.replace(/["\]]/g, "") + "]" + audioUrl + "[/AUDIO]\n\n" : "";
        }
        if (tag === "details") {
            var summary = node.querySelector(":scope > summary");
            var title = summary ? summary.textContent.trim() : I18N.spoilerDefault;
            var body = "";
            Array.prototype.forEach.call(node.childNodes, function(child) {
                if (child !== summary) body += walk(child);
            });
            return '[SPOILER="' + title.replace(/["\]]/g, "") + '"]' + body.trim() + "[/SPOILER]\n\n";
        }
        if (tag === "span" && node.classList.contains("ai-ed-inline-spoiler")) return "[ISPOILER]" + children + "[/ISPOILER]";
        if ((tag === "svg" || tag === "i") && node.getAttribute("data-feather")) {
            var featherName = String(node.getAttribute("data-feather") || "").replace(/[^a-z0-9-]/gi, "");
            return featherName ? "[FEATHER=" + featherName + "]" : "";
        }
        if (tag === "i" && /(?:^|\s)fa-([a-z0-9-]+)/i.test(node.className || "")) {
            var match = (node.className || "").match(/(?:^|\s)fa-([a-z0-9-]+)/i);
            return match ? "[ICON=" + match[1] + "]" : "";
        }
        if (tag === "ul" || tag === "ol") {
            var type = tag === "ol" ? "=1" : "";
            var items = "";
            Array.prototype.forEach.call(node.children, function(li) {
                if (li.tagName && li.tagName.toLowerCase() === "li") items += "[*]" + walk(li).trim() + "\n";
            });
            return "[LIST" + type + "]\n" + items + "[/LIST]\n\n";
        }
        if (tag === "li") return children;
        return children;
    }

    var result = "";
    Array.prototype.forEach.call(root.childNodes, function(node) {
        result += walk(node);
    });
    return result.replace(/\n{3,}/g, "\n\n").trim();
}

function replaceNestedSpoilers(source) {
    var tagPattern = /\[SPOILER(?:=&quot;([^&]*)&quot;|=([^\]]+))?\]|\[\/SPOILER\]/gi;
    var root = {
        parts: []
    };
    var stack = [root];
    var lastIndex = 0;
    var match;

    while ((match = tagPattern.exec(source)) !== null) {
        stack[stack.length - 1].parts.push(source.slice(lastIndex, match.index));
        if (/^\[\/SPOILER\]/i.test(match[0])) {
            if (stack.length > 1) {
                var current = stack.pop();
                var label = current.title || proofEscapeHtml(I18N.spoilerDefault);
                stack[stack.length - 1].parts.push('<details class="ai-ed-spoiler"><summary>' + label + '</summary><div class="ai-ed-spoiler-body">' + current.parts.join("") + "</div></details>");
            } else {
                stack[0].parts.push(match[0]);
            }
        } else {
            stack.push({
                title: match[1] || match[2] || proofEscapeHtml(I18N.spoilerDefault),
                openTag: match[0],
                parts: []
            });
        }
        lastIndex = tagPattern.lastIndex;
    }

    stack[stack.length - 1].parts.push(source.slice(lastIndex));
    while (stack.length > 1) {
        var unclosed = stack.pop();
        stack[stack.length - 1].parts.push(unclosed.openTag + unclosed.parts.join(""));
    }
    return root.parts.join("");
}

function bbCodeToHtml(bbcode) {
    var source = proofEscapeHtml(String(bbcode || "").replace(/\r\n?/g, "\n"));
    var codeTokens = [];
    source = source.replace(/\[CODE\]([\s\S]*?)\[\/CODE\]/gi, function(_, code) {
        var token = "\u0000BC" + codeTokens.length + "\u0000";
        codeTokens.push("<pre><code>" + code + "</code></pre>");
        return token;
    });

    source = replaceNestedSpoilers(source);
    source = source
    .replace(/\[ISPOILER\]([\s\S]*?)\[\/ISPOILER\]/gi, '<span class="ai-ed-inline-spoiler" data-ai-spoiler="1">$1</span>')
    .replace(/\[ICODE\]([\s\S]*?)\[\/ICODE\]/gi, "<code>$1</code>")
    .replace(/\[B\]([\s\S]*?)\[\/B\]/gi, "<strong>$1</strong>")
    .replace(/\[I\]([\s\S]*?)\[\/I\]/gi, "<em>$1</em>")
    .replace(/\[U\]([\s\S]*?)\[\/U\]/gi, "<u>$1</u>")
    .replace(/\[S\]([\s\S]*?)\[\/S\]/gi, "<s>$1</s>")
    .replace(/\[SIZE=([^\]]+)\]([\s\S]*?)\[\/SIZE\]/gi, '<span style="font-size:$1em">$2</span>')
    .replace(/\[QUOTE\]([\s\S]*?)\[\/QUOTE\]/gi, "<blockquote>$1</blockquote>")
    .replace(/\[URL=([^\]]+)\]([\s\S]*?)\[\/URL\]/gi, function(_, url, label) {
        var clean = editorSafeUrl(String(url).replace(/&amp;/g, "&"));
        return clean ? '<a href="' + editorEscapeAttr(clean) + '" target="_blank" rel="noopener noreferrer">' + label + "</a>" : label;
    })
    .replace(/\[URL\]([\s\S]*?)\[\/URL\]/gi, function(_, url) {
        var clean = editorSafeUrl(String(url).replace(/&amp;/g, "&"));
        return clean ? '<a href="' + editorEscapeAttr(clean) + '" target="_blank" rel="noopener noreferrer">' + proofEscapeHtml(clean) + "</a>" : url;
    })
    .replace(/\[IMG\]([\s\S]*?)\[\/IMG\]/gi, function(_, url) {
        var clean = editorSafeUrl(String(url).replace(/&amp;/g, "&"));
        return clean ? '<img src="' + editorEscapeAttr(clean) + '" style="max-width:100%;">' : "";
    })
    .replace(/\[MEDIA\]([\s\S]*?)\[\/MEDIA\]/gi, function(_, url) {
        var clean = editorSafeUrl(String(url).replace(/&amp;/g, "&"));
        return clean ? '<iframe src="' + editorEscapeAttr(clean) + '" frameborder="0" allowfullscreen style="width:100%;height:400px"></iframe>' : "";
    })
    .replace(/\[AUDIO(?:=([^\]]*))?\]([\s\S]*?)\[\/AUDIO\]/gi, function(_, title, url) {
        var clean = editorSafeUrl(String(url).replace(/&amp;/g, "&"));
        if (!clean) return "";
        var caption = title ? "<figcaption>" + title + "</figcaption>" : "";
        return '<figure class="ai-ed-audio">' + caption + '<audio controls preload="metadata" src="' + editorEscapeAttr(clean) + '"></audio></figure>';
    })
    .replace(/\[FEATHER=([a-z0-9-]+)\]/gi, function(_, name) {
        return featherIconHtml(name, 18);
    })
    .replace(/\[ICON=([a-z0-9-]+)\]/gi, function(_, name) {
        return featherIconHtml(name, 18);
    });

    source = source.replace(/\[LIST(?:=1)?\]([\s\S]*?)\[\/LIST\]/gi, function(all, body) {
        var ordered = /\[LIST=1\]/i.test(all);
        var parts = body.split(/\[\*\]/).slice(1);
        var tag = ordered ? "ol" : "ul";
        return "<" + tag + ">" + parts.map(function(item) {
            return "<li>" + item.trim() + "</li>";
        }).join("") + "</" + tag + ">";
    });

    source = source.replace(/\u0000BC(\d+)\u0000/g, function(_, idx) {
        return codeTokens[Number(idx)] || "";
    });
    return source.split(/\n{2,}/).map(function(part) {
        var trimmed = part.trim();
        if (!trimmed) return "";
        if (/^<(?:pre|blockquote|details|ul|ol|figure|iframe)/i.test(trimmed)) return trimmed;
        return "<p>" + trimmed.replace(/\n/g, "<br>") + "</p>";
    }).join("");
}

function toggleBBCode(shell, content, box, ed, button, forceHtml) {
    var area = editorGetBBCodeArea(shell);
    if (!area) {
        area = document.createElement("textarea");
        area.className = "ai-ed-bbcode-area";
        area.spellcheck = false;
        content.insertBefore(area, content.querySelector(".ai-ed-bar-wrap"));
    }
    var enabled = shell.classList.contains("ai-ed-bbcode-mode");
    if (forceHtml === true) enabled = true;
    if (!enabled) {
        area.value = htmlToBBCode(ed.html.get());
        box.style.display = "none";
        shell.classList.add("ai-ed-bbcode-mode");
        button.classList.add("is-on");
        area.focus();
    } else {
        ed.html.set(bbCodeToHtml(area.value));
        box.style.display = "";
        shell.classList.remove("ai-ed-bbcode-mode");
        button.classList.remove("is-on");
        try {
            ed.events.focus(true);
        } catch (e) {}
        setTimeout(function() {
            if (window.feather && feather.replace) {
                try {
                    feather.replace({
                        width: 18,
                        height: 18,
                        "stroke-width": 2
                    });
                } catch (e) {}
            }
        }, 0);
    }
    if (shell.__saveEditorDraft) shell.__saveEditorDraft(false);
}

function setFullscreenButtonState(button, enabled) {
    if (!button) return;
    button.classList.toggle("is-on", enabled);
    button.setAttribute("data-tip", enabled ? '' + 'Tam ekrandan çık' + '' : I18N.fullscreen);
    button.innerHTML = '<i data-feather="' + (enabled ? "minimize" : "maximize") + '"></i>';
    if (window.feather && feather.replace) {
        try {
            feather.replace({
                width: 14,
                height: 14,
                "stroke-width": 2
            });
        } catch (e) {}
    }
}

function restoreEditorFromFullscreen(shell, button) {
    if (!shell || !shell.__aiFullscreenActive) return;
    var placeholder = shell.__aiFullscreenPlaceholder;
    if (placeholder && placeholder.parentNode) placeholder.parentNode.insertBefore(shell, placeholder);
    if (placeholder && placeholder.parentNode) placeholder.parentNode.removeChild(placeholder);
    shell.classList.remove("ai-ed-fullscreen");
    shell.__aiFullscreenActive = false;
    shell.__aiFullscreenPlaceholder = null;
    document.body.classList.remove("ai-ed-body-fullscreen");
    setFullscreenButtonState(button, false);
    setTimeout(function() {
        try {
            var editable = shell.querySelector(".fr-element.fr-view");
            if (editable) editable.focus();
        } catch (e) {}
    }, 30);
}

function toggleEditorFullscreen(shell, button) {
    if (shell.__aiFullscreenActive) {
        if (window.Swal && Swal.isVisible && Swal.isVisible()) Swal.close();
        else restoreEditorFromFullscreen(shell, button);
        return;
    }

    if (!window.Swal || typeof Swal.fire !== "function") {
        var fallbackEnabled = shell.classList.toggle("ai-ed-fullscreen");
        document.body.classList.toggle("ai-ed-body-fullscreen", fallbackEnabled);
        setFullscreenButtonState(button, fallbackEnabled);
        return;
    }

    var placeholder = document.createComment("zonely-editor-fullscreen");
    shell.parentNode.insertBefore(placeholder, shell);
    shell.__aiFullscreenPlaceholder = placeholder;
    shell.__aiFullscreenActive = true;
    document.body.classList.add("ai-ed-body-fullscreen");
    setFullscreenButtonState(button, true);

    Swal.fire({
        html: '<div class="ai-editor-fullscreen-host"></div>',
        showConfirmButton: false,
        showCancelButton: false,
        showCloseButton: true,
        allowOutsideClick: false,
        allowEscapeKey: true,
        heightAuto: false,
        target: document.body,
        customClass: {
            container: "ai-editor-fullscreen-container",
            popup: "ai-editor-fullscreen-popup",
            htmlContainer: "ai-editor-fullscreen-html"
        },
        didOpen: function(popup) {
            var host = popup.querySelector(".ai-editor-fullscreen-host");
            if (host) {
                host.appendChild(shell);
                shell.classList.add("ai-ed-fullscreen");
                setTimeout(repositionOpenPopups, 30);
            }
        },
        willClose: function() {
            restoreEditorFromFullscreen(shell, button);
        }
    }).then(function() {
        restoreEditorFromFullscreen(shell, button);
    });
}

function editorDraftKey(shell, ed) {
    var source = null;
    try {
        source = ed.$oel && ed.$oel.get ? ed.$oel.get(0) : null;
    } catch (e) {}
    var identity = source && (source.id || source.name) ? (source.id || source.name) : "editor-" + Array.prototype.indexOf.call(document.querySelectorAll(".ai-ed-shell"), shell);
    return "zonely_editor_draft_v3:" + location.host + location.pathname + location.search + ":" + identity;
}

function setupEditorDrafts(shell, content, box, ed, draftButton, bbcodeButton) {
    var key = editorDraftKey(shell, ed);
    var timer = null;

    function currentPayload() {
        var area = editorGetBBCodeArea(shell);
        var inBB = shell.classList.contains("ai-ed-bbcode-mode") && area;
        return {
            mode: inBB ? "bbcode" : "html",
            content: inBB ? area.value : ed.html.get(),
            saved_at: Date.now()
        };
    }

    function save(showMessage) {
        clearTimeout(timer);
        try {
            localStorage.setItem(key, JSON.stringify(currentPayload()));
            if (showMessage) editorNotify("success", I18N.draftSaved);
        } catch (e) {}
    }

    function restore(showMessage) {
        var raw = null;
        try {
            raw = localStorage.getItem(key);
        } catch (e) {}
        if (!raw) {
            if (showMessage) editorNotify("warning", I18N.draftMissing);
            return false;
        }
        try {
            var data = JSON.parse(raw);
            var html = data.mode === "bbcode" ? bbCodeToHtml(data.content || "") : String(data.content || "");
            ed.html.set(html);
            var area = editorGetBBCodeArea(shell);
            if (area) area.value = htmlToBBCode(html);
            if (showMessage) editorNotify("success", I18N.draftRestored);
            return true;
        } catch (e) {
            return false;
        }
    }

    function clear(showMessage) {
        try {
            localStorage.removeItem(key);
        } catch (e) {}
        if (showMessage) editorNotify("success", I18N.draftDeleted);
    }

    function queueSave() {
        clearTimeout(timer);
        timer = setTimeout(function() {
        }, 600);
    }

    shell.__saveEditorDraft = save;
    shell.__restoreEditorDraft = restore;
    shell.__clearEditorDraft = clear;

    var form = shell.closest("form");
    if (form) {
        form.addEventListener("submit", function() {
            if (shell.classList.contains("ai-ed-bbcode-mode")) toggleBBCode(shell, content, box, ed, bbcodeButton, true);
            save(false);
        });
    }
}

function upgradeEditor(ed) {
    if (!ed || !ed.$box || !ed.$box.get) return false;
    var box = ed.$box.get(0);
    if (!box) return false;
    if (box.dataset.aiDone === "1" && box.closest(".ai-ed-shell")) return true;

    try {
        var originalSource =
        ed.$oel && ed.$oel.get
        ? ed.$oel.get(0)
        : null;

        if (
        originalSource &&
        originalSource.matches &&
        originalSource.matches('textarea') &&
        originalSource.closest &&
        originalSource.closest(
        '[data-zonely-consultation-drawer="1"]'
        )
        ) {
            originalSource.style.setProperty(
            'display',
            'none',
            'important'
            );
            originalSource.style.setProperty(
            'visibility',
            'hidden',
            'important'
            );
            originalSource.setAttribute(
            'data-zonely-froala-source-hidden',
            '1'
            );
        }
    } catch (e) {}

    var sourceId = "";

    try {
        var sourceElement =
        ed.$oel && ed.$oel.get
        ? ed.$oel.get(0)
        : null;

        if (
        sourceElement &&
        typeof window.zonelyEnsureFroalaEditorId === "function"
        ) {
            sourceId =
            window.zonelyEnsureFroalaEditorId(sourceElement);
        }
    } catch (e) {}

    if (!sourceId) {
        sourceId = String(
        box.getAttribute(
        "data-zonely-froala-source-id"
        ) || ""
        ).trim();
    }

    if (sourceId) {
        box.setAttribute(
        "data-zonely-froala-source-id",
        sourceId
        );
    }

    box.setAttribute("data-zonely-custom-editor-pending", "1");

    if (!box.__zonelyCustomEditorFallbackTimer) {
        box.__zonelyCustomEditorFallbackTimer = window.setTimeout(function() {
            if (
            box.dataset.aiDone !== "1" ||
            !box.closest ||
            !box.closest(".ai-ed-shell")
            ) {
                box.removeAttribute("data-zonely-custom-editor-pending");
            }

            box.__zonelyCustomEditorFallbackTimer = null;
        }, 1100);
    }

    if (
    box.dataset.aiDone === "1" &&
    box.closest &&
    box.closest(".ai-ed-shell")
    ) {
        return true;
    }

    if (box.dataset.aiBuilding === "1") {
        return false;
    }

    box.dataset.aiBuilding = "1";

    try {
        if (ed.opts) { ed.opts.quickInsertEnabled = false; if (!(Number(ed.opts.charCounterMax) >= 0)) ed.opts.charCounterCount = false; }
            if (!(Number(opts.charCounterMax) >= 0)) opts.charCounterCount = false;
    } catch (e) {}
    try {
        box.querySelectorAll(".fr-quick-insert,.fr-qi-helper").forEach(function(e) {
            e.remove();
        });
    } catch (e) {}

    var shell = document.createElement("div");
    shell.className = "ai-ed-shell";

    if (sourceId) {
        shell.id = "zonely_custom_editor_" + sourceId;
        shell.setAttribute(
        "data-zonely-editor-for",
        sourceId
        );
    }

    var content = document.createElement("div");
    content.className = "ai-ed-content";

    var barWrap = document.createElement("div");
    barWrap.className = "ai-ed-bar-wrap";
    var bar = document.createElement("div");
    bar.className = "ai-ed-bar";

    bar.appendChild(mkBtn(FI.bold, "bold", I18N.bold));
    bar.appendChild(mkBtn(FI.italic, "italic", I18N.italic));
    bar.appendChild(mkBtn(FI.underline, "underline", I18N.underline));
    bar.appendChild(mkBtn(FI.strike, "strike", I18N.strike));

    var discordBtn = mkBtn(FI.discord, "discord", I18N.discord, true);
    bar.appendChild(discordBtn);
    mkDiscordMenu(bar, shell, ed, discordBtn);

    bar.appendChild(mkSep());

    var headBtn = mkBtn(FI.heading, "heading", I18N.heading, true);
    bar.appendChild(headBtn);
    mkDropdown(bar, headBtn, [{
        title: I18N.headingTitle
    },
    {
        label: I18N.paragraph,
        value: "N"
    },
    {
        label: I18N.heading1,
        value: "H1"
    },
    {
        label: I18N.heading2,
        value: "H2"
    },
    {
        label: I18N.heading3,
        value: "H3"
    },
    {
        label: I18N.heading4,
        value: "H4"
    },
    {
        label: I18N.codeBlock,
        value: "PRE"
    }
    ], function(v) {
        try {
            ed.events.focus(true);
            if (ed.paragraphFormat && ed.paragraphFormat.apply) ed.paragraphFormat.apply(v);
        } catch (e) {}
    });

    var fontBtn = mkBtn(FI.font, "fontFamily", I18N.fontFamily, true);
    bar.appendChild(fontBtn);
    mkDropdown(bar, fontBtn, [{
        title: I18N.fontTitle
    },
    {
        label: "Arial",
        value: "Arial"
    },
    {
        label: "Verdana",
        value: "Verdana"
    },
    {
        label: "Tahoma",
        value: "Tahoma"
    },
    {
        label: "Georgia",
        value: "Georgia"
    },
    {
        label: "Times New Roman",
        value: "Times New Roman"
    },
    {
        label: "Courier New",
        value: "Courier New"
    }
    ], function(v) {
        try {
            ed.events.focus(true);
            if (ed.fontFamily && ed.fontFamily.apply) ed.fontFamily.apply(v);
        } catch (e) {}
    });

    var sizeBtn = mkBtn(FI.fontSize, "fontSize", I18N.fontSize, true);
    bar.appendChild(sizeBtn);
    mkDropdown(bar, sizeBtn, [{
        title: I18N.sizeTitle
    },
    {
        label: "12px",
        value: "12"
    },
    {
        label: "14px",
        value: "14"
    },
    {
        label: "16px",
        value: "16"
    },
    {
        label: "18px",
        value: "18"
    },
    {
        label: "22px",
        value: "22"
    },
    {
        label: "28px",
        value: "28"
    },
    {
        label: "36px",
        value: "36"
    }
    ], function(v) {
        try {
            ed.events.focus(true);
            if (ed.fontSize && ed.fontSize.apply) ed.fontSize.apply(v + "px");
        } catch (e) {}
    });

    mkColorPop(bar, ed);

    bar.appendChild(mkSep());

    var alignBtn = mkBtn(FI.alignL, "align", I18N.align, true);
    bar.appendChild(alignBtn);
    mkDropdown(bar, alignBtn, [{
        title: I18N.align
    },
    {
        label: I18N.alignLeft,
        value: "left"
    },
    {
        label: I18N.alignCenter,
        value: "center"
    },
    {
        label: I18N.alignRight,
        value: "right"
    },
    {
        label: I18N.alignJustify,
        value: "justify"
    }
    ], function(v) {
        try {
            ed.events.focus(true);
            if (ed.align && ed.align.apply) ed.align.apply(v);
        } catch (e) {}
    });

    var ulBtn = mkBtn(FI.ul, "ul", I18N.ul, true);
    bar.appendChild(ulBtn);
    mkDropdown(bar, ulBtn, [{
        title: I18N.ul
    },
    {
        label: I18N.default,
        value: "default"
    },
    {
        label: "Circle",
        value: "circle"
    },
    {
        label: "Disc",
        value: "disc"
    },
    {
        label: "Square",
        value: "square"
    }
    ], function(v) {
        try {
            ed.events.focus(true);
            ed.lists.format("UL");
        } catch (e) {}
        if (v !== "default") {
            try {
                var el = window.getSelection().anchorNode;
                var ul = el.closest ? el.closest("ul") : el.parentNode.closest("ul");
                if (ul) ul.style.listStyleType = v;
            } catch (e) {}
        }
    });

    var olBtn = mkBtn(FI.ol, "ol", I18N.ol, true);
    bar.appendChild(olBtn);
    mkDropdown(bar, olBtn, [{
        title: I18N.ol
    },
    {
        label: I18N.default,
        value: "default"
    },
    {
        label: "Lower Alpha",
        value: "lower-alpha"
    },
    {
        label: "Lower Greek",
        value: "lower-greek"
    },
    {
        label: "Lower Roman",
        value: "lower-roman"
    },
    {
        label: "Upper Alpha",
        value: "upper-alpha"
    },
    {
        label: "Upper Roman",
        value: "upper-roman"
    }
    ], function(v) {
        try {
            ed.events.focus(true);
            ed.lists.format("OL");
        } catch (e) {}
        if (v !== "default") {
            try {
                var el = window.getSelection().anchorNode;
                var ol = el.closest ? el.closest("ol") : el.parentNode.closest("ol");
                if (ol) ol.style.listStyleType = v;
            } catch (e) {}
        }
    });

    bar.appendChild(mkBtn(FI.hr, "hr", I18N.hr));
    bar.appendChild(mkSep());

    var linkBtn = mkBtn(FI.link, "insertLink", I18N.link);
    bar.appendChild(linkBtn);
    mkLinkPop(bar, shell, ed, linkBtn);

    var imgBtn = mkBtn(FI.image, "insertImage", I18N.image);
    bar.appendChild(imgBtn);
    mkImagePop(bar, shell, ed, imgBtn);

    var vidBtn = mkBtn(FI.video, "insertVideo", I18N.video);
    bar.appendChild(vidBtn);
    mkVideoPop(bar, shell, ed, vidBtn);

    var musicBtn = mkBtn(FI.music, "music", I18N.music);
    bar.appendChild(musicBtn);
    mkMusicPop(bar, shell, ed, musicBtn);

    var klipyBtn = mkBtn(FI.klipy, "klipy", I18N.klipy);
    bar.appendChild(klipyBtn);
    mkKlipyPop(bar, shell, ed, klipyBtn);

    var featherBtn = mkBtn(FI.featherIcons, "featherIcons", I18N.featherIcons);
    bar.appendChild(featherBtn);
    featherBtn.addEventListener("click", function() { mkFeatherIconsPop(bar, shell, ed, featherBtn); }, { capture: true, once: true });

    var spoilerBtn = mkBtn(FI.spoiler, "spoiler", I18N.spoiler);
    bar.appendChild(spoilerBtn);
    spoilerBtn.addEventListener("click", function(ev) {
        ev.stopPropagation();
        closeAll(shell);
        openSpoilerPrompt(shell, ed);
    });

    bar.appendChild(mkSep());

    var htmlBtn = mkBtn(FI.code, "html", I18N.html);
    bar.appendChild(htmlBtn);

    var bbcodeBtn = mkBtn(FI.bbcode, "bbcode", I18N.bbcode);
    bar.appendChild(bbcodeBtn);
    bbcodeBtn.addEventListener("click", function(ev) {
        ev.stopPropagation();
        closeAll(shell);
        toggleBBCode(shell, content, box, ed, bbcodeBtn, false);
    });

    var fullscreenBtn = mkBtn(FI.fullscreen, "fullscreen", I18N.fullscreen);
    bar.appendChild(fullscreenBtn);
    fullscreenBtn.addEventListener("click", function(ev) {
        ev.stopPropagation();
        closeAll(shell);
        toggleEditorFullscreen(shell, fullscreenBtn);
    });

    bar.appendChild(mkSep());

    var emojiBtn = mkBtn(FI.emoji, "emoji", I18N.emoji);
    bar.appendChild(emojiBtn);
    emojiBtn.addEventListener("click", function() { mkEmojiPop(bar, ed, emojiBtn); }, { capture: true, once: true });

    var tableBtn = mkBtn(FI.table, "table", I18N.tableLabel);
    bar.appendChild(tableBtn);
    tableBtn.addEventListener("click", function() { mkTablePop(bar, ed, tableBtn); }, { capture: true, once: true });

    bar.appendChild(mkSep());

    bar.appendChild(mkBtn(FI.undo, "undo", I18N.undo));
    bar.appendChild(mkBtn(FI.redo, "redo", I18N.redo));

    var draftBtn = mkBtn(FI.draft, "drafts", I18N.drafts, true);
    bar.appendChild(draftBtn);
    mkDropdown(bar, draftBtn, [{
        title: I18N.drafts
    },
    {
        label: I18N.draftSave,
        value: "save"
    },
    {
        label: I18N.draftRestore,
        value: "restore"
    },
    {
        label: I18N.draftClear,
        value: "clear"
    }
    ], function(action) {
        if (action === "save" && shell.__saveEditorDraft) shell.__saveEditorDraft(true);
        if (action === "restore" && shell.__restoreEditorDraft) shell.__restoreEditorDraft(true);
        if (action === "clear" && shell.__clearEditorDraft) shell.__clearEditorDraft(true);
    });

    var aiBtn = mkBtn(FI.ai, "aiGenerate", I18N.ai);
    bar.appendChild(aiBtn);
    aiBtn.addEventListener("click", function(ev) {
        ev.stopPropagation();
        openAIPrompt(ed, aiBtn);
    });

    barWrap.appendChild(bar);


    var parent = box.parentNode;
    parent.insertBefore(shell, box);
    shell.appendChild(content);
    content.appendChild(box);
    content.appendChild(barWrap);


    setupEditorDrafts(shell, content, box, ed, draftBtn, bbcodeBtn);
    shell.__zonelyCommitEditor = function () {
        if (shell.classList.contains("ai-ed-bbcode-mode")) toggleBBCode(shell, content, box, ed, bbcodeBtn, true);
    };
    setupLiveDiscordPreview(ed);

    var syncEditorPlaceholder = function() {
        var editable = ed.$el && ed.$el[0];
        var hasContent = !!editable && (!!editable.textContent.replace(/[\s\u200B-\u200D\uFEFF]/g, "") ||
            !!editable.querySelector("img,video,audio,iframe,table,hr,details,pre,blockquote"));

        if (box.getAttribute("data-zonely-editor-has-content") !== (hasContent ? "1" : "0")) box.setAttribute("data-zonely-editor-has-content", hasContent ? "1" : "0");

        var placeholder =
        box.querySelector(".fr-placeholder");

        if (placeholder) {
            if (hasContent) {
                placeholder.style.setProperty(
                "display",
                "none",
                "important"
                );
            } else {
                placeholder.style.removeProperty(
                "display"
                );
            }
        }
    };

    try {
        if (ed.events && ed.events.on) {
            ed.events.on(
            "contentChanged",
            syncEditorPlaceholder
            );
            ed.events.on(
            "keyup",
            syncEditorPlaceholder
            );
            ed.events.on(
            "commands.after",
            syncEditorPlaceholder
            );
        }
    } catch (e) {}

    try {
        var placeholderEditable =
        ed &&
        ed.$el &&
        ed.$el.get
        ? ed.$el.get(0)
        : null;

        if (
        placeholderEditable &&
        placeholderEditable.dataset
        ) {
            if (
            placeholderEditable.dataset
            .zonelyPlaceholderSync !== "1"
            ) {
                placeholderEditable.dataset
                .zonelyPlaceholderSync = "1";

                placeholderEditable.addEventListener(
                "input",
                syncEditorPlaceholder
                );

                placeholderEditable.addEventListener(
                "paste",
                function() {
                    window.setTimeout(
                    syncEditorPlaceholder,
                    0
                    );
                }
                );

                placeholderEditable.addEventListener(
                "cut",
                function() {
                    window.setTimeout(
                    syncEditorPlaceholder,
                    0
                    );
                }
                );
            }
        }
    } catch (e) {}

    syncEditorPlaceholder();

    window.setTimeout(
    syncEditorPlaceholder,
    0
    );

    window.setTimeout(
    syncEditorPlaceholder,
    100
    );

    shell.addEventListener("click", function(e) {
        var spoiler = e.target && e.target.closest ? e.target.closest(".ai-ed-inline-spoiler") : null;
        if (spoiler) spoiler.classList.toggle("is-revealed");
    });

    var editorListeners = new AbortController();
    ed.events.on("destroy", function () {
        editorListeners.abort();
        closeAll(shell);
        if (shell.__aiFullscreenActive) {
            if (window.Swal?.isVisible?.()) window.Swal.close();
            restoreEditorFromFullscreen(shell, fullscreenBtn);
        }
    });
    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape" && shell.__aiFullscreenActive && (!window.Swal || !Swal.isVisible || !Swal.isVisible())) {
            restoreEditorFromFullscreen(shell, fullscreenBtn);
        }
    }, { signal: editorListeners.signal });

    document.addEventListener("click", function() {
        closeAll(shell);
    }, { signal: editorListeners.signal });
    shell.addEventListener("click", function(e) {
        var insidePopup = e.target && e.target.closest ? e.target.closest(".ai-ed-dd,.ai-ed-emoji-pop,.ai-ed-tbl-pop,.ai-ed-img-pop,.ai-ed-link-pop,.ai-ed-color-pop,.ai-ed-vid-pop,.ai-ed-feature-pop") : null;
        if (!insidePopup) closeAll(shell);
        e.stopPropagation();
    });

    shell.querySelectorAll("[data-cmd]").forEach(function(b) {
        b.addEventListener("click", function() {
            var cmd = b.getAttribute("data-cmd");
            if (["emoji", "table", "heading", "fontFamily", "fontSize", "insertImage", "insertLink", "textColor", "insertVideo", "aiGenerate", "align", "ul", "ol", "discord", "music", "klipy", "featherIcons", "spoiler", "bbcode", "fullscreen", "drafts"].indexOf(cmd) >= 0) return;

            closeAll(shell);
            try {
                ed.events.focus(true);
            } catch (e) {}
            try {
                switch (cmd) {
                case "bold":
                    ed.commands.bold();
                    break;
                case "italic":
                    ed.commands.italic();
                    break;
                case "underline":
                    ed.commands.underline();
                    break;
                case "strike":
                    ed.commands.strikeThrough();
                    break;
                case "quote":
                    try {
                        if (ed.quote && ed.quote.apply) ed.quote.apply();
                        else document.execCommand("formatBlock", false, "blockquote");
                    } catch (e) {}
                    break;
                case "hr":
                    ed.commands.insertHR();
                    break;
                case "undo":
                    ed.commands.undo();
                    break;
                case "redo":
                    ed.commands.redo();
                    break;
                case "clearFormat":
                    ed.commands.clearFormatting();
                    break;
                case "html":
                    if (ed.codeView && ed.codeView.toggle) {
                        ed.codeView.toggle();
                        shell.classList.toggle("ai-ed-codeview");
                    }
                    break;
                }
            } catch (e) {}
            setTimeout(function() {
                refreshBtns(shell, ed);
            }, 30);
        });
    });

    try {
        var toolbarFrame = 0;
        ed.events.on("keyup", function() {
            if (toolbarFrame) return;
            toolbarFrame = requestAnimationFrame(function() {
                toolbarFrame = 0; if (shell.isConnected) refreshBtns(shell, ed);
            });
        });
        ed.events.on("mouseup", function() {
            refreshBtns(shell, ed);
        });
        ed.events.on("commands.after", function() {
            refreshBtns(shell, ed);
        });
    } catch (e) {}
    shell.querySelectorAll("i[data-feather]").forEach(function(icon) {
        var glyph = window.feather?.icons?.[icon.dataset.feather];
        if (glyph) icon.outerHTML = glyph.toSvg({ width: 14, height: 14, "aria-hidden": "true" });
    });

    box.dataset.aiDone = "1";
    box.dataset.aiBuilding = "0";
    box.setAttribute("data-zonely-custom-editor-ready", "1");
    box.removeAttribute("data-zonely-custom-editor-pending");

    if (box.__zonelyCustomEditorFallbackTimer) {
        window.clearTimeout(box.__zonelyCustomEditorFallbackTimer);
        box.__zonelyCustomEditorFallbackTimer = null;
    }

    return true;
}

function getAISessionId() {
    var sid = localStorage.getItem(AI_SESSION_KEY);
    if (!sid) {
        sid = "sess_" + Math.random().toString(16).slice(2);
        localStorage.setItem(AI_SESSION_KEY, sid);
    }
    return sid;
}

function htmlFromPlain(text) {
    return String(text).trim().split(/\n{2,}/).map(function(b) {
        return "<p>" + b.replace(/\n/g, "<br>") + "</p>";
    }).join("");
}

function callAskAPI(prompt, cb) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", AI_ENDPOINT, true);
    xhr.setRequestHeader("Content-Type", "application/json");
    xhr.setRequestHeader("Accept", "application/json");
    xhr.onload = function() {
        try {
            var j = JSON.parse(xhr.responseText);
            if (j && j.ok === true && typeof j.answer === "string") cb(null, j.answer);
            else cb(I18N.invalidResponse);
        } catch (e) {
            cb(e);
        }
    };
    xhr.onerror = function() {
        cb(I18N.connectionError);
    };
    xhr.send(JSON.stringify({
        prompt: prompt,
        session_id: getAISessionId(),
        domain: location.host,
        fast: 1,
        max_tokens: 384
    }));
}

function openAIPrompt(ed, aiBtn) {
    if (window.Swal) {
        var sending = false;
        Swal.fire({
            title: '<span style="font-size:22px">✨</span> ' + 'İçerik oluştur' + '',
            html: '<div style="position:relative"><textarea id="aiPrompt" style="width:100%;min-height:120px;border:1px solid var(--bs-border-color);border-radius:10px;background:var(--bs-body-bg);color:var(--bs-body-color);padding:10px;font-size:14px;resize:none;outline:none"></textarea></div><div id="aiErr" style="color:#ff5252;font-size:12px;margin-top:6px" hidden></div>',
            showConfirmButton: true,
            confirmButtonText: '' + 'Gönder' + '',
            showCancelButton: true,
            cancelButtonText: '' + 'Kapat' + '',
            target: document.body,
            customClass: {
                container: 'ai-swal-container',
                popup: 'ai-swal'
            },
            preConfirm: function() {
                var val = document.getElementById('aiPrompt').value.trim();
                if (!val) {
                    Swal.showValidationMessage('' + 'Lütfen bir metin girin.' + '');
                    return false;
                }
                return new Promise(function(resolve) {
                    if (aiBtn) {
                        aiBtn.classList.add("is-on");
                    }
                    callAskAPI(val, function(err, answer) {
                        if (aiBtn) aiBtn.classList.remove("is-on");
                        if (err) {
                            Swal.showValidationMessage(String(err));
                            resolve(false);
                            return;
                        }
                        try {
                            ed.events.focus(true);
                        } catch (e) {}
                        insertHtml(ed, htmlFromPlain(answer));
                        resolve(true);
                    });
                });
            }
        });
    } else {
        var v = prompt('' + 'Ne yazılsın?' + '');
        if (!v) return;
        if (aiBtn) aiBtn.classList.add("is-on");
        callAskAPI(v.trim(), function(err, answer) {
            if (aiBtn) aiBtn.classList.remove("is-on");
            if (err) return;
            try {
                ed.events.focus(true);
            } catch (e) {}
            insertHtml(ed, htmlFromPlain(answer));
        });
    }
}

function patchV2() {
    if (!window.jQuery || !window.jQuery.fn.froalaEditor) return;
    if (window.__AI_FV2P__) return;
    window.__AI_FV2P__ = true;
    var orig = window.jQuery.fn.froalaEditor;
    window.jQuery.fn.froalaEditor = function() {
        var args = Array.prototype.slice.call(arguments);
        var currentSet = this;

        try {
            if (
            currentSet &&
            typeof currentSet.each === "function" &&
            typeof window.zonelyEnsureFroalaEditorId === "function"
            ) {
                currentSet.each(function() {
                    window.zonelyEnsureFroalaEditorId(this);
                });
            }
        } catch (e) {}
        if (args.length === 0 || typeof args[0] === "object") {
            var o = args[0] || {};
            o.toolbarSticky = false;
            o.quickInsertEnabled = false;
            if (!(Number(o.charCounterMax) >= 0)) o.charCounterCount = false;
            o.quickInsertButtons = [];
            o.theme = o.theme || "dark";
            o.language = o.language || "tr";
            var ev = o.events || {};
            o.events = ev;
            var old = ev.initialized;
            ev.initialized = function() {
                try {
                    if (typeof old === "function") old.apply(this, arguments);
                } catch (e) {}

                try {
                    var source =
                    this &&
                    this.$oel &&
                    this.$oel.get
                    ? this.$oel.get(0)
                    : null;

                    if (
                    source &&
                    typeof window.zonelyEnsureFroalaEditorId === "function"
                    ) {
                        window.zonelyEnsureFroalaEditorId(source);
                    }
                } catch (e) {}

                upgradeEditor(this);
            };
            args[0] = o;
        }
        return orig.apply(this, args);
    };
    for (var k in orig) {
        if (orig.hasOwnProperty(k)) {
            try {
                window.jQuery.fn.froalaEditor[k] = orig[k];
            } catch (e) {}
        }
    }
}

function patchV3() {
    if (!window.FroalaEditor || window.__AI_FV3P__) return;
    window.__AI_FV3P__ = true;
    var Orig = window.FroalaEditor;
    window.__AI_ORIG_FROALA__ = Orig;

    function P(el, opts, cb) {
        opts = opts || {};
        opts.toolbarSticky = false;
        opts.quickInsertEnabled = false;
            if (!(Number(opts.charCounterMax) >= 0)) opts.charCounterCount = false;
        opts.quickInsertButtons = [];
        opts.theme = opts.theme || "dark";
        opts.language = opts.language || "tr";
        var ev = opts.events || {};
        opts.events = ev;
        var old = ev.initialized;
        ev.initialized = function() {
            try {
                if (typeof old === "function") old.apply(this, arguments);
            } catch (e) {}
            upgradeEditor(this);
        };
        return new Orig(el, opts, cb);
    }
    Object.keys(Orig).forEach(function(k) {
        try {
            P[k] = Orig[k];
        } catch (e) {}
    });
    P.DEFAULTS = Orig.DEFAULTS || {};
    if (Orig.INSTANCES) P.INSTANCES = Orig.INSTANCES;
    window.FroalaEditor = P;
}

function tryUpgrade(root) {
    root = root && root.querySelectorAll ? root : document;

    if (window.jQuery) {
        var sources = [];

        if (
        root.nodeType === 1 &&
        root.matches &&
        root.matches("[data-toggle='textEditor'], .codeEditor, .codeEditor2, [data-zonely-froala-id]")
        ) {
            sources.push(root);
        }

        Array.prototype.forEach.call(
        root.querySelectorAll("[data-toggle='textEditor'], .codeEditor, .codeEditor2, [data-zonely-froala-id]"),
        function(source) {
            if (sources.indexOf(source) === -1) {
                sources.push(source);
            }
        }
        );

        sources.forEach(function(source) {
            try {
                var instance = window.jQuery(source).data("froala.editor");

                if (instance) {
                    try {
                        upgradeEditor(instance);
                    } catch (error) {
                        var instanceBox =
                        instance.$box && instance.$box.get
                        ? instance.$box.get(0)
                        : null;

                        if (instanceBox) {
                            delete instanceBox.dataset.aiDone;
                            delete instanceBox.dataset.aiBuilding;
                            instanceBox.removeAttribute(
                            "data-zonely-custom-editor-ready"
                            );
                            instanceBox.removeAttribute(
                            "data-zonely-custom-editor-pending"
                            );
                        }
                    }
                }
            } catch (e) {}
        });
    }

    root.querySelectorAll(".fr-box.fr-basic").forEach(function(box) {
        if (box.dataset.aiDone === "1") return;
        try {
            var el = box.querySelector(".fr-element");
            if (!el) return;
            var inst = null;
            if (window.jQuery) {
                try {
                    inst = window.jQuery(el).data("froala.editor") || window.jQuery(box).data("froala.editor");
                } catch (e) {}
                if (!inst) {
                    try {
                        var $p = window.jQuery(box).closest("[data-froala],.froala-editor");
                        if ($p.length) inst = $p.data("froala.editor");
                    } catch (e) {}
                }
            }
            if (!inst) {
                var pools = [
                window.FroalaEditor && window.FroalaEditor.INSTANCES,
                window.__AI_ORIG_FROALA__ && window.__AI_ORIG_FROALA__.INSTANCES,
                window.jQuery && window.jQuery.FroalaEditor && window.jQuery.FroalaEditor.INSTANCES
                ];
                for (var p = 0; p < pools.length; p++) {
                    if (!pools[p]) continue;
                    for (var i = 0; i < pools[p].length; i++) {
                        try {
                            if (pools[p][i] && pools[p][i].$el && pools[p][i].$el.get(0) === el) {
                                inst = pools[p][i];
                                break;
                            }
                        } catch (e) {}
                    }
                    if (inst) break;
                }
            }
            if (inst) {
                try {
                    upgradeEditor(inst);
                } catch (error) {
                    delete box.dataset.aiDone;
                    delete box.dataset.aiBuilding;
                    box.removeAttribute("data-zonely-custom-editor-ready");
                    box.removeAttribute("data-zonely-custom-editor-pending");
                }
            }
        } catch (e) {}
    });
}

var customUpgradeTimer = 0;

function patchAndUpgrade(root) {
    patchV2();
    patchV3();
    tryUpgrade(root || document);
}

function schedulePatchAndUpgrade(root, delay) {
    window.clearTimeout(customUpgradeTimer);

    customUpgradeTimer = window.setTimeout(function() {
        patchAndUpgrade(root || document);
    }, typeof delay === "number" ? delay : 0);
}

window.zonelyEnhanceFroalaInstance = function(instance) {
    if (!instance) return false;

    patchV2();
    patchV3();

    try {
        return upgradeEditor(instance) === true;
    } catch (error) {
        try {
            var box =
            instance.$box && instance.$box.get
            ? instance.$box.get(0)
            : null;

            if (box) {
                delete box.dataset.aiDone;
                delete box.dataset.aiBuilding;
                box.removeAttribute("data-zonely-custom-editor-ready");
                box.removeAttribute("data-zonely-custom-editor-pending");
            }
        } catch (e) {}

        return false;
    }
};

window.zonelyUpgradeCustomEditor = function(root) {
    patchAndUpgrade(root || document);

    window.setTimeout(function() {
        patchAndUpgrade(root || document);
    }, 80);

    window.setTimeout(function() {
        patchAndUpgrade(root || document);
    }, 240);

    return true;
};

function boot() {
    patchAndUpgrade(document);

    if (!window.__ZONELY_CUSTOM_EDITOR_LAZY_OBSERVER_V1__) {
        window.__ZONELY_CUSTOM_EDITOR_LAZY_OBSERVER_V1__ = true;

        var mo = new MutationObserver(function(mutations) {
            var relevant = false;

            for (var i = 0; i < mutations.length && !relevant; i++) {
                var nodes = mutations[i].addedNodes || [];

                for (var j = 0; j < nodes.length; j++) {
                    var node = nodes[j];

                    if (!node || node.nodeType !== 1) continue;

                    if (
                    (
                    node.matches &&
                    node.matches(
                    "[data-toggle='textEditor'], .codeEditor, .codeEditor2, [data-zonely-froala-id], .fr-box.fr-basic"
                    )
                    ) ||
                    (
                    node.querySelector &&
                    node.querySelector(
                    "[data-toggle='textEditor'], .codeEditor, .codeEditor2, [data-zonely-froala-id], .fr-box.fr-basic"
                    )
                    )
                    ) {
                        relevant = true;
                        break;
                    }
                }
            }

            if (relevant) {
                schedulePatchAndUpgrade(document, 20);
            }
        });

        mo.observe(document.body, {
            childList: true,
            subtree: true
        });

        window.__zonelyCustomEditorLazyObserver = mo;
    }

    document.addEventListener("zonely:froala:ready", function(event) {
        var root =
        event &&
        event.detail &&
        event.detail.root
        ? event.detail.root
        : document;

        patchAndUpgrade(root);

        window.setTimeout(function() {
            patchAndUpgrade(root);
        }, 60);

        window.setTimeout(function() {
            patchAndUpgrade(root);
        }, 180);
    });

    document.addEventListener("spa:loaded", function(event) {
        var root =
        event &&
        event.detail &&
        event.detail.target
        ? event.detail.target
        : document;

        try {
            if (
            typeof window.zonelyGetFroalaEditorIds === "function"
            ) {
                window.zonelyGetFroalaEditorIds(root);
            }
        } catch (e) {}

        schedulePatchAndUpgrade(root, 30);
    });

    document.addEventListener("shown.bs.modal", function(event) {
        schedulePatchAndUpgrade(event.target || document, 30);
    });

    document.addEventListener("shown.bs.offcanvas", function(event) {
        schedulePatchAndUpgrade(event.target || document, 30);
    });

    document.addEventListener("zonely:drawer:shown", function(event) {
        var root =
        event &&
        event.detail &&
        event.detail.drawer
        ? event.detail.drawer
        : document;

        schedulePatchAndUpgrade(root, 30);
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot, { once: true });
} else {
    boot();
}
})();

