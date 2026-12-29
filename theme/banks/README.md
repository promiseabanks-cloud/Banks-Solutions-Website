# Banks theme

Coded theme for bankssolution.ng. Copy this folder to `wp-content/themes/banks` and activate it on staging.

| File | Purpose |
| --- | --- |
| `functions.php` | Setup, asset loading, helpers (`banks_site()`, `banks_portal_url()`, colour helpers `banks_field_attr()`, `banks_ink_on()`, `banks_scene()`), Customizer details |
| `inc/` | Words and data behind the pages: industries, cities, Labs products, managed plans, menu; `pictures.php` prints AVIF and WebP |
| `header.php` / `footer.php` | Island header, menu panels, footer with the speed receipt |
| `front-page.php` | Homepage; its sections are `template-parts/home-*.php` |
| `page-<slug>.php` | One template per page |
| `page-industry.php`, `page-city.php`, `page-lab-product.php` | One template for each family of pages, filled from `inc/` |
| `single-banks_work.php`, `template-parts/case-study.php` | Project pages and full case studies |
| `single.php`, `single-glossary.php` | Knowledge articles and glossary terms |
| `404.php` | Page not found |
| `page.php` | Plain pages; hands over to Elementor for Elementor-built pages |
| `assets/main.css` | Tokens and base layout |
| `assets/motion.{css,js}` | Shared motion layer (`window.Banks`) |
| `assets/scenes.{css,js}` | Section colours (`f-*`) and shared sections |
| `assets/article.css` | Reading styles for plain pages, also used in the block editor |
| `assets/<page>.{css,js}` | One pair per page or family of pages, loaded only there |

Set `BANKS_PORTAL_DOMAIN` in `wp-config.php` (e.g. `portal.bankssolution.ng`) once the portal site exists; until then portal links fall back to `/portal/`.
