@extends('layouts.app')
@section('title','Overview')
@section('content')
<div class="mb-3 d-flex flex-wrap gap-2"><a href="{{ route('keywords.index') }}" class="btn btn-outline-primary"><i class="bi bi-graph-up-arrow me-2"></i>Open Keyword Rank Tracker</a><a href="{{ route('research.index') }}" class="btn btn-primary"><i class="bi bi-search me-2"></i>Open Keyword / Competitor / Backlink Research</a></div>
<div class="topbar"><div><div class="muted small mb-1">WORKSPACE / OVERVIEW</div><h3 class="fw-bold mb-0">SEO Dashboard</h3><div class="muted mt-1">Monitor website health and grow your organic visibility.</div></div><span class="badge rounded-pill text-bg-light border px-3 py-2"> <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d M Y') }}</span></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card p-4 mb-4">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3"><div><h5 class="fw-bold mb-1">Run a website audit</h5><div class="muted">Analyze on-page SEO signals for any publicly accessible page.</div></div><span class="badge rounded-pill text-bg-light border">Technical SEO</span></div>
 <form action="{{ route('audits.store') }}" method="POST" class="row g-2">@csrf<div class="col-md"><input type="url" name="url" class="form-control" placeholder="https://example.com" value="{{ old('url') }}" required></div><div class="col-md-auto"><button class="btn btn-primary px-4 py-2"><i class="bi bi-search me-2"></i>Run SEO Audit</button></div></form>
 @error('url')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
</div>
<div class="card p-4 mb-4">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3"><div><h5 class="fw-bold mb-1">Full website crawl</h5><div class="muted">Discover same-domain pages and flag missing metadata and HTTP errors.</div></div><span class="badge text-bg-light border">Up to 25 pages per run</span></div>
 <form action="{{ route('crawls.store') }}" method="POST" class="row g-2">@csrf<div class="col-md"><input type="url" name="url" class="form-control" placeholder="https://example.com" value="{{ old('url') }}" required></div><div class="col-md-auto"><button class="btn btn-outline-primary px-4 py-2"><i class="bi bi-diagram-3 me-2"></i>Crawl website</button></div></form>
 @error('url')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
</div>
<div class="card p-4 mb-4" id="pagespeed">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3"><div><h5 class="fw-bold mb-1">PageSpeed Insights</h5><div class="muted">Run Google Lighthouse performance and SEO checks for a URL.</div></div><span class="badge text-bg-light border">Google API</span></div>
 <form action="{{ route('pagespeed.store') }}" method="POST" class="row g-2">@csrf
 <div class="col-md"><input type="url" name="url" class="form-control" placeholder="https://example.com" value="{{ old('url') }}" required></div>
 <div class="col-md-2"><select name="strategy" class="form-select"><option value="mobile">Mobile</option><option value="desktop">Desktop</option></select></div>
 <div class="col-md-auto"><button class="btn btn-outline-primary px-4 py-2"><i class="bi bi-speedometer2 me-2"></i>Analyze Page</button></div>
 </form>
 @error('url')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
 <div class="muted small mt-2">Requires a Google PageSpeed Insights API key in PAGESPEED_API_KEY.</div>
</div>
<div class="card p-4 mb-4" id="search-console">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3"><div><h5 class="fw-bold mb-1">Google Search Console import</h5><div class="muted">Upload the Queries CSV export to inspect real clicks, impressions, CTR and average positions.</div></div><span class="badge text-bg-light border">CSV · up to 10 MB</span></div>
 <form action="{{ route('search-console.store') }}" method="POST" enctype="multipart/form-data" class="row g-2">@csrf<div class="col-md"><input type="file" name="csv" class="form-control" accept=".csv,text/csv" required></div><div class="col-md-auto"><button class="btn btn-outline-primary px-4 py-2"><i class="bi bi-file-earmark-arrow-up me-2"></i>Import CSV</button></div></form>
 @error('csv')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
 <div class="muted small mt-2">In Search Console, open Performance → Search results → Queries → Export. Data is imported as provided; no estimated search volumes are generated.</div>
</div>
<div class="row g-3 mb-4">
 @foreach([['Total Audits',$totalAudits,'bi-globe2'],['Average SEO Score',$averageScore.'%','bi-speedometer2'],['Critical Issues',$criticalIssues,'bi-exclamation-triangle']] as [$label,$value,$icon])
 <div class="col-md-4"><div class="card p-3 h-100"><div class="d-flex justify-content-between align-items-center"><div><div class="muted small mb-2">{{ $label }}</div><div class="metric">{{ $value }}</div></div><div class="metric-icon"><i class="bi {{ $icon }}"></i></div></div><div class="muted small mt-3">Across saved audit reports</div></div></div>
 @endforeach
