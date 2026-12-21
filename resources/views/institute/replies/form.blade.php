@extends('layouts.dashboard')
@section('title', 'Reply')
@section('header', $invitation->replyTypeLabel())
@section('subheader', $invitation->reference_no.' · '.$invitation->game->name.' · Deadline '.$recipient->effectiveDeadline()->format('d M Y, h:i A'))
@section('actions')
    @if($reply)@include('partials.status', ['status' => $reply->status])@endif
    @if($reply?->acknowledgement_no)<a href="{{ route('institute.replies.acknowledgement', $invitation) }}" class="btn btn-sm btn-outline-primary">Acknowledgement Receipt (PDF)</a>@endif
    <a href="{{ route('institute.invitations.show', $invitation) }}" class="btn btn-sm btn-outline-secondary">Invitation</a>
@endsection
@section('content')
@php
    $game = $invitation->game;
    $selectedIds = array_map('intval', old('player_ids', $reply ? $reply->players->pluck('id')->all() : []));
@endphp

@if($reply?->status === 'returned')
    <div class="alert alert-warning"><strong>FBISE returned this reply for correction.</strong> {{ $reply->admin_remarks }}<br>Please make the changes and submit again.</div>
@elseif($reply && in_array($reply->status, ['approved', 'rejected', 'selected']))
    <div class="alert alert-{{ $reply->status === 'rejected' ? 'danger' : 'success' }}">FBISE has marked this reply <strong>{{ $reply->statusLabel() }}</strong>.@if($reply->admin_remarks) Remarks: {{ $reply->admin_remarks }}@endif</div>
@elseif(!$editable)
    <div class="alert alert-secondary">The deadline has passed. This reply is locked.</div>
@elseif($reply?->status === 'submitted')
    <div class="alert alert-info">Submitted on {{ $reply->submitted_at->format('d M Y, h:i A') }} (Acknowledgement {{ $reply->acknowledgement_no }}). You can still edit and resubmit until the deadline.</div>
@endif

@if(!$profileComplete && $editable)
    <div class="alert alert-warning">Your institute profile is incomplete. You can save a draft, but you must <a href="{{ route('institute.profile.edit') }}">complete your profile</a> before submitting.</div>
@endif

@if($errors->has('nomination'))
    {{-- shown by the flash partial --}}
@endif

<div class="alert alert-light border small d-none" id="restored-note">Unsaved changes from your last visit were restored on this device.</div>

