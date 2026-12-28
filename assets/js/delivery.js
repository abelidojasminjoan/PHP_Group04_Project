document.addEventListener('DOMContentLoaded', () => {
    'use strict';
    const config = window.PUREVIA_DELIVERY;
    const el = id => document.getElementById(id);
    const dialog = el('deliveryDialog');
    if (!config || !dialog) return;
    const form = el('deliveryForm'), search = el('deliverySearch'), filter = el('deliveryFilter'), save = el('deliverySave');
    const next = el('deliveryNextStatus'), note = el('deliveryNote'), confirmation = el('deliveryConfirm');
    let current = null, busy = false, loading = null, opener = null, overflow = '';
    const node = (tag, text) => { const result = document.createElement(tag); result.textContent = text; return result; };
    function filterRows() {
        let visible = 0;
        const query = search.value.trim().toLowerCase();
        document.querySelectorAll('[data-delivery-row]').forEach(row => {
            row.hidden = !row.dataset.search.includes(query) || (filter.value !== '' && row.dataset.status !== filter.value);
            if (!row.hidden) visible++;
        });
        el('deliveryEmpty').hidden = visible !== 0;
    }
    search.addEventListener('input', filterRows); filter.addEventListener('change', filterRows); filterRows();
    function error(message) { el('deliveryError').textContent = message; el('deliveryError').hidden = false; el('deliveryError').focus(); }
    async function request(url, options = {}) {
        const response = await fetch(url, { credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' }, ...options });
        let result;
        try { result = await response.json(); } catch { throw new Error('Unable to process this delivery. Refresh the page and try again.'); }
        if (!response.ok || !result.success) throw new Error(result.message || 'Unable to process this delivery.');
        return result;
    }
    function updateRequirements() {
        if (config.team) return;
        const failed = next.value === 'failed', delivered = next.value === 'delivered';
        note.required = failed; note.minLength = failed ? 5 : 0;
        el('deliveryNoteRequired').hidden = !failed;
        el('deliveryConfirmLabel').hidden = !delivered;
        confirmation.required = delivered; confirmation.checked = false;
    }
    next?.addEventListener('change', updateRequirements);
    function render(result) {
        current = result.delivery;
        el('deliveryNumber').textContent = current.number;
        el('deliveryRecipient').textContent = current.recipient;
        el('deliveryStatusLabel').textContent = config.statuses[current.status] || current.status;
        const phone = el('deliveryPhone'); phone.textContent = current.phone; phone.href = 'tel:' + String(current.phone).replace(/[^0-9+]/g, ''); phone.hidden = !current.phone;
        el('deliveryAddress').replaceChildren(...current.address.map(line => node('p', line)));
        el('deliveryLastNote').textContent = current.note ? 'Latest rider note: ' + current.note : '';
        el('deliveryLastNote').hidden = !current.note;
        const editable = config.team ? current.can_assign : current.can_update;
        el('deliveryReadOnly').hidden = editable;
        if (config.team) {
            const select = el('deliveryRider');
            select.replaceChildren(new Option('Unassigned', '0'), ...result.riders.map(rider => new Option(rider.name, rider.id)));
            if (current.rider_id && !result.riders.some(rider => Number(rider.id) === Number(current.rider_id))) {
                select.add(new Option(current.rider_name + ' (currently unavailable)', current.rider_id));
            }
            select.value = String(current.rider_id); select.disabled = !editable;
        } else {
            el('deliveryItems').replaceChildren(...current.items.map(item => node('li', `${item.quantity} × ${item.product_name}`)));
            el('deliveryPaymentLabel').textContent = current.cash_due > 0 ? 'Cash to collect' : current.payment_label;
            el('deliveryCash').textContent = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(current.cash_due);
            const allowed = { assigned: ['out_for_delivery'], failed: ['out_for_delivery'], out_for_delivery: ['delivered', 'failed'] };
            next.replaceChildren(...(allowed[current.status] || []).map(value => new Option(config.statuses[value], value)));
            el('deliveryUpdateFields').hidden = !editable;
            next.disabled = note.disabled = confirmation.disabled = !editable;
            updateRequirements();
        }
        save.disabled = !editable; save.hidden = !editable;
        el('deliveryLoading').hidden = true; el('deliveryContent').hidden = false;
    }
    function close() {
        if (busy) return;
        loading?.abort(); loading = null; dialog.close();
    }
    dialog.addEventListener('close', () => { document.body.style.overflow = overflow; opener?.focus(); });
    dialog.addEventListener('cancel', event => { event.preventDefault(); close(); });
    dialog.querySelectorAll('[data-delivery-close]').forEach(button => button.addEventListener('click', close));
    dialog.addEventListener('click', event => {
        const r = dialog.getBoundingClientRect();
        if (event.target === dialog && (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom)) close();
    });
    document.querySelectorAll('[data-delivery-id]').forEach(button => button.addEventListener('click', async () => {
        if (dialog.open) return;
        form.reset(); current = null; opener = button;
        el('deliveryError').hidden = true; el('deliveryContent').hidden = true; el('deliveryLoading').hidden = false;
        el('deliveryNumber').textContent = ''; save.disabled = true; save.hidden = false;
        overflow = document.body.style.overflow; document.body.style.overflow = 'hidden'; dialog.showModal();
        loading = new AbortController(); const active = loading;
        const url = new URL(config.endpoint, location.href); url.searchParams.set('id', button.dataset.deliveryId);
        try { const result = await request(url, { signal: active.signal }); if (!active.signal.aborted && dialog.open) render(result); }
        catch (failure) { if (failure.name !== 'AbortError') { el('deliveryLoading').hidden = true; error(failure.message); } }
    }));
    form.addEventListener('submit', async event => {
        event.preventDefault(); if (busy || !current || save.disabled || !form.reportValidity()) return;
        const data = { id: current.id, revision: current.revision, csrf_token: config.csrfToken };
        if (config.team) data.rider_id = Number(el('deliveryRider').value);
        else Object.assign(data, { status: next.value, note: note.value, confirm_delivered: confirmation.checked });
        busy = true; save.disabled = true; el('deliveryError').hidden = true; form.setAttribute('aria-busy', 'true');
        try { await request(config.endpoint, { method: 'POST', headers: { Accept: 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify(data) }); location.reload(); }
        catch (failure) { busy = false; save.disabled = false; error(failure.message); }
        finally { form.removeAttribute('aria-busy'); }
    });
});
