# B2B portalas — diegimo užduotis Mac Claude / Saqib (2026-10-14)

Tęsinys: Drive `DIEGIMAS-RUNBOOK.md`. Šią užduotį paruošė debesies sesija: ji **neturi prieigos** prie VM `iw-registry`
ir portalo kodo, todėl viskas, ką galima padaryti be jų, jau padaryta ir ištestuota šiame aplanke.
Kiekvienas žingsnis turi priėmimo patikrą: be jos žingsnis nelaikomas atliktu. Diegimo 5 žingsnis
(`SERVERIAI ir diegimas.md`) privalomas po kiekvieno kodo pakeitimo.

## Paruošta šiame aplanke (`b2b/`)

| Failas | Kas | Patikrinta |
|---|---|---|
| `proforma/company.json` | Mūsų rekvizitai iš 2 proformų (6140 ir 2026-09-17), sutampa | IBAN kontrolinė suma ✅ |
| `proforma/proforma.ts` | Drive versija **+ EORI/REX kilmės deklaracija ir HS kodas** eksportui už ES (UK, NO, CH, AU) | `bun test` 9/9 ✅ |
| `proforma/proforma.test.ts` | 6 seni testai + company.json + UK eksporto PDF | ✅ |
| `pricebook/partnerPrice.ts` | Apvalinimo pataisa (3a), lygiai kaip lapo `ROUND` | 100 000 atvejų, 0 nesutapimų (senas kodas klydo 400 kartų) ✅ |
| `registry/registry-2026-10-14-papildymas.sql` | INSERT trigeris (spraga 10-07 faile) + icesmart + saugus užsakymų grąžinimas | bun:sqlite, 4/4 ✅ |

**Kodėl REX svarbu:** be kilmės deklaracijos UK pirkėjas (pvz. ALCHEMY DRINKS, Glasgow) moka muitą už medinius
namelius. Rankinės proformos ją turi, o Drive `proforma.ts` neturėjo, todėl automatinė proforma UK klientams
būtų blogesnė už rankinę.

## Tvarka (pagal žalą verslui)

### 1. SKUBIAUSIA: runbook §7, partneris mato mažmenines kainas
Pažeidžia pagrindinę portalo taisyklę ir stabdo užsakymus (mygtuko nesimato). Daryti pirmiausia, visa §7 apimtimi.
Patikra: 1280×800 ir 375 px, mygtukas matomas be slinkimo; `client` vartotojui puslapyje nėra ideaswood.eu
mažmeninės kainos; `bun qa.ts` praeina.

### 2. Registras: runbook §2, plius papildymas
```
gcloud compute ssh iw-registry --zone europe-north1-b
sudo sqlite3 /var/lib/iw-registry/registry.sqlite ".backup /tmp/pre-20261014.sqlite"
sqlite3 /var/lib/iw-registry/registry.sqlite ".schema orders" ".schema payments" ".schema clients" ".schema b2b_partners"
sqlite3 /var/lib/iw-registry/registry.sqlite "SELECT id,name,country,vat_number FROM clients WHERE id IN (6,8,9,14,15)"
```
- **Prieš paleidžiant patikrinti, kad id=8 tikrai Andrej Kováč.** 10-07 failas tai laiko savaime suprantamu.
- Pirma ant kopijos `/tmp/pre-20261014.sqlite`: `registry-2026-10-07.sql`, tada `registry-2026-10-14-papildymas.sql`.
  Tik tada ant tikros DB.
- Icesmart: atkomentuoti tą eilutę, kurios stulpelis yra `.schema`. Nespėlioti.
- „production be avanso“: sąrašą parodyti Justinui; `UPDATE` tik su patvirtintais id (avansas galėjo būti gautas ne per `payments`).
- Po to: VIES patikra Kováč (SK).

Patikra: `SELECT COUNT(*) FROM clients WHERE id IN (6,14,15)` = 0; `INSERT`/`UPDATE` į `production` be avanso → klaida;
icesmart prisijungti nebegali, jo seni užsakymai matomi admin pusėje.

### 3. Kainos portale = kainos lapuose (runbook §3)
- **a:** pakeisti `pricebook.ts::partnerPrice` kūną į `b2b/pricebook/partnerPrice.ts` versiją, testą įdėti į `qa.ts`.
- **b, c, e:** kaip runbook. §3e palyginimo testą paleisti iškart po a–c: lapai jau sutvarkyti 10-14.
- **d (garažų SKU S26230/S26223/S26273):** kainas paimti iš ideasplanner.com shop (iš debesies užblokuota).
  `ideasplanner` repozitorijoje (main, dev ir kt. šakos) šių SKU nėra, tai patikrinta.

Patikra: 0 nesutapimų portalas ↔ lapai, `bun qa.ts` 189+ praeina.

### 4. Proforma serveryje (runbook §4)
Imti `b2b/proforma/proforma.ts`, **ne** Drive versiją (Drive neturi REX). `company.json` → `/etc/iw-registry/company.json`
(chmod 640, savininkas tas, kuris paleidžia servisą). `ProtectSystem=strict`: `/var/lib/iw-registry/docs` turi būti `ReadWritePaths`.
Checkout'e `vat.basis === "export"` ne ES šalims (GB, NO, CH, AU…), kad atsirastų kilmės deklaracija.

