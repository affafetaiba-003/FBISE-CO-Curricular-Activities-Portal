@extends('layouts.dashboard')
@section('title', 'Contact Messages')
@section('header', 'Contact Messages')
@section('content')
@forelse($messages as $m)
    <div class="panel mb-2 {{ $m->read_at ? '' : 'border-warning' }}">
        <div class="panel-head">{{ $m->subject }} <span class="small fw-normal">{{ $m->name }} · {{ $m->email }} @if($m->phone) · {{ $m->phone }} @endif · {{ $m->created_at->format('d M Y, h:i A') }}</span></div>
        <div class="panel-body letter-body">{{ $m->message }}</div>
        @unless($m->read_at)<form method="POST" action="{{ route('admin.contact-messages.read', $m) }}" class="px-3 pb-3">@csrf<button class="btn btn-sm btn-outline-primary">Mark as read</button></form>@endunless
    </div>
@empty
    <div class="panel panel-body text-muted">No messages.</div>
@endforelse
<div class="mt-3">{{ $messages->links() }}</div>
@endsection
