@extends('layouts.dashboard')
@section('title', 'Album')
@section('header', $album->exists ? 'Edit Album' : 'New Album')
@section('content')
<form method="POST" action="{{ $album->exists ? route('admin.gallery.update', $album) : route('admin.gallery.store') }}" class="panel">
    @csrf @if($album->exists) @method('PUT') @endif
    <div class="panel-body"><div class="row">
        @include('partials.field', ['name' => 'title', 'label' => 'Album title', 'value' => $album->title, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'event_name', 'label' => 'Event', 'value' => $album->event_name, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'game_id', 'label' => 'Game', 'type' => 'select', 'options' => $games->pluck('name', 'id')->all(), 'value' => $album->game_id, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'year', 'label' => 'Year', 'type' => 'number', 'value' => $album->year, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3, 'value' => $album->description, 'wrap' => 'col-12 mb-3'])
    </div>
    <div class="form-check mb-3"><input type="hidden" name="is_published" value="0"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub" @checked(old('is_published', $album->is_published))><label class="form-check-label" for="pub">Published</label></div>
    <button class="btn btn-primary">Save</button></div>
</form>
@endsection
