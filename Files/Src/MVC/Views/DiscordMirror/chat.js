(() => {
    const root = document.querySelector('.workspace');
    const copy = JSON.parse(root.dataset.copy);
    const locale = document.documentElement.lang;
    const find = name => root.querySelector(`[data-${name}]`);
    const list = find('channels');
    const timeline = find('timeline');
    const messages = find('messages');
    const composer = find('composer');
    const input = composer.querySelector('textarea');
    const submit = composer.querySelector('button[type=submit]');
    const mobile = root.querySelector('.channel-toggle');
    const state = find('state');
    const older = find('older');
    const date = new Intl.DateTimeFormat(locale, { dateStyle: 'long' });
    const clock = new Intl.DateTimeFormat(locale, { hour: '2-digit', minute: '2-digit' });
    const seconds = new Intl.NumberFormat(locale, { style: 'unit', unit: 'second', unitDisplay: 'short' });
    const id = /^[1-9]\d{14,19}$/;
    const channelIcons = { 2: 'volume-2', 5: 'radio', 10: 'corner-down-right', 11: 'corner-down-right',
        12: 'corner-down-right', 13: 'radio', 15: 'message-square', 16: 'image' };
    const forumTypes = [15, 16];
    let guild, selected, selectedInfo, generation = 0, activeTimer, retryTimer;
    let channels = [], history = [], latest = [], paused = false, sending = false;
    let requestId = '', lastText = '';
    let lastDraw = '';
    let atHistoryStart = false;

    function node(tag, className, text) {
        const item = document.createElement(tag);
        if (className) item.className = className;
        if (text) item.textContent = text;
        return item;
    }

    function feather(name) {
        const namespace = 'http://www.w3.org/2000/svg';
        const icon = document.createElementNS(namespace, 'svg');
        icon.setAttribute('class', 'feather');
        icon.setAttribute('aria-hidden', 'true');
        icon.setAttribute('focusable', 'false');
        icon.setAttribute('viewBox', '0 0 24 24');
        const shape = document.createElementNS(namespace, 'use');
        shape.setAttribute('href', `${root.dataset.iconSprite}#${name}`);
        icon.append(shape);
        return icon;
    }

    async function api(action, params = {}, body) {
        const query = new URLSearchParams({ action, ...params });
        const response = await fetch(`${root.dataset.api}?${query}`, body ? {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ...body, csrf: root.dataset.csrf })
        } : {}).catch(() => { throw new Error(copy.connect_error); });
        const json = await response.json().catch(() => { throw new Error(copy.connect_error); });
        if (!response.ok || !json.ok) {
            const error = new Error(json.message || copy.connect_error);
            error.status = response.status;
            error.retry = Math.max(0, Number(response.headers.get('Retry-After')) || 0);
            throw error;
        }
        return json.data;
    }

    function setMobile(open) {
        root.classList.toggle('show-channels', open);
        mobile.setAttribute('aria-expanded', String(open));
    }

    function emojiElement(emoji) {
        if (!id.test(emoji.id)) return node('span', '', emoji.name);
        const image = node('img', 'custom-emoji');
        image.src = `https://cdn.discordapp.com/emojis/${emoji.id}.${emoji.animated ? 'gif' : 'webp'}?size=48`;
        image.alt = `:${emoji.name}:`;
        image.title = image.alt;
        image.loading = 'lazy';
        return image;
    }

    function emojiPicker(emojis) {
        const popover = find('emojis');
        popover.replaceChildren();
        const options = ['🙂', '😂', '❤️', '👍', '🙌', '🔥', '🎉', '👀', '✨', '✅'].map(name => ({ name }));
        for (const emoji of [...options, ...emojis]) {
            const button = node('button', 'pick');
            button.type = 'button';
            button.setAttribute('aria-label', emoji.name);
            button.append(emojiElement(emoji));
            button.addEventListener('click', () => {
                const insert = emoji.id ? `<${emoji.animated ? 'a' : ''}:${emoji.name}:${emoji.id}>` : emoji.name;
                input.setRangeText(insert, input.selectionStart, input.selectionEnd, 'end');
                find('emoji-menu').open = false;
                input.focus();
            });
            popover.append(button);
        }
    }

    function channelButton(channel, nested = false) {
        const button = node('button', `channel${nested ? ' nested' : ''}`);
        button.type = 'button';
        if (channel.id === selected) button.setAttribute('aria-current', 'true');
        button.append(feather(channelIcons[channel.type] || 'hash'), node('span', 'channel-label', channel.name));
        button.addEventListener('click', () => select(channel.id, channel));
        return button;
    }

    function drawChannels() {
        list.replaceChildren();
        const groups = channels.filter(item => item.type === 4);
        const threads = channels.filter(item => [10, 11, 12].includes(item.type));
        const top = channels.filter(item => item.type !== 4 && !threads.includes(item));
        const render = (parent, items) => {
            for (const channel of items) {
                parent.append(channelButton(channel));
                for (const thread of threads.filter(item => item.parent === channel.id)) parent.append(channelButton(thread, true));
            }
        };
        const grouped = new Set(groups.map(item => item.id));
        render(list, top.filter(item => !grouped.has(item.parent)));
        for (const group of groups) {
            const block = node('section', 'channel-group');
            block.append(node('h2', '', group.name));
            render(block, top.filter(item => item.parent === group.id));
            list.append(block);
        }
    }

    function textContent(element, item) {
        const tokens = /<(a?):([A-Za-z0-9_]{2,32}):([1-9]\d{14,19})>|<@!?([1-9]\d{14,19})>|https?:\/\/[^\s<>]+/g;
        let position = 0;
        for (const match of item.content.matchAll(tokens)) {
            element.append(item.content.slice(position, match.index));
            if (match[3]) {
                element.append(emojiElement({ id: match[3], name: match[2], animated: match[1] === 'a' }));
            } else if (match[4]) {
                element.append(node('span', 'mention', '@' + (item.mentions[match[4]] || copy.member)));
            } else {
                const link = node('a', '', match[0]);
                link.href = match[0];
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                element.append(link);
            }
            position = match.index + match[0].length;
        }
        element.append(item.content.slice(position));
    }

    function mediaElement(media) {
        if (media.kind === 'image') {
            const image = node('img', 'attachment');
            image.src = media.url;
            image.alt = media.name;
            image.loading = 'lazy';
            return image;
        }
        if (media.kind === 'gif' || media.kind === 'video') {
            const video = node('video', 'attachment');
            video.src = media.url;
            video.preload = 'metadata';
            video.playsInline = true;
            video.controls = true;
            video.setAttribute('aria-label', media.name);
            if (media.kind === 'gif') {
                video.loop = true;
                video.muted = true;
                video.autoplay = !matchMedia('(prefers-reduced-motion: reduce)').matches;
            }
            return video;
        }
        const link = node('a', 'file');
        link.append(feather('download'), media.name);
        link.href = media.url;
        link.rel = 'noopener noreferrer';
        link.target = '_blank';
        return link;
    }

    function messageElement(item, posted) {
        const article = node('article', 'message');
        article.dataset.messageId = item.id;
        const avatar = node('span', 'avatar', item.author.name.slice(0, 1).toLocaleUpperCase(locale));
        if (item.author.avatar) {
            const image = node('img');
            image.src = item.author.avatar;
            image.alt = '';
            avatar.replaceChildren(image);
        }
        const content = node('div', 'message-body');
        const info = node('div', 'message-info');
        info.append(node('strong', '', item.author.name));
        if (item.author.webhook) info.append(node('span', 'webhook', 'Webhook'));
        if (posted) {
            const time = node('time', '', clock.format(posted));
            time.dateTime = item.time;
            info.append(time);
        }
        content.append(info);
        if (item.content) {
            const text = node('div', 'text');
            textContent(text, item);
            content.append(text);
        }
        if (item.media.length) {
            const attachments = node('div', 'media');
            attachments.append(...item.media.map(mediaElement));
            content.append(attachments);
        }
        if (item.reactions.length) {
            const reactions = node('div', 'reactions');
            for (const emoji of item.reactions) {
                const reaction = node('span', 'reaction');
                reaction.append(emojiElement(emoji), node('span', '', String(emoji.count)));
                reactions.append(reaction);
            }
            content.append(reactions);
        }
        article.append(avatar, content);
        return article;
    }

    function drawMessages(scroll = 'preserve') {
        const closeToBottom = timeline.scrollHeight - timeline.scrollTop - timeline.clientHeight < 64;
        const visible = [...messages.querySelectorAll('article')].find(item => item.getBoundingClientRect().bottom > timeline.getBoundingClientRect().top);
        const position = visible && visible.getBoundingClientRect().top;
        const total = new Map([...history, ...latest].map(item => [item.id, item]));
        // Preserve unchanged media so GIFs do not restart on each refresh.
        const current = new Map([...messages.querySelectorAll('article')].map(item => [item.dataset.messageId, item]));
        const fragment = document.createDocumentFragment();
        let previousDay = '';
        const ordered = [...total.values()].sort((a, b) => a.id.length - b.id.length || a.id.localeCompare(b.id));
        const snapshot = JSON.stringify(ordered);
        if (snapshot === lastDraw) return;
        lastDraw = snapshot;
        for (const item of ordered) {
            const posted = Number.isNaN(Date.parse(item.time)) ? null : new Date(item.time);
            const day = posted ? date.format(posted) : '';
            if (day && day !== previousDay) fragment.append(node('div', 'day', day));
            previousDay = day;
            const key = JSON.stringify(item);
            const old = current.get(item.id);
            const article = old?.mirrorKey === key ? old : messageElement(item, posted);
            article.mirrorKey = key;
            fragment.append(article);
        }
        if (!total.size) fragment.append(node('p', 'empty', copy.no_messages));
        messages.replaceChildren(fragment);
        if (scroll === 'bottom' || (scroll !== 'older' && closeToBottom)) timeline.scrollTop = timeline.scrollHeight;
        else if (visible?.isConnected) timeline.scrollTop += visible.getBoundingClientRect().top - position;
    }

    function drawForum(archived) {
        const threads = new Map([...channels.filter(item => item.parent === selected), ...archived].map(item => [item.id, item]));
        messages.replaceChildren(node('h2', 'forum-title', copy.threads));
        for (const thread of threads.values()) messages.append(channelButton(thread));
        if (!threads.size) messages.append(node('p', 'empty', copy.no_threads));
    }

    function title(channel) {
        if (!channel) return;
        find('channel-name').textContent = channel.name;
        find('channel-symbol').replaceChildren(feather(channelIcons[channel.type] || 'hash'));
        find('discord-link').href = `https://discord.com/channels/${guild.id}/${channel.id}`;
        find('discord-link').hidden = false;
    }

    async function load(version, options = {}) {
        const { channel = selected, before, first = false } = options;
        if (version !== generation) return;
        let wait = 20000;
        let keepPolling = true;
        try {
            if (document.hidden && !first && !before) return;
            const data = await api('messages', { channel, ...(before ? { before } : {}) });
            if (version !== generation) return;
            selectedInfo = data.channel;
            title(selectedInfo);
            if (forumTypes.includes(selectedInfo.type)) {
                drawForum(data.threads);
                state.textContent = '';
                return;
            }
            if (before) {
                history = [...data.messages, ...history];
                atHistoryStart = !data.more;
                older.hidden = atHistoryStart;
            } else {
                const previousOldest = data.messages[0]?.id;
                if (previousOldest) {
                    const carry = latest.filter(item => item.id.length < previousOldest.length ||
                        (item.id.length === previousOldest.length && item.id < previousOldest));
                    history = [...history, ...carry];
                }
                if (history.length === 0) older.hidden = atHistoryStart || !data.more;
                latest = data.messages;
            }
            composer.hidden = !data.writable;
            drawMessages(first ? 'bottom' : before ? 'older' : 'preserve');
            if (!paused && !sending) state.textContent = '';
        } catch (error) {
            if (version !== generation) return;
            if ([403, 404, 422].includes(error.status)) {
                keepPolling = false;
                history = latest = [];
                lastDraw = '';
                messages.replaceChildren();
                if (!selectedInfo) find('discord-link').hidden = true;
                composer.hidden = older.hidden = true;
            }
            state.textContent = error.message;
            wait = Math.max(wait, error.retry * 1000 || 0);
        } finally {
            if (keepPolling && version === generation && !before && !forumTypes.includes(selectedInfo?.type)) {
                clearTimeout(activeTimer);
                activeTimer = setTimeout(() => load(version), wait);
            }
        }
    }

    function select(channel, info) {
        if (!id.test(channel)) return;
        const version = ++generation;
        clearTimeout(activeTimer);
        setMobile(false);
        selected = channel;
        selectedInfo = info;
        lastDraw = '';
        atHistoryStart = false;
        const url = new URL(location.href);
        url.searchParams.set('channel', channel);
        window.history.replaceState({}, '', url);
        history = latest = [];
        input.value = '';
        requestId = lastText = '';
        messages.replaceChildren();
        older.hidden = composer.hidden = true;
        find('discord-link').hidden = !info;
        if (!info) find('channel-name').textContent = copy.opening_channel;
        title(info);
        state.textContent = copy.loading_messages;
        drawChannels();
        load(version, { channel, first: true });
    }

    mobile.addEventListener('click', () => setMobile(mobile.getAttribute('aria-expanded') !== 'true'));
    older.addEventListener('click', async () => {
        const before = history[0]?.id || latest[0]?.id;
        if (!before) return;
        older.disabled = true;
        await load(generation, { before });
        older.disabled = false;
    });
    composer.addEventListener('submit', async event => {
        event.preventDefault();
        const content = input.value.trim();
        if (!content || sending || paused) return;
        if (lastText !== content || !requestId) {
            requestId = Array.from(crypto.getRandomValues(new Uint8Array(16)), byte => byte.toString(16).padStart(2, '0')).join('');
            lastText = content;
        }
        const version = generation;
        sending = submit.disabled = true;
        state.textContent = copy.sending;
        try {
            await api('send', {}, { channel: selected, content, requestId });
            if (version !== generation) return;
            input.value = lastText = requestId = '';
            state.textContent = '';
            clearTimeout(activeTimer);
            await load(version);
            timeline.scrollTop = timeline.scrollHeight;
        } catch (error) {
            if (version !== generation) return;
            if (error.retry > 0) {
                paused = true;
                clearTimeout(retryTimer);
                retryTimer = setTimeout(() => {
                    paused = submit.disabled = false;
                    if (version === generation) state.textContent = copy.retry_ready;
                }, error.retry * 1000);
            }
            state.textContent = error.retry ? `${error.message} ${seconds.format(error.retry)}` : error.message;
        } finally {
            sending = false;
            submit.disabled = paused;
        }
    });
    input.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            composer.requestSubmit();
        }
    });

    async function start() {
        try {
            const data = await api('channels');
            ({ guild, channels } = data);
            find('server-name').textContent = guild.name;
            if (guild.icon) {
                const icon = node('img');
                icon.src = guild.icon;
                icon.alt = '';
                find('server-icon').replaceChildren(icon);
            }
            emojiPicker(data.emojis);
            const fromLink = new URL(location.href).searchParams.get('channel');
            const first = channels.find(item => item.id === fromLink) || channels.find(item => [0, 5].includes(item.type)) || channels.find(item => item.type !== 4);
            if (id.test(fromLink || '')) select(fromLink, channels.find(item => item.id === fromLink));
            else if (first) select(first.id, first);
            else state.textContent = copy.no_channels;
        } catch (error) {
            find('server-name').textContent = 'Discord';
            state.textContent = error.message;
            if (error.retry) setTimeout(start, error.retry * 1000);
        }
    }

    start();
})();
