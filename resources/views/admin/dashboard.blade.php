@extends('layouts.dashboard')
@section('title', 'Admin Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'FBISE Sports Directorate · '.now()->format('l, d M Y'))
@section('actions')
    <a href="{{ route('admin.invitations.create') }}" class="btn btn-primary btn-sm">New Invitation</a>
@endsection
@section('content')
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Total registered institutes', $stats['institutes'], route('admin.institutes.index'), ''],
            ['Active institutes', $stats['active_institutes'], route('admin.institutes.index', ['status' => 'approved']), ''],
            ['Registrations awaiting verification', $stats['pending_registrations'], route('admin.institutes.index', ['status' => 'pending']), $stats['pending_registrations'] ? 'warn' : ''],
            ['Active invitations', $stats['active_invitations'], route('admin.invitations.index', ['status' => 'published']), ''],
            ['Pending institute replies', $stats['pending_replies'], route('admin.reports.index', ['type' => 'pending']), $stats['pending_replies'] ? 'warn' : ''],
            ['Overdue institutes', $stats['overdue'], route('admin.reports.index', ['type' => 'overdue']), $stats['overdue'] ? 'danger' : ''],
            ['Replies awaiting review', $stats['awaiting_review'], route('admin.replies.index', ['status' => 'submitted']), $stats['awaiting_review'] ? 'warn' : ''],
            ['Unanswered queries', $stats['open_queries'], route('admin.queries.index', ['status' => 'open']), $stats['open_queries'] ? 'warn' : ''],
            ['Currently running games', $stats['running_games'], route('admin.games.index'), ''],
        ];
    @endphp
    @foreach ($cards as [$label, $value, $url, $class])
        <div class="col-6 col-md-4 col-xl"><a href="{{ $url }}" class="kpi {{ $class }}"><div class="kpi-value">{{ $value }}</div><div class="kpi-label">{{ $label }}</div></a></div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="panel">
            <div class="panel-head">Upcoming deadlines <a href="{{ route('admin.invitations.index') }}" class="small fw-normal">All invitations</a></div>
            <div class="table-responsive">
                <table class="table table-fb">
                    <thead><tr><th>Reference</th><th>Game</th><th class="text-center">Invited</th><th class="text-center">Submitted</th><th class="text-center">Pending</th><th>Deadline</th><th>Remaining</th></tr></thead>
                    <tbody>
                    @forelse ($upcoming as $inv)
                        <tr>
                            <td><a href="{{ route('admin.invitations.tracking', $inv) }}">{{ $inv->reference_no }}</a></td>
                            <td>{{ $inv->game->name }}</td>
                            <td class="text-center">{{ $inv->recipients_count }}</td>
                            <td class="text-center">{{ $inv->submitted_count }}</td>
                            <td class="text-center">{{ max($inv->recipients_count - $inv->submitted_count, 0) }}</td>
                            <td class="text-nowrap small">{{ $inv->deadline_at->format('d M Y, h:i A') }}</td>
                            <td class="small"><span data-countdown="{{ $inv->deadline_at->toIso8601String() }}"></span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No open invitations.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel">
            <div class="panel-head">Recent activity <a href="{{ route('admin.audit.index') }}" class="small fw-normal">Activity log</a></div>
            <ul class="list-group list-group-flush small">
                @forelse ($activity as $log)
                    <li class="list-group-item">
                        <div>{{ $log->description }}</div>
                        <div class="fb-date">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at->diffForHumans() }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No activity yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
