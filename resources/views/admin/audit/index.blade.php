@extends('layouts.dashboard')
@section('title', 'Activity Logs')
@section('header', 'Activity Logs')
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-3"><select name="action" class="form-select form-select-sm" aria-label="Action"><option value="">All actions</option>@foreach($actions as $a)<option value="{{ $a }}" @selected(request('action') === $a)>{{ ucwords(str_replace('_', ' ', $a)) }}</option>@endforeach</select></div>
    <div class="col-md-3"><input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm" aria-label="From"></div>
    <div class="col-md-3"><input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm" aria-label="To"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-sm">
    <thead><tr><th>Date & time</th><th>User</th><th>Action</th><th>Description</th><th>IP</th></tr></thead>
    <tbody>
    @forelse($logs as $log)
        <tr><td class="small text-nowrap">{{ $log->created_at->format('d M Y, h:i:s A') }}</td><td class="small">{{ $log->user?->name ?? 'System' }}</td>
            <td><span class="fb-tag">{{ ucwords(str_replace('_', ' ', $log->action)) }}</span></td><td class="small">{{ $log->description }}</td><td class="small text-muted">{{ $log->ip_address }}</td></tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">No activity recorded.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
