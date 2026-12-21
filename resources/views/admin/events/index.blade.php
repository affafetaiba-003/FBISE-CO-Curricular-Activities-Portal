@extends('layouts.dashboard')
@section('title', 'Events & Trials')
@section('header', 'Events & Trials')
@section('actions')<a href="{{ route('admin.events.create') }}" class="btn btn-sm btn-primary">Add Event</a>@endsection
@section('content')
<p class="text-muted small">Tournaments, regional trials and finals shown on the public <a href="{{ route('events.index') }}" target="_blank">Events &amp; Trials timeline</a> and in the scrolling news ticker.</p>
<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link @if(request('when') !== 'past') active @endif" href="{{ route('admin.events.index') }}">Upcoming</a></li>
    <li class="nav-item"><a class="nav-link @if(request('when') === 'past') active @endif" href="{{ route('admin.events.index', ['when' => 'past']) }}">Past</a></li>
</ul>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Date</th><th>Event</th><th>Type</th><th>Region / venue</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($events as $e)
        <tr>
            <td class="text-nowrap small">{{ $e->dateRange() }}@if($e->start_time)<div class="text-muted">{{ $e->start_time }}</div>@endif</td>
            <td><strong>{{ $e->title }}</strong>@if($e->game)<div class="small text-muted">{{ $e->game->name }}</div>@endif</td>
            <td><span class="fb-tag">{{ $e->typeLabel() }}</span></td>
            <td class="small">{{ $e->region ?? '—' }}@if($e->venue)<div class="text-muted">{{ $e->venue }}</div>@endif</td>
            <td class="small">{{ $e->statusLabel() }}@unless($e->is_published)<div class="text-muted">Hidden</div>@endunless</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.events.edit', $e) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="{{ route('admin.events.destroy', $e) }}" class="d-inline" data-confirm="Remove this event?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No events here.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $events->links() }}</div>
@endsection
