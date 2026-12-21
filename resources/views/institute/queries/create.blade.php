@extends('layouts.dashboard')
@section('title', 'Ask FBISE')
@section('header', 'Ask FBISE')
@section('subheader', $invitation ? $invitation->reference_no.' · '.$invitation->game->name : 'Send a question to the FBISE Sports Directorate')
@section('content')
<form method="POST" action="{{ $invitation ? route('institute.queries.store', $invitation) : route('institute.queries.store-general') }}" class="panel" style="max-width: 760px">
    @csrf
    <div class="panel-body">
        @unless($invitation)
            @include('partials.field', ['name' => 'invitation_id', 'label' => 'Related invitation (optional)', 'type' => 'select',
                'options' => $invitations->mapWithKeys(fn ($i) => [$i->id => $i->reference_no.' — '.\Illuminate\Support\Str::limit($i->subject, 60)])->all(),
                'help' => $invitations->isEmpty() ? 'No invitations received yet — your question will be sent as a general query.' : 'Leave empty for a general question.'])
        @endunless
        @include('partials.field', ['name' => 'subject', 'label' => 'Subject', 'required' => true])
        @include('partials.field', ['name' => 'body', 'label' => 'Your question', 'type' => 'textarea', 'rows' => 5, 'required' => true])
        <button class="btn btn-primary">Send Query</button>
        <a href="{{ $invitation ? route('institute.invitations.show', $invitation) : route('institute.queries.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
