# Architecture

## Current request flow

1. The dashboard accepts an absolute HTTP(S) URL.
2. A rate-limited POST validates the URL and calls `SiteAuditor`.
3. The auditor checks host/IP basics, fetches a bounded HTML response and parses SEO signals with DOM/XPath.
4. A normalized report is stored in `audit_reports`.
5. The report page displays score, metrics, severity and recommendations.

## Main extension points

- `App\\Services\\SiteAuditor`: technical audit checks and crawl orchestration.
- `App\\Models\\AuditReport`: persisted audit result.
- `config/seotoolkit.php`: crawler policy and provider credentials.
- `SiteAuditController`: request boundary and report persistence.

## Next engineering steps

Move network work to queued jobs, add a workspace/user ownership model, create a domain crawl scheduler, and introduce provider interfaces for keyword, SERP, PageSpeed and backlink datasets. Keep provider-specific payloads behind normalized DTOs so the UI is vendor-independent.
