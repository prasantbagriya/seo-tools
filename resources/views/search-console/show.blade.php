@extends('layouts.app')
@section('title', 'Search Console Import')
@section('content')
<div class="topbar"><div><div class="muted small mb-1">SEO TOOLS / SEARCH CONSOLE</div><h3 class="fw-bold mb-0">Search Console performance</h3><div class="muted mt-1">{{ $import->file_name }} · Imported {{ $import->created_at->format('d M Y, H:i') }}</div></div><a href="{{ route('dashboard') }}" class="btn btn-light border">Back to dashboard</a></div>
<div class="row g-3 mb-4">
@foreach([['Clicks',number_format($import->total_clicks)],['Impressions',number_format($import->total_impressions)],['Average CTR',number_format((float)$import->average_ctr,2).'%'],['Average position',number_format((float)$import->average_position,1)]] as [$label,$value])
<div class="col-md-3"><div class="card p-3 h-100"><div class="muted small">{{ $label }}</div><div class="metric mt-2">{{ $value }}</div></div></div>
@endforeach
</div>
<div class="card p-3"><div class="d-flex justify-content-between align-items-center px-2 py-2"><div><h5 class="fw-bold mb-1">Top search queries</h5><div class="muted small">{{ number_format($import->rows_count) }} imported query rows · sorted by impressions</div></div></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr class="muted small"><th>QUERY</th><th>CLICKS</th><th>IMPRESSIONS</th><th>CTR</th><th>POSITION</th></tr></thead><tbody>
@foreach(collect($import->rows)->sortByDesc('impressions')->take(500) as $row)
<tr><td class="fw-semibold">{{ $row['query'] }}</td><td>{{ number_format($row['clicks']) }}</td><td>{{ number_format($row['impressions']) }}</td><td>{{ number_format($row['ctr'],2) }}%</td><td>{{ number_format($row['position'],1) }}</td></tr>
@endforeach
</tbody></table></div></div>
@endsection
