@extends('layouts.dashboard')
@section('title', 'FAQs')
@section('header', 'FAQ Management')
@section('actions')<a href="{{ route('admin.faqs.create') }}" class="btn btn-sm btn-primary">Add FAQ</a>@endsection
@section('content')
<div class="panel"><div class="table-responsive"><table class="table table-fb table-hover">
    <thead><tr><th>Order</th><th>Category</th><th>Question</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($faqs as $f)
        <tr><td>{{ $f->sort_order }}</td><td>{{ $f->category }}</td><td>{{ $f->question }}</td>
            <td>@include('partials.status', ['status' => $f->is_published ? 'published' : 'draft'])</td>
            <td class="text-end text-nowrap"><a href="{{ route('admin.faqs.edit', $f) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="{{ route('admin.faqs.destroy', $f) }}" class="d-inline" data-confirm="Remove this FAQ?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></td></tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">No FAQs yet.</td></tr>
    @endforelse
    </tbody></table></div></div>
@endsection
