@extends('layouts.dashboard')
@section('title', 'Submission History')
@section('header', 'Submission History')
@section('content')
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Invitation</th><th>Game</th><th>Reply type</th><th>Status</th><th>Acknowledgement</th><th>Submitted</th><th></th></tr></thead>
    <tbody>
    @forelse($replies as $r)
        <tr>
            <td class="small">{{ $r->invitation->reference_no }}</td><td>{{ $r->invitation->game->name }}</td><td class="small">{{ $r->invitation->replyTypeLabel() }}</td>
            <td>@include('partials.status', ['status' => $r->status])</td>
            <td class="small">@if($r->acknowledgement_no)<a href="{{ route('institute.replies.acknowledgement', $r->invitation) }}">{{ $r->acknowledgement_no }}</a>@else — @endif</td>
            <td class="small">{{ optional($r->submitted_at)->format('d M Y, h:i A') ?? '—' }}</td>
            <td class="text-end"><a href="{{ route('institute.replies.show', $r->invitation) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">No replies yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $replies->links() }}</div>
@endsection
