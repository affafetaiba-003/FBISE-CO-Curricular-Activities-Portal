@extends('layouts.dashboard')
@section('title', 'Invitations Inbox')
@section('header', 'Invitations Inbox')
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-4"><select name="game_id" class="form-select form-select-sm" aria-label="Game"><option value="">All games</option>@foreach($games as $g)<option value="{{ $g->id }}" @selected(request('game_id') == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><select name="status" class="form-select form-select-sm" aria-label="Status"><option value="">All statuses</option>@foreach(['not_seen' => 'Unread', 'seen' => 'Seen', 'draft' => 'Draft', 'submitted' => 'Submitted', 'returned' => 'Returned', 'approved' => 'Approved', 'rejected' => 'Rejected', 'selected' => 'Selected', 'overdue' => 'Overdue'] as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Received</th><th>Reference</th><th>Subject</th><th>Game</th><th>Deadline</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        @php $inv = $row['recipient']->invitation; $unread = !$row['recipient']->seen_at; @endphp
        <tr class="{{ $unread ? 'fw-semibold' : '' }}">
            <td class="small text-nowrap">{{ optional($inv->published_at)->format('d M Y') }}</td>
            <td class="small text-nowrap">{{ $inv->reference_no }}@if($inv->isAmendment())<div><span class="fb-tag">Amendment</span></div>@endif</td>
            <td><a href="{{ route('institute.invitations.show', $inv) }}">{{ $inv->subject }}</a></td>
            <td>{{ $inv->game->name }}</td>
            <td class="small text-nowrap">{{ $row['recipient']->effectiveDeadline()->format('d M Y, h:i A') }}</td>
            <td>@include('partials.status', ['status' => $row['status']])</td>
            <td class="text-end"><a href="{{ route('institute.invitations.show', $inv) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">No invitations received yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
@endsection
