@extends('layouts.public')
@section('title', 'Home')
@section('content')
{{-- Hero: plain, typographic, with "this week" beside it --}}
<section class="fb-hero">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-lg-7">
                <span class="fb-kicker">FBISE Sports Directorate</span>
                <h1>Every match, trial and team — <em>in one place.</em></h1>
                <p class="fb-lede">{{ \App\Models\Setting::get('home_welcome', 'Invitations, nominations, trial dates and results for FBISE affiliated schools and colleges, published by the Sports Directorate and answered online by institutes.') }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('events.index') }}" class="btn btn-primary px-4">See upcoming events</a>
                    <a href="{{ route('games.index') }}" class="btn btn-outline-primary px-4">Sports &amp; eligibility</a>
                </div>
                <div class="fb-hero-figures">
                    <div><strong>{{ $stats['games'] }}</strong>sports offered</div>
                    <div><strong>{{ $stats['events'] }}</strong>upcoming events</div>
                    <div><strong>{{ $stats['institutes'] }}</strong>institutes registered</div>
                </div>
            </div>
            <div class="col-lg-4 offset-lg-1">
                <div class="fb-week">
                    <h2>Coming up</h2>
                    @if($upcoming->isNotEmpty())
                        <ol>
                            @foreach($upcoming as $e)
                                <li>
                                    <a href="{{ route('events.index') }}#event-{{ $e->id }}">{{ $e->title }}</a>
                                    <div class="fb-meta mt-1">
                                        <span>{{ $e->dateRange() }}</span>
                                        @if($e->region)<span>{{ $e->region }}</span>@endif
                                        @if($e->isLive())<span class="fb-running">Today</span>@endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                        <a href="{{ route('events.index') }}" class="fb-more d-inline-block mt-2">Full calendar</a>
                    @else
                        <p class="text-muted small mb-0">New trials and tournaments will be listed here as soon as they are announced.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Official notifications --}}
<section class="fb-section fb-reveal">
    <div class="container">
        <div class="fb-head-row">
            <div>
                <span class="fb-kicker">Official</span>
                <h2 class="fb-h2">Notifications &amp; announcements</h2>
            </div>
            <a href="{{ route('notices.index') }}" class="fb-more">All notifications</a>
        </div>
        <ul class="fb-rows">
            @forelse ($announcements as $a)
                <li class="fb-row link">
                    <span class="r-date">{{ optional($a->published_at)->format('d M Y') }}</span>
                    <div class="r-main">
                        <a href="{{ route('news.show', $a) }}" class="r-title">{{ $a->title }}</a>
                        @if($a->summary)<p>{{ \Illuminate\Support\Str::limit($a->summary, 140) }}</p>@endif
                    </div>
                    <span class="r-side d-none d-md-inline">
                        @if($a->attachment_path)<a href="{{ asset('storage/'.$a->attachment_path) }}" target="_blank" rel="noopener">PDF</a>@else<span class="fb-tag muted">{{ $a->categoryLabel() }}</span>@endif
                    </span>
                </li>
            @empty
                <li class="fb-row"><span class="text-muted">No announcements have been published yet.</span></li>
            @endforelse
        </ul>
    </div>
</section>

{{-- Athlete Spotlight --}}
@if($featured)
<section class="fb-section tint fb-reveal">
    <div class="container">
        <div class="fb-head-row">
            <div>
                <span class="fb-kicker gold">Athlete Spotlight</span>
                <h2 class="fb-h2">Stories of effort from our institutions</h2>
            </div>
            <a href="{{ route('spotlight.index') }}" class="fb-more">Meet more athletes</a>
        </div>
        <article class="fb-feature">
            <a href="{{ route('spotlight.show', $featured) }}" class="fb-portrait" aria-hidden="true" tabindex="-1">
                @if($featured->photoUrl())<img src="{{ $featured->photoUrl() }}" alt="" loading="lazy">@else<span class="initials">{{ $featured->initials() }}</span>@endif
            </a>
            <div>
                <span class="fb-tag gold">{{ $featured->categoryLabel() }}</span>
                @if($featured->game)<span class="fb-tag">{{ $featured->game->name }}</span>@endif
                <h3><a href="{{ route('spotlight.show', $featured) }}" class="text-reset text-decoration-none">{{ $featured->name }}</a></h3>
                <div class="fb-meta mb-3"><span>{{ $featured->instituteLabel() }}</span>@if($featured->region)<span>{{ $featured->region }}</span>@endif</div>
                <p class="headline">{{ $featured->headline }}</p>
                @if($featured->stats)
                    <div class="fb-stats">
                        @foreach($featured->stats as $s)<div class="fb-stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>@endforeach
                    </div>
                @endif
                @if($featured->timeline)
                    <ol class="fb-journey mb-3">
                        @foreach(array_slice($featured->timeline, 0, 3) as $t)
                            <li><span class="j-year">{{ $t['year'] }}</span><div class="j-body"><div class="j-title">{{ $t['title'] }}</div>@if(!empty($t['detail']))<div class="j-detail">{{ $t['detail'] }}</div>@endif</div></li>
                        @endforeach
                    </ol>
                @endif
                <a href="{{ route('spotlight.show', $featured) }}" class="fb-more">Read {{ \Illuminate\Support\Str::before($featured->name, ' ') }}'s story</a>
            </div>
        </article>
        @if($athletes->isNotEmpty())
            <div class="fb-athletes mt-5">
                @foreach($athletes as $a)
                    @include('public.spotlight._item', ['athlete' => $a])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endif

