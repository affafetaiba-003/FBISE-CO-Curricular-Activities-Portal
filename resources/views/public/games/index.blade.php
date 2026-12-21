@extends('layouts.public')
@section('title', 'Sports')
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / Sports</div>
        <h1>Sports</h1>
        <p>Every sport organised by the FBISE Sports Directorate, with age limits, team sizes and who can take part. Open a sport for its full rules.</p>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <ul class="fb-rows">
            @forelse ($games as $game)
                <li class="fb-row link">
                    <div class="r-main">
                        <a href="{{ route('games.show', $game) }}" class="r-title s-name">{{ $game->name }}</a>
                        @if($game->is_running)<span class="fb-running ms-2">Running now</span>@endif
                        @if($game->description)<p>{{ $game->description }}</p>@endif
                    </div>
                    <div class="r-side d-none d-md-block text-end" style="min-width: 15rem">
                        <div class="fb-meta justify-content-end">
                            <span>{{ $game->categoryLabel() }}</span><span>{{ $game->genderLabel() }}</span><span>{{ $game->levelLabel() }}</span>
                        </div>
                        <div class="fb-meta justify-content-end mt-1">
                            @if($game->max_age)<span>Age limit {{ $game->max_age }}</span>@endif<span>Team size {{ $game->teamSizeLabel() }}</span>
                        </div>
                    </div>
                    <span class="r-arrow" aria-hidden="true">→</span>
                </li>
            @empty
                <li class="fb-row text-muted">No sports have been published yet.</li>
            @endforelse
        </ul>
    </div>
</section>
@endsection
