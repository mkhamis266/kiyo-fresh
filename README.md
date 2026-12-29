# KIYO Fresh

A standalone WordPress and WooCommerce project. Installation creates its own database and WordPress volumes.

## Setup

1. Copy .env.example to .env and set a password. Run docker compose up -d from this directory.
2. Open http://localhost:8091 and complete WordPress setup. Install WooCommerce, activate KIYO Fresh under Appearance → Themes, and activate KIYO Commerce under Plugins.
3. Set WooCommerce to Egypt and EGP. Assign the classic cart and checkout shortcodes to their respective pages. Add governorate shipping zones, rates, coupons and optional minimum-order free shipping. Enable verified-owner reviews in WooCommerce.
4. Install WPML, String Translation and WooCommerce Multilingual. Configure /en/ and /ar/, including a directory for the default language. Translate products, linked categories, menus, policies and transactional emails. Assign the main and policy menus.
5. Populate Appearance → Customize → KIYO homepage. Select a desktop and mobile hero image and upload up to three comparison pairs. Add up to eight KIYO community video posts with a featured poster and a kiyo_url custom field. HTTPS MP4 opens in a dialog. Other HTTPS providers open at the original URL.
6. Optionally run wp kiyo demo through WP-CLI in the local WordPress installation. The command creates nine draft examples. Publish them only in a demo environment. Add real pricing, stock, descriptions and photos for production.

## Plugins

| Plugin | Role |
|---|---|
| WooCommerce | Products, reviews, orders, shipping and checkout |
| KIYO Commerce | Egyptian checkout, demo catalog, free-shipping indicator and video entries |
| WPML, String Translation and WooCommerce Multilingual | Bilingual store routing and catalog synchronization |
| Official FawryPay WooCommerce | Fawry reference payments and any merchant-enabled card and wallet methods |
| Yoast SEO or equivalent | Sitemap and localized metadata |
| Consent manager and analytics integration | Consent-based GA4 and Meta events |

## Payments

Install the official extension from https://developer.fawrystaging.com/docs/plugins/woocommerce-plugin. In WooCommerce → Settings → Payments enter staging merchant ID and hash, choose staging and set reference expiry. Register the HTTPS callback documented for the chosen plugin build. The main plugin documents /?wc-api=wc_gateway_at_fawry_payment. Leave automatic completion disabled so verified payment moves physical orders to processing. Verify the chosen build displays the reference and expiry in order confirmation and email.

Vodafone Cash still requires a merchant wallet integration or a manual gateway and private receipt collection. Keep checkout under test until the merchant flow is configured and validated. COD is optional in WooCommerce payment settings.

| Case | Acceptance |
|---|---|
| Reference creation | Correct EGP total, pending order, reference and expiry visible in the order and email |
| Valid payment | Authentic callback reconciles amount and moves the order to processing |
| Fail or expiry | Order stays unpaid and cannot dispatch |
| Duplicate callback | No repeat email or stock change |
| Invalid signature or amount | No status change |
| Cancellation or refund | WooCommerce, stock and merchant ledger reconcile |

## Placeholder content

| English | Arabic | Replace with |
|---|---|---|
| Illustrative sample | صورة توضيحية تجريبية | Aligned before and after photography |
| Video coming soon | الفيديو قريبًا | Approved creator media |
| Demo product. Price and content are for review. | منتج تجريبي. السعر والمحتوى للمراجعة. | Real product copy, price and photography |
| Sneakers cleaned / Happy customers / Returning customers | حذاء تم تنظيفه / عميل سعيد / عميل عاد للشراء | Validated counts |
| Care in Every Detail | عناية بكل تفصيلة | Default announcement or approved localized promotion |

## Launch verification

Verify translated routing, orders, checkout email locale, payment callbacks, refunds, shipping zones, inventory and SMTP on staging. Check RTL/LTR at 360, 768 and 1280 pixels and test slider keyboard, pointer and touch interaction. Configure HTTPS, backups, payment credentials, consent and tracking, per-language metadata, legal pages and sitemap. Measure mobile LCP on the deployed storefront. Add approved reviews, partner logos, product claims and actual imagery before launch.

The homepage source is in front-page.php and videos.php. style.css carries the theme palette and layout. store.js handles the comparison, video player and mini-cart. Checkout and video records are in kiyo-commerce.php.
