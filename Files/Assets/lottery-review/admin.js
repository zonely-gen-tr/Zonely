(() => {
    const root = document.querySelector('[data-lottery-admin]');
    if (!root || root.dataset.ready) return;
    root.dataset.ready = 'true';
    const labels = JSON.parse(root.dataset.lotteryLabels);
    const t = label => labels[label] ?? label;

    const find = selector => root.querySelector(selector);
    const rowTemplate = find('[data-lottery-table-row]');
    const rewardTemplate = find('[data-lottery-reward-template]');
    const commandServerTemplate = find('[data-lottery-command-server]');
    const commandRowTemplate = find('[data-lottery-command-row]');
    const copy = template => template.content.firstElementChild.cloneNode(true);
    const card = find('.card[data-ze-group-catalog]');
    const table = find('#lotteryDraws');
    const selectPage = find('[data-lottery-select-page]');
    const moveSelected = find('[data-lottery-move-selected]');
    const feedback = find('[data-lottery-feedback]');
    const drawForm = find('[data-lottery-admin-form]');
    const webhookSettings = drawForm.querySelector('[data-webhook-settings]');
    const webhookChevron = webhookSettings.querySelector('[data-webhook-chevron]');
    webhookSettings.addEventListener('toggle', () => {
        webhookChevron.style.transform = webhookSettings.open ? 'rotate(180deg)' : '';
    });
    const dialog = find('#lottery-move-dialog');
    const moveForm = dialog.querySelector('form');
    const drawDrawer = drawForm.querySelector('.drawer');
    const rewards = drawForm.querySelector('[data-lottery-reward-list]');
    const addRewardButton = drawForm.querySelector('[data-lottery-reward-add]');
    const selected = new Set();
    let state = JSON.parse(root.dataset.lotteryState);
    const newDate = state.newDate;
    const newDiscord = state.newDiscord;
    let dataTable;
    let saving = false;

    window.ZonelyAdminStructuredRoutes ??= {};
    window.ZonelyAdminStructuredRoutes['/admin/lottery'] = {
        table: 'lotteryDraws',
        title: ['title'],
        group: ['serverName'],
        groupIds: 'serverIds',
        allowGroupDrag: false,
        edit: '[data-lottery-edit]',
        rowSecond: { label: t('Taşı'), icon: 'corner-up-right', selector: '[data-lottery-move]' },
        rowDelete: false,
        catalogTree: true,
        groupActions: [{ id: 'group-add', label: t('Piyango Ekle') }],
    };

    function tableRows() {
        const statuses = { open: ['success', t('Açık')], closed: ['secondary', t('Kapalı')], expired: ['warning', t('Süre doldu')] };
        return state.draws.map(draw => {
            const row = copy(rowTemplate);
            const check = row.querySelector('[data-lottery-check]');
            check.value = draw.id;
            check.setAttribute('aria-label', draw.title + ' seç');
            row.cells[1].textContent = draw.title;
            row.cells[2].textContent = draw.serverLabels;
            const badge = row.cells[3].firstElementChild;
            const [tone, label] = statuses[draw.status];
            badge.classList.add('badge-light-' + tone);
            badge.textContent = label;
            row.cells[4].textContent = draw.winnerCount;
            row.cells[5].textContent = draw.dateLabel;
            row.querySelector('[data-lottery-edit]').dataset.lotteryEdit = draw.id;
            row.querySelector('[data-lottery-move]').dataset.lotteryMove = draw.id;
            return {
                id: draw.id, serverIds: draw.servers.length ? draw.servers : [0], endsAt: draw.endsAt,
                title: row.cells[1].innerHTML, serverName: row.cells[2].innerHTML,
                __zeNode: row, __zeCells: [...row.cells].map(cell => cell.innerHTML),
            };
        });
    }

    function visibleChecks() {
        return [...table.querySelectorAll('tbody [data-lottery-check]')];
    }

    function syncChecks() {
        const checks = visibleChecks();
        checks.forEach(check => { check.checked = selected.has(check.value); });
        const count = checks.filter(check => check.checked).length;
        selectPage.checked = count > 0 && count === checks.length;
        selectPage.indeterminate = count > 0 && count < checks.length;
        moveSelected.disabled = selected.size === 0;
        moveSelected.classList.toggle('d-none', moveSelected.disabled);
        moveSelected.classList.toggle('ze-structure-button', !moveSelected.disabled);
    }

    function initTable() {
        const $ = window.jQuery;
        if (dataTable || !$?.fn?.DataTable) return;
        card.dataset.zeGroupCatalog = JSON.stringify(state.serverGroups);
        $(table).on('change.lottery', '[data-lottery-check]', function () {
            if (this.checked) selected.add(this.value);
            else selected.delete(this.value);
            syncChecks();
        });
        dataTable = $(table).DataTable({
            data: tableRows(),
            pageLength: 10,
            order: [],
            columnDefs: [
                { targets: [0, 6], orderable: false, searchable: false },
                { targets: 5, render: (value, type, row) => type === 'sort' ? row.endsAt : value },
            ],
            drawCallback: syncChecks,
        });
    }
    if (window.jQuery?.fn?.DataTable) initTable();
    else window.addEventListener('DOMContentLoaded', initTable, { once: true });

    const search = find('#lotteryDraws_arama');
    const searchObserver = new MutationObserver(() => {
        const wrapper = search.closest('.ze-search-expand');
        const topbar = root.querySelector('.ze-list-topbar .ze-list-top-actions');
        if (!wrapper || !topbar) return;
        searchObserver.disconnect();
        wrapper.classList.add('ze-structured-search');
        if (!topbar.contains(wrapper)) topbar.appendChild(wrapper);
    });
    searchObserver.observe(root, { childList: true, subtree: true });

    selectPage.addEventListener('change', () => {
        const checked = selectPage.checked;
        visibleChecks().forEach(check => {
            check.checked = checked;
            check.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    function setServers(select, ids) {
        const chosen = new Set(ids.map(String));
        for (const option of select.options) option.selected = chosen.has(option.value);
        window.jQuery?.(select).trigger('change.select2');
    }

    function polishSelect(select, host) {
        const $ = window.jQuery;
        if (!$?.fn?.select2 || $(select).data('select2')) return;
        $(select).select2({ dropdownParent: $(host), width: '100%', closeOnSelect: false, placeholder: select.dataset.placeholder });
        host.addEventListener('keydown', event => {
            const picker = $(select).data('select2');
            if (event.key !== 'Escape' || !picker?.isOpen()) return;
            event.preventDefault();
            event.stopPropagation();
            $(select).select2('close');
        }, true);
    }

    function refreshPrice() {
        const fields = drawForm.elements;
        const paid = fields.ticketMode.value === 'paid';
        drawForm.querySelector('[data-lottery-price]').hidden = !paid;
        fields.price.disabled = !paid;
    }

    function updateDiscordPreviews() {
        const fields = drawForm.elements;
        const servers = [...drawForm.querySelector('#draw-servers').selectedOptions].map(option => option.textContent);
        const values = {
            lottery: fields.title.value || t('Piyango'),
            servers: servers.join(', ') || t('Tüm sunucular'),
            date: fields.endsAt.value.replace('T', ' '),
            url: new URL('/admin/lottery/site', window.location.href).href,
        };
        drawForm.querySelectorAll('[data-webhook-template]').forEach(field => {
            const event = field.dataset.webhookTemplate;
            const output = drawForm.querySelector('[data-webhook-preview="' + event + '"]');
            const template = field.value || newDiscord.templates[event];
            output.textContent = template.replace(/\{([a-z]+)\}/g, (token, key) => values[key] ?? token);
        });
    }

    function fillDiscord(discord) {
        webhookSettings.open = false;
        drawForm.querySelectorAll('[data-webhook-status]').forEach(status => {
            const configured = Boolean(discord[status.dataset.webhookStatus + 'Configured']);
            status.classList.toggle('badge-light-success', configured);
            status.classList.toggle('badge-light-secondary', !configured);
            status.textContent = t(configured ? 'Kayıtlı' : 'Ayarlanmadı');
        });
        drawForm.querySelectorAll('[data-webhook-configured]').forEach(remove => {
            remove.hidden = !discord[remove.dataset.webhookConfigured + 'Configured'];
            remove.classList.toggle('d-none', remove.hidden);
            remove.querySelector('input').disabled = remove.hidden;
        });
        drawForm.querySelectorAll('[data-webhook-template]').forEach(field => {
            field.value = discord.templates[field.dataset.webhookTemplate];
        });
        updateDiscordPreviews();
    }

    function initSortables(list, handle) {
        const Sortable = window.Sortable;
        if (!Sortable?.create || Sortable.get(list)) return;
        Sortable.create(list, { handle, animation: 150, fallbackOnBody: true });
    }

    function removeSortables(area) {
        const lists = area.querySelectorAll('.crate-command-server-list, .crate-command-list');
        lists.forEach(list => window.Sortable?.get(list)?.destroy());
    }

    function addCommand(list, saved = {}) {
        if (list.children.length >= 12) return;
        const item = copy(commandRowTemplate);
        item.querySelector('.crate-command-cmd').value = saved.cmd ?? '';
        item.querySelector('.crate-command-desc').value = saved.desc ?? '';
        list.append(item);
        return item;
    }

    function addCommandServer(list, saved = {}) {
        const item = copy(commandServerTemplate);
        const select = item.querySelector('.crate-command-server-select');
        select.value = saved.id ?? '';
        if (list.children.length >= select.options.length - 1) return;
        list.append(item);
        const commands = item.querySelector('.crate-command-list');
        (saved.commands?.length ? saved.commands : [{}]).forEach(command => addCommand(commands, command));
        initSortables(list, '.crate-command-server-handle');
        initSortables(commands, '.crate-command-handle');
        return item;
    }

    function refreshReward(row) {
        const type = row.querySelector('[data-reward-field="type"]').value;
        const servers = row.querySelector('.crate-command-server-list');
        if (type === 'command' && !servers.children.length) addCommandServer(servers);
        row.querySelectorAll('[data-reward-when]').forEach(section => {
            section.hidden = section.dataset.rewardWhen !== type;
            section.querySelectorAll('input,select').forEach(field => { field.disabled = section.hidden; });
        });
    }

    function addReward(saved = {}) {
        if (rewards.children.length >= 12) return;
        const row = copy(rewardTemplate);
        const type = row.querySelector('[data-reward-field="type"]');
        type.value = saved.type ?? 'credit';
        if (saved.amount) row.querySelector('[data-reward-field="amount"]').value = saved.amount;
        if (saved.product) {
            const product = row.querySelector('[data-reward-field="product"]');
            product.value = String(saved.product).split(':')[0];
            if (String(saved.product).includes(':')) product.dataset.previousVariant = saved.product;
        }
        const list = row.querySelector('.crate-command-server-list');
        const servers = saved.servers ?? (saved.commands ? [{ id: saved.server, commands: saved.commands.map(cmd => ({ cmd })) }] : []);
        servers.forEach(server => addCommandServer(list, server));
        refreshReward(row);
        rewards.append(row);
        addRewardButton.disabled = rewards.children.length >= 12;
    }

    function writeRewards(payload) {
        [...rewards.children].forEach((row, index) => {
            const fields = [...row.querySelectorAll('[data-reward-field]:enabled')];
            for (const field of fields) {
                const key = field.dataset.rewardField;
                let value = field.value;
                if (key === 'product' && field.dataset.previousVariant) value = field.dataset.previousVariant;
                if (key === 'servers_json') {
                    const groups = [...row.querySelectorAll('.crate-command-server-item')].map(group => ({
                        id: group.querySelector('.crate-command-server-select').value,
                        commands: [...group.querySelectorAll('.crate-command-item')].map(command => ({
                            cmd: command.querySelector('.crate-command-cmd').value,
                            desc: command.querySelector('.crate-command-desc').value,
                        })),
                    }));
                    value = JSON.stringify(groups);
                }
                payload.set('rewards[' + index + '][' + key + ']', value);
            }
        });
    }

    function reveal(drawer) {
        const instance = window.KTDrawer?.getInstance(drawer);
        if (!instance) return false;
        instance.show();
        return true;
    }

    function openEditor(action, id, server) {
        const draw = action === 'duzenle' ? state.draws.find(item => String(item.id) === String(id || 1)) : null;
        if (action === 'duzenle' && !draw) return;
        drawForm.reset();
        const fields = drawForm.elements;
        fields.drawId.value = draw?.id ?? 0;
        fields.title.value = draw?.title ?? '';
        setServers(drawForm.querySelector('#draw-servers'), draw?.servers ?? (Number(server) ? [server] : []));
        fields.endsAt.value = draw?.dateInput ?? newDate;
        if (draw) {
            fields.winnerCount.value = draw.winnerCount;
            fields.limit.value = draw.limit;
            fields.price.value = draw.price;
            fields.enabled.checked = draw.enabled;
            fields.ticketMode.value = draw.paid ? 'paid' : 'free';
        }
        refreshPrice();
        fillDiscord(draw?.discord ?? newDiscord);
        removeSortables(rewards);
        rewards.replaceChildren();
        addRewardButton.disabled = false;
        draw?.rewards.forEach(addReward);
        drawForm.querySelector('[data-drawer-title]').textContent = t(draw ? 'Piyango Ayarları' : 'Piyango Ekle');
        reveal(drawDrawer);
        polishSelect(drawForm.querySelector('#draw-servers'), drawDrawer);
        initSortables(rewards, '.crate-reward-handle');
    }

    const moveServers = moveForm.querySelector('#lottery-move-servers');

    function move(ids, server = '') {
        moveForm.reset();
        setServers(moveServers, Number(server) ? [server] : []);
        moveForm.querySelector('[data-lottery-draw-ids]').replaceChildren(...ids.map(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'draw_ids[]';
            input.value = id;
            return input;
        }));
        window.bootstrap.Modal.getOrCreateInstance(dialog).show();
        polishSelect(moveServers, dialog);
    }

    function showFeedback(message, ok) {
        if (!ok && window.toastr?.error) {
            feedback.hidden = true;
            window.toastr.error(message);
            return;
        }
        feedback.classList.toggle('alert-success', ok);
        feedback.classList.toggle('alert-danger', !ok);
        feedback.textContent = message;
        feedback.hidden = false;
    }

    async function submit(event) {
        event.preventDefault();
        if (saving) return;
        const form = event.currentTarget;
        const payload = new FormData(form);
        if (form === drawForm) writeRewards(payload);
        const button = event.submitter;
        feedback.hidden = true;
        saving = true;
        if (button) button.disabled = true;
        try {
            const response = await fetch(form.action, { method: 'POST', body: payload, headers: { Accept: 'application/json' } });
            const result = response.headers.get('content-type')?.includes('application/json') ? await response.json() : {};
            if (!response.ok || !result.ok) throw new Error(result.message || t('İşlem kaydedilemedi. Tekrar dene.'));
            state = result.state;
            card.dataset.zeGroupCatalog = JSON.stringify(state.serverGroups);
            if (form === moveForm) {
                selected.clear();
                window.bootstrap.Modal.getInstance(dialog)?.hide();
            } else {
                window.KTDrawer.getInstance(drawDrawer)?.hide();
            }
            dataTable?.clear().rows.add(tableRows()).draw(false);
            showFeedback(result.message, true);
        } catch (error) {
            showFeedback(error.message, false);
        } finally {
            saving = false;
            if (button) button.disabled = false;
        }
    }
    [drawForm, moveForm].forEach(form => form.addEventListener('submit', submit));
    drawForm.elements.ticketMode.addEventListener('change', refreshPrice);
    drawForm.addEventListener('input', event => {
        if (event.target.matches('[data-webhook-template],#draw-name,#draw-date')) updateDiscordPreviews();
    });
    window.jQuery?.('#draw-servers').on('change.lotteryDiscord', updateDiscordPreviews);
    addRewardButton.addEventListener('click', () => addReward());

    drawForm.addEventListener('change', event => {
        const field = event.target;
        if (field.matches('[data-reward-field="type"]')) refreshReward(field.closest('.crate-reward-item'));
        if (field.matches('[data-reward-field="product"]')) delete field.dataset.previousVariant;
    });

    drawForm.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        const row = button.closest('.crate-reward-item');
        const group = button.closest('.crate-command-server-item');
        if (button.matches('[data-lottery-reward-remove]')) {
            removeSortables(row);
            row.remove();
            addRewardButton.disabled = false;
        } else if (button.matches('[data-crate-command-server-add]')) {
            addCommandServer(row.querySelector('.crate-command-server-list'))?.querySelector('select').focus();
        } else if (button.matches('[data-crate-command-add]')) {
            addCommand(group.querySelector('.crate-command-list'))?.querySelector('.crate-command-cmd').focus();
        } else if (button.matches('[data-crate-command-server-remove]')) {
            removeSortables(group);
            group.remove();
        } else if (button.matches('[data-crate-command-remove]')) {
            button.closest('.crate-command-item').remove();
        }
    });

    drawForm.addEventListener('keydown', event => {
        const handle = event.target.closest('[data-lottery-sort-handle]');
        if (!handle || !event.altKey || !['ArrowUp', 'ArrowDown'].includes(event.key)) return;
        const item = handle.closest('.crate-command-item, .crate-command-server-item, .crate-reward-item');
        const other = event.key === 'ArrowUp' ? item.previousElementSibling : item.nextElementSibling;
        if (!other) return;
        event.preventDefault();
        if (event.key === 'ArrowUp') other.before(item);
        else other.after(item);
        handle.focus();
    });

    root.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (button?.dataset.lotteryRoute) openEditor(button.dataset.lotteryRoute);
        if (button?.dataset.lotteryEdit) openEditor('duzenle', button.dataset.lotteryEdit);
        if (button?.dataset.lotteryMove) move([button.dataset.lotteryMove]);
        if (button === moveSelected && selected.size) move([...selected]);
    });
    card.addEventListener('zonely:structured-group-action', event => {
        const { action, id } = event.detail;
        if (action === 'group-add') openEditor('ekle', null, id);
    });
    card.addEventListener('zonely:structured-group-drop', event => {
        const { id, groupId, isGroup } = event.detail;
        if (!isGroup) move([id], groupId);
    });

    const params = new URLSearchParams(window.location.search);
    const action = params.get('islem');
    if (['ekle', 'duzenle'].includes(action)) {
        let attempts = 40;
        function openFromUrl() {
            if (window.KTDrawer?.getInstance(drawDrawer)) openEditor(action, params.get('id'), params.get('server'));
            else if (attempts--) setTimeout(openFromUrl, 100);
        }
        openFromUrl();
    }
})();
