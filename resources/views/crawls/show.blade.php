@extends('layouts.app')
@section('title','Domain crawl')
@section('content')
<div class="topbar"><div><a href="{{ route('dashboard') }}" class="text-decoration-none muted small"><i class="bi bi-arrow-left"></i> Dashboard</a><h3 class="fw-bold mt-2 mb-1">Domain Crawl Report</h3><div class="muted">{{ $crawl->start_url }}</div></div><span class="badge text-bg-success">Completed</span></div>
<div class="row g-3 mb-4">
@foreach([['Pages crawled',$crawl->pages_crawled,'bi-files'],['Broken URLs',$crawl->broken_links,'bi-link-45deg'],['Missing titles',$crawl->missing_titles,'bi-type'],['Missing descriptions',$crawl->missing_descriptions,'bi-card-text']] as [$label,$value,$icon])
<div class="col-6 col-xl-3"><div class="card p-3 h-100"><div class="metric-icon mb-2"><i class="bi {{ $icon }}"></i></div><div class="metric">{{ $value }}</div><div class="muted small">{{ $label }}</div></div></div>
@endforeach
</div>
<div class="card p-4 mb-4"><h5 class="fw-bold mb-2">Crawl scope</h5><div class="muted small">This initial crawler checks up to {{ data_get($crawl->results,'crawl_limit',25) }} same-host HTML pages per run, does not follow redirects, and applies basic robots.txt disallow rules. It is a bounded MVP, not a complete enterprise crawler.</div>
@if(count(data_get($crawl->results,'duplicate_titles',[])))<div class="mt-3"><div class="fw-semibold">Duplicate title values</div>@foreach(data_get($crawl->results,'duplicate_titles',[]) as $title)<div class="small text-break mt-1">{{ $title }}</div>@endforeach</div>@endif
</div>
<div class="card p-3"><h5 class="fw-bold p-2">Crawled pages</h5><div class="table-responsive"><table class="table align-middle"><thead><tr><th>URL</th><th>HTTP</th><th>Title</th><th>Description</th><th>H1</th><th>Finding</th></tr></thead><tbody>
@foreach(data_get($crawl->results,'pages',[]) as $page)
<tr><td class="small text-break" style="min-width:230px"><a href="{{ $page['url'] }}" target="_blank" rel="noopener noreferrer">{{ $page['url'] }}</a></td><td>{{ $page['status'] ?: '—' }}</td><td class="small">{{ $page['title'] ?: 'Missing' }}</td><td class="small">{{ $page['description'] ? 'Present' : 'Missing' }}</td><td>{{ $page['h1_count'] }}</td><td><span class="badge {{ $page['issue'] ? 'text-bg-warning' : 'text-bg-success' }}">{{ $page['issue'] ?? 'OK' }}</span></td></tr>
@endforeach
</tbody></table></div></div>
@endsection
