# Progress and continuation state

## 2026-12-29 21:00 Lagos
Phase 1 done: crawl, inventory, media optimised, `shared-content/site.json` built from verbatim live copy.
NEXT ACTION: scaffold generation-01 (Astro, TypeScript), then 02, 03. See the plan in DECISIONS.md.

Commands: `node tools/crawl.mjs`, `node tools/optimize.mjs`, `python3 tools/build_site.py` (all from `astro/tools` or `astro`; see headers).
Environment note: no Blender in the build container. 3D is procedural Three.js (PBR, environment lighting) with static poster renders captured from the same scene. This is disclosed as a limit on "photorealistic".
