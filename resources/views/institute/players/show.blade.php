@extends('layouts.dashboard')
@section('title', $player->name)
@section('header', $player->name)
@section('actions')
    <a href="{{ route('institute.players.edit', $player->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
    <form method="POST" action="{{ route('institute.players.destroy', $player->id) }}" data-confirm="Remove this player from the register? Past nominations are kept.">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
@endsection
@section('content')
<div class="panel" style="max-width: 760px"><div class="panel-body d-flex gap-4 flex-wrap">
    @if($player->photo_path)<img src="{{ route('files.player-photo', $player) }}" alt="{{ $player->name }}" class="player-photo-lg">@else<div class="player-photo-lg"></div>@endif
    <dl class="detail-list mb-0">
        <dt>Father's name</dt><dd>{{ $player->father_name }}</dd>
        <dt>Date of birth</dt><dd>{{ $player->date_of_birth->format('d M Y') }} (age {{ $player->ageOn(now()) }})</dd>
        <dt>Gender</dt><dd>{{ ucfirst($player->gender) }}</dd>
        <dt>Class</dt><dd>{{ $player->class }}</dd>
        <dt>Registration number</dt><dd>{{ $player->registration_no }}</dd>
        <dt>Status</dt><dd>@include('partials.status', ['status' => $player->is_active ? 'active' : 'inactive'])</dd>
        <dt>Teams</dt><dd>{{ $player->teams->map(fn ($t) => $t->name.' ('.$t->game->name.')')->implode(', ') ?: '—' }}</dd>
    </dl>
</div></div>
@endsection
