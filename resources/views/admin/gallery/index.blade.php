@extends('layouts.dashboard')
@section('title', 'Gallery')
@section('header', 'Gallery Management')
@section('actions')<a href="{{ route('admin.gallery.create') }}" class="btn btn-sm btn-primary">New Album</a>@endsection
@section('content')
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Album</th><th>Event</th><th>Year</th><th>Items</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($albums as $a)
        <tr><td><a href="{{ route('admin.gallery.show', $a) }}" class="fw-semibold">{{ $a->title }}</a></td><td>{{ $a->event_name }}</td><td>{{ $a->year }}</td><td>{{ $a->media_count }}</td>
            <td>@include('partials.status', ['status' => $a->is_published ? 'published' : 'draft'])</td>
            <td class="text-end"><a href="{{ route('admin.gallery.show', $a) }}" class="btn btn-sm btn-outline-primary">Manage</a></td></tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No albums yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $albums->links() }}</div>
@endsection
