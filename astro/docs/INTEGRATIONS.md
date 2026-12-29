# Integrations: what works and what is mocked

| Area | Status | Notes |
|---|---|---|
| Brief form `/start/` | Working locally | JS posts to `/api/brief/`; server-side validation, honeypot, rate limit (5 per 10 min per IP). Without JS the form still posts natively. |
| Brief sink | Adapter | `BRIEF_SINK=test` (default, sends nothing) / `file` / `webhook` (`BRIEF_WEBHOOK_URL`, `BRIEF_WEBHOOK_SECRET`). The real destination (Banks Core, Business Engine or email) is not wired. |
| SMTP / email | Not built | Plan: Nodemailer behind the sink adapter using the existing mail.bankssolution.ng mailbox. Needs the mailbox secret in env on the VPS only. Mail IP is on Spamhaus/Mailspike lists (see memory): delivery needs the host to fix it. |
| Banks Business Engine "conversion center" | Not built | Contract only: brief payload in, lead record out. Needs BBE source and a decision on where leads live. |
| Client portal, Paystack, licences, uploads | Not built | Live in WordPress (Banks Core). Astro cannot reach them from this container. |
| Project Desk | Not built | Separate repo `project-desk`; an Astro version is a separate project. |
| SEO | Done in-page | Title, description, canonical, robots, Open Graph, JSON-LD (Organization, WebSite, WebPage, Breadcrumb, FAQPage), sitemap, robots.txt, 301s for `/pricing/`, `/audit/`, `/services/`. Rank Math data was taken from the live crawl. |
| Claude connection like Novamira | Not built | Options: a small authenticated content API plus a git-based workflow. Not started. |
| Hosting | Not done | VPS has no Node. Needs Node 22.12+ and a process manager. Nothing deployed. |
