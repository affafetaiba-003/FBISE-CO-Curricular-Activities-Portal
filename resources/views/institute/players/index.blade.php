@extends('layouts.dashboard')
@section('title', 'Player Register')
@section('header', 'Player Register')
@section('subheader', 'Add your students once, then select them for any nomination.')
@section('actions')<a href="{{ route('institute.players.create') }}" class="btn btn-sm btn-primary">Add Player</a>@endsection
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search name or registration no." aria-label="Search"></div>
    <div class="col-md-2"><select name="class" class="form-select form-select-sm" aria-label="Class"><option value="">All classes</option>@foreach(config('portal.level_classes.both') as $c)<option value="{{ $c }}" @selected(request('class') === $c)>Class {{ $c }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="gender" class="form-select form-select-sm" aria-label="Gender"><option value="">All</option><option value="male" @selected(request('gender') === 'male')>Male</option><option value="female" @selected(request('gender') === 'female')>Female</option></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Photo</th><th>Name</th><th>Father name</th><th>Date of birth</th><th>Gender</th><th>Class</th><th>Reg. No</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($players as $p)
        <tr>
            <td>@if($p->photo_path)<img src="{{ route('files.player-photo', $p) }}" alt="" class="player-photo">@else<div class="player-photo"></div>@endif</td>
            <td><a href="{{ route('institute.players.show', $p->id) }}" class="fw-semibold">{{ $p->name }}</a></td>
            <td>{{ $p->father_name }}</td><td class="small">{{ $p->date_of_birth->format('d M Y') }}</td><td>{{ ucfirst($p->gender) }}</td><td>{{ $p->class }}</td><td class="small">{{ $p->registration_no }}</td>
            <td>@include('partials.status', ['status' => $p->is_active ? 'active' : 'inactive'])</td>
            <td class="text-end"><a href="{{ route('institute.players.edit', $p->id) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted py-4">No players yet. <a href="{{ route('institute.players.create') }}">Add your first player</a>.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $players->links() }}</div>
@endsection
