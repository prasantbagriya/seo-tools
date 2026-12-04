# Architecture

## Single-page audit

1. The dashboard accepts an absolute HTTP(S) URL.
2. A rate-limited POST validates the URL and calls `SiteAuditor`.
3. The auditor fetches a bounded HTML response and parses on-page SEO signals with DOM/XPath.
4. A normalized report is stored in `audit_reports` and rendered with severity-based recommendations.

## Domain crawl

1. The dashboard creates a `SiteCrawl` record with queued status.
2. `CrawlSiteJob` runs through Laravel's database queue.
3. `DomainCrawler` validates the public host, reads basic robots.txt rules and discovers sitemap URLs.
4. It crawls same-host HTML pages up to the configured page and response-size limits.
5. It records status codes, title/description, H1, canonical, robots, image-alt and word-count findings, plus duplicate metadata and broken HTTP pages.
6. The job stores a normalized result and changes the crawl state to completed or failed.

## Main extension points

- `App\\Services\\SiteAuditor`: single-page technical audit checks.
- `App\\Services\\DomainCrawler`: bounded domain crawl and page inspection.
- `App\\Jobs\\CrawlSiteJob`: background crawl lifecycle.
- `App\\Models\\SiteCrawl`: persisted crawl history and JSON report.
- `config/seotoolkit.php`: crawl limits and provider credentials.

## Next engineering steps

Add authenticated project ownership, a stronger robots.txt parser and crawl-delay support, canonical/redirect-chain analysis, external link verification, PageSpeed integration, and provider interfaces for keyword, SERP and backlink datasets. For production, put all crawler traffic behind an egress proxy with DNS-rebinding protection.
