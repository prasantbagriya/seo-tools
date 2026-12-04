# Product roadmap

## Phase 1 — Technical SEO foundation (started)
- [x] Laravel 13 project skeleton and premium dashboard shell
- [x] Single-page HTML audit: HTTP status, title, description, H1, canonical, robots noindex, image alt, links and approximate word count
- [x] Persist audit history and render an issue report
- [x] Add automated tests and queue-backed domain crawl jobs
- [x] Add basic registration/login/logout and authenticated routes (per-user data isolation still pending)
- [x] Bounded same-host domain crawler MVP (25-page cap), basic robots.txt disallow handling, missing metadata, duplicate title values and HTTP error detection\n- [ ] Sitemap discovery, full internal-link edge mapping, robust robots.txt group parsing and queued crawl jobs

## Phase 2 — Technical & on-page SEO
- Crawl configuration (page limits, allowed paths, crawl delay)
- [x] Lighthouse category scores and lab metrics via Google PageSpeed Insights API
- [ ] Historical Core Web Vitals trend charts and scheduled comparisons
- Structured data / JSON-LD validation, hreflang, Open Graph, pagination and redirect chains
- [x] XML sitemap URL discovery and basic robots.txt disallow inspection
- [ ] Dedicated sitemap and robots.txt diagnostics UI
- CSV/PDF exports and scheduled audit reports

## Phase 3 — Keyword research & SERP
- [x] Keyword suggestions / Keyword Magic-style phrase expansion through DataForSEO
- [x] Keyword Ideas with location and language settings
- [x] Save provider keyword reports with search volume, CPC and competition when returned
- [ ] Keyword clustering, advanced filters, bulk seeds and trend history

## Phase 4 — Rank tracking & competitors
- [x] Keyword target management with domain, location, language and device settings
- [x] Rank snapshots from imported Google Search Console query average positions without paid credentials (not live SERP)
- [x] Daily scheduled rank-check command dispatching queued checks (Search Console import source by default; optional live SERP source)
- [x] Competitor domain keyword intersection report through DataForSEO
- [ ] Competitor discovery, missing/weak keyword gap and visibility charts

## Phase 5 — Backlink analytics & SaaS
- [x] Backlink summary and backlink rows through DataForSEO
- [ ] New/lost backlink history, toxic-link review and disavow workflow
- [x] Basic authentication
- [ ] Per-user workspace ownership/isolation, roles, subscriptions, quotas, API access and white-label reports

## Data provider reality

Google does not expose universal organic keyword search volume, a complete backlink index, or unrestricted Google rank results through a free general-purpose API. These features must use a configured third-party provider (for example, an approved SERP, keyword or backlink data vendor) or user-supplied Search Console data. Search Console average position is not equivalent to a fresh, location/device-specific SERP scrape. The app does not scrape Google result pages directly because that approach is fragile and may violate search-engine terms or trigger blocking. The application must label unavailable metrics as unavailable rather than invent values.

## Security requirements before production

- Enforce SSRF protection at connection time, including DNS rebinding and IPv6/private-range checks; use a network egress allow-list/proxy for production crawlers.
- Respect robots.txt, crawl budgets, host concurrency and rate limits.
- Add authentication, authorization and per-workspace isolation before multi-user deployment.
- Queue all crawl work; cap response size, redirects, timeouts and total crawl duration.
- Store provider credentials in environment/secret storage, never in source control.
