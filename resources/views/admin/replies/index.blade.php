@extends('layouts.dashboard')
@section('title', 'Submitted Replies')
@section('header', 'Submitted Replies & Team Selection')
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Institute name" aria-label="Institute"></div>
    <div class="col-md-3"><select name="invitation_id" class="form-select form-select-sm" aria-label="Invitation"><option value="">All invitations</option>@foreach($invitations as $inv)<option value="{{ $inv->id }}" @selected(request('invitation_id') == $inv->id)>{{ $inv->reference_no }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="game_id" class="form-select form-select-sm" aria-label="Game"><option value="">All games</option>@foreach($games as $g)<option value="{{ $g->id }}" @selected(request('game_id') == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="status" class="form-select form-select-sm" aria-label="Status"><option value="">All statuses</option>@foreach(\App\Models\Reply::STATUSES as $k => $v)@if($k !== 'draft')<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endif @endforeach</select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Acknowledgement</th><th>Institute</th><th>Invitation</th><th>Game</th><th>Type</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
    <tbody>
    @forelse($replies as $r)
        <tr>
            <td class="small">{{ $r->acknowledgement_no }}</td>
            <td>{{ $r->institute->name }}<div class="small text-muted">{{ $r->institute->region }}</div></td>
            <td class="small">{{ $r->invitation->reference_no }}</td>
            <td>{{ $r->invitation->game->name }}</td>
            <td class="small">{{ $r->invitation->replyTypeLabel() }}</td>
            <td>@include('partials.status', ['status' => $r->status])</td>
            <td class="small">{{ optional($r->submitted_at)->format('d M Y, h:i A') }}</td>
            <td class="text-end"><a href="{{ route('admin.replies.show', $r) }}" class="btn btn-sm btn-outline-primary">Review</a></td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No submitted replies.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $replies->links() }}</div>
@endsection
