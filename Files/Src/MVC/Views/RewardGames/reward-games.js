(function () {
    const root = document.querySelector('[data-reward-app="public"]:not([data-bound])');
    if (!root) return;
    root.dataset.bound = '1';
    window.rewardGamesBinding?.abort();
    const binding = new AbortController();
    window.rewardGamesBinding = binding;
    const mode = root.dataset.mode || (location.pathname.includes('choose-to-win') ? 'PICK' : location.pathname.includes('spin-to-win') ? 'SPIN' : '');
    const one = selector => root.querySelector(selector);
    const all = selector => [...root.querySelectorAll(selector)];
    const esc = value => String(value ?? '').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[character]));
    const number = value => new Intl.NumberFormat('tr-TR', { maximumFractionDigits: 2 }).format(Number(value) || 0);
    const duration = value => { const seconds = Math.max(0, Math.ceil(Number(value) || 0)); return seconds >= 3600 ? Math.ceil(seconds / 3600) + ' saat' : seconds >= 60 ? Math.ceil(seconds / 60) + ' dakika' : seconds + ' saniye'; };
    const cardIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m12 4 2.2 5.8L20 12l-5.8 2.2L12 20l-2.2-5.8L4 12l5.8-2.2L12 4Z"/></svg>';
    let data, game, games = [], busy = false, requestKey = null, rotation = 0;

    function notice(message) { one('[data-rg-notice]').textContent = message || ''; }
    function visible(element, show) { element.hidden = !show; if (show) element.style.removeProperty('display'); else element.style.setProperty('display', 'none', 'important'); }
    async function api(action, body) {
        const response = await fetch(root.dataset.api + '?action=' + action + (mode ? '&mode=' + mode : ''), { method: body ? 'POST' : 'GET', credentials: 'same-origin', signal: binding.signal, headers: body ? { 'Content-Type': 'application/json' } : {}, body: body ? JSON.stringify({ ...body, csrf: data?.csrf }) : undefined });
        const result = await response.json();
        if (!response.ok || result.status !== 'success') throw new Error(result.message || (""+(window.ZonelyI18n?.t("ui_6d81ffe1bb279800")??"İşlem tamamlanamadı.")+""));
        return result;
    }
    function ranking(rows = []) {
        one('[data-rg-ranking]').innerHTML = rows.length ? rows.map((row, index) => '<tr><td>' + (index + 1) + '</td><td class="rg-ranking-name">' + esc(row.nick) + '</td><td>' + number(row.amount) + (" "+(window.ZonelyI18n?.h("ui_fe9db77b0dca2052")??"Kredi")+"</td></tr>")).join('') : ("<tr><td colspan=\"3\">"+(window.ZonelyI18n?.h("ui_6c7389de9617c7ff")??"Henüz sonuç yok.")+"</td></tr>");
    }
    function wheel(rewards) {
        const colors = ['#6655a5', '#34415b', '#4d6483', '#71526f', '#6d6049', '#3b6365'];
        const point = (angle, radius) => { const radians = angle * Math.PI / 180; return [160 + radius * Math.sin(radians), 160 - radius * Math.cos(radians)]; };
        const parts = rewards.map((reward, index) => {
            const start = index * 360 / rewards.length, end = (index + 1) * 360 / rewards.length;
            const a = point(start, 145), b = point(end, 145), label = point((start + end) / 2, 99);
            return '<path d="M160 160 L' + a.join(' ') + ' A145 145 0 ' + (end - start > 180 ? 1 : 0) + ' 1 ' + b.join(' ') + ' Z" fill="' + colors[index % colors.length] + '" stroke="var(--rg-bg)" stroke-width="1"/><text x="' + label[0] + '" y="' + label[1] + '" text-anchor="middle" dominant-baseline="middle" fill="white" font-size="9" font-weight="600">' + esc(String(reward.name).slice(0, 16)) + '</text>';
        });
        one('[data-rg-wheel]').innerHTML = ("<svg viewBox=\"0 0 320 320\" role=\"img\" aria-label=\""+(window.ZonelyI18n?.h("ui_50600806d0018197")??"Ödül çarkı")+"\"><circle cx=\"160\" cy=\"160\" r=\"153\" fill=\"var(--rg-soft)\" stroke=\"var(--rg-border)\" stroke-width=\"3\"/>") + parts.join('') + '</svg>';
    }
    function showGame(id) {
        const next = games.find(item => item.id === Number(id));
        if (!next) return;
        if (game?.id !== next.id) { rotation = 0; one('[data-rg-wheel]').style.transform = 'rotate(0deg)'; requestKey = null; }
        game = next;
        one('[data-rg-game-select]').value = String(game.id);
        visible(one('[data-rg-play]'), true);
        visible(one('[data-rg-empty]'), false);
        one('[data-rg-result]').textContent = '';
        visible(one('[data-rg-wheel-wrap]'), game.mode === 'SPIN');
        visible(one('[data-rg-picks]'), game.mode === 'PICK');
        visible(one('[data-rg-start]'), game.mode === 'SPIN');
        one('[data-rg-start]').disabled = !game.can_play;
        one('[data-rg-start]').textContent = game.price ? (""+(window.ZonelyI18n?.t("ui_a3a8bdc3908a8959")??"Çevir ·")+" ") + number(game.price) + (" "+(window.ZonelyI18n?.t("ui_fe9db77b0dca2052")??"Kredi")+"") : (""+(window.ZonelyI18n?.t("ui_14dcf8b20c1c1e9e")??"Çevir")+"");
        wheel(game.rewards);
        one('[data-rg-picks]').innerHTML = Array.from({ length: 8 }, (_, index) => '<button type="button" data-rg-pick="' + index + '" ' + (game.can_play ? '' : 'disabled') + ' aria-label="' + (index + 1) + '. kartı seç">' + cardIcon + '<small>' + String(index + 1).padStart(2, '0') + '</small></button>').join('');
        const total = game.rewards.reduce((sum, reward) => sum + reward.weight, 0);
        one('[data-rg-pool]').innerHTML = game.rewards.map(reward => '<li><span>' + esc(reward.name) + '</span><strong>%' + number(reward.weight / total * 100) + '</strong></li>').join('');
        one('[data-rg-limits]').textContent = data.authenticated === false ? (""+(window.ZonelyI18n?.t("ui_39d8e152f113df0b")??"Oynamak için giriş yap.")+"") : game.remaining ? duration(game.remaining) + ' sonra tekrar oynayabilirsin.' : game.limit && game.usage_count >= game.limit ? (""+(window.ZonelyI18n?.t("ui_f33b27270ca9de95")??"Kullanım limitine ulaştın.")+"") : (game.price ? number(game.price) + (" "+(window.ZonelyI18n?.t("ui_fe9db77b0dca2052")??"Kredi")+"") : (""+(window.ZonelyI18n?.t("ui_3f947dd247e1836d")??"Ücretsiz")+"")) + (game.interval ? ' · Bekleme: ' + duration(game.interval) : '');
        ranking(game.leaderboard);
    }
    async function load() {
        data = await api('list');
        games = data.games.filter(item => !mode || item.mode === mode);
        const enabled = mode ? data.enabled_modes?.[mode] : data.enabled;
        one('[data-rg-balance]').textContent = number(data.credit) + (" "+(window.ZonelyI18n?.t("ui_fe9db77b0dca2052")??"Kredi")+"");
        const select = one('[data-rg-game-select]');
        select.disabled = games.length < 2 || busy;
        select.innerHTML = games.length ? games.map(item => '<option value="' + item.id + '">' + esc(item.name) + '</option>').join('') : '<option>' + (enabled ? 'Oyun yok' : (""+(window.ZonelyI18n?.t("ui_5614b703d067a8f9")??"Kapalı")+"")) + '</option>';
        if (enabled && games.length) showGame(games.some(item => item.id === game?.id) ? game.id : games[0].id);
        else { game = null; visible(one('[data-rg-play]'), false); visible(one('[data-rg-empty]'), true); one('[data-rg-empty]').textContent = enabled ? (""+(window.ZonelyI18n?.t("ui_3d1026e194bc2900")??"Henüz oyun eklenmedi.")+"") : (""+(window.ZonelyI18n?.t("ui_8f1574a047994279")??"Eklenti şu anda kapalı.")+""); ranking(); }
    }
    async function play(pick = 0) {
        if (busy || !game?.can_play) return;
        busy = true;
        requestKey ??= crypto.randomUUID ? crypto.randomUUID() : Array.from(crypto.getRandomValues(new Uint8Array(20)), value => value.toString(16).padStart(2, '0')).join('');
        const id = game.id;
        all('[data-rg-start],[data-rg-pick],[data-rg-game-select]').forEach(control => control.disabled = true);
        notice('');
        try {
            const result = await api('play', { id, pick, request_key: requestKey });
            if (game.mode === 'SPIN') {
                rotation = (Math.floor(rotation / 360) + 5) * 360 + 360 - (result.index + .5) * 360 / game.rewards.length;
                one('[data-rg-wheel]').style.transform = 'rotate(' + rotation + 'deg)';
                if (!matchMedia('(prefers-reduced-motion: reduce)').matches) await new Promise(resolve => setTimeout(resolve, 1450));
            }
            await load(); requestKey = null;
            if (!game) return;
            one('[data-rg-result]').textContent = 'Sonucun: ' + result.reward.name;
            if (game.mode === 'PICK') { const card = one('[data-rg-picks]').children[pick]; card.classList.add('is-revealed'); card.textContent = result.reward.type === 'PASS' ? '—' : '✓'; }
        } catch (error) { if (error.name !== 'AbortError') notice(error.message); }
        finally { busy = false; one('[data-rg-game-select]').disabled = games.length < 2; all('[data-rg-start],[data-rg-pick]').forEach(control => control.disabled = !game?.can_play); }
    }
    root.addEventListener('click', event => { const button = event.target.closest('button'); if (!button || !root.contains(button) || busy) return; if (button.hasAttribute('data-rg-start')) play(); if (button.hasAttribute('data-rg-pick')) play(Number(button.dataset.rgPick)); }, { signal: binding.signal });
    one('[data-rg-game-select]').addEventListener('change', event => { if (!busy) showGame(Number(event.target.value)); }, { signal: binding.signal });
    load().catch(error => { if (error.name === 'AbortError') return; notice(error.message); one('[data-rg-empty]').textContent = (""+(window.ZonelyI18n?.t("ui_a89f99b3e9f65b71")??"Oyunlar yüklenemedi.")+""); ranking(); });
})();
