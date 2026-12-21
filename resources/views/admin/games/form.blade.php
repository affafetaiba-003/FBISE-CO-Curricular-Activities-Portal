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
        <h2 class="h6 mt-2 mb-1" style="color: var(--fb-ink)">Schedule &amp; deadlines</h2>
        <p class="small text-muted mb-3">The event dates are published on the <a href="{{ route('events.index') }}" target="_blank">Events &amp; Trials</a> timeline and in the news ticker. New invitations created for this game start with this nomination deadline.</p>
        <div class="row">
            @include('partials.field', ['name' => 'nomination_deadline', 'label' => 'Nominations close (date & time)', 'type' => 'datetime-local', 'value' => optional($game->nomination_deadline)->format('Y-m-d\TH:i'), 'wrap' => 'col-md-4 mb-3', 'help' => 'Last date for institutes to send their teams.'])
            @include('partials.field', ['name' => 'event_starts_on', 'label' => 'Event start date', 'type' => 'date', 'value' => optional($game->event_starts_on)->format('Y-m-d'), 'wrap' => 'col-md-4 mb-3'])
            @include('partials.field', ['name' => 'event_ends_on', 'label' => 'Event end date', 'type' => 'date', 'value' => optional($game->event_ends_on)->format('Y-m-d'), 'wrap' => 'col-md-4 mb-3', 'help' => 'Leave empty for a one-day event.'])
            @include('partials.field', ['name' => 'event_title', 'label' => 'Event title (optional)', 'value' => $game->event_title, 'wrap' => 'col-md-4 mb-3', 'help' => 'Default: "'.($game->name ?: 'Game').' Championship <year>"'])
            @include('partials.field', ['name' => 'event_venue', 'label' => 'Venue', 'value' => $game->event_venue, 'wrap' => 'col-md-4 mb-3'])
            @include('partials.field', ['name' => 'event_region', 'label' => 'Region', 'type' => 'select', 'options' => config('portal.regions'), 'plain' => true, 'value' => $game->event_region, 'wrap' => 'col-md-4 mb-3'])
        </div>
        @if($game->exists && $game->nomination_deadline)
            <p class="small mb-3">Nominations: <span data-countdown="{{ $game->nomination_deadline->toIso8601String() }}"></span></p>
        @endif

        <div class="form-check mb-2"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $game->is_active))><label class="form-check-label" for="is_active">Active (shown publicly and available for invitations)</label></div>
        <div class="form-check mb-3"><input type="hidden" name="is_running" value="0"><input class="form-check-input" type="checkbox" name="is_running" value="1" id="is_running" @checked(old('is_running', $game->is_running))><label class="form-check-label" for="is_running">Currently running</label></div>
        <p class="small text-muted">Age limit, gender, level and team size are used to validate institute nominations automatically.</p>
        <button class="btn btn-primary">Save Game</button>
        <a href="{{ route('admin.games.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>

@if($game->exists)
<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-head">Invitations &amp; reply deadlines
                <a href="{{ route('admin.invitations.create', ['game' => $game->id]) }}" class="btn btn-sm btn-primary">Create invitation</a></div>
            <div class="table-responsive"><table class="table table-fb mb-0">
                <thead><tr><th>Reference</th><th>Deadline</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($invitations as $inv)
                    <tr>
                        <td class="small"><a href="{{ route('admin.invitations.show', $inv) }}">{{ $inv->reference_no ?? 'Draft' }}</a></td>
                        <td class="small">{{ optional($inv->deadline_at)->format('d M Y, h:i A') ?? '—' }}
                            @if($inv->deadline_at && $inv->status === 'published')<div><span data-countdown="{{ $inv->deadline_at->toIso8601String() }}"></span></div>@endif</td>
                        <td>@include('partials.status', ['status' => $inv->status])</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="small text-muted">No invitations yet. Use "Create invitation" to send one with the deadline above.</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="panel-body small text-muted pt-2">To move a deadline after publishing, open the invitation and use <strong>Extend deadline</strong>, so institutes are notified.</div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-head">Events &amp; trials for {{ $game->name }}
                <a href="{{ route('admin.events.create', ['game' => $game->id]) }}" class="btn btn-sm btn-outline-primary">Add trial / other event</a></div>
            <div class="table-responsive"><table class="table table-fb mb-0">
                <thead><tr><th>Date</th><th>Event</th><th></th></tr></thead>
                <tbody>
                @forelse($events as $e)
                    <tr>
                        <td class="small text-nowrap">{{ $e->dateRange() }}</td>
                        <td class="small">{{ $e->title }} <span class="fb-tag">{{ $e->typeLabel() }}</span>
                            @if($e->id === $game->season_event_id)<span class="fb-tag green">From this page</span>@endif
                            @unless($e->is_published)<span class="text-muted">(hidden)</span>@endunless</td>
                        <td class="text-end"><a href="{{ route('admin.events.edit', $e) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="small text-muted">No events yet. Fill in the event dates above, or add trials separately.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
</div>
@endif
@endsection
