@extends('layouts.dashboard')
@section('title', 'Player')
@section('header', $player->exists ? 'Edit '.$player->name : 'Add Player')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $player->exists ? route('institute.players.update', $player->id) : route('institute.players.store') }}" class="panel" style="max-width: 880px">
    @csrf @if($player->exists) @method('PUT') @endif
    <div class="panel-body"><div class="row">
        @include('partials.field', ['name' => 'name', 'label' => 'Student name', 'value' => $player->name, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'father_name', 'label' => "Father's name", 'value' => $player->father_name, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'date_of_birth', 'label' => 'Date of birth', 'type' => 'date', 'value' => optional($player->date_of_birth)->format('Y-m-d'), 'required' => true, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'options' => ['male' => 'Male', 'female' => 'Female'], 'value' => $player->gender, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'class', 'label' => 'Class', 'type' => 'select', 'options' => collect(config('portal.level_classes.both'))->mapWithKeys(fn ($c) => [$c => 'Class '.$c])->all(), 'value' => $player->class, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'registration_no', 'label' => 'School registration number', 'value' => $player->registration_no, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'photo', 'label' => 'Photograph (JPG/PNG, max 2 MB)', 'type' => 'file', 'attrs' => 'accept="image/jpeg,image/png"', 'wrap' => 'col-md-6 mb-3', 'help' => $player->photo_path ? 'A photo is already uploaded. Choose a file to replace it.' : null])
    </div>
    <div class="form-check mb-3"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" @checked(old('is_active', $player->is_active ?? true))><label class="form-check-label" for="active">Active (can be nominated)</label></div>
    <p class="small text-muted">Student details are visible only to your institute and authorised FBISE administrators.</p>
    <button class="btn btn-primary">Save Player</button> <a href="{{ route('institute.players.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
