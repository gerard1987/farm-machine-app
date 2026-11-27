/**
 * Inventory page interactions:
 * - a stock item dragged onto an empty farm machine box of the same product type is placed in that box;
 * - a stock item can also be placed in such a box by choosing the box in the dropdown of its row;
 * - the product type of an empty box can be chosen with its dropdown;
 * - the product in a box can be taken out again, which puts it back in storage.
 */

const STOCK_ID_TYPE = 'application/x-stock-id';
const PRODUCT_TYPE_PREFIX = 'application/x-product-type-';

/**
 * @param {string|undefined} classNames
 * @returns {string[]}
 */
function splitClassNames(classNames) {
    return (classNames ?? '').split(' ').filter(Boolean);
}

/**
 * @param {HTMLElement} inventory
 */
function initialiseInventory(inventory) {
    const stockList = inventory.querySelector('[data-stock-list]');
    const farmMachine = inventory.querySelector('[data-fill-box-url]');
    const message = inventory.querySelector('[data-inventory-message]');
    const loadingIcon = inventory.querySelector('template[data-loading-icon]');

    if (!stockList || !farmMachine) {
        return;
    }

    const fillBoxUrl = farmMachine.dataset.fillBoxUrl;
    const dropTargetClasses = splitClassNames(farmMachine.dataset.dropTargetClasses);
    const dropRejectedClasses = splitClassNames(farmMachine.dataset.dropRejectedClasses);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    let isBusy = false;

    /**
     * @param {string} text
     * @param {boolean} isError
     */
    function showMessage(text, isError) {
        if (!message) {
            return;
        }

        message.textContent = text;
        message.classList.remove('hidden');
        message.classList.toggle('text-red-700', isError);
        message.classList.toggle('text-foreground-dark', !isError);
    }

    /**
     * @param {HTMLElement} productBox
     */
    function clearDropClasses(productBox) {
        productBox.classList.remove(...dropTargetClasses, ...dropRejectedClasses);
    }

    /**
     * @param {DragEvent} event
     * @returns {HTMLElement|null} The empty box under the pointer, when a stock item is being dragged.
     */
    function emptyBoxForDrag(event) {
        const productBox = event.target.closest('[data-product-box]');
        const isStockItemDrag = event.dataTransfer?.types.includes(STOCK_ID_TYPE);

        if (!productBox || !isStockItemDrag || isBusy || productBox.dataset.isFilled !== 'false') {
            return null;
        }

        return productBox;
    }

    /**
     * @param {DragEvent} event
     * @param {HTMLElement} productBox
     * @returns {boolean}
     */
    function hasMatchingProductType(event, productBox) {
        const boxProductTypeId = productBox.dataset.productTypeId;

        return Boolean(boxProductTypeId) && event.dataTransfer.types.includes(PRODUCT_TYPE_PREFIX + boxProductTypeId);
    }

    /**
     * @returns {number}
     */
    function currentPage() {
        return Number(new URL(window.location.href).searchParams.get('page') ?? 1) || 1;
    }

    /**
     * Locks or unlocks the stock items and farm machine boxes while a box is being updated.
     * Locked contents are inert, so they can't be clicked, dragged, focused or changed; the containers
     * themselves stay hit-testable, so they show the not-allowed cursor styled on the busy inventory.
     * The elements being updated get a loading icon and are not grayed out like the other elements.
     *
     * @param {boolean} isLocked
     * @param {HTMLElement[]} loadingElements
     */
    function setInteractionLocked(isLocked, loadingElements = []) {
        isBusy = isLocked;

        if (isLocked) {
            inventory.setAttribute('aria-busy', 'true');
        } else {
            inventory.removeAttribute('aria-busy');
        }

        for (const element of [...stockList.children, ...farmMachine.children]) {
            element.inert = isLocked;
        }

        inventory.querySelectorAll('[data-loading-overlay]').forEach((overlay) => overlay.remove());
        inventory.querySelectorAll('[data-loading]').forEach((element) => delete element.dataset.loading);

        if (isLocked && loadingIcon) {
            for (const element of loadingElements) {
                element.dataset.loading = '';
                element.append(loadingIcon.content.cloneNode(true));
            }
        }
    }

    /**
     * @param {string|number} stockId
     * @returns {HTMLElement|null}
     */
    function stockItemElement(stockId) {
        return stockList.querySelector(`[data-stock-item][data-stock-id="${CSS.escape(String(stockId))}"]`);
    }

    /**
     * Posts to the server and replaces the affected box with the returned markup.
     *
     * @param {string} url
     * @param {object} data
     * @param {HTMLElement} productBox
     * @param {HTMLElement[]} loadingElements Elements that show a loading icon while the box is updated.
     */
    async function updateProductBox(url, data, productBox, loadingElements = [productBox]) {
        setInteractionLocked(true, loadingElements);

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(data),
            });

            // The session has expired or the user lost access: reloading sends them to the login screen
            // (and back here afterwards) or shows that they are not allowed on this page.
            if (response.status === 401 || response.status === 403) {
                window.location.reload();

                return false;
            }

            const result = await response.json();

            if (!response.ok) {
                showMessage(result.message ?? 'Het vak kon niet bijgewerkt worden.', true);

                return false;
            }

            productBox.closest('[data-product-box-wrapper]')?.replaceWith(
                document.createRange().createContextualFragment(result.productBox),
            );

            if (result.stockList !== undefined) {
                stockList.innerHTML = result.stockList;
            }

            showMessage(result.message, false);

            return true;
        } catch {
            showMessage('Het vak kon niet bijgewerkt worden. Vernieuw de pagina en probeer het opnieuw.', true);

            return false;
        } finally {
            setInteractionLocked(false);
        }
    }

    stockList.addEventListener('dragstart', (event) => {
        const stockItem = event.target.closest('[data-stock-item]');

        if (!stockItem || isBusy) {
            event.preventDefault();

            return;
        }

        event.dataTransfer.setData(STOCK_ID_TYPE, stockItem.dataset.stockId);
        event.dataTransfer.setData(PRODUCT_TYPE_PREFIX + stockItem.dataset.productTypeId, stockItem.dataset.productTypeId);
        event.dataTransfer.setData('text/plain', stockItem.dataset.stockId);
        event.dataTransfer.effectAllowed = 'move';
        stockItem.classList.add('opacity-50');
    });

    stockList.addEventListener('change', async (event) => {
        const select = event.target.closest('[data-fill-box-select]');
        const form = select?.closest('[data-fill-box-form]');
        const productBox = farmMachine.querySelector(`[data-product-box][data-product-box-id="${CSS.escape(select?.value ?? '')}"]`);

        if (!select || !form || select.value === '') {
            return;
        }

        if (!productBox || isBusy) {
            select.value = '';

            return;
        }

        const stockId = form.elements.stock_id.value;
        const isUpdated = await updateProductBox(form.action, {
            stock_id: Number(stockId),
            product_box_id: Number(select.value),
            page: currentPage(),
        }, productBox, [productBox, stockItemElement(stockId)].filter(Boolean));

        if (!isUpdated) {
            select.value = '';
        }
    });

    stockList.addEventListener('submit', (event) => {
        if (event.target.closest('[data-fill-box-form]')) {
            event.preventDefault();
        }
    });

    stockList.addEventListener('dragend', (event) => {
        event.target.closest('[data-stock-item]')?.classList.remove('opacity-50');
    });

    farmMachine.addEventListener('dragover', (event) => {
        const productBox = emptyBoxForDrag(event);

        if (!productBox) {
            return;
        }

        const isMatchingProductType = hasMatchingProductType(event, productBox);

        event.preventDefault();
        event.dataTransfer.dropEffect = isMatchingProductType ? 'move' : 'none';
        clearDropClasses(productBox);
        productBox.classList.add(...(isMatchingProductType ? dropTargetClasses : dropRejectedClasses));
    });

    farmMachine.addEventListener('dragleave', (event) => {
        const productBox = event.target.closest('[data-product-box]');

        if (productBox && !productBox.contains(event.relatedTarget)) {
            clearDropClasses(productBox);
        }
    });

    farmMachine.addEventListener('drop', (event) => {
        const productBox = emptyBoxForDrag(event);

        if (!productBox) {
            return;
        }

        event.preventDefault();
        clearDropClasses(productBox);
        const stockId = event.dataTransfer.getData(STOCK_ID_TYPE);

        updateProductBox(fillBoxUrl, {
            stock_id: Number(stockId),
            product_box_id: Number(productBox.dataset.productBoxId),
            page: currentPage(),
        }, productBox, [productBox, stockItemElement(stockId)].filter(Boolean));
    });

    farmMachine.addEventListener('change', async (event) => {
        const select = event.target.closest('[data-product-type-select]');
        const form = select?.closest('[data-product-type-form]');
        const productBox = select?.closest('[data-product-box]');

        if (!select || !form || !productBox) {
            return;
        }

        const previousValue = select.querySelector('option[selected]')?.value ?? '';
        const isUpdated = await updateProductBox(form.action, {
            product_box_id: Number(productBox.dataset.productBoxId),
            product_type_id: select.value === '' ? null : Number(select.value),
            page: currentPage(),
        }, productBox);

        if (!isUpdated) {
            select.value = previousValue;
        }
    });

    farmMachine.addEventListener('submit', (event) => {
        if (event.target.closest('[data-product-type-form]')) {
            event.preventDefault();

            return;
        }

        const emptyBoxForm = event.target.closest('[data-empty-box-form]');
        const productBox = emptyBoxForm?.closest('[data-product-box]');

        if (!emptyBoxForm || !productBox) {
            return;
        }

        event.preventDefault();

        if (isBusy) {
            return;
        }

        updateProductBox(emptyBoxForm.action, {
            product_box_id: Number(productBox.dataset.productBoxId),
            page: currentPage(),
        }, productBox);
    });
}

document.querySelectorAll('[data-inventory]').forEach(initialiseInventory);
