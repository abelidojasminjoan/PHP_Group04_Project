/* Shared pagination for authenticated admin, staff and rider tables. */
(() => {
    'use strict';
    const managedTables = new WeakSet();
    function placeOutsideCard(nav, table) {
        if (!table) return;
        managedTables.add(table);
        let container = table.parentElement;
        while (container && container !== document.body) {
            if ([...container.classList].some(name => name.endsWith('-card'))) {
                container.insertAdjacentElement('afterend', nav);
                return;
            }
            container = container.parentElement;
        }
    }
    const arrow = direction => {
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('aria-hidden', 'true');
        const path = document.createElementNS(svg.namespaceURI, 'path');
        path.setAttribute('d', direction < 0 ? 'm14 6-6 6 6 6' : 'm10 6 6 6-6 6');
        svg.append(path);
        return svg;
    };

    window.pvTablePagination = (nav, page, pages, onChange) => {
        const focused = nav.contains(document.activeElement);
        nav.classList.add('pv-table-pagination');
        const previous = nav.previousElementSibling;
        placeOutsideCard(nav, previous?.matches('table') ? previous : previous?.querySelector('table'));
        nav.removeAttribute('style');
        nav.replaceChildren();
        nav.hidden = pages <= 1;
        if (nav.hidden) return;
        function addArrow(direction) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'pv-table-page-arrow';
            button.setAttribute('aria-label', direction < 0 ? 'Previous page' : 'Next page');
            button.append(arrow(direction));
            button.addEventListener('click', () => onChange(page + direction));
            nav.append(button);
        }
        if (page > 1) addArrow(-1);
        const count = document.createElement('span');
        count.className = 'pv-table-page-count';
        count.textContent = page + ' of ' + pages;
        count.setAttribute('aria-label', 'Page ' + page + ' of ' + pages);
        count.setAttribute('aria-live', 'polite');
        count.tabIndex = -1;
        nav.append(count);
        if (page < pages) addArrow(1);
        if (focused) count.focus({preventScroll: true});
    };

    function initialize() {
        document.querySelectorAll('.sa-pagination').forEach(nav => {
            placeOutsideCard(nav, nav.previousElementSibling?.querySelector('table'));
        });
        document.querySelectorAll('table').forEach(table => {
            // Dialog item summaries and tables with an existing pager keep their own behavior.
            if (table.closest('dialog, [role="dialog"], .form-modal, .modal')) return;
            if (managedTables.has(table)) return;
            const body = table.tBodies[0];
            if (!body) return;
            const wrapper = table.parentElement;
            if (wrapper.nextElementSibling?.matches('.pv-table-pagination, .sa-pagination')) return;
            let page = 1;
            const nav = document.createElement('nav');
            nav.setAttribute('aria-label', 'Table pages');
            wrapper.insertAdjacentElement('afterend', nav);
            function render() {
                const rows = Array.from(body.rows).filter(row => !row.querySelector('td[colspan]'));
                // Pagination uses its own class so filters retain ownership of hidden/display.
                const matching = rows.filter(row => !row.hidden && row.style.display !== 'none');
                const pages = Math.max(1, Math.ceil(matching.length / 10));
                page = Math.min(page, pages);
                const visible = new Set(matching.slice((page - 1) * 10, page * 10));
                rows.forEach(row => row.classList.toggle('pv-table-page-hidden', !visible.has(row)));
                window.pvTablePagination(nav, page, pages, next => { page = next; render(); });
            }
            // Existing filter handlers finish before their row changes are observed.
            const observer = new MutationObserver(() => { page = 1; render(); });
            observer.observe(body, {subtree: true, childList: true, attributes: true, attributeFilter: ['hidden', 'style']});
            render();
        });
    }
    // Initialize after page-specific DOMContentLoaded search/filter handlers.
    document.addEventListener('DOMContentLoaded', () => setTimeout(initialize, 0));
})();
