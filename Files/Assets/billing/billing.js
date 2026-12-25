(() => {
    if (window.ZonelyBillingTypeBound) return;
    window.ZonelyBillingTypeBound = true;

    function update(select) {
        const details = select.closest('.zonely-billing-fields')?.querySelector('[data-billing-company]');
        if (!details) return;
        const company = select.value === 'company';
        details.disabled = !company;
        details.hidden = !company;
    }

    document.addEventListener('change', event => {
        if (event.target.matches('[data-billing-type]')) update(event.target);
    });
    document.addEventListener('reset', event => {
        requestAnimationFrame(() => event.target.querySelectorAll('[data-billing-type]').forEach(update));
    });
    window.addEventListener('pageshow', () => document.querySelectorAll('[data-billing-type]').forEach(update));
})();
