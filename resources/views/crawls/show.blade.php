@extends('layouts.app')
@section('title','Domain crawl')
@section('content')
<div class="topbar"><div><a href="{{ route('dashboard') }}" class="text-decoration-none muted small"><i class="bi bi-arrow-left"></i> Dashboard</a><h3 class="fw-bold mt-2 mb-1">Domain Crawl Report</h3><div class="muted">{{ $crawl->start_url }}</div></div><span class="badge {{ $crawl->status==='completed'?'text-bg-success':($crawl->status==='failed'?'text-bg-danger':'text-bg-warning') }}">{{ ucfirst($crawl->status) }}</span></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($crawl->status==='queued' || $crawl->status==='running')
<div class="card p-4 mb-4"><div class="fw-semibold"><i class="bi bi-arrow-repeat me-2"></i>Crawl {{ $crawl->status }}</div><div class="muted small mt-1">The crawl runs in the background. Refresh this report after the queue worker has processed it.</div><a class="btn btn-outline-primary btn-sm align-self-start mt-3" href="{{ route('crawls.show',$crawl) }}">Refresh report</a></div>
@endif
@if($crawl->status==='failed')<div class="alert alert-danger">{{ $crawl->error ?: 'Crawl failed. Check the application logs.' }}</div>@endif
<div class="row g-3 mb-4">
@foreach([['Pages crawled',$crawl->pages_crawled,'bi-files'],['Broken URLs',$crawl->broken_links,'bi-link-45deg'],['Missing titles',$crawl->missing_titles,'bi-type'],['Missing descriptions',$crawl->missing_descriptions,'bi-card-text']] as [$label,$value,$icon])
<div class="col-6 col-xl-3"><div class="card p-3 h-100"><div class="metric-icon mb-2"><i class="bi {{ $icon }}"></i></div><div class="metric">{{ $value }}</div><div class="muted small">{{ $label }}</div></div></div>
@endforeach
</div>
@if($crawl->status==='completed')
<div class="card p-4 mb-4"><h5 class="fw-bold mb-2">Technical SEO summary</h5><div class="row g-3">
@foreach(['missing_h1'=>'Pages missing H1','multiple_h1'=>'Pages with multiple H1','missing_canonical'=>'Missing canonical','noindex_pages'=>'Noindex pages','images_missing_alt'=>'Images missing alt','duplicate_title_groups'=>'Duplicate title groups','duplicate_description_groups'=>'Duplicate description groups','robots_blocked'=>'URLs blocked by robots.txt'] as $key=>$label)
<div class="col-6 col-md-3"><div class="muted small">{{ $label }}</div><div class="fw-bold fs-5">{{ data_get($crawl->results,'summary.'.$key,0) }}</div></div>
@endforeach
</div><div class="muted small mt-3">Crawl limit: {{ data_get($crawl->results,'crawl_limit',25) }} pages. Sitemap files checked: {{ count(data_get($crawl->results,'sitemaps_checked',[])) }}. Only same-host HTML pages are crawled; redirects are reported, not followed.</div></div>
@endif
<div class="card p-3"><h5 class="fw-bold p-2">Crawled pages</h5><div class="table-responsive"><table class="table align-middle"><thead><tr><th>URL</th><th>HTTP</th><th>Title</th><th>Description</th><th>H1</th><th>Issues</th></tr></thead><tbody>
@forelse(data_get($crawl->results,'pages',[]) as $page)
<tr><td class="small text-break" style="min-width:230px"><a href="{{ $page['url'] }}" target="_blank" rel="noopener noreferrer">{{ $page['url'] }}</a></td><td>{{ $page['status'] ?: '—' }}</td><td class="small">{{ $page['title'] ?: 'Missing' }}</td><td class="small">{{ $page['description'] ? 'Present' : 'Missing' }}</td><td>{{ $page['h1_count'] }}</td><td>@forelse($page['issue_codes'] ?? [] as $code)<span class="badge text-bg-warning me-1">{{ str_replace('_',' ',$code) }}</span>@empty<span class="badge text-bg-success">OK</span>@endforelse</td></tr>
@empty<tr><td colspan="6" class="text-center muted py-4">No page results yet.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
