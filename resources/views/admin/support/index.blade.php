@extends('layouts.dashboard')
@section('title', 'Support Chat')
@section('header', 'Support Chat')
@section('content')
<p class="text-muted small">Conversations started from the chat button on the public website. Replies you send here appear in the visitor's chat window within a few seconds.</p>
<ul class="nav nav-tabs mb-3">
    @foreach(['open' => 'Open', 'closed' => 'Closed', 'all' => 'All'] as $k => $v)
        <li class="nav-item"><a class="nav-link @if($status === $k) active @endif" href="{{ route('admin.support.index', ['status' => $k]) }}">{{ $v }}</a></li>
    @endforeach
</ul>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Visitor</th><th>Type</th><th>Last message</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($chats as $c)
        <tr>
            <td><strong>{{ $c->name }}</strong> @if($c->unread_count)<span class="badge rounded-pill text-bg-warning ms-1">{{ $c->unread_count }} new</span>@endif
                @if($c->email)<div class="small text-muted">{{ $c->email }}</div>@endif</td>
            <td class="small">{{ $c->visitorTypeLabel() }}</td>
            <td class="small">{{ optional($c->last_message_at)->diffForHumans() }}</td>
            <td class="small">{{ ucfirst($c->status) }}</td>
            <td class="text-end"><a href="{{ route('admin.support.show', $c) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">No conversations here.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $chats->links() }}</div>
@endsection
