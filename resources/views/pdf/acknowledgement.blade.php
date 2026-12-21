@extends('pdf.layout')
@section('content')
<h1>Acknowledgement Receipt</h1>
<p><span class="stamp">{{ strtoupper($reply->statusLabel()) }}</span></p>
<table class="kv">
    <tr><td class="k">Acknowledgement No.</td><td><strong>{{ $reply->acknowledgement_no }}</strong></td></tr>
    <tr><td class="k">Institute</td><td>{{ $reply->institute->name }}</td></tr>
    <tr><td class="k">Region / Type</td><td>{{ $reply->institute->region }} · {{ $reply->institute->typeLabel() }} · {{ $reply->institute->categoryLabel() }}</td></tr>
    <tr><td class="k">Focal person</td><td>{{ $reply->institute->focal_person }} · {{ $reply->institute->phone }}</td></tr>
    <tr><td class="k">Invitation reference</td><td>{{ $reply->invitation->reference_no }}</td></tr>
    <tr><td class="k">Game</td><td>{{ $reply->invitation->game->name }}</td></tr>
    <tr><td class="k">Reply type</td><td>{{ $reply->invitation->replyTypeLabel() }}</td></tr>
    <tr><td class="k">Submitted on</td><td>{{ optional($reply->submitted_at)->format('d M Y, h:i:s A') }}</td></tr>
    <tr><td class="k">Current status</td><td>{{ $reply->statusLabel() }}</td></tr>
</table>
@if($reply->type === 'participation')
    <h2>Participation decision</h2>
    <p>{{ $reply->participating ? 'The institute will participate.' : 'The institute will not participate.' }}
        @if(!$reply->participating && $reply->non_participation_reason)<br>Reason: {{ $reply->non_participation_reason }}@endif</p>
@else
    <h2>Nominated players ({{ $reply->players->count() }})</h2>
    <table class="grid">
        <thead><tr><th>#</th><th>Name</th><th>Father name</th><th>Date of birth</th><th>Class</th><th>Registration No.</th></tr></thead>
        <tbody>@foreach($reply->players as $p)<tr><td>{{ $loop->iteration }}</td><td>{{ $p->name }}</td><td>{{ $p->father_name }}</td><td>{{ $p->date_of_birth->format('d M Y') }}</td><td>{{ $p->class }}</td><td>{{ $p->registration_no }}</td></tr>@endforeach</tbody>
    </table>
    <p>Coach: {{ $reply->coach_name ?? '—' }} {{ $reply->coach_phone }} &nbsp;&nbsp; Manager: {{ $reply->manager_name ?? '—' }} {{ $reply->manager_phone }}</p>
@endif
<p class="muted" style="margin-top:20px">This receipt confirms that the above reply was received by the FBISE Sports Directorate through the portal. It does not confirm approval or selection.</p>
@endsection
