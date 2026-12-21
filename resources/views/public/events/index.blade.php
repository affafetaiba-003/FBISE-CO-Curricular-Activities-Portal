@extends('layouts.public')
@section('title', 'Events & Trials')
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / Events &amp; Trials</div>
        <h1>Events &amp; Trials</h1>
        <p>Inter-board tournaments, regional trials and finals. Filter by sport or region to find what's on near you. Your school or college must nominate you before you can take part.</p>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <form method="GET" class="fb-filters" data-event-filters data-game="{{ request('game') }}" data-region="{{ request('region') }}" data-type="{{ request('type') }}">
            <div class="f-group">
                <a href="{{ route('events.index', request()->except('when')) }}" class="fb-chip @if($when === 'upcoming') active @endif">Upcoming</a>
                <a href="{{ route('events.index', array_merge(request()->except('when'), ['when' => 'past'])) }}" class="fb-chip @if($when === 'past') active @endif">Past</a>
            </div>
            @if($when === 'past')<input type="hidden" name="when" value="past">@endif
            <div class="f-group">
                <span class="f-label">Type</span>
                <button type="button" class="fb-chip" data-filter="type" data-value="" aria-pressed="{{ request('type') ? 'false' : 'true' }}">All</button>
                @foreach(\App\Models\SportEvent::TYPES as $k => $v)
                    <button type="button" class="fb-chip" data-filter="type" data-value="{{ $k }}" aria-pressed="{{ request('type') === $k ? 'true' : 'false' }}">{{ $v }}s</button>
                @endforeach
            </div>
            <div class="f-group">
                <label class="f-label" for="eg">Sport</label>
                <select id="eg" name="game" class="form-select form-select-sm" data-filter="game">
                    <option value="">All sports</option>
                    @foreach($games as $g)<option value="{{ $g->id }}" @selected(request('game') == $g->id)>{{ $g->name }}</option>@endforeach
                </select>
            </div>
            <div class="f-group">
                <label class="f-label" for="er">Region</label>
                <select id="er" name="region" class="form-select form-select-sm" data-filter="region">
                    <option value="">All regions</option>
                    @foreach($regions as $r)<option @selected(request('region') === $r)>{{ $r }}</option>@endforeach
                </select>
            </div>
            <button class="btn btn-sm btn-outline-primary" data-filter-submit>Apply</button>
            <span class="ms-auto small text-muted" data-events-count>{{ $events->count() === 1 ? '1 event' : $events->count().' events' }}</span>
        </form>

        <div class="fb-legend mb-4"><span>Tournament / camp</span><span class="lg-trial">Regional trial</span><span class="lg-final">Final</span></div>

        @foreach($months as $month => $list)
            <h2 class="fb-month" data-month>{{ $month }}</h2>
            <ol class="fb-timeline">
                @foreach($list as $e)
                    <li id="event-{{ $e->id }}" class="fb-event {{ $e->type }} @if($e->isLive()) live @endif @if(in_array($e->status, ['cancelled', 'postponed'])) muted @endif"
                        data-event data-game="{{ $e->game_id }}" data-region="{{ $e->region }}" data-type="{{ $e->type }}">
                        <div class="e-date"><span class="e-day">{{ $e->starts_on->format('d') }}</span><span class="e-mon">{{ $e->starts_on->format('M') }}</span></div>
                        <div class="e-body">
                            <div>
                                <span class="fb-tag {{ $e->type === 'trial' ? 'green' : ($e->type === 'final' ? 'gold' : '') }}">{{ $e->typeLabel() }}</span>
                                @if($e->isLive())<span class="fb-running ms-1">Happening today</span>@endif
                                @if($e->status !== 'scheduled')<span class="fb-tag muted ms-1">{{ $e->statusLabel() }}</span>@endif
                            </div>
                            <h3>{{ $e->title }}</h3>
                            <div class="fb-meta">
                                <span>{{ $e->dateRange() }}@if($e->start_time), reporting {{ $e->start_time }}@endif</span>
                                @if($e->game)<span>{{ $e->game->name }}</span>@endif
                                @if($e->region)<span>{{ $e->region }}</span>@endif
                                @if($e->venue)<span>{{ $e->venue }}</span>@endif
                            </div>
                            @if($e->description)<p>{{ $e->description }}</p>@endif
                            @if($e->game)<a href="{{ route('games.show', $e->game) }}" class="small fw-semibold text-decoration-none d-inline-block mt-2">Eligibility &amp; rules for {{ $e->game->name }} →</a>@endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endforeach

        <p class="fb-empty" data-events-empty @if($events->isNotEmpty()) hidden @endif>
            {{ $when === 'past' ? 'No past events match these filters.' : 'Nothing scheduled for this selection yet — new trials are added as soon as the Directorate confirms dates.' }}
        </p>
    </div>
</section>
@endsection
