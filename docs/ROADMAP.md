# Product roadmap

## Phase 1 — Technical SEO foundation (started)
- [x] Laravel 13 project skeleton and premium dashboard shell
- [x] Single-page HTML audit: HTTP status, title, description, H1, canonical, robots noindex, image alt, links and approximate word count
- [x] Persist audit history and render an issue report
- [ ] Add automated tests, authentication, workspace ownership and queue-backed jobs
- [x] Bounded same-host domain crawler MVP (25-page cap), basic robots.txt disallow handling, missing metadata, duplicate title values and HTTP error detection\n- [ ] Sitemap discovery, full internal-link edge mapping, robust robots.txt group parsing and queued crawl jobs

## Phase 2 — Technical & on-page SEO
- Crawl configuration (page limits, allowed paths, crawl delay)
- Core Web Vitals and Lighthouse data via Google PageSpeed Insights
- Structured data / JSON-LD validation, hreflang, Open Graph, pagination and redirect chains
- XML sitemap and robots.txt inspection
- CSV/PDF exports and scheduled audit reports

## Phase 3 — Keyword research & SERP
- Keyword discovery, related terms, search volume, CPC, competition and trend history
- SERP snapshots, location/device/language targeting and keyword clustering
- Provider adapters with normalized response contracts and usage/cost tracking

## Phase 4 — Rank tracking & competitors
- Scheduled keyword position tracking by country, city, device and search engine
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
