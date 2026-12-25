# WordPress, Elementor & WooCommerce Custom Snippets

A collection of copy-paste PHP and CSS snippets to customize and fix common WordPress issues without needing extra plugins.

## Why this repo?

Developers and site builders often search for ways to customize their WooCommerce stores or Elementor layouts without bloating their site with heavy plugins. This repository contains lightweight snippets for your `functions.php` or custom CSS fields.

## Snippet categories

- **WooCommerce:** Checkout modifications, cart text changes, product page tweaks.
- **Elementor:** Custom mobile menu CSS, widget styling, responsive fixes.
- **WordPress Core:** Admin dashboard tweaks, security snippets, login page customization.

## How to use

Simply find the file containing the snippet you need, open it, copy the code, and paste it into your child theme's `functions.php` file, or your custom CSS customizer. Test on a staging site first.

## Snippets in this repo

- `elementor-disable-google-fonts.php` - stop Elementor loading Google Fonts.
- `woocommerce-change-add-to-cart-text.php` - change the WooCommerce add to cart button text.
- `woocommerce-hide-out-of-stock.php` - hide out of stock products from the shop.
- `wordpress-allow-svg-uploads.php` - allow SVG uploads in the media library.
- `wordpress-hide-version-number.php` - hide the WordPress version number.
- `wordpress-hide-admin-bar-non-admins.php` - hide the admin bar for subscribers and customers, keep it for admins.
- `woocommerce-disable-cod-above-amount.php` - hide Cash on Delivery above a cart total, so high-value orders are prepaid and refused parcels drop.
- `woocommerce-validate-pakistani-mobile-checkout.php` - validate the billing phone as a Pakistani mobile number at checkout, so fake or incomplete numbers do not become refused COD parcels.

Maintained by [Hussain Web Solutions](https://hussain-web-solutions.vercel.app/).
