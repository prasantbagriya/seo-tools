# SEO Toolkit — Laravel 13

A self-hosted SEO platform with a premium SaaS dashboard and a growing set of technical SEO workflows.

## Implemented in the repository

- Laravel 13 / PHP 8.3 application foundation, Blade dashboard and MySQL persistence.
- Single-page technical audit: HTTP status, title and description presence/length, H1 count, canonical URL, robots noindex, image alt attributes, links and approximate visible word count.
- Saved audit history, weighted issue score and severity-based recommendations.
- Environment-based configuration for PageSpeed, keyword, SERP and backlink data providers.

## Planned modules

Full-domain crawling, sitemap and robots.txt analysis, duplicate metadata, broken-link checks, PageSpeed/Core Web Vitals, keyword research, rank tracking, backlink analytics, competitor research, scheduled reports, authentication and multi-workspace SaaS features are planned. Provider-based metrics require real vendor credentials; the application will not fabricate search volume, SERP positions or backlink counts.

## Stack

Laravel 13, PHP 8.3+, MySQL, Blade, Bootstrap 5, Vite, Laravel Queue, Guzzle and DOM/XPath.

## Local setup

1. Install PHP 8.3+ with mbstring, dom, xml and curl extensions, Composer, Node.js and MySQL.
2. Create a MySQL database named seo_toolkit.
3. Run composer install and npm install.
4. Copy .env.example to .env, set database credentials and run php artisan key:generate.
5. Run php artisan migrate --seed.
6. Run npm run dev and php artisan serve.

See [docs/ROADMAP.md](docs/ROADMAP.md) and [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Important security note

The first auditor blocks common private/local IP targets and does not automatically follow redirects. This is a development baseline, not a production-grade crawler boundary. Before public deployment, route crawler traffic through an egress proxy that enforces IPv4/IPv6 and DNS-rebinding protections, plus robots.txt, rate limits, crawl budgets and per-workspace authorization.
