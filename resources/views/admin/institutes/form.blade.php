@extends('layouts.dashboard')
@section('title', $institute->exists ? 'Edit Institute' : 'Add Institute')
@section('header', $institute->exists ? 'Edit '.$institute->name : 'Add Institute')
@section('content')
<form method="POST" action="{{ $institute->exists ? route('admin.institutes.update', $institute) : route('admin.institutes.store') }}" class="panel">
    @csrf
    @if($institute->exists) @method('PUT') @endif
    <div class="panel-body">
        <div class="row">
            @include('partials.field', ['name' => 'name', 'label' => 'Institute name', 'value' => $institute->name, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
            @include('partials.field', ['name' => 'code', 'label' => 'FBISE institute code', 'value' => $institute->code, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'region', 'label' => 'Region', 'type' => 'select', 'options' => config('portal.regions'), 'plain' => true, 'value' => $institute->region, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => config('portal.institute_types'), 'value' => $institute->type, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => config('portal.institute_categories'), 'value' => $institute->category, 'required' => true, 'wrap' => 'col-md-3 mb-3'])
            @include('partials.field', ['name' => 'address', 'label' => 'Official address', 'value' => $institute->address, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
            @include('partials.field', ['name' => 'focal_person', 'label' => 'Focal person', 'value' => $institute->focal_person, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
            @include('partials.field', ['name' => 'phone', 'label' => 'Phone', 'value' => $institute->phone, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
            @include('partials.field', ['name' => 'email', 'label' => 'Email (login)', 'type' => 'email', 'value' => $institute->user?->email ?? $institute->email, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
            @include('partials.field', ['name' => 'username', 'label' => 'Username', 'value' => $institute->user?->username, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
        </div>
        @unless($institute->exists)
            <p class="small text-muted">The account is created as verified. A link to set the password is emailed to the institute.</p>
        @endunless
        <button class="btn btn-primary">Save</button>
        <a href="{{ $institute->exists ? route('admin.institutes.show', $institute) : route('admin.institutes.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
