@extends('layouts.dashboard')
@section('title', 'News & Announcements')
@section('header', 'News & Announcements')
@section('actions')<a href="{{ route('admin.news.create') }}" class="btn btn-sm btn-primary">Add Item</a>@endsection
@section('content')
<form class="filter-bar row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search title" aria-label="Search"></div>
    <div class="col-md-3"><select name="category" class="form-select form-select-sm" aria-label="Type"><option value="">All types</option>@foreach(config('portal.news_categories') as $k => $v)<option value="{{ $k }}" @selected(request('category') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" data-no-loading="1">Filter</button></div>
</form>
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Title</th><th>Type</th><th>Publication date</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($items as $item)
        <tr>
            <td>{{ $item->title }}@if($item->reference_no)<div class="small text-muted">Ref: {{ $item->reference_no }}</div>@endif</td>
            <td><span class="fb-tag">{{ $item->categoryLabel() }}</span></td>
            <td class="small">{{ optional($item->published_at)->format('d M Y') }}</td>
            <td>@include('partials.status', ['status' => $item->is_published ? 'published' : 'draft'])</td>
            <td class="text-end text-nowrap">
                @if($item->is_published)<a href="{{ route('news.show', $item) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>@endif
                <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="{{ route('admin.news.destroy', $item) }}" class="d-inline" data-confirm="Remove this item?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Nothing yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
