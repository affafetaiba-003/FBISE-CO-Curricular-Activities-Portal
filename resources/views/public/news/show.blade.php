@extends('layouts.public')
@section('title', $item->title)
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('news.index') }}">News</a></div>
        <h1 style="max-width: 30ch">{{ $item->title }}</h1>
        <div class="fb-meta mt-2">
            <span class="fb-tag muted">{{ $item->categoryLabel() }}</span>
            <span>Published {{ optional($item->published_at)->format('d M Y') }}</span>
            @if($item->reference_no)<span>Ref: {{ $item->reference_no }}</span>@endif
        </div>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <div class="fb-prose">
            @if($item->category === 'event')
                <dl class="fb-facts mt-0">
                    @if($item->game)<div><dt>Sport</dt><dd>{{ $item->game->name }}</dd></div>@endif
                    <div><dt>Date</dt><dd>{{ optional($item->event_date)->format('d M Y') ?? 'To be announced' }}</dd></div>
                    @if($item->venue)<div><dt>Venue</dt><dd>{{ $item->venue }}</dd></div>@endif
                </dl>
            @endif
            @if($item->summary)<p class="lead" style="font-size: 1.1rem">{{ $item->summary }}</p>@endif
            <div class="letter-body">{{ $item->body }}</div>
            @if($item->attachment_path)
                <a href="{{ asset('storage/'.$item->attachment_path) }}" class="btn btn-outline-primary mt-4" target="_blank" rel="noopener">Download {{ $item->attachment_name ?? 'document' }}</a>
            @endif
            <div class="mt-5"><a href="{{ url()->previous() === url()->current() ? route('news.index') : url()->previous() }}" class="fw-semibold text-decoration-none">← Back</a></div>
        </div>
    </div>
</section>
@endsection
