# Progress and continuation state

## 2026-12-30: second build (Opus 5.6) complete, ready for review
All three generations were rebuilt from scratch after the first build was sent back.
- 118 pages in each, from one structured content source, plus a designed 404.
- 3D modelled and rendered in Blender (Cycles) and played back as frames on scroll. No WebGL at runtime. See ASSETS.md.
- Two visual review passes, then the full check run in QA.md on the final build.
- Review copy: static, 51 pages per generation, private link held by the owner. Made with `tools/preview.mjs`.
- Nothing is deployed. The live site, DNS, database, plugins and VPS were not touched.

## Waiting on the owner
1. Pick a generation, or say what to take from each.
2. Node on the VPS (not installed), before a staging address is possible.
3. Decide the open content points in the last section.

## Not built yet
Real SMTP, Banks Business Engine, client portal, Paystack, Project Desk, the Claude connection, and the live widgets (calculators, chat, order and offer forms). Buttons for these lead to `/start/` or the existing product page. The brief form runs in test mode and sends nothing. The plan is in INTEGRATIONS.md.

## Content points found while rebuilding
- Live site says from ₦380,000 and ₦450,000; older notes say ₦499,000 and ₦750,000. The live figures are used.
- "7+ brands built" on the home page, "10 websites" on Work. Both kept as on the live site.
- `/offer/` links to `/terms/`, which is a 404 on the live site. The link is removed here.

## Continue
SETUP.md has the commands to run, re-render, test and make the review copy. DECISIONS.md says why things are the way they are.