**Verslo taisyklė (Justinas, 2026-10-14):** checkout → sistema iškart sugeneruoja proformą su avanso suma →
užsakymas laukia (`awaiting_advance`) → **tik įkritus avansui** užsakymas tampa aktyvus (`production`), gamybos terminas skaičiuojamas nuo avanso datos.
Kad taisyklė neprasprūstų, privaloma:
- Checkout'e įrašyti `orders.advance_due_cents = computeTotals(...).advanceCents`. **Jei paliksi NULL, DB trigeris leis aktyvuoti užsakymą jau gavus 1 centą.**
- `stageAfterPayment()` paduoti **visų** šio užsakymo `advance` mokėjimų sumą, ne paskutinio. Dalinis mokėjimas: užsakymas laukia toliau, kol suma padengta.
- Banko importas susieja mokėjimą su užsakymu pagal mokėjimo paskirtį = proformos numerį. Mokėjimas be numerio patenka į admin sąrašą „nesusieti mokėjimai“ rankiniam susiejimui. Nė vienas mokėjimas negali dingti tyliai.
- Aktyvavus užsakymą klientui siunčiamas laiškas „Avansas gautas, gamyba pradėta, numatoma data …“.
- Proforma galioja 14 d. Jei avanso nėra, 7-ą dieną siunčiamas priminimas klientui, o 14-ą dieną pranešimas vadybininkui (ne automatinis atšaukimas).

Patikra: kaip runbook §4, plius:
1. Testinis GB partneris: PDF su „European Union preferential origin“ ir HS 94061000.
2. Mokėjimas 50 % avanso: užsakymas lieka `awaiting_advance`. Likusi avanso dalis: pats pereina į `production`, `production_started_at` = antrojo mokėjimo data, klientas gauna laišką.
3. `SELECT COUNT(*) FROM orders WHERE advance_due_cents IS NULL AND stage = 'awaiting_advance'` = 0.

### 5. Paveikslėliai ir renderių kilmė (runbook §8), tada kliento patogumai (§5 sąrašas)

## Justino sprendimai 2026-12-07 (vykdyti prieš viską kita)
- **AMR Log Cabins (6 užsakymai) ir BM wood (C-43326):** užsakymai jau išvykę. Lapuose AMR `ORDERS` statusai nustatyti į `Shipped`, BM wood jau `Delivered`. Registre perkelti į `shipped`/`delivered` **be jokių pranešimų klientui** (išjungti statuso laiškus šiam perkėlimui; nesiųsti nei „avansas gautas", nei „išsiųsta"). Neliesti avanso trigerio logikos šiems užsakymams: įrašyti kaip istorinius.
- **LH Plan+Bau (Haus Elisabeth Carsten Eckert, €79 477):** klientas atsisakė, prekė IdeasWood sandėlyje (mūsų turtas) iki pardavimo. Lape statusas: „IW stock – client cancelled…". Registre: užsakymą atšaukti (`cancelled`) arba perkelti į sandėlio atsargas, **neskaičiuoti** į aktyvius klientų užsakymus ar pajamas. **Prisijungimo LH Plan+Bau nekurti** (naujas sąrašas: `clients-2026-12-07.json` Drive, 6 klientai).
- Prisijungimai: BM wood pirmas (testas), tada likę penki. Atnaujintas `clients-2026-12-07.json` jau be LH.

## Justino sprendimai dėl kainų (2026-12-07, atrakina „ask price")
Faile `pricebook/coefficients.json`: sauna cabins ir square sauna 1,20 truck / 1,25 container; PVC 1,25; elektriniai kaitintuvai (container) **1,30**; vandens filtro savikaina **195** (truck ir container). Taikyti per `partnerPrice()`, tada paleisti palyginimo testą su lapais (runbook §3 b–e). Kategorijos be savikainos (termo mediena, PVC kainynas, WD, ALU pergolos, baldai, insulation, akriliniai įdėklai) lieka „ask price", kol Justinas atsiųs tiekėjų kainynus.

## Savikainų radiniai 2026-12-07 (`pricebook/costs/*.json`)
- **Termo mediena:** savikaina rasta (`suppliers.json`, tiekėjo katalogas LT.pdf, be PVM, FCA LT): 17 €/m² (19 mm), 21 €/m² (26/32 mm ir T-TR), lentjuostės 1000/800 €/m³. Kliento lapas = savikaina × 1,17 iki cento, tad 1,17 jau įskaičiuotas. Neįkainoti profiliai lieka „on request".
- **ALU pergolos (Kontesta, `kontesta.json`):** savikaina rasta; koeficientas rėmams/stumdomoms 1,1304, pilnai stiklintoms 1,165. **Laukia Justino patvirtinimo:** ar tikroji savikaina yra gamybos kaina ar ×1,2 („PRICE EXW"); jei ×1,2, marža neigiama.
- **WD langai/durys (Janolex):** 5 PremiumPlus 68 mm langų dydžiai sutampa, koef. ~1,20. Patikrinti su Janolex, ar „wholesale" yra savikaina ar ×1,3.
- **Šiltinimas:** `insulation.json`. Trūksta standartinių projektų eksporto iš ideasplanner /admin (modelis, storis, plotas).
- Vis dar be savikainos: PVC, sodo baldai, pavilionai, BBQ, camping pods, hot tub įdėklai, laiptai/extras.