{{-- Sports index --}}
<section class="fb-section fb-reveal">
    <div class="container">
        <div class="fb-head-row">
            <div>
                <span class="fb-kicker">Sports</span>
                <h2 class="fb-h2">Find your sport</h2>
                <p class="fb-lede">Age limits, team sizes and rules for every sport the Board organises.</p>
            </div>
            <a href="{{ route('games.index') }}" class="fb-more">All sports</a>
        </div>
        <ul class="fb-rows fb-sports">
            @forelse ($games as $game)
                <li class="fb-row link">
                    <div class="r-main">
                        <a href="{{ route('games.show', $game) }}" class="r-title s-name">{{ $game->name }}</a>
                        <div class="fb-meta mt-1"><span>{{ $game->genderLabel() }}</span><span>{{ $game->level === 'both' ? 'SSC & HSSC' : strtoupper($game->level) }}</span>@if($game->max_age)<span>Age limit {{ $game->max_age }}</span>@endif</div>
                    </div>
                    @if($game->is_running)<span class="fb-running r-side">Running now</span>@endif
                    <span class="r-arrow" aria-hidden="true">→</span>
                </li>
            @empty
                <li class="fb-row text-muted">Sports will be listed here once added by FBISE.</li>
            @endforelse
        </ul>
    </div>
</section>

{{-- News + gallery --}}
<section class="fb-section fb-reveal">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="fb-head-row">
                    <div><span class="fb-kicker">News</span><h2 class="fb-h2">From the field</h2></div>
                    <a href="{{ route('news.index') }}" class="fb-more">All news</a>
                </div>
                <ul class="fb-rows">
                    @forelse ($news as $n)
                        <li class="fb-row link">
                            <span class="r-date">{{ optional($n->published_at)->format('d M') }}</span>
                            <div class="r-main"><a href="{{ route('news.show', $n) }}" class="r-title">{{ $n->title }}</a></div>
                        </li>
                    @empty
                        <li class="fb-row text-muted">No news yet.</li>
                    @endforelse
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="fb-head-row">
                    <div><span class="fb-kicker">Gallery</span><h2 class="fb-h2">Moments</h2></div>
                    <a href="{{ route('gallery.index') }}" class="fb-more">Open gallery</a>
                </div>
                <div class="fb-albums two">
                    @forelse ($albums->take(4) as $album)
                        <a href="{{ route('gallery.show', $album) }}" class="fb-album">
                            <div class="cover">@if ($album->coverUrl())<img src="{{ $album->coverUrl() }}" alt="" loading="lazy">@else{{ $album->year }}@endif</div>
                            <div class="t small">{{ $album->title }}</div>
                        </a>
                    @empty
                        <p class="text-muted small">Photographs from official events will appear here.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- For institutes --}}
<section class="fb-section tint fb-reveal">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="fb-kicker">For schools &amp; colleges</span>
                <h2 class="fb-h2">No more paper letters.</h2>
                <p class="fb-lede mb-0">Receive invitations in your portal inbox, nominate teams from your own player register, and download acknowledgement receipts and selection letters — all tracked against each deadline.</p>
            </div>
            <div class="col-lg-5 text-lg-end">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary px-4">Go to my dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-4 me-1">Institute login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">Register your institute</a>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
