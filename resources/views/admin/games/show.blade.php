@extends('layouts.dashboard')
@section('title', $game->name)
@section('header', $game->name)
@section('actions')<a href="{{ route('admin.invitations.create', ['game' => $game->id]) }}" class="btn btn-sm btn-primary">Create invitation</a> <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-outline-primary">Edit game &amp; schedule</a>@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><div class="panel"><div class="panel-body"><dl class="detail-list mb-0">
        <dt>Status</dt><dd>@include('partials.status', ['status' => $game->is_active ? 'active' : 'inactive']) @if($game->is_running)<span class="badge text-bg-success">Running</span>@endif</dd>
        <dt>Category</dt><dd>{{ $game->categoryLabel() }}</dd><dt>Gender</dt><dd>{{ $game->genderLabel() }}</dd>
        <dt>Level</dt><dd>{{ $game->levelLabel() }}</dd><dt>Age limit</dt><dd>{{ $game->max_age ?? 'None' }}</dd>
        <dt>Team size</dt><dd>{{ $game->teamSizeLabel() }}</dd>
        <dt>Nominations close</dt><dd>{{ optional($game->nomination_deadline)->format('d M Y, h:i A') ?? 'Not set' }}</dd>
        <dt>Event dates</dt><dd>{{ $game->eventDateRange() ?? 'Not set' }}@if($game->event_venue)<div class="small text-muted">{{ $game->event_venue }}</div>@endif</dd>
        <dt>Rules document</dt><dd>@if($game->rules_document)<a href="{{ asset('storage/'.$game->rules_document) }}" target="_blank">Download</a>@else — @endif</dd>
    </dl></div></div></div>
    <div class="col-lg-8">
        <div class="panel mb-3"><div class="panel-head">Eligibility</div><div class="panel-body letter-body">{{ $game->eligibility ?: '—' }}</div></div>
        <div class="panel mb-3"><div class="panel-head">Rules</div><div class="panel-body letter-body">{{ $game->rules ?: '—' }}</div></div>
        <div class="panel"><div class="panel-head">Recent invitations</div><ul class="list-group list-group-flush">
            @forelse($invitations as $inv)<li class="list-group-item small"><a href="{{ route('admin.invitations.show', $inv) }}">{{ $inv->reference_no }}</a> — {{ $inv->subject }} @include('partials.status', ['status' => $inv->status])</li>
            @empty<li class="list-group-item small text-muted">None yet.</li>@endforelse
        </ul></div>
    </div>
</div>
@endsection
