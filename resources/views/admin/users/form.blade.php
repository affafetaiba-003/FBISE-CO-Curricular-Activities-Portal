@extends('layouts.dashboard')
@section('title', 'Add Administrator')
@section('header', 'Add Administrator')
@section('content')
<form method="POST" action="{{ route('admin.users.store') }}" class="panel" style="max-width: 640px">
    @csrf
    <div class="panel-body">
        @include('partials.field', ['name' => 'name', 'label' => 'Full name', 'required' => true])
        @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true])
        @include('partials.field', ['name' => 'username', 'label' => 'Username', 'required' => true])
        @include('partials.field', ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['admin' => 'FBISE Admin', 'super_admin' => 'Super Admin'], 'value' => 'admin', 'required' => true])
        <p class="small text-muted">A link to set the password will be emailed to the new administrator.</p>
        <button class="btn btn-primary">Create Account</button>
    </div>
</form>
@endsection
