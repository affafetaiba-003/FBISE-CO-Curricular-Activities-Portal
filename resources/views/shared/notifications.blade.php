@extends('layouts.dashboard')
@section('title', 'Notifications')
@section('header', 'Notifications')
@section('actions')
    <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="btn btn-sm btn-outline-primary">Mark all as read</button></form>
@endsection
@section('content')
<div class="panel">
    <ul class="list-group list-group-flush">
        @forelse ($notifications as $n)
            <li class="list-group-item d-flex justify-content-between align-items-start gap-3 {{ $n->read_at ? '' : 'bg-light' }}">
                <div>
                    @if(!$n->read_at)<span class="badge text-bg-warning me-1">New</span>@endif
                    <a href="{{ route('notifications.open', $n->id) }}" class="fw-semibold">{{ $n->data['title'] ?? 'Notification' }}</a>
                    <div class="small text-muted">{{ $n->data['message'] ?? '' }}</div>
                </div>
                <span class="fb-date text-nowrap">{{ $n->created_at->diffForHumans() }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted text-center py-4">You have no notifications.</li>
        @endforelse
    </ul>
</div>
<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
