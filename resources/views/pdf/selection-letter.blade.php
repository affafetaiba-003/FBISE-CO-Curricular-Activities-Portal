@extends('pdf.layout')
@section('content')
<table class="kv">
    <tr><td class="k">Date</td><td>{{ optional($reply->selected_at)->format('d M Y') }}</td></tr>
    <tr><td class="k">Reference</td><td>{{ $reply->invitation->reference_no }} / SEL-{{ $reply->id }}</td></tr>
    <tr><td class="k">To</td><td>The Head of Institution,<br>{{ $reply->institute->name }}<br>{{ $reply->institute->address }}</td></tr>
</table>
<h1>Subject: Selection for {{ $reply->invitation->game->name }}</h1>
<p>With reference to your reply ({{ $reply->acknowledgement_no }}) to FBISE invitation {{ $reply->invitation->reference_no }}, the FBISE Sports Directorate is pleased to inform you that your institute has been selected for <strong>{{ $reply->invitation->game->name }}</strong>.</p>
@php $sel = $reply->players->where('pivot.is_selected', true); @endphp
@if($sel->isNotEmpty())
    <h2>Selected players</h2>
    <table class="grid">
        <thead><tr><th>#</th><th>Name</th><th>Father name</th><th>Class</th><th>Registration No.</th></tr></thead>
        <tbody>@foreach($sel as $p)<tr><td>{{ $loop->iteration }}</td><td>{{ $p->name }}</td><td>{{ $p->father_name }}</td><td>{{ $p->class }}</td><td>{{ $p->registration_no }}</td></tr>@endforeach</tbody>
    </table>
@endif
<p style="margin-top:14px">Further details regarding schedule and venue will be communicated through the portal.</p>
<p style="margin-top:40px">Sports Directorate<br>{{ config('portal.board_name') }}</p>
@endsection
