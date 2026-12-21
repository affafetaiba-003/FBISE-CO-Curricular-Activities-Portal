@extends('pdf.layout')
@section('content')
<h1>Selection List — {{ $invitation->game->name }}</h1>
<p class="muted">Invitation {{ $invitation->reference_no }} · {{ $replies->count() }} institute(s) selected</p>
<table class="grid">
    <thead><tr><th>#</th><th>Institute</th><th>Region</th><th>Selected players</th></tr></thead>
    <tbody>
    @foreach($replies as $r)
        <tr><td>{{ $loop->iteration }}</td><td>{{ $r->institute->name }}</td><td>{{ $r->institute->region }}</td>
            <td>{{ $r->players->where('pivot.is_selected', true)->map(fn ($p) => $p->name.' ('.$p->registration_no.')')->implode(', ') ?: '—' }}</td></tr>
    @endforeach
    </tbody>
</table>
@endsection
