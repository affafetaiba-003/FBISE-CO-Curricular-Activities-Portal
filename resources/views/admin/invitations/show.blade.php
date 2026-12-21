@extends('layouts.dashboard')
@section('title', $invitation->reference_no)
@section('header', $invitation->reference_no)
@section('subheader', $invitation->subject)
@section('actions')
    <a href="{{ route('admin.invitations.pdf', $invitation) }}" class="btn btn-sm btn-outline-primary">Download PDF</a>
    @if($invitation->isPublished())
        <a href="{{ route('admin.invitations.tracking', $invitation) }}" class="btn btn-sm btn-primary">Tracking</a>
        <a href="{{ route('admin.replies.index', ['invitation_id' => $invitation->id]) }}" class="btn btn-sm btn-outline-primary">Replies</a>
        <a href="{{ route('admin.invitations.selections', $invitation) }}" class="btn btn-sm btn-outline-primary">Selections</a>
        <a href="{{ route('admin.invitations.create', ['amend' => $invitation->id]) }}" class="btn btn-sm btn-outline-secondary">Issue Amendment</a>
    @else
        <a href="{{ route('admin.invitations.edit', $invitation) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        <form method="POST" action="{{ route('admin.invitations.publish', $invitation) }}" data-confirm="Publish to {{ $recipientCount }} institute(s) now?">@csrf<button class="btn btn-sm btn-primary">Publish Now</button></form>
        <form method="POST" action="{{ route('admin.invitations.destroy', $invitation) }}" data-confirm="Delete this draft?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
    @endif
@endsection
@section('content')
<div class="row g-3">
    <div class="col-xl-8">
        <div class="panel mb-3">
            <div class="panel-head">Invitation letter @include('partials.status', ['status' => $invitation->status])</div>
            <div class="panel-body">
                @if($invitation->parent)<div class="alert alert-info small">Amendment to <a href="{{ route('admin.invitations.show', $invitation->parent) }}">{{ $invitation->parent->reference_no }}</a></div>@endif
                @if($invitation->amendments->isNotEmpty())<div class="alert alert-warning small">Amended by: @foreach($invitation->amendments as $a)<a href="{{ route('admin.invitations.show', $a) }}">{{ $a->reference_no }}</a>@if(!$loop->last), @endif @endforeach</div>@endif
                <div class="letter-body">{{ $invitation->body }}</div>
            </div>
        </div>
        @if($invitation->isPublished())
            <div class="panel">
                <div class="panel-head">Extend deadline</div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('admin.invitations.extend', $invitation) }}" class="row g-2 align-items-end" data-confirm="Extend the deadline and notify affected institutes?">
                        @csrf
                        <div class="col-md-5"><label class="form-label small" for="ext">New deadline</label><input id="ext" type="datetime-local" name="deadline_at" class="form-control form-control-sm" required></div>
                        <div class="col-md-5"><label class="form-label small" for="ext_inst">Apply to</label>
                            <select id="ext_inst" name="institute_id" class="form-select form-select-sm"><option value="">All recipients</option>
                                @foreach($invitation->recipients()->with('institute')->get()->sortBy('institute.name') as $r)<option value="{{ $r->institute_id }}">{{ $r->institute->name }}</option>@endforeach
                            </select></div>
                        <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary">Extend</button></div>
                    </form>
                </div>
            </div>
        @endif
    </div>
    <div class="col-xl-4">
        <div class="panel mb-3"><div class="panel-body"><dl class="detail-list mb-0">
            <dt>Game</dt><dd>{{ $invitation->game->name }}</dd>
            <dt>Reply form</dt><dd>{{ $invitation->replyTypeLabel() }}</dd>
            <dt>Deadline</dt><dd>{{ $invitation->deadline_at->format('d M Y, h:i A') }}<br><span class="small" data-countdown="{{ $invitation->deadline_at->toIso8601String() }}"></span></dd>
            <dt>Eligibility cut-off</dt><dd>{{ $invitation->eligibilityCutoff()->format('d M Y') }}</dd>
            <dt>Recipients</dt><dd>{{ \App\Services\RecipientResolver::describe($invitation->recipient_criteria) }}<br><strong>{{ $recipientCount }}</strong> institute(s)</dd>
            @if($invitation->publish_at && !$invitation->isPublished())<dt>Scheduled for</dt><dd>{{ $invitation->publish_at->format('d M Y, h:i A') }}</dd>@endif
            @if($invitation->published_at)<dt>Published</dt><dd>{{ $invitation->published_at->format('d M Y, h:i A') }}</dd>@endif
            <dt>Created by</dt><dd>{{ $invitation->creator?->name ?? '—' }}</dd>
        </dl></div></div>
        <div class="panel mb-3"><div class="panel-head">Documents</div><ul class="list-group list-group-flush small">
            @if($invitation->letter_path)<li class="list-group-item"><a href="{{ route('files.letter', $invitation) }}">Signed letter: {{ $invitation->letter_name }}</a></li>@endif
            @foreach($invitation->attachments as $att)<li class="list-group-item"><a href="{{ route('files.attachment', $att) }}">{{ $att->original_name }}</a></li>@endforeach
            @if(!$invitation->letter_path && $invitation->attachments->isEmpty())<li class="list-group-item text-muted">No documents attached.</li>@endif
        </ul></div>
        @if($invitation->isPublished())
            <div class="panel"><div class="panel-head">Tracking summary</div><div class="panel-body">
                @foreach(['not_seen' => 'Not seen', 'seen' => 'Seen', 'draft' => 'Draft', 'submitted' => 'Submitted', 'overdue' => 'Overdue'] as $k => $v)
                    <div class="d-flex justify-content-between small border-bottom py-1"><span>{{ $v }}</span><strong>{{ $counts[$k] }}</strong></div>
                @endforeach
            </div></div>
        @endif
    </div>
</div>
@endsection
