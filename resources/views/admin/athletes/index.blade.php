@extends('layouts.dashboard')
@section('title', 'Athlete Spotlight')
@section('header', 'Athlete Spotlight')
@section('actions')<a href="{{ route('admin.athletes.create') }}" class="btn btn-sm btn-primary">Add Profile</a>@endsection
@section('content')
<p class="text-muted small">Profiles of student-athletes shown on the public <a href="{{ route('spotlight.index') }}" target="_blank">Athlete Spotlight</a>. A profile is only shown publicly when it is marked published <strong>and</strong> written consent from the student and parent/guardian has been confirmed.</p>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Athlete</th><th>Sport</th><th>Type</th><th>Consent</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($athletes as $a)
        <tr>
            <td><strong>{{ $a->name }}</strong> @if($a->is_featured)<span class="fb-tag ms-1">Featured</span>@endif
                <div class="small text-muted">{{ $a->instituteLabel() }} @if($a->region) · {{ $a->region }} @endif</div></td>
            <td class="small">{{ $a->game?->name ?? '—' }}</td>
            <td><span class="fb-tag">{{ $a->categoryLabel() }}</span></td>
            <td class="small">{!! $a->consent_confirmed ? '<span class="text-success">Confirmed</span>' : '<span class="text-danger">Not confirmed</span>' !!}</td>
            <td>@include('partials.status', ['status' => $a->is_published && $a->consent_confirmed ? 'published' : 'draft'])</td>
            <td class="text-end text-nowrap">
                @if($a->is_published && $a->consent_confirmed)<a href="{{ route('spotlight.show', $a) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>@endif
                <a href="{{ route('admin.athletes.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="{{ route('admin.athletes.destroy', $a) }}" class="d-inline" data-confirm="Remove this profile?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No profiles yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $athletes->links() }}</div>
@endsection
