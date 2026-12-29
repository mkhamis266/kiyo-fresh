(function () {
    const primaryFields = '.kiyo-primary-product-text';

    function prepareFields(container) {
        container.querySelectorAll(primaryFields).forEach((field) => {
            if (field.dataset.kiyoName || !field.name) {
                return;
            }
            field.dataset.kiyoName = field.name;
            field.removeAttribute('name');
        });
    }

    document.addEventListener('input', (event) => {
        const field = event.target;
        if (!field.matches(primaryFields) || !field.dataset.kiyoName) {
            return;
        }
        field.name = field.dataset.kiyoName;
        if (field.name.startsWith('kiyo_product_text[name]')) {
            const nativeTitle = document.getElementById('title');
            if (nativeTitle) {
                nativeTitle.value = field.value;
                nativeTitle.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }
    });

    prepareFields(document);
    const variations = document.getElementById('variable_product_options');
    if (variations) {
        new MutationObserver(() => prepareFields(variations)).observe(variations, {
            childList: true,
            subtree: true,
        });
    }
})();
