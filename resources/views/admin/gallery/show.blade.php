@extends('layouts.dashboard')
@section('title', $album->title)
@section('header', $album->title)
@section('subheader', trim($album->event_name.' · '.$album->year, ' ·'))
@section('actions')
    <a href="{{ route('admin.gallery.edit', $album) }}" class="btn btn-sm btn-outline-primary">Edit Album</a>
    <form method="POST" action="{{ route('admin.gallery.destroy', $album) }}" data-confirm="Remove this album and all its photos?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove Album</button></form>
@endsection
@section('content')
<form method="POST" action="{{ route('admin.gallery.upload', $album) }}" enctype="multipart/form-data" class="panel mb-3">
    @csrf
    <div class="panel-head">Add media</div>
    <div class="panel-body row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label small" for="photos">Photos (JPG/PNG, up to 20, max 2 MB each)</label><input id="photos" type="file" name="photos[]" multiple accept="image/*" class="form-control form-control-sm"></div>
        <div class="col-md-4"><label class="form-label small" for="video_url">or YouTube video link</label><input id="video_url" type="url" name="video_url" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=…"></div>
        <div class="col-md-2"><label class="form-label small" for="caption">Caption</label><input id="caption" name="caption" class="form-control form-control-sm"></div>
        <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary">Upload</button></div>
    </div>
    <div class="px-3 pb-3 small text-muted">Photos are resized and compressed automatically. Videos are embedded from YouTube rather than stored on the server.</div>
</form>
<div class="row g-2">
    @forelse($album->media as $m)
        <div class="col-6 col-md-3 col-xl-2">
            <div class="panel p-1">
                @if($m->type === 'image')<img src="{{ asset('storage/'.$m->path) }}" alt="" class="gallery-thumb">
                @else<div class="album-placeholder small">Video</div>@endif
                <div class="small text-truncate px-1">{{ $m->caption ?? ($m->type === 'video' ? $m->video_url : '') }}</div>
                <form method="POST" action="{{ route('admin.gallery.media.destroy', $m) }}" data-confirm="Remove this item?">@csrf @method('DELETE')<button class="btn btn-link btn-sm text-danger p-0 px-1">Remove</button></form>
            </div>
        </div>
    @empty
        <p class="text-muted">No media yet.</p>
    @endforelse
</div>
@endsection
