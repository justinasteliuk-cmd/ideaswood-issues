# .eu speed — third-party scripts (2026-12-05)

Lighthouse mobile (local LH 12) baseline: category sauna-cabins 46 (LCP 17.9 s), product Alma 33–53 (LCP 15–22 s), home 61.
Cached TTFB is fine (35–70 ms, x-litespeed-cache: hit). The cost is script weight on the main thread.

Two scripts load on every page but are not needed there:

| Script | Size | Source | Needed on |
|---|---|---|---|
| reCAPTCHA v3 api.js + recaptcha__en.js | ~350 KB | Divi spam protection (`et-recaptcha-v3`) | only when someone submits a form |
| accounts.google.com/gsi/client | ~100 KB, synchronous in footer | Site Kit "Sign in with Google" (One Tap is already off) | only My Account / Checkout |

`iw-speed-3p.php` (mu-plugin, new file, touches nothing else):
1. Prints api.js as `type="text/plain"` and loads it on first pointer/scroll/key/focus. Divi `recaptcha.js` checks `window.grecaptcha` only at submit time, so forms still get a token.
2. Removes Site Kit's Sign in with Google output everywhere except My Account and Checkout.

Install: upload to `wp-content/mu-plugins/iw-speed-3p.php`, then LiteSpeed → Purge All.
Check after: contact form submits OK; `curl -A '' https://ideaswood.eu/product/alma-7x8-m/ | grep -c gsi/client` = 0; /my-account/ still shows the Google button.
Rollback: delete the file.

## Status: INSTALLED 2026-12-05 (v2, wp-content/mu-plugins/iw-speed-3p.php)

v2 adds: the WooCommerce Blocks filter stack (React, wp-data, lodash, wc blocks; 36 scripts, ~1 MB raw) is parked until first interaction on pages where nothing else depends on it (dependency-graph fixpoint; never on cart/checkout/account). Site Kit tag is unhooked from template_redirect.

Verified live:
- gsi/client gone on product, category, home, contact; still on /my-account/.
- Contact form: no reCAPTCHA before interaction; after scroll grecaptcha loads, Divi interaction() returns a token (2446 chars).
- Category sauna-cabins: filters render after scroll (price + 8 attribute filters), "Panels" filter works (11 -> 4 results), no console errors.
- LiteSpeed combined JS on category: 2.27 MB -> 1.28 MB raw.

Lighthouse mobile (local LH 12, single runs, variance ~±8):

| Page | Before | After v1 | After v2 |
|---|---|---|---|
| Category sauna-cabins | 46, LCP 17.9 s | 57, LCP 14.6 s | 60, LCP 7.2 s |
| Product Alma | 33–53, LCP 15–22 s | 55, LCP 14.2 s | 59, LCP 15.3 s, TBT 280 ms |
| Home | 61, LCP 6.7 s | 71, LCP 4.3 s | 73, LCP 4.3 s |

Left (not done, reasons):
- Product LCP on mobile = "Economy vs Premium" image (wp-image-3517) from the log-cabin Divi template, shown right under the gallery. Only some products use it, so a global preload would waste bandwidth elsewhere.
- Divi sticky-elements.js (209 KB) + motion-effects.js (158 KB) on product pages: layout depends on them, not parked.
- Woo gallery zoom loads the full-size image (~260 KB) on every product: UX change, not touched.
- GTM / gtag / FB pixel untouched by design.

Rollback: restore v1 (reCAPTCHA + gsi only) from git history, or delete the file; then LiteSpeed Purge All.
