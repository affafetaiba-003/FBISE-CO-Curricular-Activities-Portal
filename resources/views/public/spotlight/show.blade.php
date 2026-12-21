@extends('layouts.public')
@section('title', $athlete->name)
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('spotlight.index') }}">Athlete Spotlight</a> / {{ $athlete->name }}</div>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <article class="fb-feature">
            <div class="fb-portrait">
                @if($athlete->photoUrl())<img src="{{ $athlete->photoUrl() }}" alt="Photo of {{ $athlete->name }}">@else<span class="initials" aria-hidden="true">{{ $athlete->initials() }}</span>@endif
            </div>
            <div>
                <span class="fb-tag {{ $athlete->category === 'talent' ? 'green' : 'gold' }}">{{ $athlete->categoryLabel() }}</span>
                @if($athlete->game)<a href="{{ route('games.show', $athlete->game) }}" class="fb-tag text-decoration-none">{{ $athlete->game->name }}</a>@endif
                <h1 class="h2 mt-2 mb-1" style="color: var(--fb-navy)">{{ $athlete->name }}</h1>
                <div class="fb-meta mb-3">
                    <span>{{ $athlete->instituteLabel() }}</span>
                    @if($athlete->region)<span>{{ $athlete->region }}</span>@endif
                    @if($athlete->level)<span>{{ strtoupper($athlete->level) }}</span>@endif
                </div>
                <p class="headline">{{ $athlete->headline }}</p>

                @if($athlete->stats)
                    <div class="fb-stats">
                        @foreach($athlete->stats as $s)<div class="fb-stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>@endforeach
                    </div>
                @endif

                @if($athlete->story)<div class="fb-prose letter-body mb-4">{{ $athlete->story }}</div>@endif

                @if($athlete->timeline)
                    <h2 class="h6 text-uppercase text-muted mb-3" style="letter-spacing:.1em">The journey so far</h2>
                    <ol class="fb-journey">
                        @foreach($athlete->timeline as $t)
                            <li><span class="j-year">{{ $t['year'] }}</span><div class="j-body"><div class="j-title">{{ $t['title'] }}</div>@if(!empty($t['detail']))<div class="j-detail">{{ $t['detail'] }}</div>@endif</div></li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </article>

        @if($more->isNotEmpty())
            <h2 class="fb-h2 mt-5 pt-3">More {{ $athlete->game?->name }} athletes</h2>
            <div class="fb-athletes mt-3">
                @foreach($more as $a) @include('public.spotlight._item', ['athlete' => $a]) @endforeach
            </div>
        @endif
        <a href="{{ route('spotlight.index') }}" class="d-inline-block mt-5 fw-semibold text-decoration-none">← All athletes</a>
    </div>
</section>
@endsection
