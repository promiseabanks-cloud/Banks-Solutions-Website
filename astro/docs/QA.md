# QA results, final build, 2026-12-30

Environment: headless Chromium in a Linux container. **Lab results only.** No real phone, no field data, no screen reader session, Chromium only (Safari and Firefox not tested).

## Every page (`node tools/qa.mjs pages N`)
118 pages at 1440 and 390 px, 236 page views per generation: **no findings** in any of the three. Checks: sideways overflow, one h1, title and description, image alternatives, duplicate ids, console errors, failed requests, and 448 to 456 internal links with their anchors.

## Content parity
Words on each live page that are also present in the rebuilt page: median 96 to 97% per generation. Lowest: `/start/` 62% (its form is built from separate form data and its labels differ), the short case studies 77 to 80%. These were not reworded; the gap is hero mock-up text, addresses and widget labels left out on purpose.

## Accessibility (`node tools/qa.mjs axe N`)
axe-core, WCAG 2.0, 2.1 and 2.2, A and AA, on 16 page types at two sizes: **no findings**. axe cannot judge text over pictures; those places were checked by eye.

## Behaviour (`node tools/qa.mjs behave N`)
Passed in all three: full scroll at 1440, 1024, 768, 390 and 360 px; no JavaScript; reduced motion (requests no film frames); skip link; menu by keyboard with focus kept inside and returned; back and forward; form errors and a test submission. Layout shift over the whole scroll: at most 0.000 / 0.012 / 0.023.

## Speed (Lighthouse, simulated mobile unless noted)
Scores are performance / accessibility / best practices / SEO.
| | 01 | 02 | 03 |
|---|---|---|---|
| Home | 100/100/100/100, LCP 1.8 s | 100s, LCP 1.3 s | 100/100/100/100, LCP 1.4 s |
| Home, desktop | 100s, LCP 0.5 s | 100s, LCP 0.3 s | 100s, LCP 0.3 s |
| Solutions | 100s, LCP 1.1 s | 100s, LCP 1.4 s | 99/100/100/100, LCP 2.1 s |
| Kuupsy case study | 99/100/100/100, LCP 2.2 s | 100s, LCP 1.9 s | 100s, LCP 1.4 s |

The first run gave Gen 02 an SEO score of 92, because its phone header link read only "Start". It now reads "Start a project" to search engines and screen readers; the three phone results above are from the run after the fix.

Total blocking time was 0 ms everywhere. INP cannot be measured in the lab.

## Weight
| | Limit | 01 | 02 | 03 |
|---|---|---|---|---|
| HTML with scripts, gzip | 150 KB JS | 8 KB | 8 KB | 8 KB |
| Hero picture, desktop | 500 KB | 85 KB | 26 KB | 42 KB |
| Film, desktop (after load) | 2 MB | 1.95 MB | 0.71 MB | 1.54 MB |
| Film, phone (after load) | 2 MB | 1.01 MB | 0.36 MB | 0.62 MB |

The film is skipped on data saver, 2G and reduced motion.
