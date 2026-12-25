(() => {
    const root = document.querySelector('[data-web-join]');
    if (!root || root.dataset.ready) return;
    root.dataset.ready = '1';
    const labels = JSON.parse(root.dataset.messages);
    document.title = labels.title;
    const find = selector => root.querySelector(selector);
    const mode = find('[data-client-mode]');
    const server = find('[data-server-choice]');
    const status = find('[data-server-status]');
    const motd = find('[data-server-motd]');
    const players = find('[data-server-players]');
    const icon = find('[data-server-icon]');
    const launch = find('[data-launch]');
    const formatter = new Intl.NumberFormat(root.lang);
    let signal;

    function updateLink() {
        if (!server.value) {
            launch.removeAttribute('href');
            launch.setAttribute('aria-disabled', 'true');
            return;
        }
        const destination = new URL(root.dataset.launcher);
        const parameters = {
            join: server.value,
            joinName: server.selectedOptions[0].textContent.trim(),
            mods: mode.value === 'modded' ? root.dataset.mods : '',
        };
        destination.hash = Object.entries(parameters)
            .map(([key, value]) => `${key}=${encodeURIComponent(value)}`).join('&');
        launch.href = destination.href;
        launch.removeAttribute('aria-disabled');
    }

    function setStatus(state) {
        status.dataset.state = state;
        const message = labels[state];
        if (status.textContent !== message) status.textContent = message;
    }

    function clearServerDetails() {
        motd.textContent = '';
        players.textContent = '';
        icon.hidden = true;
        icon.removeAttribute('src');
    }

    async function updateStatus(initial = false) {
        if (signal) signal.abort();
        if (!server.value) {
            clearServerDetails();
            setStatus('noServer');
            return;
        }
        if (initial) {
            clearServerDetails();
            setStatus('checking');
        }
        const request = signal = new AbortController();
        const timeout = setTimeout(() => request.abort(), 6000);
        try {
            const response = await fetch('https://api.mcsrvstat.us/3/' + encodeURIComponent(server.value), {
                signal: request.signal,
                cache: 'no-store',
                credentials: 'omit',
                referrerPolicy: 'no-referrer',
            });
            if (!response.ok) throw new Error('Server status unavailable');
            const data = await response.json();
            if (signal !== request || !root.isConnected) return;
            if (typeof data.online !== 'boolean') throw new Error('Invalid server status');
            if (!data.online) {
                clearServerDetails();
                setStatus('offline');
                return;
            }
            setStatus('online');
            const cleanLines = data.motd?.clean;
            motd.textContent = (Array.isArray(cleanLines) ? cleanLines.filter(line => typeof line === 'string').slice(0, 3).join('\n') : '').slice(0, 230);
            const current = data.players?.online;
            const maximum = data.players?.max;
            players.textContent = Number.isFinite(current)
                ? labels.players.replace('{count}', formatter.format(current)).replace('{max}', Number.isFinite(maximum) ? formatter.format(maximum) : '–')
                : '';
            if (typeof data.icon === 'string' && data.icon.length < 25000 && /^data:image\/png;base64,[a-z0-9+/]+=*$/i.test(data.icon)) {
                icon.src = data.icon;
                icon.hidden = false;
            } else {
                icon.hidden = true;
                icon.removeAttribute('src');
            }
        } catch (error) {
            if (signal !== request || !root.isConnected) return;
            clearServerDetails();
            setStatus('unavailable');
        } finally {
            clearTimeout(timeout);
        }
    }

    mode.addEventListener('change', updateLink);
    server.addEventListener('change', () => {
        find('[data-server-name]').textContent = server.selectedOptions[0].textContent;
        updateLink();
        updateStatus(true);
    });
    updateLink();
    updateStatus(true);
    const timer = setInterval(() => {
        if (!root.isConnected) {
            if (signal) signal.abort();
            clearInterval(timer);
        } else if (!document.hidden) updateStatus();
    }, 60000);
})();
