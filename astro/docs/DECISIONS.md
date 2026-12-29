# Decisions

1. **Blender, not real-time 3D.** The first build said Blender was unavailable. That was wrong: `bpy` installs from PyPI and Cycles path-traces on the CPU. All 3D is now pre-rendered. The hero is a sequence of frames drawn to a canvas as the page scrolls, so there is no WebGL, no Three.js and no GSAP, and a weak phone shows the same picture as a workstation.
2. **Poster first.** The headline, button and a WebP poster are the page. Frames load on idle after `load`, coarse ones first. Nothing waits for them.
3. **Motion is opt-in.** An inline script adds `html.film` only when motion is allowed, data saver is off and the connection is not 2G. Without it every hero is a normal section and all its content is in the flow.
4. **Native scrolling only.** No hijacking, no smooth-scroll library, no cursor replacement, no forced sideways scroll.
5. **Shared facts, separate design.** `shared-content/` holds copy, media and types. Each generation owns its layout, CSS, components, navigation, type and scene. No generation imports another.
6. **Structured content.** `tools/structure.mjs` turns the 118 crawled pages into typed sections (hero, prices, steps, facts, questions and so on). Each generation has its own renderer, so every page is designed, not poured into one prose template.
7. **Demo text left out.** Some live heroes contain animated mock-ups (a fake chat, a fake browser address). Their fragments are not copy, so only the real paragraphs are kept. The list is in `shared-content/content.ts`.
8. **Copy:** live wording, "web apps and custom solutions", link-only reviews, no invented claims.
9. **Prices:** live values (N380,000 and N450,000) are used. Older notes say N499k and N750k. Owner to confirm.
10. **"7+ brands" and "10 websites"** both appear on the live site and are both kept. Owner to confirm.
