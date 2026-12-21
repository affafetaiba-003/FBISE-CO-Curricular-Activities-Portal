@extends('layouts.dashboard')
@section('title', 'Reports')
@section('header', 'Reports & Exports')
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-3"><label class="form-label small" for="type">Report</label><select id="type" name="type" class="form-select form-select-sm" required><option value="">— Choose a report —</option>@foreach($types as $k => $v)<option value="{{ $k }}" @selected($type === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label small" for="game_id">Game</label><select id="game_id" name="game_id" class="form-select form-select-sm"><option value="">All</option>@foreach($games as $g)<option value="{{ $g->id }}" @selected(request('game_id') == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label small" for="region">Region</label><select id="region" name="region" class="form-select form-select-sm"><option value="">All</option>@foreach(config('portal.regions') as $r)<option @selected(request('region') === $r)>{{ $r }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label small" for="from">Submitted from</label><input id="from" type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm"></div>
    <div class="col-md-2"><label class="form-label small" for="to">to</label><input id="to" type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm"></div>
    <div class="col-md-1 d-grid align-self-end"><button class="btn btn-sm btn-primary" data-no-loading="1">Show</button></div>
</form>
@if($report)
    <div class="panel">
        <div class="panel-head">{{ $types[$type] }} <span class="fw-normal small">{{ count($report['rows']) }} row(s)
            · <a href="{{ route('admin.reports.export', request()->query() + ['format' => 'xlsx']) }}">Excel</a>
            · <a href="{{ route('admin.reports.export', request()->query() + ['format' => 'pdf']) }}">PDF</a></span></div>
        <div class="table-responsive"><table class="table table-fb table-sm table-hover">
            <thead><tr>@foreach($report['headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse($report['rows'] as $row)<tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
            @empty<tr><td colspan="{{ count($report['headers']) }}" class="text-center text-muted py-4">No records for these filters.</td></tr>@endforelse
            </tbody></table></div>
    </div>
@else
    <div class="panel panel-body text-muted">Choose a report and press Show. Every report can be exported to Excel or PDF.</div>
@endif
@endsection
