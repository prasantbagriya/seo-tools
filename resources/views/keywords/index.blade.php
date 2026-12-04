@extends('layouts.app')
@section('title', 'Keyword Rank Tracker')
@section('content')
<div class="topbar"><div><div class="muted small mb-1">SEO TOOLKIT / RANK TRACKING</div><h3 class="fw-bold mb-0">Position Tracking</h3><div class="muted mt-1">Track observed Google visibility by keyword and target domain. Live location/device SERP checks are optional; Search Console average positions work without a paid provider.</div></div><a href="{{ route('dashboard') }}" class="btn btn-light border">Dashboard</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<div class="card p-4 mb-4"><h5 class="fw-bold mb-3">Add keyword to tracker</h5>
<form method="POST" action="{{ route('keywords.store') }}" class="row g-3">@csrf
<div class="col-lg-4"><label class="form-label">Keyword</label><input class="form-control" name="keyword" placeholder="best seo tools" value="{{ old('keyword') }}" required></div>
<div class="col-lg-4"><label class="form-label">Your target URL</label><input class="form-control" type="url" name="target_url" placeholder="https://example.com" value="{{ old('target_url') }}" required></div>
<div class="col-lg-2"><label class="form-label">Location</label><select class="form-select h-100" name="location_code"><option value="2356">India</option><option value="2840">United States</option><option value="2826">United Kingdom</option><option value="2276">Germany</option></select></div>
<div class="col-lg-1"><label class="form-label">Language</label><input class="form-control" name="language_code" value="en" maxlength="2" required></div>
<div class="col-lg-1"><label class="form-label">Device</label><select class="form-select" name="device"><option value="desktop">Desktop</option><option value="mobile">Mobile</option></select></div>
<div class="col-12"><button class="btn btn-primary px-4">Add keyword</button></div>
</form><div class="muted small mt-2">Free mode uses imported Google Search Console average positions (not live ranks). Optional DataForSEO credentials enable live location/device-specific SERP checks.</div>
</div>
<div class="card p-3"><div class="d-flex justify-content-between align-items-center p-2"><div><h5 class="fw-bold mb-1">Tracked keywords</h5><div class="muted small">{{ $keywords->total() }} keywords in this workspace</div></div></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr class="muted small"><th>KEYWORD</th><th>TARGET</th><th>LOCATION / DEVICE</th><th>GOOGLE POSITION</th><th>LAST CHECKED</th><th>ACTIONS</th></tr></thead><tbody>
@forelse($keywords as $item)@php($snapshot=$item->latestSnapshot)
<tr><td class="fw-semibold">{{ $item->keyword }}</td><td class="text-break" style="max-width:220px">{{ $item->target_domain }}</td><td>{{ $item->location_name }} · {{ ucfirst($item->device) }}</td><td>@if($snapshot)@if($snapshot->position)<span class="fw-bold text-success">#{{ $snapshot->position }}</span><div class="muted small">{{ $snapshot->provider === "google_search_console_import" ? "GSC average position" : "Live SERP position" }}</div>@else<span class="badge text-bg-light border">Not in top 100</span>@endif @else<span class="muted">Not checked</span>@endif</td><td class="muted small">{{ $snapshot?->checked_at?->diffForHumans() ?? '—' }}</td><td><div class="d-flex gap-2"><form method="POST" action="{{ route('keywords.check',$item) }}">@csrf<button class="btn btn-sm btn-outline-primary">Check rank</button></form><form method="POST" action="{{ route('keywords.destroy',$item) }}" onsubmit="return confirm('Remove this keyword?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light border"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="6" class="text-center muted py-5">No tracked keywords yet. Add one above to get started.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $keywords->links() }}</div></div>
@endsection
