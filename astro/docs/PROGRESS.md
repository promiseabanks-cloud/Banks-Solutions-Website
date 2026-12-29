# Progress and continuation state

## 2026-12-29 ~21:30 UTC: all three generations built, QA pass 1 done
- Phase 1: crawl, inventory (118 URLs), optimised media (172 files), `shared-content/site.json` from verbatim live copy.
- Gen 01 The Future of Business, Gen 02 The Quiet Revolution, Gen 03 Beyond the Screen: built, type-checked (0 errors), committed on `claude/project-thread-mmf6ga`.
- QA pass 1 done (see QA.md). Fixed: reduced-motion/no-JS hero left a dead 230vh scroll (Gen 01), mobile hero text overlapping 3D (all), Gen 03 hero padding specificity.

## Not done yet (honest list)
- Second full visual pass per generation with refinements beyond the fixes above.
- Reference-site research from the brief (lusion.co, immersive-g.com, studiofreight.com, apple.com/apple-vision-pro, awwwards.com) is NOT done; the container network allows only listed hosts.
- ~112 inner routes are rendered generically from crawled HTML in each generation's style; interactive widgets (calculators, BBE chat, portal, Paystack) are not reproduced.
- Real integrations (WordPress/Banks Core, portal, Paystack, BBE, Project Desk, SMTP) are not connected; see INTEGRATIONS.md.
- No public preview exists. Nothing is deployed. The live site and VPS were not touched.

## Run any generation
```
cd astro/generation-0X-...
npm install
node scripts/sync-media.mjs      # copies shared-content/media into public/media (git-ignored)
npm run build
PORT=4321 HOST=127.0.0.1 node dist/server/entry.mjs   # 01=4321, 02=4322, 03=4323
BASE=http://localhost:PORT CHROMIUM=/opt/pw-browsers/chromium node scripts/poster.mjs   # re-render hero posters
```
Node 22.12+ needed (container has 22.24). The VPS has no Node yet.

## Resume instructions
Next: (1) second visual pass at 1440/1024/768/390/360 with scroll-position screenshots, (2) write art-direction sheets and comparison matrix from the notes in DECISIONS.md, (3) publish static review copies only after the owner agrees on where.