</div>
<div class="card p-3" id="modules"><div class="d-flex justify-content-between align-items-center px-2 py-2"><div><h5 class="fw-bold mb-1">Recent site audits</h5><div class="muted small">Your latest website health checks</div></div><span class="badge text-bg-light border">{{ $audits->count() }} reports</span></div>
 <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr class="muted small"><th>WEBSITE</th><th>SEO SCORE</th><th>ISSUES</th><th>LAST AUDIT</th><th></th></tr></thead><tbody>
 @forelse($audits as $audit)<tr><td><div class="fw-semibold">{{ $audit->host }}</div><div class="muted small text-truncate" style="max-width:280px">{{ $audit->url }}</div></td><td><span class="fw-bold {{ $audit->score >= 80 ? 'text-success' : ($audit->score >= 50 ? 'text-warning' : 'text-danger') }}">{{ $audit->score }}/100</span></td><td>{{ data_get($audit->summary,'total_issues',0) }}</td><td class="muted">{{ $audit->created_at->diffForHumans() }}</td><td><a class="btn btn-sm btn-light border" href="{{ route('audits.show',$audit) }}">View report <i class="bi bi-arrow-up-right"></i></a></td></tr>
 @empty<tr><td colspan="5" class="text-center py-5"><i class="bi bi-clipboard2-data fs-2 muted"></i><div class="fw-semibold mt-2">No audits yet</div><div class="muted">Enter a website URL above to create your first report.</div></td></tr>@endforelse
 </tbody></table></div></div>
<div class="card p-3 mt-4"><div class="d-flex justify-content-between align-items-center px-2 py-2"><div><h5 class="fw-bold mb-1">Recent domain crawls</h5><div class="muted small">Background crawl jobs and their current status</div></div><span class="badge text-bg-light border">{{ $crawls->count() }} runs</span></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr class="muted small"><th>DOMAIN</th><th>STATUS</th><th>PAGES</th><th>STARTED</th><th></th></tr></thead><tbody>
@forelse($crawls as $crawl)<tr><td class="fw-semibold">{{ $crawl->host }}</td><td><span class="badge {{ $crawl->status==='completed'?'text-bg-success':($crawl->status==='failed'?'text-bg-danger':'text-bg-warning') }}">{{ ucfirst($crawl->status) }}</span></td><td>{{ $crawl->pages_crawled }}</td><td class="muted">{{ $crawl->created_at->diffForHumans() }}</td><td><a class="btn btn-sm btn-light border" href="{{ route('crawls.show',$crawl) }}">View crawl</a></td></tr>
@empty<tr><td colspan="5" class="text-center muted py-4">No domain crawls yet.</td></tr>@endforelse
</tbody></table></div></div>
<div class="card p-3 mt-4"><div class="d-flex justify-content-between align-items-center px-2 py-2"><div><h5 class="fw-bold mb-1">Recent PageSpeed reports</h5><div class="muted small">Latest Google Lighthouse results</div></div><span class="badge text-bg-light border">{{ $pageSpeedReports->count() }} reports</span></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr class="muted small"><th>URL</th><th>DEVICE</th><th>PERFORMANCE</th><th>SEO</th><th>DATE</th><th></th></tr></thead><tbody>
@forelse($pageSpeedReports as $report)<tr><td class="text-break" style="max-width:340px">{{ $report->url }}</td><td>{{ ucfirst($report->strategy) }}</td><td class="fw-semibold">{{ $report->performance ?? '—' }}</td><td class="fw-semibold">{{ $report->seo ?? '—' }}</td><td class="muted">{{ $report->created_at->diffForHumans() }}</td><td><a class="btn btn-sm btn-light border" href="{{ route('pagespeed.show',$report) }}">View report</a></td></tr>
@empty<tr><td colspan="6" class="text-center muted py-4">No PageSpeed reports yet.</td></tr>@endforelse
</tbody></table></div></div>
<div class="row g-3 mt-1">@foreach([['Keyword Research','Discover keywords and search demand','bi-key'],['Rank Tracking','Monitor daily keyword positions','bi-graph-up'],['Backlink Analytics','Explore referring domains and links','bi-link-45deg'],['Competitor Research','Compare competing websites','bi-people']] as [$name,$desc,$icon])<div class="col-md-3"><div class="card p-3 h-100"><div class="metric-icon mb-3"><i class="bi {{ $icon }}"></i></div><div class="fw-semibold">{{ $name }}</div><div class="muted small mt-1">{{ $desc }}</div><a class="btn btn-sm btn-outline-primary mt-3 align-self-start" href="{{ route('research.index') }}">Open module</a></div></div>@endforeach</div>
<div class="card p-3 mt-4"><div class="d-flex justify-content-between align-items-center px-2 py-2"><div><h5 class="fw-bold mb-1">Search Console imports</h5><div class="muted small">Imported query performance snapshots</div></div><span class="badge text-bg-light border">{{ $searchConsoleImports->count() }} imports</span></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr class="muted small"><th>FILE</th><th>QUERIES</th><th>CLICKS</th><th>IMPRESSIONS</th><th>IMPORTED</th><th></th></tr></thead><tbody>
@forelse($searchConsoleImports as $import)<tr><td class="fw-semibold">{{ $import->file_name }}</td><td>{{ number_format($import->rows_count) }}</td><td>{{ number_format($import->total_clicks) }}</td><td>{{ number_format($import->total_impressions) }}</td><td class="muted">{{ $import->created_at->diffForHumans() }}</td><td><a class="btn btn-sm btn-light border" href="{{ route('search-console.show',$import) }}">View queries</a></td></tr>
@empty<tr><td colspan="6" class="text-center muted py-4">No Search Console CSV imports yet.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
