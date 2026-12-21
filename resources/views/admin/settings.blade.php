@extends('layouts.dashboard')
@section('title', 'Settings')
@section('header', 'Portal Settings')
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="panel" style="max-width: 820px">
    @csrf @method('PUT')
    <div class="panel-body">
        @include('partials.field', ['name' => 'eligibility_cutoff_date', 'label' => 'Default age eligibility cut-off date', 'type' => 'date', 'value' => $cutoff, 'help' => 'Player ages are calculated on this date unless an invitation sets its own. If empty, 31 December of the current year is used.'])
        @include('partials.field', ['name' => 'home_welcome', 'label' => 'Homepage welcome text', 'type' => 'textarea', 'rows' => 5, 'value' => $welcome])
        <p class="small text-muted">Branding, contact details and email settings are configured in the server's <code>.env</code> file (see <code>config/portal.php</code>).</p>
        <button class="btn btn-primary">Save Settings</button>
    </div>
</form>
@endsection
