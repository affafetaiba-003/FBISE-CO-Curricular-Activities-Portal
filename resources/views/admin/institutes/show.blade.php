@extends('layouts.dashboard')
@section('title', $institute->name)
@section('header', $institute->name)
@section('subheader', $institute->region.' · '.$institute->typeLabel().' · '.$institute->categoryLabel())
@section('actions')
    <a href="{{ route('admin.institutes.edit', $institute) }}" class="btn btn-sm btn-outline-primary">Edit</a>
    @if($institute->user)
        <form method="POST" action="{{ route('admin.institutes.login-link', $institute) }}">@csrf<button class="btn btn-sm btn-outline-primary">Send login / reset link</button></form>
        <form method="POST" action="{{ route('admin.institutes.toggle', $institute) }}" data-confirm="{{ $institute->user->is_active ? 'Deactivate this institute account?' : 'Reactivate this institute account?' }}">@csrf
            <button class="btn btn-sm {{ $institute->user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $institute->user->is_active ? 'Deactivate' : 'Activate' }}</button></form>
    @endif
@endsection
@section('content')
@if ($institute->status === 'pending')
    <div class="panel mb-3 border-warning">
        <div class="panel-head">Registration awaiting verification</div>
        <div class="panel-body d-flex flex-wrap gap-3 align-items-end">
            <form method="POST" action="{{ route('admin.institutes.approve', $institute) }}" data-confirm="Approve this institute?">@csrf<button class="btn btn-success">Approve Registration</button></form>
            <form method="POST" action="{{ route('admin.institutes.reject', $institute) }}" class="d-flex gap-2 flex-grow-1" data-confirm="Reject this registration?">@csrf
                <input name="rejection_reason" class="form-control" placeholder="Reason for rejection (sent to the institute)" required>
                <button class="btn btn-outline-danger text-nowrap">Reject</button></form>
        </div>
    </div>
@elseif ($institute->status === 'rejected')
    <div class="alert alert-danger">Rejected: {{ $institute->rejection_reason }}
        <form method="POST" action="{{ route('admin.institutes.approve', $institute) }}" class="d-inline ms-2">@csrf<button class="btn btn-sm btn-success">Approve now</button></form></div>
@endif

<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-head">Profile @include('partials.status', ['status' => $institute->status])</div>
            <div class="panel-body">
                <dl class="detail-list mb-0">
                    <dt>Code</dt><dd>{{ $institute->code ?? '—' }}</dd>
                    <dt>Address</dt><dd>{{ $institute->address }}</dd>
                    <dt>Focal person</dt><dd>{{ $institute->focal_person }}</dd>
                    <dt>Phone</dt><dd>{{ $institute->phone }}</dd>
                    <dt>Email</dt><dd>{{ $institute->email }}</dd>
                    <dt>Login</dt><dd>{{ $institute->user?->username }} · {{ $institute->user?->email }}</dd>
                    <dt>Last login</dt><dd>{{ optional($institute->user?->last_login_at)->format('d M Y, h:i A') ?? 'Never' }}</dd>
                    <dt>Profile completion</dt><dd><div class="progress progress-fb"><div class="progress-bar" style="width: {{ $institute->profileCompletion() }}%"></div></div><span class="small">{{ $institute->profileCompletion() }}%</span></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel mb-3">
            <div class="panel-head">Submission history</div>
            <div class="table-responsive"><table class="table table-fb">
                <thead><tr><th>Invitation</th><th>Game</th><th>Type</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
                <tbody>
                @forelse($replies as $r)
                    <tr><td>{{ $r->invitation->reference_no }}</td><td>{{ $r->invitation->game->name }}</td><td class="small">{{ $r->invitation->replyTypeLabel() }}</td>
                        <td>@include('partials.status', ['status' => $r->status])</td><td class="small">{{ optional($r->submitted_at)->format('d M Y') ?? '—' }}</td>
                        <td>@if($r->status !== 'draft')<a href="{{ route('admin.replies.show', $r) }}" class="btn btn-sm btn-outline-primary">Open</a>@endif</td></tr>
                @empty
                    <tr><td colspan="6" class="text-muted text-center py-3">No replies yet.</td></tr>
                @endforelse
                </tbody></table></div>
        </div>
        <div class="panel mb-3">
            <div class="panel-head">Registered players ({{ $institute->players->count() }})</div>
            <div class="table-responsive"><table class="table table-fb">
                <thead><tr><th>Name</th><th>Father name</th><th>DOB</th><th>Gender</th><th>Class</th><th>Reg. No</th></tr></thead>
                <tbody>
                @forelse($institute->players as $p)
                    <tr><td>{{ $p->name }}</td><td>{{ $p->father_name }}</td><td class="small">{{ $p->date_of_birth->format('d M Y') }}</td><td>{{ ucfirst($p->gender) }}</td><td>{{ $p->class }}</td><td class="small">{{ $p->registration_no }}</td></tr>
                @empty
                    <tr><td colspan="6" class="text-muted text-center py-3">No players registered.</td></tr>
                @endforelse
                </tbody></table></div>
        </div>
        <div class="panel">
            <div class="panel-head">Team profiles</div>
            <ul class="list-group list-group-flush">
                @forelse($institute->teams as $t)
                    <li class="list-group-item small"><strong>{{ $t->name }}</strong> — {{ $t->game->name }} · {{ $t->players->count() }} players · Coach: {{ $t->coach_name ?? '—' }}</li>
                @empty
                    <li class="list-group-item text-muted small">No team profiles.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
