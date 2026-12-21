@extends('layouts.public')
@section('title', $album->title)
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('gallery.index') }}">Gallery</a></div>
        <h1>{{ $album->title }}</h1>
        <p>{{ $album->event_name }} @if($album->game) · {{ $album->game->name }} @endif · {{ $album->year }}@if($album->description)<br>{{ $album->description }}@endif</p>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <div class="row g-2">
            @forelse ($album->media->where('type', 'image') as $m)
                <div class="col-6 col-md-4 col-lg-3">
                    <img src="{{ asset('storage/'.$m->path) }}" alt="{{ $m->caption ?? $album->title }}" class="gallery-thumb" loading="lazy"
                         data-lightbox="{{ asset('storage/'.$m->path) }}" data-caption="{{ $m->caption }}" tabindex="0">
                </div>
            @empty
                <p class="text-muted">No photographs in this album yet.</p>
            @endforelse
        </div>
        @php $videos = $album->media->where('type', 'video')->filter(fn ($v) => $v->embedUrl()); @endphp
        @if($videos->isNotEmpty())
            <h2 class="fb-h2 mt-5">Videos</h2>
            <div class="row g-3">
                @foreach($videos as $v)
                    <div class="col-md-6"><div class="ratio ratio-16x9"><iframe src="{{ $v->embedUrl() }}" title="{{ $v->caption ?? 'Video' }}" allowfullscreen loading="lazy"></iframe></div>
                        @if($v->caption)<div class="small text-muted mt-1">{{ $v->caption }}</div>@endif</div>
                @endforeach
            </div>
        @endif
        <a href="{{ route('gallery.index') }}" class="d-inline-block mt-5 fw-semibold text-decoration-none">← All albums</a>
    </div>
</section>

<div class="modal fade" id="lightbox" tabindex="-1" aria-label="Photo viewer" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-body text-center p-2 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2" data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="" alt="" class="img-fluid" style="max-height: 80vh">
                <div class="text-white small mt-2" data-caption></div>
                <div class="d-flex justify-content-between mt-2">
                    <button type="button" class="btn btn-sm btn-light" data-prev>← Previous</button>
                    <button type="button" class="btn btn-sm btn-light" data-next>Next →</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
