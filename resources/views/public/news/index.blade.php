@extends('layouts.public')
@section('title', $title)
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / {{ $title }}</div>
        <h1>{{ $title }}</h1>
        @if($intro)<p>{{ $intro }}</p>@endif
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <ul class="fb-rows">
            @forelse ($items as $item)
                <li class="fb-row link">
                    <span class="r-date">{{ optional($item->published_at)->format('d M Y') }}</span>
                    <div class="r-main">
                        <a href="{{ route('news.show', $item) }}" class="r-title">{{ $item->title }}</a>
                        @if($item->summary)<p>{{ \Illuminate\Support\Str::limit($item->summary, 170) }}</p>@endif
                        <div class="fb-meta mt-1"><span class="fb-tag muted">{{ $item->categoryLabel() }}</span>@if($item->reference_no)<span>Ref: {{ $item->reference_no }}</span>@endif</div>
                    </div>
                    @if($item->attachment_path)<span class="r-side"><a href="{{ asset('storage/'.$item->attachment_path) }}" target="_blank" rel="noopener">PDF</a></span>@endif
                </li>
            @empty
                <li class="fb-row text-muted">Nothing has been published yet.</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $items->links() }}</div>
    </div>
</section>
@endsection
