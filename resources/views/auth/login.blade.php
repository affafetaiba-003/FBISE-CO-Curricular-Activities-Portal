@extends('layouts.public')
@section('title', 'Login')
@section('content')
<section class="fb-section tint">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="fb-card p-4">
                    <div class="text-center mb-3">
                        <img src="{{ asset(config('portal.logo')) }}" alt="" width="64" height="64">
                        <h1 class="h4 mt-2 mb-0 text-primary">Portal Login</h1>
                        <p class="text-muted small mb-0">For FBISE administrators and registered institutes</p>
                    </div>
                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label">Email or Username</label>
                            <input id="login" name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" autocomplete="username" required autofocus>
                            @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                                <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" aria-pressed="false">Show</button>
                            </div>
                            @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
                        </div>
                        <button class="btn btn-primary w-100">Login</button>
                    </form>
                    <hr>
                    <p class="small text-center mb-0">New institute? <a href="{{ route('register') }}">Register your institute</a> — accounts are activated after FBISE verification.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
