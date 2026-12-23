# Changelog

## v3.0.0 — 2026-12-23

RAR Woo Cart & Checkout and RAR Woo Advance Payment Gateway are now one plugin, **RAR Checkout & Payment**. The plugin folder is still `rar-woo-cart-checkout`, so it updates in place.

- **Added:** the payment gateway as a built-in module (`payment/`), with its full commit history. Gateway ID `rar_advance_payment`, settings, order meta, REST routes, webhooks and the `rar_wap_*` helper functions are unchanged. Older changes: [payment/CHANGELOG.md](payment/CHANGELOG.md).
- **Changed:** WooCommerce → Advance Payments is now RAR Checkout → Payments. The page address is the same.
- **Safe hand-over:** while the separate plugin is active, the built-in module stays off and a notice offers to deactivate it. Deleting the separate plugin no longer removes the gateway settings.
- **Fixed:** the page title in the green header was dark and hard to read when RAR Admin Studio is active.
- **Uninstall:** gateway settings are removed only with "Delete all plugin data on uninstall". Order payment details and screenshots are always kept.
- Tested on WordPress 7.2, WooCommerce 11.4.1, PHP 8.5.

## v2.0.0 — 2026-09-26

Major upgrade: from a checkout UX tweak to a complete Bangladesh cart & checkout suite.

### Fixed
- **Chapai Nawabganj** district never loaded its towns (WooCommerce names it “Nawabganj”); all 64 districts now resolve.
- Custom Full name / Town / District labels were reverted by WooCommerce’s address script after load.
- Express Buy Now could open checkout with an empty cart (fixed 4.5 s timer after a hidden form post); now waits for a confirmed AJAX add-to-cart.
- Express Buy Now tapped twice doubled the quantity.
- Online payment gateways (bKash/Nagad/SSLCommerz…) opened inside the modal iframe and failed; every post-order redirect now happens at top level.
- Closing the modal reloaded the whole product page.
- Place Order inside the modal no longer depends on text-matching headings in JavaScript (server-side headings, no flicker).
- Shipping address is now filled from billing so courier plugins always receive a full address.

### Added
- Admin area **RAR Checkout**: Dashboard, Incomplete Orders, tabbed Settings, Tools & Status.
- Dashboard KPIs, 14-day chart, call list, health check with one-click fixes (Blocks → Classic switch with backup/restore, duplicate WPCode snippet detection).
- Bangladeshi mobile validation & normalisation (Bangla digits, +880), live operator hint.
- Optional email, field-order choice, strict Town/District validation, typed custom areas, extra areas per district, Dhaka & Chattogram metro thanas.
- Incomplete-order capture & recovery (statuses, notes, CSV, WhatsApp template, one-click order creation, auto-close on order, retention cleanup).
- Order protection: blocklist (phone/email/IP wildcards), cooldown, minimum order, max COD, minimum success rate for COD, blocked-attempt log.
- Customer Insight meta box, Customer score column, Block/Unblock from the order screen.
- Checkout quantity editor; free-delivery progress bar with automatic free-rate pre-selection; Place Order `{total}` text; trust line; coupon text.
- Own Buy Now button for non-Woodmart themes; “buy only this product” mode; mobile bottom-sheet modal with focus trap.
- REST API `rar-wcc/v1` (stats, incomplete, orders, customer, block).
- Settings export/import/reset, Bangla/English label presets, cache & cleanup tools.
- Translation template (`languages/rar-woo-cart-checkout.pot`), developer hooks.
- Optional data removal on uninstall.

### Changed
- Default field order is now Name → Phone → District → Town/City → Address → Email (switchable back under Settings → Address & Fields).
- Express checkout path defaults to the WooCommerce checkout page (override still available).

## v1.0.0 — 2026-09-23

Initial stable release (Bangladesh address UX, searchable Town/City, Express Buy Now modal, HPOS declaration, CI ZIP build).
