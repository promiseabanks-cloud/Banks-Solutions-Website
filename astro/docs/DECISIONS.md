# Decisions

1. **Shared content, separate design.** `shared-content/` holds verbatim crawled copy, media and the form definition. Each generation owns all presentation. No generation imports another's code.
2. **Static pages, Node only for `/api/*`.** Astro static output with the Node standalone adapter for the brief endpoint. Fast, cacheable, simple on a VPS.
3. **3D is procedural Three.js**, not Blender-sculpted. No Blender in the container. Disclosed limit on "photorealistic": materials are PBR with environment lighting, shapes are lathe/extrude/box.
4. **Poster first.** The LCP element is a WebP poster rendered from the same scene. The canvas loads on idle by dynamic import, fades in over the poster, pauses offscreen and on hidden tabs, handles context loss, and is skipped on save-data, 2g and 2GB-or-less devices.
5. **Scroll film is opt-in by JS.** Hero height and sticky behaviour only apply once the engine mounts and motion is allowed (class `is-film`). No JS, reduced motion, WebGL off, weak device: a normal 100svh hero.
6. **Native scrolling only.** No Lenis, no scroll hijacking. GSAP ScrollTrigger scrubs a number; it never moves the page.
7. **Brand tokens kept.** Lagoon, Paper, Signal (actions only), Ink, Current, Foam; logo constant. Gen 02 adds Instrument Serif; Gen 03 uses Public Sans light for display.
8. **Concepts**
   - 01: obsidian studio, machined glass-and-metal engine of six modules (one per service) with a travelling signal sphere; light "sheet" chapters; dark work gallery.
   - 02: warm editorial, porcelain disc sculpture that twists with scroll, Instrument Serif, full-screen menu dialog, tone-shifting dark chapter for work.
   - 03: a dark hall of planes that carry the real client sites, camera dolly with three stations (Enquiry, Website, Business systems), pill navigation, layered-offset project presentation.
9. **Conflicts left for the owner:** prices ₦380k/₦450k (live) vs ₦499k/₦750k (older notes); "7+ brands" vs "10 websites and platforms". Live copy used.
10. **Copy rule:** "web apps and custom solutions", never "plugins".
