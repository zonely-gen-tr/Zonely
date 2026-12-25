(() => {
    const page = document.querySelector('[data-lottery-demo]');
    if (!page) return;

    const labels = JSON.parse(page.dataset.lotteryLabels);
    const t = label => labels[label] ?? label;
    const endpoint = '/admin/lottery/state';
    const find = (selector) => page.querySelector(selector);
    const claim = find('[data-lottery-claim]');
    const buy = find('[data-lottery-buy]');
    const date = find('[data-round-date]');
    const overview = find('[data-lottery-overview]');
    const confirmation = find('[data-lottery-confirmation]');
    const back = find('[data-lottery-back]');
    const ticketCount = find('[data-ticket-count]');
    const ticketList = find('[data-lottery-tickets]');
    const recentList = find('[data-lottery-recent]');
    const results = find('[data-lottery-results]');
    const ticketsModal = find('#lottery-tickets');
    const counters = [...page.querySelectorAll('[data-count]')];
    let state;
    let serverOffset = 0;
    let pending = false;
    let shownBuyer;
    let shownWinner;
    let modalTrigger;

    const ticketNumber = (number) => '#' + String(number).padStart(4, '0');

    function element(tag, value, className) {
        const node = document.createElement(tag);
        node.textContent = value;
        if (className) node.className = className;
        return node;
    }

    function avatar(src) {
        const image = document.createElement('img');
        image.src = src;
        image.alt = '';
        image.width = image.height = 34;
        image.className = 'rounded-circle object-fit-cover flex-shrink-0';
        return image;
    }

    function animateEntry(item) {
        if (item && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            item.animate([{ opacity: 0, transform: 'translateY(5px)' }, { opacity: 1, transform: 'translateY(0)' }], 300);
        }
    }

    function tick() {
        if (!state) return;
        const seconds = Math.max(0, Math.ceil((Date.parse(state.endsAt) - Date.now() - serverOffset) / 1000));
        const time = [Math.floor(seconds / 86400), Math.floor(seconds / 3600) % 24, Math.floor(seconds / 60) % 60, seconds % 60];
        counters.forEach((counter, index) => {
            counter.textContent = String(time[index]).padStart(2, '0');
        });
        const open = state.open && seconds > 0;
        const limitReached = state.tickets.length >= state.ticketLimit;
        const badge = find('[data-round-status]');
        badge.classList.toggle('text-bg-success', open);
        badge.classList.toggle('text-bg-secondary', !open);
        badge.textContent = open ? t('Katılım açık') : t('Katılım kapalı');
        claim.disabled = pending || !open || (state.loggedIn && !state.claimAvailable);
        buy.disabled = pending || !open || limitReached;
        claim.textContent = !open ? t('Katılım kapalı')
            : limitReached ? t('Bilet limiti doldu')
            : !state.claimAvailable ? t('Bugünkü bilet alındı') : t('Ücretsiz Bilet Al');
    }

    function render(next) {
        state = next;
        serverOffset = Date.parse(state.now) - Date.now();
        date.dateTime = state.endsAt;
        date.textContent = state.endsLabel;
        ticketCount.textContent = state.tickets.length + ' / ' + state.ticketLimit;
        find('[data-lottery-price]').textContent = state.paidPriceLabel;
        find('[data-free-product]').hidden = !state.freeEnabled;
        find('[data-paid-product]').hidden = !state.paidEnabled;
        find('[data-lottery-balance]').textContent = state.balanceLabel;
        find('[data-lottery-wallet]').hidden = !state.loggedIn;
        find('[data-round-total]').textContent = state.total.toLocaleString(page.dataset.lotteryLang);
        ticketList.replaceChildren(...state.tickets.map((ticket) => {
            const item = document.createElement('li');
            item.className = 'list-group-item d-flex justify-content-between align-items-center gap-2 px-0';
            item.append(element('strong', ticketNumber(ticket.number), 'font-monospace'), element('span', ticket.date, 'small text-body-secondary text-end'));
            return item;
        }));
        recentList.replaceChildren(...state.recentBuyers.map((buyer) => {
            const item = document.createElement('li');
            item.className = 'list-group-item d-flex align-items-center gap-2 px-0 py-2';
            const player = document.createElement('div');
            player.className = 'flex-grow-1';
            player.append(element('strong', buyer.name, 'd-block small'), element('span', buyer.date, 'small text-body-secondary'));
            const ticket = document.createElement('div');
            ticket.className = 'text-end';
            ticket.append(element('strong', ticketNumber(buyer.number), 'd-block font-monospace small'),
                element('span', buyer.mode === 'paid' ? t('Ücretli') : t('Ücretsiz'), 'badge text-bg-secondary'));
            item.append(avatar(buyer.avatar), player, ticket);
            return item;
        }));
        if (shownBuyer !== state.recentBuyers[0]?.number) animateEntry(recentList.firstElementChild);
        shownBuyer = state.recentBuyers[0]?.number;
        results.replaceChildren(...state.results.map((result) => {
            const item = document.createElement('li');
            item.className = 'list-group-item d-flex justify-content-between align-items-center gap-3 px-0 py-3';
            const player = document.createElement('div');
            player.append(element('strong', result.winner, 'd-block'), element('span', ticketNumber(result.number) + ' · ' + result.date, 'd-block small text-body-secondary'));
            const prize = document.createElement('div');
            prize.className = 'd-flex align-items-center gap-2';
            const visual = document.createElement(result.reward.icon ? 'i' : 'img');
            if (result.reward.icon) {
                visual.dataset.feather = result.reward.icon;
                visual.setAttribute('aria-hidden', 'true');
                visual.setAttribute('data-developer-action-icon', '');
                visual.className = 'd-inline-block text-primary flex-shrink-0';
            } else {
                visual.src = result.reward.image;
                visual.alt = '';
                visual.width = visual.height = 40;
                visual.className = 'object-fit-contain flex-shrink-0';
            }
            const reward = document.createElement('div');
            reward.append(element('strong', result.reward.name, 'd-block small'));
            if (result.reward.type) reward.append(element('span', result.reward.type, 'd-block small text-body-secondary'));
            prize.append(visual, reward);
            const identity = document.createElement('div');
            identity.className = 'd-flex align-items-center gap-2';
            identity.append(avatar(result.avatar), player);
            item.append(identity, prize);
            return item;
        }));
        if (shownWinner !== state.results[0]?.number) animateEntry(results.firstElementChild);
        shownWinner = state.results[0]?.number;
        window.feather?.replace();
        tick();
    }

    function showConfirmation(number) {
        find('[data-issued-number]').textContent = ticketNumber(number);
        overview.hidden = true;
        confirmation.hidden = false;
        window.feather?.replace();
        find('#lottery-confirmation-title').focus();
        window.scrollTo(0, 0);
    }

    async function refresh(mode = null) {
        if (pending) return;
        const issueTicket = mode !== null;
        if (issueTicket && !state?.loggedIn) {
            window.toastr?.warning(t('Bilet almak için giriş yap.'));
            return;
        }
        pending = true;
        tick();
        try {
            const response = await fetch(endpoint, {
                cache: 'no-store',
                method: issueTicket ? 'POST' : 'GET',
                headers: issueTicket ? { 'X-Lottery-Token': state.token } : {},
                body: issueTicket ? new URLSearchParams({ mode }) : undefined,
            });
            const json = await response.json();
            if (!response.ok) {
                if (json.state) render(json.state);
                throw new Error(json.message || t('Piyango bilgileri yüklenemedi.'));
            }
            render(json);
            if (issueTicket) showConfirmation(json.tickets.at(-1).number);
        } catch (error) {
            window.toastr?.error(error.message);
        } finally {
            pending = false;
            tick();
        }
    }

    claim.addEventListener('click', () => refresh('free'));
    buy.addEventListener('click', () => refresh('paid'));
    page.querySelectorAll('[data-open-lottery-tickets]').forEach(button => {
        button.addEventListener('click', () => {
            if (!state?.loggedIn) {
                window.toastr?.warning(t('Biletlerini görmek için giriş yap.'));
                return;
            }
            modalTrigger = button;
            window.bootstrap.Modal.getOrCreateInstance(ticketsModal).show(button);
        });
    });
    ticketsModal.addEventListener('hidden.bs.modal', () => modalTrigger?.focus());
    back.addEventListener('click', () => {
        confirmation.hidden = true;
        overview.hidden = false;
        find('[data-lottery-overview] [data-open-lottery-tickets]').focus();
    });
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && page.isConnected) refresh();
    });
    const timer = setInterval(() => {
        if (page.isConnected) tick();
        else clearInterval(timer);
    }, 1000);
    const refreshTimer = setInterval(() => {
        if (!page.isConnected) clearInterval(refreshTimer);
        else if (!document.hidden) refresh();
    }, 30000);
    refresh();
})();
