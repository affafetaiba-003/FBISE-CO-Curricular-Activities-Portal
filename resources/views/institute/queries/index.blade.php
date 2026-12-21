@extends('layouts.dashboard')
@section('title', 'Queries & Messages')
@section('header', 'Queries & Messages')
@section('subheader', 'Ask the FBISE Sports Directorate anything — about an invitation, eligibility, registration or events.')
@section('actions')<a href="{{ route('institute.queries.new') }}" class="btn btn-sm btn-primary">New Query</a>@endsection
@section('content')
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Subject</th><th>Invitation</th><th>Status</th><th>Last message</th><th></th></tr></thead>
    <tbody>
    @forelse($queries as $q)
        <tr>
            <td><a href="{{ route('institute.queries.show', $q->id) }}" class="fw-semibold">{{ $q->subject }}</a> @if($q->unread_count)<span class="badge text-bg-warning">{{ $q->unread_count }} new</span>@endif</td>
            <td class="small">{{ $q->invitation?->reference_no ?? 'General' }}</td>
            <td>@include('partials.status', ['status' => $q->status])</td>
            <td class="small">{{ optional($q->last_message_at)->format('d M Y, h:i A') }}</td>
            <td class="text-end"><a href="{{ route('institute.queries.show', $q->id) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">No queries yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $queries->links() }}</div>
@endsection
