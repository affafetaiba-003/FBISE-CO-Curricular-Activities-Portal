@extends('layouts.dashboard')
@section('title', 'Account Settings')
@section('header', 'Account Settings')
@section('content')
<div class="row g-3">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('account.update') }}" class="panel">
            @csrf @method('PUT')
            <div class="panel-head">Account details</div>
            <div class="panel-body">
                <p class="small text-muted">Role: {{ $user->roleLabel() }} · Username: {{ $user->username ?? '—' }}</p>
                @include('partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $user->name, 'required' => true])
                @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user->email, 'required' => true])
                @include('partials.field', ['name' => 'phone', 'label' => 'Phone', 'value' => $user->phone])
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
    <div class="col-lg-6">
        <form method="POST" action="{{ route('account.password') }}" class="panel">
            @csrf @method('PUT')
            <div class="panel-head">Change password</div>
            <div class="panel-body">
                @include('partials.field', ['name' => 'current_password', 'label' => 'Current password', 'type' => 'password', 'required' => true])
                @include('partials.field', ['name' => 'password', 'label' => 'New password', 'type' => 'password', 'required' => true, 'help' => 'At least 8 characters with letters and numbers.'])
                @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm new password', 'type' => 'password', 'required' => true])
                <button class="btn btn-primary">Change Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
