# Plandalf for REDAXO

Add a Buy button, inline Checkout or Deadline timer to an article. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/redaxo

Tested on REDAXO 5.21.7 with PHP 8.4.19 and MariaDB 11.4. It needs PHP 8.3 or later and the Structure/Content plugin. Extract [plandalf-1.0.0.zip](https://github.com/plandalf/redaxo-plandalf/releases/download/v1.0.0/plandalf-1.0.0.zip) into redaxo/src/addons and install and activate plandalf under AddOns. The installer adds three modules. It skips existing keys. Uninstall clears settings and leaves guarded modules and slices in place to preserve edits.

As an administrator open Plandalf. Use admin.plandalf.dev or your shop host ending in .plandalf.dev. Deadline timers need your shop's own host. Live is the default. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

Add a Plandalf module in the article. Paste a Checkout link (last path segment) or slug, or enter a Timer slug. Choose the display options and save. Invalid syntax hides the element. Verify the destination yourself. The add-on makes no server requests and cannot check whether the slug exists.

Visitors load https://HOST/js/plandalf-sdk.js asynchronously once on pages with an element, or on all pages if selected. Custom CSP: https://plandalf.com/docs/help/troubleshooting#csp

GPL-3.0. Run php84 tests.php from the repository.
