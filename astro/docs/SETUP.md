# Setup, deploy, continue

**Run one generation**
```
cd astro/generation-01-future-of-business   # or 02, 03
npm ci && npm run build
HOST=127.0.0.1 PORT=4321 node dist/server/entry.mjs
```
Node 22.12 or newer. Copy `.env.example` to `.env` for live email settings. Without it the brief form runs in test mode and sends nothing.

**Deploy (only after approval).** The VPS has no Node yet. Install Node 22, copy the built folder, run it under systemd on a local port, and proxy it from Nginx on a staging name first. Keep WordPress in place until the switch is approved.

**Re-render a scene.** `python -m venv v && v/bin/pip install bpy pillow numpy`, copy `tools/blender/*` next to a `tex/` folder with the client screenshots as PNG, run `queue.sh` then `queue2.sh`, then `python tools/assets.py <render dir>/out`.

**Check.** With the builds running on ports 4321 to 4323: `node tools/qa.mjs pages 1`, `axe 1`, `behave 1` (and 2, 3).

**Review copy.** `node tools/preview.mjs <folder>` writes a static version with relative links.
