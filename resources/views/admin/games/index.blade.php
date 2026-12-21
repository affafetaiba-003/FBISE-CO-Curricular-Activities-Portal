@extends('layouts.dashboard')
@section('title', 'Games')
@section('header', 'Games Management')
@section('actions')<a href="{{ route('admin.games.create') }}" class="btn btn-sm btn-primary">Add Game</a>@endsection
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search games" aria-label="Search"></div>
    <div class="col-md-3"><select name="status" class="form-select form-select-sm" aria-label="Status"><option value="">All</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Game</th><th>Category</th><th>Gender</th><th>Level</th><th>Age limit</th><th>Team size</th><th>Status</th><th>Running</th><th></th></tr></thead>
    <tbody>
    @forelse($games as $g)
        <tr>
            <td><a href="{{ route('admin.games.show', $g) }}" class="fw-semibold">{{ $g->name }}</a></td>
            <td>{{ $g->categoryLabel() }}</td><td>{{ $g->genderLabel() }}</td><td class="small">{{ $g->levelLabel() }}</td>
            <td>{{ $g->max_age ?? '—' }}</td><td>{{ $g->teamSizeLabel() }}</td>
            <td>@include('partials.status', ['status' => $g->is_active ? 'active' : 'inactive'])</td>
            <td><form method="POST" action="{{ route('admin.games.running', $g) }}">@csrf<button class="btn btn-sm {{ $g->is_running ? 'btn-success' : 'btn-outline-secondary' }}">{{ $g->is_running ? 'Running' : 'Not running' }}</button></form></td>
            <td class="text-end"><a href="{{ route('admin.games.edit', $g) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted py-4">No games yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $games->links() }}</div>
@endsection
