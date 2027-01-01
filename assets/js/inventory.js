
/* =========================================================
   PUREVIA ADMIN + STAFF INVENTORY
   SEARCH + CATEGORY FILTER + STOCK FILTER
   PAGINATION: 10 RECORDS PER PAGE
========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       ELEMENTS
    ===================================================== */

    const searchInput =
        document.getElementById('inventorySearch');

    const categoryFilter =
        document.getElementById('inventoryCategoryFilter');

    const stockFilter =
        document.getElementById('inventoryStockFilter');

    const inventoryRows = Array.from(
        document.querySelectorAll('.inventory-row')
    );

    const noResultsRow =
        document.getElementById('noInventoryFound');

    const tableWrapper =
        document.querySelector('.inventory-table-wrapper');

    const inventoryRecordCount =
        document.getElementById('inventoryRecordCount');

    const inventoryRecordLabel =
        document.getElementById('inventoryRecordLabel');

    if (!tableWrapper) {
        return;
    }

    /* =====================================================
       PAGINATION SETTINGS
    ===================================================== */

    const RECORDS_PER_PAGE = 10;

    let currentPage = 1;

    /* =====================================================
       CREATE PAGINATION CONTAINER
    ===================================================== */

    const pagination = document.createElement('nav');

    pagination.className = 'pv-inventory-pagination';

    pagination.setAttribute(
        'aria-label',
        'Inventory pagination'
    );

    Object.assign(pagination.style, {
        display: 'flex',
        justifyContent: 'center',
        alignItems: 'center',
        flexWrap: 'wrap',
        gap: '8px',
        padding: '18px 12px',
        fontFamily: 'Poppins, Arial, sans-serif'
    });

    tableWrapper.insertAdjacentElement(
        'afterend',
        pagination
    );

    /* =====================================================
       CREATE PAGINATION BUTTON
    ===================================================== */



    /* =====================================================
       SEARCH + FILTER + PAGINATION
    ===================================================== */

    function filterInventory() {

        /* ===============================================
           SEARCH VALUE
        ================================================ */

        const searchValue = searchInput
            ? searchInput.value.trim().toLowerCase()
            : '';

        /* ===============================================
           CATEGORY FILTER
        ================================================ */

        const categoryValue = categoryFilter
            ? categoryFilter.value.toLowerCase()
            : 'all';

        /* ===============================================
           STOCK FILTER
        ================================================ */

        const stockValue = stockFilter
            ? stockFilter.value.toLowerCase()
            : 'all';

        /* ===============================================
           FILTER ALL INVENTORY RECORDS
        ================================================ */

        const matchingRows = inventoryRows.filter(
            function (row) {

                const searchableText = (
                    row.dataset.search || ''
                ).toLowerCase();

                const rowCategory = (
                    row.dataset.category || ''
                ).toLowerCase();

                const rowStockLevel = (
                    row.dataset.stockLevel || ''
                ).toLowerCase();

                const matchesSearch =
                    searchValue === '' ||
                    searchableText.includes(searchValue);

                const matchesCategory =
                    categoryValue === 'all' ||
                    rowCategory === categoryValue;

                const matchesStock =
                    stockValue === 'all' ||
                    rowStockLevel === stockValue;

                return (
                    matchesSearch &&
                    matchesCategory &&
                    matchesStock
                );
            }
        );

        /* ===============================================
           COUNT MATCHING RECORDS
        ================================================ */

        const totalMatches = matchingRows.length;

        const totalPages = Math.max(
            1,
            Math.ceil(
                totalMatches / RECORDS_PER_PAGE
            )
        );

        currentPage = Math.max(
            1,
            Math.min(currentPage, totalPages)
        );

        /* ===============================================
           CURRENT PAGE RANGE
        ================================================ */

        const startIndex =
            (currentPage - 1) * RECORDS_PER_PAGE;

        const endIndex =
            startIndex + RECORDS_PER_PAGE;

        const visibleRows = new Set(
            matchingRows.slice(
                startIndex,
                endIndex
            )
        );

        /* ===============================================
           SHOW CURRENT PAGE ONLY
        ================================================ */

        inventoryRows.forEach(function (row) {

            const visible = visibleRows.has(row);

            row.hidden = !visible;
            row.style.display = visible ? '' : 'none';

        });

        /* ===============================================
           UPDATE STAFF RECORD COUNT
        ================================================ */

        if (inventoryRecordCount) {

            inventoryRecordCount.textContent =
                totalMatches.toLocaleString();
        }

        if (inventoryRecordLabel) {

            inventoryRecordLabel.textContent =
                totalMatches === 1
                    ? 'record'
                    : 'records';
        }

        /* ===============================================
           NO RESULTS ROW
        ================================================ */

        if (noResultsRow) {

            const isEmpty = totalMatches === 0;

            noResultsRow.hidden = !isEmpty;

            noResultsRow.style.display =
                isEmpty ? 'table-row' : 'none';
        }

        /* ===============================================
           RENDER PAGINATION
        ================================================ */

        renderPagination(totalPages);
    }

    /* =====================================================
       RENDER PAGINATION BUTTONS
    ===================================================== */

    function renderPagination(totalPages) {
        window.pvTablePagination(pagination, currentPage, totalPages, function (page) {
            currentPage = page;
            filterInventory();
        });
    }

    /* =====================================================
       RESET PAGE WHEN SEARCH/FILTER CHANGES
    ===================================================== */

    function resetAndFilter() {

        currentPage = 1;

        filterInventory();
    }

    /* =====================================================
       SEARCH EVENT
    ===================================================== */

    if (searchInput) {

        searchInput.addEventListener(
            'input',
            resetAndFilter
        );
    }

    /* =====================================================
       CATEGORY FILTER EVENT
    ===================================================== */

    if (categoryFilter) {

        categoryFilter.addEventListener(
            'change',
            resetAndFilter
        );
    }

    /* =====================================================
       STOCK FILTER EVENT
    ===================================================== */

    if (stockFilter) {

        stockFilter.addEventListener(
            'change',
            resetAndFilter
        );
    }

    /* =====================================================
       INITIAL DISPLAY
    ===================================================== */

    filterInventory();

});
