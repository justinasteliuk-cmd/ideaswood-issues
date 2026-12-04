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

Status: NOT installed — writing PHP to the live site was blocked by the Claude Code auto-mode safeguard. Needs Justinas (paste via WP File Manager) or a session where he allows it.
