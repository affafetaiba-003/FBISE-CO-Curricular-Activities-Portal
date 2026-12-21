@extends('layouts.dashboard')
@section('title', $invitation->reference_no)
@section('header', $invitation->subject)
@section('subheader', $invitation->reference_no.' · '.$invitation->game->name.' · Published '.optional($invitation->published_at)->format('d M Y'))
@section('actions')
    @include('partials.status', ['status' => $status])
@endsection
@section('content')
<div class="row g-3">
    <div class="col-xl-8">
        @if($invitation->parent)<div class="alert alert-info small">This is an amendment to <a href="{{ route('institute.invitations.show', $invitation->parent) }}">{{ $invitation->parent->reference_no }}</a>.</div>@endif
        @if($invitation->amendments->isNotEmpty())<div class="alert alert-warning small">This invitation has been amended: @foreach($invitation->amendments as $a)<a href="{{ route('institute.invitations.show', $a) }}">{{ $a->reference_no }}</a>@if(!$loop->last), @endif @endforeach</div>@endif
        <div class="panel mb-3">
            <div class="panel-head">Invitation letter <a href="{{ route('institute.replies.show', $invitation) }}" class="btn btn-sm btn-primary">{{ $reply && $reply->status !== 'draft' ? 'View / Edit My Reply' : 'Respond Now' }}</a></div>
            <div class="panel-body letter-body">{{ $invitation->body }}</div>
        </div>
        <div class="panel">
            <div class="panel-head">Questions about this invitation <a href="{{ route('institute.queries.create', $invitation) }}" class="btn btn-sm btn-outline-primary">Ask FBISE</a></div>
            <ul class="list-group list-group-flush small">
                @forelse($queries as $q)<li class="list-group-item d-flex justify-content-between"><a href="{{ route('institute.queries.show', $q->id) }}">{{ $q->subject }}</a> @include('partials.status', ['status' => $q->status])</li>
                @empty<li class="list-group-item text-muted">No questions yet.</li>@endforelse
            </ul>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel mb-3"><div class="panel-body"><dl class="detail-list mb-0">
            <dt>Game</dt><dd><a href="{{ route('games.show', $invitation->game) }}" target="_blank">{{ $invitation->game->name }}</a></dd>
            <dt>Reply required</dt><dd>{{ $invitation->replyTypeLabel() }}</dd>
            <dt>Deadline</dt><dd>{{ $recipient->effectiveDeadline()->format('d M Y, h:i A') }}@if($recipient->deadline_override) <span class="fb-tag">Extended</span>@endif
                <br><span class="small" data-countdown="{{ $recipient->effectiveDeadline()->toIso8601String() }}"></span></dd>
            <dt>Age limit</dt><dd>{{ $invitation->game->max_age ? $invitation->game->max_age.' years on '.$invitation->eligibilityCutoff()->format('d M Y') : 'None' }}</dd>
            @if($invitation->reply_type === 'nomination')<dt>Team size</dt><dd>{{ $invitation->game->teamSizeLabel() }} player(s)</dd>@endif
            @if($reply?->acknowledgement_no)<dt>Acknowledgement</dt><dd>{{ $reply->acknowledgement_no }}<br><a href="{{ route('institute.replies.acknowledgement', $invitation) }}" class="small">Download receipt (PDF)</a></dd>@endif
        </dl></div></div>
        <div class="panel"><div class="panel-head">Documents</div><ul class="list-group list-group-flush small">
            @if($invitation->letter_path)<li class="list-group-item"><a href="{{ route('files.letter', $invitation) }}">Official letter: {{ $invitation->letter_name }}</a></li>@endif
            @foreach($invitation->attachments as $att)<li class="list-group-item"><a href="{{ route('files.attachment', $att) }}">{{ $att->original_name }}</a></li>@endforeach
            @if($invitation->game->rules_document)<li class="list-group-item"><a href="{{ asset('storage/'.$invitation->game->rules_document) }}" target="_blank">Game rules (PDF)</a></li>@endif
            @if(!$invitation->letter_path && $invitation->attachments->isEmpty() && !$invitation->game->rules_document)<li class="list-group-item text-muted">No documents attached.</li>@endif
        </ul></div>
    </div>
</div>
@endsection
