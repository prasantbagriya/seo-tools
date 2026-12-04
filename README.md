# SEO Toolkit — Laravel 13

A self-hosted SEO platform with a premium SaaS dashboard and a growing set of technical SEO workflows.

## Implemented

- Laravel 13 / PHP 8.3 foundation, Blade dashboard and MySQL persistence.
- Single-page technical audit: HTTP status, title and description presence/length, H1 count, canonical URL, robots noindex, image alt attributes, links and approximate visible word count.
- Multi-page same-host crawler with a configurable page cap, bounded response size, robots.txt disallow handling, sitemap and sitemap-index discovery, and title/description/H1/canonical/noindex/image-alt checks.
- Duplicate title and description detection, broken HTTP URL reporting and crawl summaries.
- Background crawl jobs using Laravel's database queue, crawl status tracking and recent crawl history.
- Google PageSpeed Insights integration for Lighthouse performance, accessibility, best-practices and SEO scores, plus lab metrics and optional field data.
- Google Search Console Queries CSV import with query-level clicks, impressions, calculated CTR, impression-weighted average position, summary metrics and saved import history. Supports the standard Queries export columns; imports up to 5,000 rows per file.
- Feature tests for crawl queueing and input validation.
- GitHub Actions CI for Composer validation, PHP tests and frontend build.

## Newly implemented modules

- DataForSEO keyword suggestions (Keyword Magic-style) and Keyword Ideas, with saved reports and provider-reported metrics.
- Competitor domain keyword intersection reports from Google organic SERP data.
- Backlink summary and up to 100 backlink rows per report.
- Daily rank-check command that queues active keywords at 02:00; when no paid SERP credentials are configured, it uses matching query average positions from imported Google Search Console CSV data.
- Basic email/password registration, login, logout and authenticated workspace routes.

## Planned modules

Search Console API sync, keyword clustering and advanced intent filters, competitor discovery and complete keyword-gap analysis, backlink new/lost history, toxic-link review/disavow workflow, rank history charts, per-user workspace isolation, team roles, billing and scheduled exports remain planned. Keyword research and backlink analytics still need an external data source. Rank tracking works without DataForSEO by reusing measured query average positions from Google Search Console CSV imports; this is not a live location/device-specific SERP result. Optional DataForSEO credentials enable live SERP checks. The application does not fabricate search volume, SERP positions or backlink counts.

## Stack

Laravel 13, PHP 8.3+, MySQL, Blade, Bootstrap 5, Vite, Laravel Queue, Guzzle and DOM/XPath.

## Local setup

1. Install PHP 8.3+ with mbstring, dom, xml and curl extensions, Composer, Node.js and MySQL.
2. Create a MySQL database named `seo_toolkit`.
3. Run `composer install` and `npm install`.
4. Copy `.env.example` to `.env`, set database credentials and run `php artisan key:generate`.
5. Run `php artisan migrate`.
6. Run `npm run dev` and `composer dev` (starts the web server, queue worker and Vite).

To enable PageSpeed Insights, enable the PageSpeed Insights API in Google Cloud, create an API key, and set `PAGESPEED_API_KEY` in `.env`.

For a production queue worker, use a process supervisor to keep `php artisan queue:work --tries=1 --timeout=900` running. For daily rank tracking, configure the server cron to run `php artisan schedule:run` every minute; the app queues active keyword checks daily at 02:00. Without DataForSEO credentials, import a Google Search Console Queries CSV for the tracked website; matching keywords will use the imported average position. This is historical/property-level performance data, not a live SERP scrape. Optional `DATAFORSEO_LOGIN` and `DATAFORSEO_PASSWORD` enable live SERP checks and the separate keyword/backlink research modules; these API requests may incur vendor charges.

See [docs/ROADMAP.md](docs/ROADMAP.md) and [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Important security note

The crawler restricts URLs to HTTP(S), same-host crawling and standard ports; checks DNS answers for private/reserved IPs; caps pages and response bytes; disables redirects; and applies basic robots.txt rules. DNS validation followed by a separate HTTP connection cannot fully prevent DNS rebinding. Before public deployment, route crawler traffic through an egress proxy that enforces IPv4/IPv6 and DNS-rebinding protections, and add per-user authorization, rate limits, crawl budgets and monitoring.
