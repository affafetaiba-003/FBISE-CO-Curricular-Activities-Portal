@extends('layouts.dashboard')
@section('title', 'Spotlight profile')
@section('header', $athlete->exists ? 'Edit Spotlight Profile' : 'Add Spotlight Profile')
@section('content')
@php
    $statsText = collect($athlete->stats ?? [])->map(fn ($s) => $s['label'].' | '.$s['value'])->implode("\n");
    $timelineText = collect($athlete->timeline ?? [])->map(fn ($t) => trim($t['year'].' | '.$t['title'].' | '.($t['detail'] ?? ''), ' |'))->implode("\n");
@endphp
<form method="POST" enctype="multipart/form-data" action="{{ $athlete->exists ? route('admin.athletes.update', $athlete) : route('admin.athletes.store') }}" class="panel">
    @csrf @if($athlete->exists) @method('PUT') @endif
    <div class="panel-body"><div class="row">
        @include('partials.field', ['name' => 'name', 'label' => 'Student name', 'value' => $athlete->name, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'category', 'label' => 'Spotlight type', 'type' => 'select', 'options' => \App\Models\Athlete::CATEGORIES, 'value' => $athlete->category, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
        @include('partials.field', ['name' => 'game_id', 'label' => 'Sport', 'type' => 'select', 'options' => $games->pluck('name', 'id')->all(), 'value' => $athlete->game_id, 'wrap' => 'col-md-3 mb-3'])
        @include('partials.field', ['name' => 'institute_id', 'label' => 'Institute (registered on the portal)', 'type' => 'select', 'options' => $institutes->pluck('name', 'id')->all(), 'value' => $athlete->institute_id, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'institute_name', 'label' => 'Or type the institute name', 'value' => $athlete->institute_name, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'region', 'label' => 'Region', 'type' => 'select', 'options' => config('portal.regions'), 'plain' => true, 'value' => $athlete->region, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'level', 'label' => 'Level', 'type' => 'select', 'options' => ['ssc' => 'SSC', 'hssc' => 'HSSC'], 'value' => $athlete->level, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'value' => $athlete->sort_order ?? 0, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'headline', 'label' => 'Headline (one line)', 'value' => $athlete->headline, 'required' => true, 'wrap' => 'col-12 mb-3', 'help' => 'e.g. "Set a new inter-school 400m record at the regional athletics meet"'])
        @include('partials.field', ['name' => 'story', 'label' => 'Story', 'type' => 'textarea', 'rows' => 6, 'value' => $athlete->story, 'wrap' => 'col-12 mb-3', 'help' => 'Write about effort, training and teamwork. Avoid personal details such as home address, phone or date of birth.'])
        @include('partials.field', ['name' => 'stats_text', 'label' => 'Stat badges (one per line: Label | Value)', 'type' => 'textarea', 'rows' => 4, 'value' => $statsText, 'wrap' => 'col-md-6 mb-3', 'help' => "Example:\nBest time | 49.8 s\nMedals | 3 gold"])
        @include('partials.field', ['name' => 'timeline_text', 'label' => 'Achievement timeline (one per line: Year | Title | Detail)', 'type' => 'textarea', 'rows' => 4, 'value' => $timelineText, 'wrap' => 'col-md-6 mb-3', 'help' => 'Example: 2026 | Regional champion | Won the 400m final'])
        @include('partials.field', ['name' => 'photo', 'label' => 'Photo (optional, JPG/PNG/WebP)', 'type' => 'file', 'attrs' => 'accept="image/jpeg,image/png,image/webp"', 'wrap' => 'col-md-6 mb-3', 'help' => $athlete->photo_path ? 'A photo is already uploaded; choose a file to replace it.' : 'Without a photo, initials are shown.'])
    </div>
    <div class="border rounded p-3 mb-3 bg-light">
        <div class="form-check mb-2"><input type="hidden" name="consent_confirmed" value="0"><input class="form-check-input @error('consent_confirmed') is-invalid @enderror" type="checkbox" name="consent_confirmed" value="1" id="consent" @checked(old('consent_confirmed', $athlete->consent_confirmed))>
            <label class="form-check-label" for="consent"><strong>Written consent received</strong> from the student and parent/guardian (through the institute) to publish this name, story and photo.</label>
            @error('consent_confirmed')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
        <div class="form-check mb-2"><input type="hidden" name="is_featured" value="0"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="feat" @checked(old('is_featured', $athlete->is_featured))><label class="form-check-label" for="feat">Feature on the home page</label></div>
        <div class="form-check"><input type="hidden" name="is_published" value="0"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub" @checked(old('is_published', $athlete->is_published))><label class="form-check-label" for="pub">Published (visible on the public website)</label></div>
    </div>
    <button class="btn btn-primary">Save</button> <a href="{{ route('admin.athletes.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
