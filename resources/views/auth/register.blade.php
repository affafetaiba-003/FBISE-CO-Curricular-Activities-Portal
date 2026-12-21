@extends('layouts.public')
@section('title', 'Institute Registration')
@section('content')
<div class="fb-page-head"><div class="container"><h1>Institute Registration</h1></div></div>
<section class="fb-section">
    <div class="container">
        <div class="alert alert-info">
            Registration is for FBISE affiliated schools and colleges. FBISE will verify your details before the account is activated.
            Only verified institutes can receive invitations and submit nominations.
        </div>
        <form method="POST" action="{{ route('register') }}" class="fb-card p-4">
            @csrf
            <h2 class="h6 text-primary mb-3">Institute details</h2>
            <div class="row">
                @include('partials.field', ['name' => 'name', 'label' => 'Institute name', 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                @include('partials.field', ['name' => 'region', 'label' => 'Region', 'type' => 'select', 'options' => config('portal.regions'), 'plain' => true, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                @include('partials.field', ['name' => 'type', 'label' => 'Institute type', 'type' => 'select', 'options' => config('portal.institute_types'), 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                @include('partials.field', ['name' => 'category', 'label' => 'Institute category', 'type' => 'select', 'options' => config('portal.institute_categories'), 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                @include('partials.field', ['name' => 'address', 'label' => 'Official address', 'required' => true, 'wrap' => 'col-12 mb-3'])
            </div>
            <h2 class="h6 text-primary mb-3 mt-2">Focal person</h2>
            <div class="row">
                @include('partials.field', ['name' => 'focal_person', 'label' => 'Focal person name', 'required' => true, 'wrap' => 'col-md-4 mb-3'])
                @include('partials.field', ['name' => 'phone', 'label' => 'Contact number', 'required' => true, 'wrap' => 'col-md-4 mb-3'])
                @include('partials.field', ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'required' => true, 'wrap' => 'col-md-4 mb-3'])
            </div>
            <h2 class="h6 text-primary mb-3 mt-2">Login details</h2>
            <div class="row">
                @include('partials.field', ['name' => 'username', 'label' => 'Username', 'required' => true, 'wrap' => 'col-md-4 mb-3', 'help' => 'Letters, numbers, dashes. At least 4 characters.'])
                @include('partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true, 'wrap' => 'col-md-4 mb-3', 'help' => 'At least 8 characters with letters and numbers.'])
                @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password', 'required' => true, 'wrap' => 'col-md-4 mb-3'])
            </div>
            <button class="btn btn-primary">Submit Registration</button>
            <a href="{{ route('login') }}" class="btn btn-link">Already registered? Login</a>
        </form>
    </div>
</section>
@endsection
