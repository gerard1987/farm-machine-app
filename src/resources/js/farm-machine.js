/**
 * Updates the payment panel of a farm machine asynchronously when a product box is selected,
 * instead of reloading the whole page. Without JavaScript the box links still work as normal links.
 */

/**
 * @param {string|undefined} classNames
 * @returns {string[]}
 */
function splitClassNames(classNames) {
    return (classNames ?? '').split(' ').filter(Boolean);
}

/**
 * @param {HTMLElement} farmMachine
 */
function initialiseFarmMachine(farmMachine) {
    const paymentPanel = farmMachine.querySelector('[data-payment-panel]');
    const paymentPanelContent = farmMachine.querySelector('[data-payment-panel-content]');
    const paymentPanelUrl = farmMachine.dataset.paymentPanelUrl;
    const shoppingCart = farmMachine.querySelector('[data-shopping-cart]');

    if (!paymentPanel || !paymentPanelContent || !paymentPanelUrl) {
        return;
    }

    /** @type {AbortController|null} */
    let pendingRequest = null;
    let isLoading = false;

    /**
     * Shows the loading icon and disables every other selectable box while the panel loads.
     *
     * @param {boolean} isLoadingPanel
     * @param {string|null} productBoxId The box that is being loaded.
     */
    function setLoading(isLoadingPanel, productBoxId) {
        isLoading = isLoadingPanel;

        if (isLoadingPanel) {
            paymentPanel.setAttribute('aria-busy', 'true');
        } else {
            paymentPanel.removeAttribute('aria-busy');
        }

        farmMachine.querySelectorAll('a[data-product-box]').forEach((productBox) => {
            const isDisabled = isLoadingPanel && productBox.dataset.productBoxId !== productBoxId;

            if (isDisabled) {
                productBox.setAttribute('aria-disabled', 'true');
                productBox.setAttribute('tabindex', '-1');
            } else {
                productBox.removeAttribute('aria-disabled');
                productBox.removeAttribute('tabindex');
            }
        });
    }

    /**
     * @param {string|null} productBoxId
     */
    function markSelectedProductBox(productBoxId) {
        farmMachine.querySelectorAll('[data-product-box]').forEach((productBox) => {
            const isSelected = productBox.dataset.productBoxId === productBoxId;
            const selectedClasses = splitClassNames(productBox.dataset.selectedClasses);
            const unselectedClasses = splitClassNames(productBox.dataset.unselectedClasses);

            productBox.classList.remove(...(isSelected ? unselectedClasses : selectedClasses));
            productBox.classList.add(...(isSelected ? selectedClasses : unselectedClasses));

            if (isSelected) {
                productBox.setAttribute('aria-current', 'true');
            } else {
                productBox.removeAttribute('aria-current');
            }
        });
    }

    /**
     * @param {string|null} productBoxId
     * @param {string|null} fallbackUrl Page to navigate to when the panel cannot be loaded.
     * @param {boolean} shouldAddHistoryEntry
     */
    async function selectProductBox(productBoxId, fallbackUrl, shouldAddHistoryEntry) {
        pendingRequest?.abort();

        const request = new AbortController();
        pendingRequest = request;
        let isNavigatingAway = false;

        const requestUrl = new URL(paymentPanelUrl, window.location.origin);

        if (productBoxId) {
            requestUrl.searchParams.set('product_box_id', productBoxId);
        }

        markSelectedProductBox(productBoxId);
        setLoading(true, productBoxId);

        try {
            const response = await fetch(requestUrl, {
                headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                signal: request.signal,
            });

            if (!response.ok) {
                throw new Error(`Loading the payment panel failed with status ${response.status}`);
            }

            paymentPanelContent.innerHTML = await response.text();

            if (shouldAddHistoryEntry && fallbackUrl) {
                window.history.pushState({ productBoxId }, '', fallbackUrl);
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            if (fallbackUrl) {
                isNavigatingAway = true;
                window.location.href = fallbackUrl;
            }
        } finally {
            if (!request.signal.aborted && !isNavigatingAway) {
                setLoading(false, null);
            }
        }
    }

    /**
     * Replaces a product box with its freshly rendered version.
     *
     * @param {string} productBoxId
     * @param {string} productBoxHtml
     */
    function replaceProductBox(productBoxId, productBoxHtml) {
        const productBox = farmMachine.querySelector(`[data-product-box][data-product-box-id="${productBoxId}"]`);

        productBox?.closest('[data-product-box-wrapper]')?.replaceWith(
            document.createRange().createContextualFragment(productBoxHtml),
        );
    }

    /**
     * Submits a payment panel action (pay or take out) and updates the panel, the box and the shopping cart.
     * When the request fails the form is submitted normally, so the server can show what went wrong.
     *
     * @param {HTMLFormElement} form
     * @param {string} actionUrl
     */
    async function submitPaymentPanelAction(form, actionUrl) {
        const productBoxId = String(new FormData(form).get('product_box_id') ?? '');

        setLoading(true, productBoxId);

        try {
            const response = await fetch(actionUrl, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
            });

            if (!response.ok) {
                throw new Error(`The payment panel action failed with status ${response.status}`);
            }

            const result = await response.json();
            const resultProductBoxId = String(result.productBoxId);

            paymentPanelContent.innerHTML = result.paymentPanel;

            if (shoppingCart) {
                shoppingCart.innerHTML = result.shoppingCart;
            }

            replaceProductBox(resultProductBoxId, result.productBox);
            markSelectedProductBox(resultProductBoxId);
            setLoading(false, null);
        } catch {
            form.action = actionUrl;
            HTMLFormElement.prototype.submit.call(form);
        }
    }

    farmMachine.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !paymentPanelContent.contains(form)) {
            return;
        }

        event.preventDefault();

        if (isLoading) {
            return;
        }

        submitPaymentPanelAction(form, event.submitter?.formAction || form.action);
    });

    farmMachine.addEventListener('click', (event) => {
        const productBox = event.target.closest('a[data-product-box]');
        const isModifiedClick = event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey;

        if (!productBox || isModifiedClick) {
            return;
        }

        event.preventDefault();

        if (isLoading) {
            return;
        }

        selectProductBox(productBox.dataset.productBoxId, productBox.href, true);
    });

    window.addEventListener('popstate', () => {
        const productBoxId = new URL(window.location.href).searchParams.get('product_box_id');

        selectProductBox(productBoxId, window.location.href, false);
    });
}

document.querySelectorAll('[data-farm-machine]').forEach(initialiseFarmMachine);
