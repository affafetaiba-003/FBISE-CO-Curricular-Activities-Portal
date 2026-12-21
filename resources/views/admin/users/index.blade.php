@extends('layouts.dashboard')
@section('title', 'Administrators')
@section('header', 'Administrator Accounts')
@section('actions')<a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">Add Administrator</a>@endsection
@section('content')
<div class="panel"><div class="table-responsive"><table class="table table-fb">
    <thead><tr><th>Name</th><th>Email</th><th>Username</th><th>Role</th><th>Status</th><th>Last login</th><th></th></tr></thead>
    <tbody>
    @foreach($users as $u)
        <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->username }}</td><td>{{ $u->roleLabel() }}</td>
            <td>@include('partials.status', ['status' => $u->is_active ? 'active' : 'inactive'])</td>
            <td class="small">{{ optional($u->last_login_at)->format('d M Y, h:i A') ?? 'Never' }}</td>
            <td class="text-end">@if($u->id !== auth()->id())<form method="POST" action="{{ route('admin.users.toggle', $u) }}" data-confirm="{{ $u->is_active ? 'Deactivate' : 'Reactivate' }} this administrator?">@csrf<button class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $u->is_active ? 'Deactivate' : 'Reactivate' }}</button></form>@endif</td></tr>
    @endforeach
    </tbody></table></div></div>
@endsection
