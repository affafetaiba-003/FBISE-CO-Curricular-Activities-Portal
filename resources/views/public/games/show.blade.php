@extends('layouts.public')
@section('title', $game->name)
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('games.index') }}">Sports</a> / {{ $game->name }}</div>
        <h1>{{ $game->name }} @if($game->is_running)<span class="fb-running ms-2 align-middle">Running now</span>@endif</h1>
        @if($game->description)<p>{{ $game->description }}</p>@endif
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <dl class="fb-facts">
            <div><dt>Category</dt><dd>{{ $game->categoryLabel() }}</dd></div>
            <div><dt>Open to</dt><dd>{{ $game->genderLabel() }}</dd></div>
            <div><dt>Level</dt><dd>{{ $game->levelLabel() }}</dd></div>
            <div><dt>Age limit</dt><dd>{{ $game->max_age ? $game->max_age.' years' : 'Not specified' }}</dd></div>
            <div><dt>Team size</dt><dd>{{ $game->teamSizeLabel() }}</dd></div>
            @if($game->nomination_deadline)<div><dt>Nominations close</dt><dd>{{ $game->nomination_deadline->format('d M Y') }}@if($game->nominationsOpen())<div class="small fw-normal"><span data-countdown="{{ $game->nomination_deadline->toIso8601String() }}"></span></div>@endif</dd></div>@endif
            @if($game->eventDateRange())<div><dt>Event dates</dt><dd>{{ $game->eventDateRange() }}@if($game->event_venue)<div class="small fw-normal text-muted">{{ $game->event_venue }}</div>@endif</dd></div>@endif
        </dl>
        <div class="row g-5">
            <div class="col-lg-8 fb-prose">
                <h2 class="mt-0">Who can take part</h2>
                <div class="letter-body">{{ $game->eligibility ?: 'Eligibility details will be published by FBISE.' }}</div>
                <h2>Rules &amp; regulations</h2>
                <div class="letter-body">{{ $game->rules ?: 'Rules will be published by FBISE.' }}</div>
                @if($game->rules_document)
                    <a href="{{ asset('storage/'.$game->rules_document) }}" class="btn btn-outline-primary btn-sm mt-3" target="_blank" rel="noopener">Download official rules (PDF)</a>
                @endif
            </div>
            <aside class="col-lg-4">
                <div class="fb-week">
                    <h2>Related notifications</h2>
                    @if($related->isNotEmpty())
                        <ol>
                            @foreach($related as $r)<li><a href="{{ route('news.show', $r) }}">{{ $r->title }}</a><div class="fb-date">{{ optional($r->published_at)->format('d M Y') }}</div></li>@endforeach
                        </ol>
                    @else
                        <p class="small text-muted">No notifications for {{ $game->name }} yet.</p>
                    @endif
                    <a href="{{ route('events.index', ['game' => $game->id]) }}" class="fb-more d-inline-block mt-2">{{ $game->name }} events &amp; trials</a>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
