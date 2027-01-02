# Work order for the Mac executor, 2026-12-05 (from SEO cloud session C)

Justinas: leave all claims/wording cleanup (eco, energy-efficient, warranty, "Directly from the factory", Divi template text, "manufacturing") for the very end. Do everything else that blocks page 1 first. wp-admin works for the Mac session (publish kit 16/16 done and verified 2026-12-04). Append "M DONE <item> <time>" to COORDINATION.md after each item, commit + push. Never mention factories/manufacturers; no prices/eco/CE/FSC in new text.

## 1. Get Google to see the new pages (today, 20 minutes, biggest short-term effect)
1. Search Console (property sc-domain:ideaswood.eu) > URL Inspection > Request indexing for the 16 URLs: /product-category/a-frames/, /pergola/, /pergola/aluminum-pergola/, /pergola/wooden-pergola/, /pergola/wooden-pergola/pergolas-cabins/, /hot-tubs/, /hot-tubs/external-heater/, /hot-tubs/external-heater/square-hot-tubs/, /garden-cabins/, /home-offices-studios/, /bbq-grill-cabin/, /bbq-grill-cabin/grill-sets/, /garages-carports/, /summer-houses-chalets/, /sheds-storage-cabins/, and /log-cabin-planning-permission-uk/ (about 10 requests a day allowed; do the first 10 today, rest tomorrow).
2. While there: URL Inspection > Test live URL on the home page and a category page; report the "Page fetch" status. The bot-verification page ("One moment, please...") reaches empty-UA curl intermittently. If Googlebot also gets it, ask the host/Cloudflare to allow-list verified Googlebot and Bingbot and exclude the sitemap and /product-category/ paths from the challenge. Report the finding in COORDINATION.
3. Sitemaps > re-submit https://ideaswood.eu/sitemap_index.xml (page-sitemap changed 2026-12-04).

## 2. Titles/meta on pages that still have none (ranking and click-through)
- Crawl 2026-11-20: 40 of 426 pages had no meta description, 49 had H1 count other than 1, 1 had no title, 26 pages under 150 words. (Some titles in that crawl were the bot page; re-check live before editing.)
- 19 products have ready title/meta in seo/tracking/meta-proposals-products-2026-11-24.csv (generated from public facts only). Apply via Rank Math, then continue with the rest of seo/tracking/site-crawl-2026-11-20.csv (rows with empty meta) using the same pattern: "<Model> <WxD m> | IdeasWood" and a 120-155 character meta with facts only.
- Fix pages with 2 H1 (pergolas-cabins 205 is one; claims text on that template waits for the end, but the second H1 should become an H2 now).

## 3. Speed (Lighthouse 2026-11-21: eu home 62, sauna-cabins category 24 with LCP 14.1 s CLS 1.02, Alma product 21 with LCP 15.2 s CLS 1.94; AU home 13.7 MB, IT 8.9 MB)
Details in seo/research/speed-2026-11-21.md. Do in this order and re-test each with Lighthouse:
1. Set width/height or aspect-ratio on category and product images (kills CLS), lazy-load below the fold, no lazy-load on the first image.
2. Serve WebP/AVIF and resize oversized images (LiteSpeed Image Optimization or ShortPixel); regenerate thumbnails.
3. LiteSpeed Cache: enable page cache, CSS/JS minify + combine carefully, critical CSS/UCSS, preload the LCP image, remove unused Divi modules/fonts.
4. Same for ideaswood.com, timberescapes.com.au (13.7 MB home) and abitazionidilegno.it (8.9 MB home), see sites/*/TASKS-FOR-MAC.md.

## 4. Pages and internal links
- Link the 15 new category pages from the home page and main menu; every category intro already links siblings, check there are no 404s.
- Publish the 3 sauna buying guides from seo/content/24, 25, 26 as blog posts (slugs /electric-vs-wood-fired-sauna/, /barrel-vs-cabin-vs-pod-sauna/, /small-garden-sauna-guide/, all 404 today) and link them from /product-category/sauna/outdoor-sauna/ and its sub-categories (replace /wellness-saunas/ stand-in links with /trade-partners/, see COORDINATION 2026-11-24).
- Pages drafted and not yet confirmed live: seo/content/13 (glamping), 15 (insulated garden rooms), 16 (summer houses), 17 (wooden houses), 18 (outdoor saunas), 19 (hot tubs), 20 (garages/carports/pergolas), 23 (company facts, already live without CE/FSC). Check each against live and publish what is missing, with FAQ and internal links.

## 5. Structured data
- Organization JSON-LD from seo/fixes/01-schema-organization.json (supplier description, Kaštonų address, phone) site-wide; Product schema warnings in Search Console (missing fields): fix in Rank Math product schema; no review/rating markup unless real.

## 6. Sister sites (same method, one site per day)
sites/it/TASKS-FOR-MAC.md (Italian main language, English under /en/ with switcher), sites/au/TASKS-FOR-MAC.md (keep "granny flat" on AU only), sites/com/TASKS-FOR-MAC.md (Rank Math first; soft-404 URL list from Search Console). Texts are in sites/*/COPY/.

## 7. Last (Justinas's order): claims cleanup
"Directly from the factory", warranty lines on product pages; Divi template text with eco/energy-efficient/sustainable/"manufacturing" (pages 73, 26, 76, 180, 74, 23, 72); double H1 text; AU footer fake offices; scoring in the report improves again when done.

Verification by session C: daily GSC pull via Windsor, curl checks, Goal % in https://claude.ai/artifact/D86SrWiqhrs5L2xjKdoy3F.
