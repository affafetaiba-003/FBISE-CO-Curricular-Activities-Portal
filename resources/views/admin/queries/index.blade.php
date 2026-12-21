@extends('layouts.dashboard')
@section('title', 'Queries')
@section('header', 'Institute Queries')
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-4"><select name="status" class="form-select form-select-sm" aria-label="Status"><option value="">All</option>@foreach(['open' => 'Open (unanswered)', 'answered' => 'Answered', 'closed' => 'Closed'] as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Subject</th><th>Institute</th><th>Invitation</th><th>Status</th><th>Last message</th><th></th></tr></thead>
    <tbody>
    @forelse($queries as $q)
        <tr>
            <td><a href="{{ route('admin.queries.show', $q) }}" class="fw-semibold">{{ $q->subject }}</a> @if($q->unread_count)<span class="badge text-bg-warning">{{ $q->unread_count }} new</span>@endif</td>
            <td>{{ $q->institute->name }}</td><td class="small">{{ $q->invitation?->reference_no ?? 'General' }}</td>
            <td>@include('partials.status', ['status' => $q->status])</td>
            <td class="small">{{ optional($q->last_message_at)->diffForHumans() }}</td>
            <td class="text-end"><a href="{{ route('admin.queries.show', $q) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No queries.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $queries->links() }}</div>
@endsection
