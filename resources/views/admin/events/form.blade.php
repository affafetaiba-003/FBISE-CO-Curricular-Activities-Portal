@extends('layouts.dashboard')
@section('title', 'Event')
@section('header', $event->exists ? 'Edit Event' : 'Add Event or Trial')
@section('content')
<form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="panel">
    @csrf @if($event->exists) @method('PUT') @endif
    <div class="panel-body"><div class="row">
        @include('partials.field', ['name' => 'title', 'label' => 'Title', 'value' => $event->title, 'required' => true, 'wrap' => 'col-md-8 mb-3', 'help' => 'e.g. "Inter-Board Football Trials — Boys U-19"'])
        @include('partials.field', ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => \App\Models\SportEvent::TYPES, 'value' => $event->type, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'game_id', 'label' => 'Sport', 'type' => 'select', 'options' => $games->pluck('name', 'id')->all(), 'value' => $event->game_id, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'region', 'label' => 'Region', 'type' => 'select', 'options' => config('portal.regions'), 'plain' => true, 'value' => $event->region, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'invitation_id', 'label' => 'Linked invitation (optional)', 'type' => 'select', 'options' => $invitations->mapWithKeys(fn ($i) => [$i->id => $i->reference_no.' — '.\Illuminate\Support\Str::limit($i->subject, 40)])->all(), 'value' => $event->invitation_id, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'starts_on', 'label' => 'Start date', 'type' => 'date', 'value' => optional($event->starts_on)->format('Y-m-d'), 'required' => true, 'wrap' => 'col-md-3 mb-3'])
        @include('partials.field', ['name' => 'ends_on', 'label' => 'End date (optional)', 'type' => 'date', 'value' => optional($event->ends_on)->format('Y-m-d'), 'wrap' => 'col-md-3 mb-3'])
        @include('partials.field', ['name' => 'start_time', 'label' => 'Reporting time (optional)', 'value' => $event->start_time, 'wrap' => 'col-md-3 mb-3', 'help' => 'e.g. 8:30 AM'])
        @include('partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => \App\Models\SportEvent::STATUSES, 'value' => $event->status, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
        @include('partials.field', ['name' => 'venue', 'label' => 'Venue', 'value' => $event->venue, 'wrap' => 'col-12 mb-3'])
        @include('partials.field', ['name' => 'description', 'label' => 'Details for students and institutes', 'type' => 'textarea', 'rows' => 4, 'value' => $event->description, 'wrap' => 'col-12 mb-3', 'help' => 'What to bring, eligibility reminders, reporting instructions.'])
    </div>
    <div class="form-check mb-3"><input type="hidden" name="is_published" value="0"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub" @checked(old('is_published', $event->is_published))><label class="form-check-label" for="pub">Show on the public timeline and ticker</label></div>
    <button class="btn btn-primary">Save</button> <a href="{{ route('admin.events.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
