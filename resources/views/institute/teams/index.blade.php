@extends('layouts.dashboard')
@section('title', 'Team Profiles')
@section('header', 'Team Profiles')
@section('subheader', 'Save teams once and load them into nomination forms with one click.')
@section('actions')<a href="{{ route('institute.teams.create') }}" class="btn btn-sm btn-primary">New Team</a>@endsection
@section('content')
<div class="panel"><div class="table-responsive"><table class="table table-fb">
    <thead><tr><th>Team</th><th>Game</th><th>Gender</th><th>Level</th><th>Players</th><th>Coach</th><th>Manager</th><th></th></tr></thead>
    <tbody>
    @forelse($teams as $t)
        <tr><td class="fw-semibold">{{ $t->name }}</td><td>{{ $t->game->name }}</td><td>{{ $t->game->genderLabel() }}</td><td class="small">{{ $t->game->levelLabel() }}</td>
            <td>{{ $t->players_count }}</td><td class="small">{{ $t->coach_name ?? '—' }}</td><td class="small">{{ $t->manager_name ?? '—' }}</td>
            <td class="text-end text-nowrap"><a href="{{ route('institute.teams.edit', $t->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="{{ route('institute.teams.destroy', $t->id) }}" class="d-inline" data-confirm="Remove this team profile?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></td></tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No team profiles yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
@endsection
