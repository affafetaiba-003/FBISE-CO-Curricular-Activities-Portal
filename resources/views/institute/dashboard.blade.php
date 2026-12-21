@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('header', $institute->name)
@section('subheader', $institute->region.' · '.$institute->typeLabel().' · '.$institute->categoryLabel())
@section('content')
@unless($institute->isProfileComplete())
    <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Your institute profile is {{ $institute->profileCompletion() }}% complete. You must complete it before submitting official replies.</span>
        <a href="{{ route('institute.profile.edit') }}" class="btn btn-sm btn-warning">Complete Profile</a>
    </div>
@endunless
<div class="row g-3 mb-4">
    @foreach([
        ['Invitations received', $stats['received'], route('institute.invitations.index'), ''],
        ['Pending invitations', $stats['pending'], route('institute.invitations.index'), $stats['pending'] ? 'warn' : ''],
        ['Submitted replies', $stats['submitted'], route('institute.replies.history'), ''],
        ['Returned for correction', $stats['returned'], route('institute.replies.history'), $stats['returned'] ? 'danger' : ''],
        ['Approved replies', $stats['approved'], route('institute.replies.history'), ''],
        ['Selected teams', $stats['selected'], route('institute.selections.index'), ''],
        ['Unread notifications', $stats['unread'], route('notifications.index'), $stats['unread'] ? 'warn' : ''],
    ] as [$label, $value, $url, $cls])
        <div class="col-6 col-md-3 col-xl"><a href="{{ $url }}" class="kpi {{ $cls }}"><div class="kpi-value">{{ $value }}</div><div class="kpi-label">{{ $label }}</div></a></div>
    @endforeach
</div>

<div class="panel">
    <div class="panel-head">Invitations needing your attention</div>
    <div class="table-responsive"><table class="table table-fb">
        <thead><tr><th>Game</th><th>Reference</th><th>Reply type</th><th>Deadline</th><th>Time left</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($pending as $row)
            @php $inv = $row['recipient']->invitation; @endphp
            <tr>
                <td class="fw-semibold">{{ $inv->game->name }}</td>
                <td class="small">{{ $inv->reference_no }}</td>
                <td class="small">{{ $inv->replyTypeLabel() }}</td>
                <td class="small">{{ $row['recipient']->effectiveDeadline()->format('d M Y, h:i A') }}</td>
                <td class="small">@if($row['status'] === 'returned')<span class="deadline-soon">Correction requested</span>@else<span data-countdown="{{ $row['recipient']->effectiveDeadline()->toIso8601String() }}"></span>@endif</td>
                <td>@include('partials.status', ['status' => $row['status']])</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('institute.invitations.show', $inv) }}" class="btn btn-sm btn-outline-primary">View Invitation</a>
                    <a href="{{ route('institute.replies.show', $inv) }}" class="btn btn-sm btn-primary">{{ $row['status'] === 'submitted' ? 'Edit Reply' : 'Respond Now' }}</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No pending invitations. New invitations from FBISE will appear here.</td></tr>
        @endforelse
        </tbody></table></div>
</div>
@endsection
