@extends('layouts.public')
@section('title', 'Gallery')
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / Gallery</div>
        <h1>Gallery</h1>
        <p>Photographs and videos from official FBISE sports events.</p>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <form class="fb-filters" method="GET">
            <div class="f-group">
                <label class="f-label" for="gy">Year</label>
                <select id="gy" name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All years</option>
                    @foreach($years as $y)<option @selected(request('year') == $y)>{{ $y }}</option>@endforeach
                </select>
            </div>
            <div class="f-group">
                <label class="f-label" for="gg">Sport</label>
                <select id="gg" name="game" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All sports</option>
                    @foreach($games as $g)<option value="{{ $g->id }}" @selected(request('game') == $g->id)>{{ $g->name }}</option>@endforeach
                </select>
            </div>
            <noscript><button class="btn btn-sm btn-outline-primary">Filter</button></noscript>
        </form>
        <div class="fb-albums">
            @forelse ($albums as $album)
                <a href="{{ route('gallery.show', $album) }}" class="fb-album">
                    <div class="cover">@if ($album->coverUrl())<img src="{{ $album->coverUrl() }}" alt="" loading="lazy">@else{{ $album->year }}@endif</div>
                    <div class="t">{{ $album->title }}</div>
                    <div class="fb-date">{{ $album->event_name }} · {{ $album->year }}</div>
                </a>
            @empty
                <p class="fb-empty">No albums have been published yet.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $albums->links() }}</div>
    </div>
</section>
@endsection
