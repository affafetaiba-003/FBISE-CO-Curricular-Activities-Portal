@extends('layouts.dashboard')
@section('title', 'Ask FBISE')
@section('header', 'Ask FBISE')
@section('subheader', $invitation->reference_no.' · '.$invitation->game->name)
@section('content')
<form method="POST" action="{{ route('institute.queries.store', $invitation) }}" class="panel" style="max-width: 760px">
    @csrf
    <div class="panel-body">
        @include('partials.field', ['name' => 'subject', 'label' => 'Subject', 'required' => true])
        @include('partials.field', ['name' => 'body', 'label' => 'Your question', 'type' => 'textarea', 'rows' => 5, 'required' => true])
        <button class="btn btn-primary">Send Query</button>
        <a href="{{ route('institute.invitations.show', $invitation) }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
