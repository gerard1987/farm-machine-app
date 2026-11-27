/**
 * Report table interactions:
 * - clicking a column header sorts the rows by that column, clicking it again reverses the order;
 * - typing in the search field only shows the rows that contain every search word.
 * Without JavaScript the table is shown in its server-side order and the search field stays hidden.
 */

const NUMERIC_SORT_TYPES = ['number', 'currency', 'date'];
const textCollator = new Intl.Collator('nl', { numeric: true, sensitivity: 'base' });

/**
 * Lowercases the text and strips accents, so "creme" finds "crème".
 *
 * @param {string} text
 * @returns {string}
 */
function normaliseText(text) {
    return text.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
}

/**
 * @param {string} firstValue
 * @param {string} secondValue
 * @param {string} sortType
 * @returns {number}
 */
function compareSortValues(firstValue, secondValue, sortType) {
    if (NUMERIC_SORT_TYPES.includes(sortType)) {
        return Number(firstValue) - Number(secondValue);
    }

    return textCollator.compare(firstValue, secondValue);
}

/**
 * @param {HTMLElement} report
 */
function initialiseReport(report) {
    const body = report.querySelector('[data-report-body]');
    const searchWrapper = report.querySelector('[data-report-search-wrapper]');
    const search = report.querySelector('[data-report-search]');
    const emptyRow = report.querySelector('[data-report-empty]');
    const emptyMessage = report.querySelector('[data-report-empty-message]');
    const noResultsMessage = report.querySelector('[data-report-no-results]');
    const count = report.querySelector('[data-report-count]');
    const headers = [...report.querySelectorAll('th[data-sort-type]')];

    if (!body) {
        return;
    }

    const rows = [...body.querySelectorAll('[data-report-row]')].map((element, originalIndex) => ({
        element,
        originalIndex,
        searchText: normaliseText(
            [...element.cells]
                .filter((cell) => !cell.hasAttribute('data-report-search-exclude'))
                .map((cell) => cell.textContent?.trim() ?? '')
                .join(' '),
        ),
    }));

    if (rows.length === 0) {
        return;
    }

    /**
     * @param {HTMLTableCellElement} sortHeader
     * @param {'ascending'|'descending'} direction
     */
    function sortRows(sortHeader, direction) {
        const columnIndex = sortHeader.cellIndex;
        const sortType = sortHeader.dataset.sortType;
        const directionFactor = direction === 'ascending' ? 1 : -1;
        const sortValue = (row) => row.element.cells[columnIndex]?.dataset.sortValue ?? '';

        rows.sort((firstRow, secondRow) => {
            const firstValue = sortValue(firstRow);
            const secondValue = sortValue(secondRow);

            // Cells without a value always go last, whatever the direction.
            if (firstValue === '' || secondValue === '') {
                return (firstValue === '') - (secondValue === '') || firstRow.originalIndex - secondRow.originalIndex;
            }

            return compareSortValues(firstValue, secondValue, sortType) * directionFactor
                || firstRow.originalIndex - secondRow.originalIndex;
        });

        body.prepend(...rows.map((row) => row.element));
        headers.forEach((header) => {
            header.setAttribute('aria-sort', header === sortHeader ? direction : 'none');
        });
    }

    function filterRows() {
        const searchWords = normaliseText(search?.value ?? '').split(/\s+/).filter(Boolean);
        let visibleRowCount = 0;

        rows.forEach((row) => {
            const isVisible = searchWords.every((word) => row.searchText.includes(word));

            row.element.hidden = !isVisible;
            visibleRowCount += Number(isVisible);
        });

        if (emptyRow) {
            emptyRow.hidden = visibleRowCount > 0;
        }

        emptyMessage?.toggleAttribute('hidden', true);
        noResultsMessage?.toggleAttribute('hidden', false);

        if (count) {
            const rowLabel = rows.length === 1 ? 'rij' : 'rijen';

            count.textContent = searchWords.length === 0
                ? `${rows.length} ${rowLabel}`
                : `${visibleRowCount} van ${rows.length} ${rowLabel}`;
        }
    }

    headers.forEach((header) => {
        header.querySelector('[data-report-sort]')?.addEventListener('click', () => {
            sortRows(header, header.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending');
        });
    });

    if (search && searchWrapper) {
        searchWrapper.hidden = false;
        search.addEventListener('input', filterRows);
    }
}

document.querySelectorAll('[data-report]').forEach(initialiseReport);
