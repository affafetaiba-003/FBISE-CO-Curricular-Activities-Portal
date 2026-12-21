@extends('layouts.dashboard')
@section('title', 'Team Profile')
@section('header', $team->exists ? 'Edit '.$team->name : 'New Team Profile')
@section('content')
@php $selected = old('player_ids', $team->exists ? $team->players->pluck('id')->all() : []); @endphp
<form method="POST" action="{{ $team->exists ? route('institute.teams.update', $team->id) : route('institute.teams.store') }}" class="panel">
    @csrf @if($team->exists) @method('PUT') @endif
    <div class="panel-body">
        <div class="row">
            @include('partials.field', ['name' => 'game_id', 'label' => 'Game', 'type' => 'select', 'options' => $games->mapWithKeys(fn ($g) => [$g->id => $g->name.' ('.$g->genderLabel().', '.$g->teamSizeLabel().' players)'])->all(), 'value' => $team->game_id, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
            @include('partials.field', ['name' => 'name', 'label' => 'Team name', 'value' => $team->name, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
            @include('partials.field', ['name' => 'coach_name', 'label' => 'Coach name', 'value' => $team->coach_name, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'coach_phone', 'label' => 'Coach phone', 'value' => $team->coach_phone, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'manager_name', 'label' => 'Manager name', 'value' => $team->manager_name, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'manager_phone', 'label' => 'Manager phone', 'value' => $team->manager_phone, 'wrap' => 'col-md-3 mb-3'])
        </div>
        <div class="fw-semibold small mb-2">Players from your register</div>
        <div class="border rounded p-2 mb-3" style="max-height: 340px; overflow-y: auto">
            @forelse($players as $p)
                <div class="form-check"><input class="form-check-input" type="checkbox" name="player_ids[]" value="{{ $p->id }}" id="p{{ $p->id }}" @checked(in_array($p->id, array_map('intval', $selected)))>
                    <label class="form-check-label small" for="p{{ $p->id }}">{{ $p->name }} <span class="text-muted">· Class {{ $p->class }} · {{ ucfirst($p->gender) }} · {{ $p->registration_no }}</span></label></div>
            @empty
                <p class="small text-muted mb-0">Your player register is empty. <a href="{{ route('institute.players.create') }}">Add players first</a>.</p>
            @endforelse
        </div>
        <button class="btn btn-primary">Save Team</button> <a href="{{ route('institute.teams.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
