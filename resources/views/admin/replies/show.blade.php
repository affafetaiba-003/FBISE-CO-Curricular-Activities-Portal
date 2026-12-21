@extends('layouts.dashboard')
@section('title', 'Review Reply')
@section('header', 'Review: '.$reply->institute->name)
@section('subheader', $reply->invitation->reference_no.' · '.$reply->invitation->game->name.' · '.$reply->invitation->replyTypeLabel())
@section('actions')
    @include('partials.status', ['status' => $reply->status])
    @if($reply->status === 'selected')<a href="{{ route('admin.replies.letter', $reply) }}" class="btn btn-sm btn-outline-primary">Selection Letter (PDF)</a>@endif
    <a href="{{ route('admin.invitations.tracking', $reply->invitation) }}" class="btn btn-sm btn-outline-secondary">Back to tracking</a>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-xl-8">
        @if($reply->type === 'participation')
            <div class="panel mb-3"><div class="panel-head">Participation confirmation</div><div class="panel-body">
                <p class="mb-1">Decision: <strong>{{ $reply->participating ? 'Will participate' : 'Will not participate' }}</strong></p>
                @if(!$reply->participating)<p class="mb-0">Reason: {{ $reply->non_participation_reason }}</p>@endif
            </div></div>
        @else
            <div class="panel mb-3">
                <div class="panel-head">Nominated players ({{ $reply->players->count() }}) <span class="small fw-normal">Age calculated on {{ $cutoff->format('d M Y') }} · Limit {{ $reply->invitation->game->max_age ?? 'none' }} · Team size {{ $reply->invitation->game->teamSizeLabel() }}</span></div>
                @if($eligibilityIssues)
                    <div class="alert alert-warning m-3 mb-0 small"><strong>Eligibility check:</strong><ul class="mb-0">@foreach($eligibilityIssues as $issue)<li>{{ $issue }}</li>@endforeach</ul></div>
                @else
                    <div class="alert alert-success m-3 mb-0 small">All players pass the automatic eligibility checks.</div>
                @endif
                <form method="POST" action="{{ route('admin.replies.select', $reply) }}" id="selectForm">
                    @csrf
                    <div class="table-responsive mt-2"><table class="table table-fb">
                        <thead><tr>@if(in_array($reply->status, ['approved', 'selected']))<th>Select</th>@endif<th>#</th><th>Photo</th><th>Name</th><th>Father name</th><th>DOB</th><th>Age</th><th>Gender</th><th>Class</th><th>Reg. No</th></tr></thead>
                        <tbody>
                        @foreach($reply->players as $p)
                            @php $age = $p->ageOn($cutoff); $over = $reply->invitation->game->max_age && $age > $reply->invitation->game->max_age; @endphp
                            <tr>
                                @if(in_array($reply->status, ['approved', 'selected']))<td><input type="checkbox" class="form-check-input" name="player_ids[]" value="{{ $p->id }}" @checked($reply->status !== 'selected' || $p->pivot->is_selected) aria-label="Select {{ $p->name }}"></td>@endif
                                <td>{{ $loop->iteration }}</td>
                                <td>@if($p->photo_path)<img src="{{ route('files.player-photo', $p) }}" alt="" class="player-photo">@else<div class="player-photo"></div>@endif</td>
                                <td>{{ $p->name }} @if($p->pivot->is_selected)<span class="badge text-bg-success">Selected</span>@endif</td>
                                <td>{{ $p->father_name }}</td>
                                <td class="small">{{ $p->date_of_birth->format('d M Y') }}</td>
                                <td class="{{ $over ? 'deadline-over' : '' }}">{{ $age }}</td>
                                <td>{{ ucfirst($p->gender) }}</td><td>{{ $p->class }}</td><td class="small">{{ $p->registration_no }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                </form>
                <div class="panel-body border-top small">
                    <strong>Coach:</strong> {{ $reply->coach_name ?? '—' }} {{ $reply->coach_phone }} &nbsp; · &nbsp;
                    <strong>Manager:</strong> {{ $reply->manager_name ?? '—' }} {{ $reply->manager_phone }}
                </div>
            </div>
        @endif
        <div class="panel"><div class="panel-head">Supporting documents</div><ul class="list-group list-group-flush small">
            @forelse($reply->documents as $d)<li class="list-group-item"><a href="{{ route('files.reply-document', $d) }}">{{ $d->original_name }}</a></li>
            @empty<li class="list-group-item text-muted">None uploaded.</li>@endforelse
        </ul></div>
    </div>
    <div class="col-xl-4">
        <div class="panel mb-3"><div class="panel-body"><dl class="detail-list mb-0">
            <dt>Acknowledgement No</dt><dd>{{ $reply->acknowledgement_no }}</dd>
            <dt>Submitted</dt><dd>{{ optional($reply->submitted_at)->format('d M Y, h:i A') }}</dd>
            <dt>Institute</dt><dd><a href="{{ route('admin.institutes.show', $reply->institute) }}">{{ $reply->institute->name }}</a><br><span class="small">{{ $reply->institute->focal_person }} · {{ $reply->institute->phone }}</span></dd>
            @if($reply->reviewed_at)<dt>Last reviewed</dt><dd>{{ $reply->reviewed_at->format('d M Y, h:i A') }} by {{ $reply->reviewer?->name }}</dd>@endif
            @if($reply->admin_remarks)<dt>Remarks</dt><dd>{{ $reply->admin_remarks }}</dd>@endif
        </dl></div></div>

        @if(in_array($reply->status, ['submitted', 'approved', 'rejected']))
            <form method="POST" action="{{ route('admin.replies.review', $reply) }}" class="panel mb-3">
                @csrf
                <div class="panel-head">Review decision</div>
                <div class="panel-body">
                    <label for="admin_remarks" class="form-label small">Remarks (required when returning or rejecting)</label>
                    <textarea id="admin_remarks" name="admin_remarks" rows="3" class="form-control mb-2">{{ old('admin_remarks', $reply->admin_remarks) }}</textarea>
                    <div class="d-grid gap-2">
                        <button name="decision" value="approve" class="btn btn-success" data-confirm="Approve this submission?">Approve</button>
                        <button name="decision" value="return" class="btn btn-warning" data-confirm="Return this submission to the institute for correction?">Return for Correction</button>
                        <button name="decision" value="reject" class="btn btn-outline-danger" data-confirm="Reject this submission?">Reject</button>
                    </div>
                </div>
            </form>
        @endif

        @if(in_array($reply->status, ['approved', 'selected']))
            <div class="panel">
                <div class="panel-head">Team selection</div>
                <div class="panel-body">
                    <p class="small text-muted">Approval does not select a team. Selection is a separate decision.@if($reply->type === 'nomination') Tick the players to select in the table, then confirm.@endif</p>
                    <button form="selectForm" class="btn btn-primary w-100 mb-2" data-confirm="Confirm team selection? The institute will be notified.">{{ $reply->status === 'selected' ? 'Update Selection' : 'Confirm Selection' }}</button>
                    @if($reply->status === 'selected')
                        <form method="POST" action="{{ route('admin.replies.unselect', $reply) }}" data-confirm="Withdraw this selection?">@csrf<button class="btn btn-outline-danger w-100">Withdraw Selection</button></form>
                    @endif
                </div>
            </div>
            @if($reply->type === 'participation')
                <form method="POST" action="{{ route('admin.replies.select', $reply) }}" id="selectForm">@csrf</form>
            @endif
        @endif
    </div>
</div>
@endsection
