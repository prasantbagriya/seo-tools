@extends('layouts.app')
@section('title','Research Report')
@section('content')
<div class="topbar"><div><div class="muted small mb-1">SEO TOOLKIT / REPORT</div><h3 class="fw-bold mb-0">{{ str_replace('_',' ',ucfirst($report->type)) }}</h3><div class="muted mt-1">{{ $report->keyword ?? $report->target }} · {{ $report->created_at->format('d M Y H:i') }}</div></div><a href="{{ route('research.index') }}" class="btn btn-outline-primary">Back to research</a></div>
@if($report->provider_cost !== null)<p class="muted small">Provider cost reported: ${{ number_format((float)$report->provider_cost,4) }} USD</p>@endif
@if($report->type === 'backlinks')
@php($summary = data_get($report->data,'summary.items.0',data_get($report->data,'summary',[])))
<div class="row g-3 mb-4">@foreach(['Backlinks'=>'backlinks','Referring Domains'=>'referring_domains','Referring Pages'=>'referring_pages','Spam Score'=>'backlinks_spam_score'] as $label=>$key)<div class="col-md-3"><div class="card p-3"><div class="muted small">{{ $label }}</div><div class="metric">{{ data_get($summary,$key,'—') }}</div></div></div>@endforeach</div>
@endif
<div class="card p-3"><div class="table-responsive"><table class="table table-sm align-middle"><thead><tr>
@if(in_array($report->type,['keyword_magic','keyword_ideas','competitor_gap']))<th>KEYWORD</th><th>SEARCH VOLUME</th><th>KEYWORD DIFFICULTY</th><th>CPC</th><th>COMPETITION</th>@else<th>REFERRING PAGE</th><th>TARGET URL</th><th>ANCHOR</th><th>LINK TYPE</th><th>DOMAIN RANK</th>@endif
</tr></thead><tbody>
@forelse(data_get($report->data,'items',[]) as $item)<tr>
@if(in_array($report->type,['keyword_magic','keyword_ideas','competitor_gap']))<td>{{ data_get($item,'keyword',data_get($item,'keyword_data.keyword','—')) }}</td><td>{{ data_get($item,'keyword_info.search_volume',data_get($item,'keyword_data.keyword_info.search_volume','—')) }}</td><td>{{ data_get($item,'keyword_properties.keyword_difficulty',data_get($item,'keyword_data.keyword_properties.keyword_difficulty','—')) }}</td><td>{{ data_get($item,'keyword_info.cpc',data_get($item,'keyword_data.keyword_info.cpc','—')) }}</td><td>{{ data_get($item,'keyword_info.competition_level',data_get($item,'keyword_data.keyword_info.competition_level','—')) }}</td>@else<td class="text-break">{{ data_get($item,'domain_from','—') }}</td><td class="text-break">{{ data_get($item,'url_to','—') }}</td><td>{{ data_get($item,'anchor','—') }}</td><td>{{ data_get($item,'dofollow') ? 'Dofollow' : 'Nofollow / Unknown' }}</td><td>{{ data_get($item,'domain_from_rank','—') }}</td>@endif
</tr>@empty<tr><td colspan="5" class="text-center muted py-4">Provider returned no rows for this report.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
