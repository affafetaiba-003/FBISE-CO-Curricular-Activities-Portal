@extends('layouts.dashboard')
@section('title', 'Invitations')
@section('header', 'Invitations')
@section('actions')<a href="{{ route('admin.invitations.create') }}" class="btn btn-sm btn-primary">New Invitation</a>@endsection
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search subject or reference" aria-label="Search"></div>
    <div class="col-md-3"><select name="game_id" class="form-select form-select-sm" aria-label="Game"><option value="">All games</option>@foreach($games as $g)<option value="{{ $g->id }}" @selected(request('game_id') == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><select name="status" class="form-select form-select-sm" aria-label="Status"><option value="">All statuses</option>@foreach(['draft' => 'Draft', 'scheduled' => 'Scheduled', 'published' => 'Published'] as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Reference</th><th>Subject</th><th>Game</th><th>Reply type</th><th>Status</th><th class="text-center">Replies</th><th>Deadline</th><th></th></tr></thead>
    <tbody>
    @forelse($invitations as $inv)
        <tr>
            <td class="text-nowrap"><a href="{{ route('admin.invitations.show', $inv) }}">{{ $inv->reference_no }}</a>@if($inv->isAmendment())<div><span class="fb-tag">Amendment</span></div>@endif</td>
            <td>{{ \Illuminate\Support\Str::limit($inv->subject, 60) }}</td>
            <td>{{ $inv->game->name }}</td>
            <td class="small">{{ $inv->replyTypeLabel() }}</td>
            <td>@include('partials.status', ['status' => $inv->status])</td>
            <td class="text-center">@if($inv->isPublished()){{ $inv->submitted_count }} / {{ $inv->recipients_count }}@else — @endif</td>
            <td class="small text-nowrap">{{ $inv->deadline_at->format('d M Y, h:i A') }}</td>
            <td class="text-end text-nowrap">
                @if($inv->isPublished())<a href="{{ route('admin.invitations.tracking', $inv) }}" class="btn btn-sm btn-outline-primary">Tracking</a>@endif
                <a href="{{ route('admin.invitations.show', $inv) }}" class="btn btn-sm btn-outline-secondary">View</a>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No invitations yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $invitations->links() }}</div>
@endsection
