@extends('layouts.dashboard')
@section('title', 'Query')
@section('header', $thread->subject)
@section('subheader')
    @if($thread->invitation){{ $thread->invitation->reference_no }} · {{ $thread->invitation->game?->name }}@else General query @endif · {{ $thread->institute->name }}
@endsection
@section('actions')
    @include('partials.status', ['status' => $thread->status])
    <a href="{{ $backRoute }}" class="btn btn-sm btn-outline-secondary">Back</a>
@endsection
@section('content')
<div class="panel">
    <div class="panel-body">
        @foreach ($thread->messages as $msg)
            <div class="thread-msg {{ $msg->user_id === auth()->id() ? 'mine' : '' }}">
                <div class="small fw-semibold">
                    {{ $msg->user?->isAdmin() ? 'FBISE Sports Directorate' : $thread->institute->name }}
                    <span class="fb-date fw-normal">· {{ $msg->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="letter-body">{{ $msg->body }}</div>
            </div>
        @endforeach
    </div>
    @if ($thread->status !== 'closed' || auth()->user()->isAdmin())
        <form method="POST" action="{{ $replyRoute }}" class="border-top p-3">
            @csrf
            <label for="body" class="form-label">Your reply</label>
            <textarea id="body" name="body" rows="3" class="form-control mb-2" required>{{ old('body') }}</textarea>
            @if (auth()->user()->isAdmin())
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="close" value="1" id="close">
                    <label class="form-check-label" for="close">Close this query after replying</label>
                </div>
            @endif
            <button class="btn btn-primary">Send</button>
        </form>
    @else
        <div class="border-top p-3 small text-muted">This query has been closed by FBISE.</div>
    @endif
</div>
@endsection
