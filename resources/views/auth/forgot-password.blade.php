@extends('layouts.public')
@section('title', 'Forgot Password')
@section('content')
<section class="fb-section tint">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <form method="POST" action="{{ route('password.email') }}" class="fb-card p-4">
                    @csrf
                    <h1 class="h5 text-primary">Reset your password</h1>
                    <p class="small text-muted">Enter the email address registered with the portal. We will send you a link to set a new password.</p>
                    @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true])
                    <button class="btn btn-primary w-100">Email Reset Link</button>
                    <div class="text-center mt-3"><a href="{{ route('login') }}" class="small">Back to login</a></div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