<form method="POST" action="{{ route('institute.replies.save', $invitation) }}" enctype="multipart/form-data"
      data-autosave="{{ $invitation->id }}" data-restore="{{ $errors->any() ? '0' : '1' }}">
    @csrf
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="panel mb-3">
                <div class="panel-head">Institute details</div>
                <div class="panel-body small">
                    <div class="row">
                        <div class="col-md-6"><strong>{{ $institute->name }}</strong><br>{{ $institute->address }}</div>
                        <div class="col-md-6">{{ $institute->region }} · {{ $institute->typeLabel() }} · {{ $institute->categoryLabel() }}<br>Focal person: {{ $institute->focal_person }} · {{ $institute->phone }}</div>
                    </div>
                </div>
            </div>

            @if($invitation->reply_type === 'participation')
                <div class="panel mb-3">
                    <div class="panel-head">Participation decision</div>
                    <div class="panel-body">
                        @php $p = old('participating', $reply ? ($reply->participating === null ? '' : (int) $reply->participating) : ''); @endphp
                        <fieldset @disabled(!$editable)>
                            <legend class="form-label fs-6">Will your institute participate in {{ $game->name }}? <span class="text-danger">*</span></legend>
                            <div class="form-check"><input class="form-check-input" type="radio" name="participating" id="py" value="1" @checked((string) $p === '1')><label class="form-check-label" for="py">Yes, we will participate</label></div>
                            <div class="form-check mb-3"><input class="form-check-input" type="radio" name="participating" id="pn" value="0" @checked((string) $p === '0')><label class="form-check-label" for="pn">No, we will not participate</label></div>
                            @include('partials.field', ['name' => 'non_participation_reason', 'label' => 'Reason for not participating (required if No)', 'type' => 'textarea', 'rows' => 3, 'value' => $reply?->non_participation_reason])
                        </fieldset>
                    </div>
                </div>
            @else
                <div class="panel mb-3">
                    <div class="panel-head">
                        Select players from your register
                        <span id="selected-count"></span>
                    </div>
                    <div class="panel-body">
                        @if($teams->isNotEmpty() && $editable)
                            <div class="mb-2 small">Load a saved team:
                                @foreach($teams as $t)
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-apply-team="{{ json_encode($t->players->pluck('id')) }}"
                                            data-coach_name="{{ $t->coach_name }}" data-coach_phone="{{ $t->coach_phone }}" data-manager_name="{{ $t->manager_name }}" data-manager_phone="{{ $t->manager_phone }}">{{ $t->name }}</button>
                                @endforeach
                            </div>
                        @endif
                        @if($players->isEmpty())
                            <p class="text-muted mb-0">Your player register is empty. <a href="{{ route('institute.players.create') }}">Add players</a> first, then return to this form.</p>
                        @else
                            <fieldset @disabled(!$editable)>
                            <div class="table-responsive" data-nomination data-min="{{ $game->min_team_size }}" data-max="{{ $game->max_team_size }}">
                                <table class="table table-fb table-sm">
                                    <thead><tr><th><span class="visually-hidden">Select</span></th><th>Name</th><th>Father name</th><th>Class</th><th>Gender</th><th>Age on {{ $cutoff->format('d M Y') }}</th><th>Eligibility</th></tr></thead>
                                    <tbody>
                                    @foreach($players as $pl)
                                        <tr class="{{ $pl->eligible ? '' : 'table-light text-muted' }}">
                                            <td><input class="form-check-input" type="checkbox" name="player_ids[]" value="{{ $pl->id }}" id="pl{{ $pl->id }}" @checked(in_array($pl->id, $selectedIds))></td>
                                            <td><label for="pl{{ $pl->id }}">{{ $pl->name }}</label></td>
                                            <td>{{ $pl->father_name }}</td><td>{{ $pl->class }}</td><td>{{ ucfirst($pl->gender) }}</td>
                                            <td>{{ $pl->age_on_cutoff }}</td>
                                            <td>@if($pl->eligible)<span class="badge text-bg-success">Eligible</span>@else<span class="badge text-bg-secondary">Not eligible</span>@endif</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            </fieldset>
                        @endif
                    </div>
                </div>
                <div class="panel mb-3">
                    <div class="panel-head">Team officials</div>
                    <div class="panel-body"><fieldset @disabled(!$editable)><div class="row">
                        @include('partials.field', ['name' => 'coach_name', 'label' => 'Coach name', 'value' => $reply?->coach_name, 'wrap' => 'col-md-3 mb-3', 'required' => $game->category === 'team'])
                        @include('partials.field', ['name' => 'coach_phone', 'label' => 'Coach phone', 'value' => $reply?->coach_phone, 'wrap' => 'col-md-3 mb-3'])
                        @include('partials.field', ['name' => 'manager_name', 'label' => 'Manager name', 'value' => $reply?->manager_name, 'wrap' => 'col-md-3 mb-3'])
                        @include('partials.field', ['name' => 'manager_phone', 'label' => 'Manager phone', 'value' => $reply?->manager_phone, 'wrap' => 'col-md-3 mb-3'])
                    </div></fieldset></div>
                </div>
            @endif

            <div class="panel mb-3">
                <div class="panel-head">Supporting documents</div>
                <div class="panel-body">
                    @if($reply && $reply->documents->isNotEmpty())
                        <ul class="small">@foreach($reply->documents as $d)<li><a href="{{ route('files.reply-document', $d) }}">{{ $d->original_name }}</a></li>@endforeach</ul>
                    @endif
                    @if($editable)
                        <input type="file" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="form-control" aria-label="Supporting documents">
                        <div class="form-text">Optional. PDF or images, up to 5 files, max 5 MB each.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel mb-3">
                <div class="panel-head">{{ $game->name }} — requirements</div>
                <div class="panel-body small">
                    <dl class="detail-list mb-2">
                        <dt>Gender</dt><dd>{{ $game->genderLabel() }}</dd>
                        <dt>Level</dt><dd>{{ $game->levelLabel() }}</dd>
                        <dt>Age limit</dt><dd>{{ $game->max_age ? $game->max_age.' years on '.$cutoff->format('d M Y') : 'None' }}</dd>
                        @if($invitation->reply_type === 'nomination')<dt>Team size</dt><dd>{{ $game->teamSizeLabel() }} player(s)</dd>@endif
                    </dl>
                    @if($game->eligibility)<div class="fw-semibold">Eligibility</div><div class="letter-body mb-2">{{ $game->eligibility }}</div>@endif
                    @if($game->rules)
                        <details><summary class="fw-semibold">Game rules</summary><div class="letter-body mt-1">{{ $game->rules }}</div></details>
                    @endif
                </div>
            </div>
            @if($editable)
                <div class="panel">
                    <div class="panel-body d-grid gap-2">
                        <button name="action" value="draft" class="btn btn-outline-primary">Save as Draft</button>
                        <button name="action" value="submit" class="btn btn-primary" data-confirm="Submit your final reply to FBISE? You can still edit it until the deadline unless FBISE reviews it first.">Submit Officially</button>
                        <p class="small text-muted mb-0">Your work is also kept on this device while you type, in case the connection drops.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</form>
@endsection
