# QA results (pass 1, 2026-12-29)

Environment: headless Chromium with software WebGL (SwiftShader), Lighthouse 12-style lab runs. No real devices. Lab only; no field data.

## Build and types
`astro check`: 0 errors in all three. `npm run build`: OK in all three.

## Bundle budgets (gzip)
| | Initial page JS | Deferred 3D chunk | Hero poster (1920 / 1000) |
|---|---|---|---|
| Gen 01 | ~45 KB | ~138 KB | 34 KB / 18 KB |
| Gen 02 | ~45 KB | ~144 KB | ~68 KB / ~32 KB |
| Gen 03 | ~45 KB | ~135 KB | ~41 KB / ~36 KB |
Budgets: 150 KB initial, 500 KB poster, 2 MB deferred 3D. All inside.

## Lighthouse (mobile preset, home page)
| | Performance with WebGL on (software GL) | Performance with WebGL off (poster path) | LCP | CLS | A11y | Best practices | SEO |
|---|---|---|---|---|---|---|---|
| Gen 01 | 67 | 100 | 1.1 s | 0.008 | 100 | 100 | 100 |
| Gen 02 | 67 | 100 | 1.1 s | 0.001 | 100 | 100 | 100 |
| Gen 03 | see note | 100 | 1.1 s | 0 | 100 | 100 | 100 |
Total transfer on the poster path: 306 / 348 / 312 KiB. Desktop preset LCP 0.3 s.
**Important caveat:** the WebGL-on score is dragged down by Total Blocking Time (15 s to 150 s) because the container renders WebGL on the CPU. That number is a measurement artefact, not what a phone GPU would do, but it is also unproven on a real device. Real-device or GPU-backed runs are still needed before anyone claims the 3D path meets the PageSpeed requirement.

## Functional checks (all three generations)
- No console or page errors on `/`, `/solutions/`, `/work/`, `/start/`, a case study, `/about/`, `/knowledge/` at 1440 and 390.
- No horizontal overflow at 1440, 1024, 768, 390, 360 on `/`, `/solutions/`, `/start/`.
- JavaScript disabled: H1 and primary CTA visible.
- Reduced motion: hero is a normal 100svh, no hidden reveal elements.
- WebGL disabled: poster loads, no errors.
- Keyboard: skip link first, visible focus ring on the first eight stops, mobile menu opens.
- Back/forward navigation works.
- `/api/brief/`: valid submission returns a reference in test mode (nothing sent); invalid returns 422.

## Known issues
- Ordered lists in some crawled case-study prose show "1.1" style numbering (Gen 01 Kuupsy page).
- `.rows .n` colour rule from Gen 01 not carried into the shared stylesheet.
- Contrast was reported 100 by Lighthouse; no manual contrast audit of every state yet.
- Second visual pass and iPad-size screenshot review not done.
- Screen reader testing not done.
