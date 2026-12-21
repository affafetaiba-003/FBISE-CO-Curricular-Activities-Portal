@extends('layouts.dashboard')
@section('title', 'News item')
@section('header', $item->exists ? 'Edit Item' : 'Add News / Announcement')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.news.update', $item) : route('admin.news.store') }}" class="panel">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="panel-body"><div class="row">
        @include('partials.field', ['name' => 'title', 'label' => 'Title', 'value' => $item->title, 'required' => true, 'wrap' => 'col-md-8 mb-3'])
        @include('partials.field', ['name' => 'category', 'label' => 'Type', 'type' => 'select', 'options' => config('portal.news_categories'), 'value' => $item->category, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'reference_no', 'label' => 'Reference number (optional)', 'value' => $item->reference_no, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'published_at', 'label' => 'Publication date', 'type' => 'datetime-local', 'value' => optional($item->published_at)->format('Y-m-d\TH:i'), 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'game_id', 'label' => 'Related game (optional)', 'type' => 'select', 'options' => $games->pluck('name', 'id')->all(), 'value' => $item->game_id, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'summary', 'label' => 'Short description', 'type' => 'textarea', 'rows' => 2, 'value' => $item->summary, 'wrap' => 'col-12 mb-3'])
        @include('partials.field', ['name' => 'body', 'label' => 'Full text', 'type' => 'textarea', 'rows' => 8, 'value' => $item->body, 'wrap' => 'col-12 mb-3'])
        @include('partials.field', ['name' => 'event_date', 'label' => 'Event date (for sports events)', 'type' => 'date', 'value' => optional($item->event_date)->format('Y-m-d'), 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'venue', 'label' => 'Venue (for sports events)', 'value' => $item->venue, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'attachment', 'label' => 'Official PDF (optional)', 'type' => 'file', 'attrs' => 'accept="application/pdf"', 'wrap' => 'col-md-4 mb-3', 'help' => $item->attachment_name ? 'Current: '.$item->attachment_name : null])
    </div>
    <div class="form-check mb-3"><input type="hidden" name="is_published" value="0"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub" @checked(old('is_published', $item->is_published))><label class="form-check-label" for="pub">Published (visible on the public website)</label></div>
    <button class="btn btn-primary">Save</button> <a href="{{ route('admin.news.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
