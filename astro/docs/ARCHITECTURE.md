# Architecture

```
astro/
  shared-content/   structured.json, site.json, brief-form.json, content.ts (types + accessors), media/
  tools/            crawl, structure, assets.py (renders to WebP), blender/ (scenes), qa.mjs, preview.mjs
  generation-0N-*/  src/layouts/Base.astro    head, SEO, navigation, footer
                    src/pages/index.astro     the home page and its scroll film
                    src/components/           opening + section renderer for inner pages
                    src/pages/[...slug].astro solutions, cases, industries, guides, glossary terms, products
                    src/pages/{work,knowledge,glossary}/  hubs     src/pages/start.astro  the brief
                    src/pages/api/brief.ts    server endpoint (validation, honeypot, rate limit, test/live mode)
                    src/scripts/film.ts       the only motion runtime
                    src/lib/seo.ts            titles, descriptions, JSON-LD
```

- Astro 7 static output; only `/api/*` runs on Node (`@astrojs/node`, standalone).
- `npm run build` copies shared media, type-checks, builds. `node dist/server/entry.mjs` serves (`HOST`, `PORT`).
- SEO: per-page title, description, canonical, Open Graph, robots, JSON-LD and a sitemap, all built in. This replaces Rank Math.
- Old URLs are kept one to one. `/pricing/`, `/audit/` and `/services/` redirect.
