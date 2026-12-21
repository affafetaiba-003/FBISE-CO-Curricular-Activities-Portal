@extends('layouts.dashboard')
@section('title', 'Institute Profile')
@section('header', 'Institute Profile')
@section('content')
<div class="panel mb-3"><div class="panel-body">
    <div class="d-flex justify-content-between small mb-1"><span>Profile completion</span><strong>{{ $institute->profileCompletion() }}%</strong></div>
    <div class="progress progress-fb"><div class="progress-bar" style="width: {{ $institute->profileCompletion() }}%"></div></div>
</div></div>
<form method="POST" action="{{ route('institute.profile.update') }}" class="panel">
    @csrf @method('PUT')
    <div class="panel-body"><div class="row">
        @include('partials.field', ['name' => 'name', 'label' => 'Institute name', 'value' => $institute->name, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'region', 'label' => 'Region', 'type' => 'select', 'options' => config('portal.regions'), 'plain' => true, 'value' => $institute->region, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'type', 'label' => 'Institute type', 'type' => 'select', 'options' => config('portal.institute_types'), 'value' => $institute->type, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'category', 'label' => 'Institute category', 'type' => 'select', 'options' => config('portal.institute_categories'), 'value' => $institute->category, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
        @include('partials.field', ['name' => 'address', 'label' => 'Address', 'value' => $institute->address, 'required' => true, 'wrap' => 'col-12 mb-3'])
        @include('partials.field', ['name' => 'focal_person', 'label' => "Focal person's name", 'value' => $institute->focal_person, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'phone', 'label' => 'Phone number', 'value' => $institute->phone, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $institute->email, 'required' => true, 'wrap' => 'col-md-4 mb-3'])
    </div>
    @if($institute->code)<p class="small text-muted">FBISE institute code: {{ $institute->code }}</p>@endif
    <button class="btn btn-primary">Save Profile</button></div>
</form>
@endsection
