@extends('pdf.layout')
@section('content')
<table class="kv">
    <tr><td class="k">Reference No.</td><td><strong>{{ $invitation->reference_no }}</strong></td></tr>
    <tr><td class="k">Date</td><td>{{ optional($invitation->published_at ?? $invitation->created_at)->format('d M Y') }}</td></tr>
    <tr><td class="k">Game</td><td>{{ $invitation->game->name }}</td></tr>
    <tr><td class="k">Reply required</td><td>{{ $invitation->replyTypeLabel() }}</td></tr>
    <tr><td class="k">Reply deadline</td><td>{{ $invitation->deadline_at->format('d M Y, h:i A') }}</td></tr>
    @if($invitation->parent)<tr><td class="k">Amendment to</td><td>{{ $invitation->parent->reference_no }}</td></tr>@endif
</table>
<h1>Subject: {{ $invitation->subject }}</h1>
<div class="body">{{ $invitation->body }}</div>
<p class="muted" style="margin-top:24px">Institutes must reply through the FBISE Sports Management Portal before the deadline.</p>
@endsection
