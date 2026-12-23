# Category text pack D-c, 2026-12-05: Smart Line garden cabins and Thermowood

Same format as `../category-pack-2026-11-23-c/`. Facts from the public Store API and live pages fetched 2026-12-05.

| Folder | Term ID | Products | Template | Focus keyword |
|---|---|---|---|---|
| smart-line-garden-cabins/ | 670 (parent 669) | 117 | default WooCommerce archive (no `et-tb-has-body`) | wooden garden cabin kits |
| thermowood/ | 649 | 10 (650 cladding 7, 651 decking 1, 652 battens 1) | default WooCommerce archive (no `et-tb-has-body`) | thermowood cladding |

Both pages: paste `<h1>` line from `title-meta.txt`, then `intro-above-grid.html`, then `<!--iw-below-->`, then
`guide-below-grid.html` (Text tab in wp-admin). Rank Math title/meta from `title-meta.txt`. One-line titles and metas for
terms 650, 651, 652, 671, 672, 673 are in `titles-meta-subcategories.txt`. `term-NNN-before-2026-12-05.json` = live
description, for rollback. Note the live thermowood description is replaced: it carries "earns its price", "No chemicals
and no preservatives", "Nordic" and stock claims.

Derived figures (counted from attributes): Smart Line 34 mm = 39 models, 44 mm = 78; internal-area bands under 5 m² 6,
5-10 27, 10-15 23, 15-20 37, 20-30 14, over 30 10. Thermowood listed sizes: 25 (cladding 15, TW-15 2, TW-16 3, TW-17 5).

## [CHECK]
1. **Thermowood: 17 profiles vs 10 listed.** Live description and meta say "17 profiles", "34 sizes", "19 held in
   stock". The store lists 10 products (TW-02, 05, 06, 08, 11, 12, 14 are not listed) and 25 sizes, and each listing says
   lengths are "not guaranteed stock". New text uses only the 10 listed products and no stock figures.
2. **Thermowood TW-10** cover width is 125.17 mm in the attribute; not used. TW-09 (132 mm) and TW-07 (80 mm) used.
3. **Thermowood term 649 count** 10 includes TW-15 stave, which is in no subcategory.
4. **Thermowood listing text** says "Nordic pine" and "produced"; both avoided. Live page text on durability class,
   "no chemicals" and price wording not reused. The stainless A2 / no load-bearing / no ground contact advice comes from
   the live category text; confirm it still stands.
5. **Smart Line: all 117 list "Nordic Spruce"**; text says "spruce". Some area figures look inconsistent with width x
   depth (Mango 4 4.98 x 5.96 m shows 17.3 m²; Barcelona 3 5.98 x 3.98 m shows 31.8 m²); the named bands rely on the
   internal-area attribute as listed. Several models have no height. Door/window sets not summarised.
6. **Smart Line garages** have a 3-model range (Alloro 9.00 x 5.70 m, 47.1 m²) and **carports** list no wall thickness
   (posts 120 x 110 or 120 x 120 mm); subcategory metas give area only. **Sheds** 671 are all 28 mm, 3.6 to 18.5 m².
7. Live Rank Math titles for 670, 672, 673 only returned after a bot-challenge retry; confirm LIVE NOW blocks in wp-admin.
8. Product attributes may still list warranty; outside this pack.
