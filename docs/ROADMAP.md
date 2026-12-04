# Product roadmap

## Phase 1 — Technical SEO foundation (started)
- [x] Laravel 13 project skeleton and premium dashboard shell
- [x] Single-page HTML audit: HTTP status, title, description, H1, canonical, robots noindex, image alt, links and approximate word count
- [x] Persist audit history and render an issue report
- [x] Add automated tests and queue-backed domain crawl jobs
- [ ] Add authentication and workspace ownership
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
- Keyword discovery, related terms, search volume, CPC, competition and trend history
- SERP snapshots, location/device/language targeting and keyword clustering
- Provider adapters with normalized response contracts and usage/cost tracking

## Phase 4 — Rank tracking & competitors
- [x] Keyword target management with domain, location, language and device settings
- [x] On-demand Google organic rank checks through DataForSEO with persisted position snapshots (credentials required)
- [ ] Scheduled keyword position tracking by country, city, device and search engine
- Competitor domain discovery and keyword gap reports
- Visibility and ranking distribution charts

## Phase 5 — Backlink analytics & SaaS
- Referring domains, new/lost links, anchors and link attributes through a licensed backlink index
- Multi-workspace roles, subscriptions, quotas, API access and white-label reports

## Data provider reality

Google does not expose universal organic keyword search volume, a complete backlink index, or unrestricted Google rank results through a free general-purpose API. These features must use a configured third-party provider (for example, an approved SERP, keyword or backlink data vendor) or user-supplied Search Console data. The application must label unavailable metrics as unavailable rather than invent values.

## Security requirements before production

- Enforce SSRF protection at connection time, including DNS rebinding and IPv6/private-range checks; use a network egress allow-list/proxy for production crawlers.
- Respect robots.txt, crawl budgets, host concurrency and rate limits.
- Add authentication, authorization and per-workspace isolation before multi-user deployment.
- Queue all crawl work; cap response size, redirects, timeouts and total crawl duration.
- Store provider credentials in environment/secret storage, never in source control.
