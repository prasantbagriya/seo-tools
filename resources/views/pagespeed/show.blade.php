@extends('layouts.app')
@section('title','PageSpeed report')
@section('content')
<div class="topbar"><div><a href="{{ route('dashboard') }}" class="text-decoration-none muted small"><i class="bi bi-arrow-left"></i> Dashboard</a><h3 class="fw-bold mt-2 mb-1">PageSpeed Insights</h3><div class="muted">{{ $report->url }} · {{ ucfirst($report->strategy) }}</div></div><span class="badge text-bg-light border">Google Lighthouse</span></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="row g-3 mb-4">
@foreach([['Performance',$report->performance],['Accessibility',$report->accessibility],['Best practices',$report->best_practices],['SEO',$report->seo]] as [$label,$score])
<div class="col-6 col-xl-3"><div class="card p-4 text-center h-100"><div class="score-ring mx-auto">{{ $score ?? '—' }}</div><div class="fw-semibold mt-3">{{ $label }}</div></div></div>
@endforeach
</div>
<div class="card p-4 mb-4"><h5 class="fw-bold mb-3">Lab metrics</h5><div class="row g-3">
@foreach(['first_contentful_paint'=>'First Contentful Paint','largest_contentful_paint'=>'Largest Contentful Paint','cumulative_layout_shift'=>'Cumulative Layout Shift','speed_index'=>'Speed Index','total_blocking_time'=>'Total Blocking Time','time_to_interactive'=>'Time to Interactive'] as $key=>$label)
<div class="col-6 col-md-4"><div class="muted small">{{ $label }}</div><div class="fw-semibold">{{ data_get($report->metrics,$key) ?: '—' }}</div></div>
@endforeach
</div></div>
<div class="card p-4"><h5 class="fw-bold mb-2">Field data</h5><div class="muted small mb-3">Chrome UX Report field data is shown when Google has sufficient real-user data for this URL or origin.</div>
@if(count($report->field_data ?? []))
@foreach($report->field_data as $metric=>$value)<div class="border-bottom py-2"><div class="fw-semibold">{{ str_replace('_',' ',$metric) }}</div><div class="muted small">{{ data_get($value,'percentile','—') }} · {{ data_get($value,'category','') }}</div></div>@endforeach
@else<div class="muted">No field data was returned for this URL or origin.</div>@endif
</div>
@endsection
