# Banks Solutions Website

Rebuild of bankssolution.ng, following the same pattern as the 1904 Solutions build: a hand-coded classic WordPress theme plus a separate plugin for business logic. The full plan is in `docs/plan.html`.

## Structure

- `theme/banks/` is presentation only. One template per page (`front-page.php`, `page-<slug>.php`), per-page CSS/JS pairs in `assets/` enqueued only on that page, shared motion in `assets/motion.{css,js}`, shared sections (page openings, closing call, testimonials) in `assets/scenes.{css,js}`. `theme/banks/README.md` lists the files.
- `plugins/banks-core/` (to come) owns all business data: clients, projects, uploads, invoices, retainers, licences. The theme must never store business data.
- Banks Business Engine is a separate plugin in its own repo (`business-engine`). Embed it, don't fork it here.

## Brand

The logo, name and fonts of brand guide v1.0 stand. Colour was opened up by Promise in December 2026 (theme 2.0): the site is a mix of white, black, grey and living colour, never all grey and never everything green and yellow. Use the tokens in `theme/banks/assets/main.css`, never raw hex in page CSS.
- One flat colour to a section, and never two sections of the same colour in a row. Set it with a class: `f-white`, `f-cloud`, `f-black`, `f-sky`, `f-coral`, `f-lilac`, `f-clay`, `f-cobalt`, `f-pine`, `f-signal`. It brings the text, muted text and button colours that are readable on it.
- Client work is shown on the client's own colour (`banks_field_attr()`); `banks_ink_on()` picks a readable text colour on it.
- No gradients, no glows.
- Name is always "Banks Solutions" (plural). Domain stays bankssolution.ng.
- Signal yellow (`--b-signal`) is first of all the dot: the full stop of a headline that travels through the page. Buttons are black or white.
- Fonts: Familjen Grotesk (display), Public Sans (body), IBM Plex Mono (labels, data). They carry the ₦ glyph; don't swap them.
- Stats in copy: 9.0 rating, 7+ brands built.

## Motion

- GSAP 3.13 (with ScrollTrigger and SplitText) and Lenis are vendored in `theme/banks/assets/vendor/`. Load nothing from a CDN.
- Pages opt in with attributes: `data-reveal`, `data-split`, `data-magnetic`, `data-tilt`, `data-count` (+ `data-decimals`), `data-scrub-words`. Prefer these over one-off code.
- Everything below the first screen is set up with `Banks.near(el, fn)`, shortly before it is reached. That is what keeps the phone score high.
- A film that hangs on the scroll goes under `.js-film` on top of a base layout that reads in full without it. In a scrubbed timeline, give an element that is still fading in its start value with `fromTo`.
- Every page must read correctly with JavaScript off and with reduced motion on. Start states are set by JS, never by CSS.
- Respect `Banks.lite` (weak phones, data saver): no smooth scroll, fewer simultaneous effects.
- Speed budget: usable in under 2.5s on a mid-range Android on 4G.

## Rules

- Never commit backups, database dumps, `.env` files or credentials. `.gitignore` blocks the common ones.
- Keep every old URL working or 301 it; the map will live in `archive/`.
- WordPress coding standards for PHP (tabs, `esc_*` on all output, `banks_`-prefixed functions).
