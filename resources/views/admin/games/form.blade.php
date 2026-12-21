@extends('layouts.dashboard')
@section('title', $game->exists ? 'Edit Game' : 'Add Game')
@section('header', $game->exists ? 'Edit '.$game->name : 'Add Game')
@section('content')
<form method="POST" action="{{ $game->exists ? route('admin.games.update', $game) : route('admin.games.store') }}" enctype="multipart/form-data" class="panel">
    @csrf @if($game->exists) @method('PUT') @endif
    <div class="panel-body">
        <div class="row">
            @include('partials.field', ['name' => 'name', 'label' => 'Game name', 'value' => $game->name, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
            @include('partials.field', ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => config('portal.game_categories'), 'value' => $game->category, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'options' => config('portal.game_genders'), 'value' => $game->gender, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'level', 'label' => 'Educational level', 'type' => 'select', 'options' => config('portal.game_levels'), 'value' => $game->level, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'max_age', 'label' => 'Age limit (years)', 'type' => 'number', 'value' => $game->max_age, 'wrap' => 'col-md-3 mb-3', 'help' => 'Maximum age on the eligibility cut-off date. Leave empty for no limit.'])
            @include('partials.field', ['name' => 'min_team_size', 'label' => 'Minimum team size', 'type' => 'number', 'value' => $game->min_team_size, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'max_team_size', 'label' => 'Maximum team size', 'type' => 'number', 'value' => $game->max_team_size, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'description', 'label' => 'Brief description', 'type' => 'textarea', 'rows' => 2, 'value' => $game->description, 'wrap' => 'col-12 mb-3'])
            @include('partials.field', ['name' => 'eligibility', 'label' => 'Eligibility requirements', 'type' => 'textarea', 'rows' => 4, 'value' => $game->eligibility, 'wrap' => 'col-md-6 mb-3'])
            @include('partials.field', ['name' => 'rules', 'label' => 'Rules and regulations', 'type' => 'textarea', 'rows' => 4, 'value' => $game->rules, 'wrap' => 'col-md-6 mb-3'])
            @include('partials.field', ['name' => 'rules_document', 'label' => 'Official rules document (PDF)', 'type' => 'file', 'wrap' => 'col-md-6 mb-3', 'attrs' => 'accept="application/pdf"', 'help' => $game->rules_document ? 'A document is already attached. Upload to replace it.' : null])
        </div>
        <div class="form-check mb-2"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $game->is_active))><label class="form-check-label" for="is_active">Active (shown publicly and available for invitations)</label></div>
        <div class="form-check mb-3"><input type="hidden" name="is_running" value="0"><input class="form-check-input" type="checkbox" name="is_running" value="1" id="is_running" @checked(old('is_running', $game->is_running))><label class="form-check-label" for="is_running">Currently running</label></div>
        <p class="small text-muted">Age limit, gender, level and team size are used to validate institute nominations automatically.</p>
        <button class="btn btn-primary">Save Game</button>
        <a href="{{ route('admin.games.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
