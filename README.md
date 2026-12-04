# SEO Toolkit — Laravel 13

A self-hosted SEO platform inspired by the workflows of professional SEO suites.

## Product scope

- **Site Audit:** crawl public pages, inspect titles/descriptions/headings/canonical/robots directives, image alt text, links, status codes, duplicate metadata and sitemap discovery.
- **On-page SEO:** page-level recommendations and issue prioritization.
- **Keyword Research:** provider-ready keyword metrics integration (requires a data provider/API key).
- **Rank Tracking:** scheduled keyword-position collection through a compliant search data provider.
- **Backlink Analysis:** provider-ready referring-domain and backlink metrics (requires a data provider/API key).
- **Competitor Projects:** compare domains and tracked keywords.
- **Reports:** project audit history and export-ready findings.
- **Workspace:** authentication, projects, crawl jobs, settings and dashboard.

## Stack

Laravel 13, PHP 8.3+, MySQL, Blade, Bootstrap 5, Laravel Queue, Guzzle, Symfony DomCrawler, Chart.js.

## Status

Repository was empty at kickoff. This commit establishes the product scope. The next commits add the Laravel application scaffold and a working first-party technical site auditor. Third-party search volume, SERP, backlink and rank data are intentionally provider-backed; they cannot be truthfully generated without licensed data APIs.

## Local setup

1. Install PHP 8.3+, Composer, Node.js and MySQL.
2. Run `composer install` and `npm install`.
3. Copy `.env.example` to `.env`, configure the database and run `php artisan key:generate`.
4. Run `php artisan migrate --seed`.
5. Run `php artisan serve` and `npm run dev`.

See [docs/ROADMAP.md](docs/ROADMAP.md) for implementation phases and provider integration notes.
