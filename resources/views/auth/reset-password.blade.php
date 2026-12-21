@extends('layouts.public')
@section('title', 'Set New Password')
@section('content')
<section class="fb-section tint">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <form method="POST" action="{{ route('password.update') }}" class="fb-card p-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <h1 class="h5 text-primary">Set a new password</h1>
                    @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $email, 'required' => true])
                    @include('partials.field', ['name' => 'password', 'label' => 'New password', 'type' => 'password', 'required' => true, 'help' => 'At least 8 characters with letters and numbers.'])
                    @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm new password', 'type' => 'password', 'required' => true])
                    <button class="btn btn-primary w-100">Save Password</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
