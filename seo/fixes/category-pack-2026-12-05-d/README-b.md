# Category text pack D, 2026-12-05: camping pods, villas/country houses

| Folder | Term ID | Live URL | Products (Store API) | Template | Focus keyword |
|---|---|---|---|---|---|
| camping-pods/ | 667 | /product-category/camping-pods/ | 10 | default WooCommerce archive (no `et-tb-has-body`) | camping pods for sale |
| villas-country-houses/ | 666 | /product-category/villas-country-houses/ | 38 | default WooCommerce archive (no `et-tb-has-body`) | log house kits |

Facts: Store API `products?category=<ID>&per_page=100` and the live category pages, fetched 2026-12-05 (curl -A '').

## Paste order (wp-admin, Description box, Text tab)
```
[the <h1> line from title-meta.txt]
[contents of intro-above-grid.html]
<!--iw-below-->
[contents of guide-below-grid.html]
```
Then paste NEW Title/Description and the focus keyword into Rank Math. Check exactly one H1 on the live page.
Live meta descriptions on both pages are the old description text with prices; the new text has none.

## [CHECK]
Camping pods (667)
1. Live description lists only 2 pods (2.4 x 3.0 insulated, 3 x 5.9); the API lists 10. Text uses the 10.
2. The eight 44 mm pods list no internal area, so none is quoted. Roof is "Bitumen Shingles (extra)" there.
3. 3 x 5.9 m: floor "19 mm" (attribute) vs "28 mm North Spruce boards" (description), and timber "spruce or thermo-wood" vs spruce/pine. Floor and thermo-wood not used. Its description also says it can stand on blocks, a raft or trailer and is mobile; not used (permission/foundation claim).
4. 2.4 x 3.0 insulated: width listed 2.371 m, name says 2.4. Terrace "1.0 m" attribute vs 28 mm decking set; terrace not used.
5. Warranty (months) 60 attribute on 3 x 5.9 m: not used (client rule).
Villas (666)
6. Live text says 3 models with 44 mm walls; API has 4 (Orchidea Premium, Sevilla Premium, Iberica T3 Premium, Arica Premium). Text uses 4/12/22.
7. Same house, conflicting data between wall versions: Porto 58 mm 131.8 m² vs 68 mm 78.9 m² (same 9.2 x 13.2 m); Winnipeg terrace 37.1 vs 62.7 m²; Jennifer rooms 5 vs 4; Iberica T3 rooms 7 vs 6. Porto figures and Winnipeg terrace not used. Largest house quoted is Winnipeg (internal area consistent, 117.6/118.2 m²); live text says up to 132 m² (Porto 58 mm).
8. Sevilla 44 mm Premium has no size or area data. Room counts missing on all 58 mm models.
9. Talinn 5 x 10: 93.4 m² inside with 5.5 m ridge on a 49 m² footprint (probably multi-storey); the 58 mm and 68 mm versions differ (rooms, balcony, roof). Not quoted.
10. No timber-frame models are listed; the FAQ says the category has solid log kits. "Timber frame" is only a search term.
11. Warranty attribute on many villas: not used. Plain-text "Doors/Windows/glazing" attributes not used.
