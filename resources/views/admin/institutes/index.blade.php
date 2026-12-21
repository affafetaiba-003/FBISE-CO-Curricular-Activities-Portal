@extends('layouts.dashboard')
@section('title', 'Institutes')
@section('header', 'Institute Management')
@section('actions')
    <a href="{{ route('admin.institutes.export', request()->query()) }}" class="btn btn-sm btn-outline-primary">Export Excel</a>
    <a href="{{ route('admin.institutes.import') }}" class="btn btn-sm btn-outline-primary">Bulk Import</a>
    <a href="{{ route('admin.institutes.create') }}" class="btn btn-sm btn-primary">Add Institute</a>
@endsection
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search name, code, email…" aria-label="Search"></div>
    <div class="col-md-2"><select name="region" class="form-select form-select-sm" aria-label="Region"><option value="">All regions</option>@foreach(config('portal.regions') as $r)<option @selected(request('region') === $r)>{{ $r }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="type" class="form-select form-select-sm" aria-label="Type"><option value="">School / College</option>@foreach(config('portal.institute_types') as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="category" class="form-select form-select-sm" aria-label="Category"><option value="">All categories</option>@foreach(config('portal.institute_categories') as $k => $v)<option value="{{ $k }}" @selected(request('category') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="status" class="form-select form-select-sm" aria-label="Status"><option value="">All statuses</option><option value="pending" @selected(request('status') === 'pending')>Pending</option><option value="approved" @selected(request('status') === 'approved')>Approved</option><option value="rejected" @selected(request('status') === 'rejected')>Rejected</option></select></div>
    <div class="col-md-1 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel">
    <div class="table-responsive">
        <table class="table table-fb table-hover">
            <thead><tr><th>Institute</th><th>Region</th><th>Type</th><th>Category</th><th>Focal person</th><th>Verification</th><th>Account</th><th></th></tr></thead>
            <tbody>
            @forelse ($institutes as $i)
                <tr>
                    <td><a href="{{ route('admin.institutes.show', $i) }}" class="fw-semibold">{{ $i->name }}</a>@if($i->code)<div class="small text-muted">{{ $i->code }}</div>@endif</td>
                    <td>{{ $i->region }}</td>
                    <td>{{ $i->typeLabel() }}</td>
                    <td>{{ $i->categoryLabel() }}</td>
                    <td class="small">{{ $i->focal_person }}<div class="text-muted">{{ $i->phone }}</div></td>
                    <td>@include('partials.status', ['status' => $i->status])</td>
                    <td>@include('partials.status', ['status' => $i->user?->is_active ? 'active' : 'inactive'])</td>
                    <td class="text-end"><a href="{{ route('admin.institutes.show', $i) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No institutes match your filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $institutes->links() }}</div>
@endsection
