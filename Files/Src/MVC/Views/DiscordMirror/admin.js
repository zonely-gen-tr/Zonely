(() => {
    const form = document.querySelector('[data-discord-mirror-form]');
    if (!form || form.dataset.ready) return;
    form.dataset.ready = '1';
    const copy = JSON.parse(form.dataset.copy);
    const status = form.querySelector('[data-discord-admin-state]');
    const save = form.querySelector('button[type=submit]');
    const updateFields = () => {
        const { enabled, guild, token, posting } = form.elements;
        guild.disabled = token.disabled = posting.disabled = !enabled.checked;
        guild.required = enabled.checked;
        token.required = enabled.checked && form.dataset.connected !== '1';
    };
    updateFields();
    form.elements.enabled.addEventListener('change', updateFields);
    form.addEventListener('submit', async event => {
        event.preventDefault();
        const values = form.elements;
        save.disabled = true;
        status.classList.remove('text-danger');
        status.textContent = copy.saving;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ csrf: values.csrf.value, enabled: values.enabled.checked,
                    guild: values.guild.value.trim(), token: values.token.value.trim(), posting: values.posting.checked })
            });
            const { ok, data, message } = await response.json();
            if (!response.ok || !ok) throw Error(message || copy.save_error);
            values.token.value = '';
            form.dataset.connected = data.connected ? '1' : '0';
            values.token.placeholder = data.connected ? copy.saved_token : '';
            updateFields();
            form.querySelector('[data-discord-open]').hidden = !data.enabled;
            status.textContent = data.enabled ? `${copy.connected} · ${data.name}` : copy.disabled;
        } catch (error) {
            status.classList.add('text-danger');
            status.textContent = error instanceof TypeError || error instanceof SyntaxError ? copy.save_error : error.message;
        } finally {
            save.disabled = false;
        }
    });
})();
