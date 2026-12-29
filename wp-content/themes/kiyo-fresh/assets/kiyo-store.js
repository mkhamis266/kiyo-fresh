const kiyoStoreArabic = document.documentElement.dir === 'rtl';

document.querySelectorAll('[data-kiyo-product-gallery]').forEach((gallery) => {
    const buttons = gallery.querySelectorAll('[data-gallery-select]');
    const slides = gallery.querySelectorAll('[data-gallery-slide]');
    buttons.forEach((button, selected) => {
        button.addEventListener('click', () => {
            buttons.forEach((item, index) => item.setAttribute('aria-pressed', String(index === selected)));
            slides.forEach((slide, index) => { slide.hidden = index !== selected; });
        });
    });
});

document.querySelectorAll(':is(.summary, .kiyo-checkout-cart) .quantity input.qty[type="number"]:not([readonly])').forEach((input) => {
    if (input.step === 'any') return;

    const makeButton = (amount, symbol, label) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'kiyo-quantity-button';
        button.textContent = symbol;
        button.setAttribute('aria-label', label);
        button.addEventListener('click', () => {
            if (input.disabled) return;
            const before = input.value;
            if (amount > 0) input.stepUp();
            else input.stepDown();
            if (before !== input.value) {
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
        return button;
    };

    input.before(makeButton(-1, '−', kiyoStoreArabic ? 'قلل الكمية' : 'Decrease quantity'));
    input.after(makeButton(1, '+', kiyoStoreArabic ? 'زوّد الكمية' : 'Increase quantity'));
});

document.querySelectorAll('.woocommerce-product-gallery').forEach((gallery) => {
    function setupDots() {
        gallery.querySelectorAll('.flex-control-paging a').forEach((dot, index) => {
            if (!dot.hasAttribute('role')) {
                dot.tabIndex = 0;
                dot.setAttribute('role', 'button');
                dot.setAttribute('aria-label', kiyoStoreArabic ? `الصورة ${index + 1}` : `View photo ${index + 1}`);
                dot.addEventListener('keydown', (event) => {
                    if (event.key === ' ' || event.key === 'Enter') {
                        event.preventDefault();
                        dot.click();
                    }
                });
            }
            dot.setAttribute('aria-current', String(dot.classList.contains('flex-active')));
        });
    }

    setupDots();
    const observer = new MutationObserver(setupDots);
    observer.observe(gallery, { attributes: true, attributeFilter: ['class'], childList: true, subtree: true });
});

function kiyoOpenLinkedProductDetails() {
    const target = document.getElementById(window.location.hash.slice(1));
    const details = target?.closest('.kiyo-product-details details');
    if (details && !details.open) {
        details.open = true;
        target.scrollIntoView();
    }
}

kiyoOpenLinkedProductDetails();
window.addEventListener('hashchange', kiyoOpenLinkedProductDetails);

const purchaseButton = document.querySelector('.summary button.single_add_to_cart_button');
const productTitle = document.querySelector('.summary .product_title');
const productPrice = document.querySelector('.summary .price');
if (purchaseButton && productTitle && productPrice && 'IntersectionObserver' in window) {
    const bar = document.createElement('div');
    bar.className = 'kiyo-approved-product-bar';
    bar.hidden = true;

    const info = document.createElement('div');
    const title = document.createElement('strong');
    title.textContent = productTitle.textContent.trim();
    const price = document.createElement('span');
    price.textContent = productPrice.textContent.trim();
    info.append(title, price);

    const action = document.createElement('button');
    action.type = 'button';
    action.className = 'button';
    action.textContent = purchaseButton.textContent.trim();
    action.addEventListener('click', () => {
        if (purchaseButton.disabled || purchaseButton.classList.contains('disabled')) {
            const options = purchaseButton.closest('form');
            const firstOption = options?.querySelector('select:not([disabled])');
            (firstOption || purchaseButton).scrollIntoView({ block: 'center' });
            firstOption?.focus({ preventScroll: true });
            return;
        }
        purchaseButton.click();
    });

    bar.append(info, action);
    document.body.append(bar);
    new IntersectionObserver(([entry]) => {
        bar.hidden = entry.isIntersecting || entry.boundingClientRect.bottom >= 0;
    }).observe(purchaseButton);
}
