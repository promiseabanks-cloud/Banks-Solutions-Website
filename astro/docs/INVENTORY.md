# Baseline inventory (audit of https://bankssolution.ng/, 29 Dec 2026)

Source: read-only crawl of the live sitemap (`tools/crawl.mjs`). 118 URLs, all HTTP 200. Per-page JSON (title, description, canonical, robots, schema types, headings and text blocks, forms, images, links, sanitised main HTML) is in `shared-content/pages/`. Machine-readable list: `docs/inventory.json`. Images: 172 files from the live uploads folder, optimised to WebP in `shared-content/media/` (manifest `shared-content/media-manifest.json`).

## Routes by type
| Type | Count | Notes |
| --- | --- | --- |
| Home | 1 | H1 "Make every customer enquiry count." |
| Solutions hub + 6 solution pages | 7 | websites, web-apps, automation-crm, ai, care-plans, seo-aeo |
| Work hub + 10 case studies | 11 | 1904 Solutions, 67BC, Bimbo Mesele, Peakstone Law, Umi Hair Braids, EJ's Hair World, Cedrus MFB, Kuupsy, Stanley Jegede Foundation, Amor Hotels |
| Industries hub + 7 | 8 | fashion, health, non-profit, hospitality, education, finance, legal |
| Labs | 4 | hub, 1904-car-wash, invoicenaija, project-desk |
| Knowledge articles | 41 | long-form guides |
| Glossary | 31 | hub + 30 terms |
| Pages | 15 | about, contact, start, shop, banks-business-engine, knowledge, managed-websites, offer, santa, order-confirmed, free-guide, invoice-naija, web-design-lagos, web-developer-ilorin, glossary |

## Six-service structure (verified on live home page)
Websites & e-commerce (from ₦380,000, about 5 weeks), Web apps & custom solutions (priced from a written spec), Automation & CRM (quoted from your brief), AI solutions (scoped to one job at a time), Care plans (sized to what you run), SEO & AI search (SEO and AEO, built together).

## Forms and backend dependencies found
- `/start/` guided brief: POST to WordPress `admin-post.php` with fields action, banks_return, banks_t (token), banks_hp (honeypot), needs[], business, industry, website, problem, success, budget, timeline, name, email, phone, consent. Saved by the Banks Core plugin as private "brief" posts, emailed to the studio and the client with a BS-yymmdd-#### reference.
- `/managed-websites/` plan request: POST to the same endpoint (plan, business, name, email, problem, consent).
- Client portal (clients./portal. subdomains), Paystack payments, Banks Business Engine chat widget, Project Desk: WordPress plugins on the live server. Not reachable or inspectable from this session; see INTEGRATIONS.md.

## Conflicts and open facts (owner to decide)
1. Website starting price: live site says ₦380,000 (store ₦450,000). Earlier project notes said ₦499,000 / ₦750,000. The builds use the live site's figures.
2. "7+ brands built" (home stats) vs "10 websites and platforms" (Work page). Both kept verbatim; owner to decide one number.
3. Testimonials are quoted from Google reviews on the live site; kept verbatim.
4. Contact email is Cloudflare-obfuscated on the public page; builds use contact@bankssolution.ng (the site's sending mailbox). Confirm.
