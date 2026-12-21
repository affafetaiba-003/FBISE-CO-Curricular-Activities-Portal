@extends('layouts.dashboard')
@section('title', 'Tracking '.$invitation->reference_no)
@section('header', 'Invitation Tracking')
@section('subheader', $invitation->reference_no.' · '.$invitation->game->name.' · Deadline '.$invitation->deadline_at->format('d M Y, h:i A'))
@section('actions')
    <form method="POST" action="{{ route('admin.invitations.remind', $invitation) }}" data-confirm="Send a reminder to every institute that has not submitted?">@csrf<button class="btn btn-sm btn-primary">Send Reminder to Non-submitters</button></form>
    <a href="{{ route('admin.invitations.show', $invitation) }}" class="btn btn-sm btn-outline-secondary">Invitation</a>
@endsection
@section('content')
<div class="row g-2 mb-3">
    @foreach(['total' => ['Invited', ''], 'not_seen' => ['Not seen', ''], 'seen' => ['Seen', ''], 'draft' => ['Draft', 'warn'], 'submitted' => ['Submitted', ''], 'overdue' => ['Overdue', 'danger']] as $k => [$label, $cls])
        <div class="col-4 col-md-2"><a href="{{ route('admin.invitations.tracking', [$invitation, 'status' => $k === 'total' ? null : $k]) }}" class="kpi {{ $counts[$k] ? $cls : '' }}"><div class="kpi-value">{{ $counts[$k] }}</div><div class="kpi-label">{{ $label }}</div></a></div>
    @endforeach
</div>
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-4"><select name="status" class="form-select form-select-sm" aria-label="Status"><option value="">All statuses</option>
        @foreach(['not_seen' => 'Not Seen', 'seen' => 'Seen', 'draft' => 'Draft', 'submitted' => 'Submitted', 'overdue' => 'Overdue', 'returned' => 'Returned', 'approved' => 'Approved', 'rejected' => 'Rejected', 'selected' => 'Selected'] as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-4"><select name="region" class="form-select form-select-sm" aria-label="Region"><option value="">All regions</option>@foreach(config('portal.regions') as $r)<option @selected(request('region') === $r)>{{ $r }}</option>@endforeach</select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Institute</th><th>Region</th><th>Received</th><th>Seen</th><th>Reply status</th><th>Submitted</th><th>Deadline</th><th></th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        @php $r = $row['recipient']; $reply = $row['reply']; @endphp
        <tr>
            <td><a href="{{ route('admin.institutes.show', $r->institute) }}">{{ $r->institute->name }}</a></td>
            <td class="small">{{ $r->institute->region }}</td>
            <td class="small">{{ $r->created_at->format('d M Y') }}</td>
            <td class="small">{{ optional($r->seen_at)->format('d M, h:i A') ?? '—' }}</td>
            <td>@include('partials.status', ['status' => $row['status']])</td>
            <td class="small">{{ optional($reply?->submitted_at)->format('d M Y, h:i A') ?? '—' }}</td>
            <td class="small">{{ $r->effectiveDeadline()->format('d M Y, h:i A') }}@if($r->deadline_override)<div><span class="fb-tag">Extended</span></div>@endif</td>
            <td class="text-end">@if($reply && $reply->status !== 'draft')<a href="{{ route('admin.replies.show', $reply) }}" class="btn btn-sm btn-outline-primary">Review</a>@endif</td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No institutes match.</td></tr>
    @endforelse
    </tbody></table></div></div>
@endsection
