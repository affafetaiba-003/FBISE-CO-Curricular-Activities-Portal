@extends('pdf.layout')
@section('content')
<h1>{{ $title }}</h1>
<p class="muted">
    @foreach(array_filter($filters) as $k => $v){{ ucwords(str_replace('_', ' ', $k)) }}: {{ $k === 'game_id' ? optional(\App\Models\Game::find($v))->name : $v }} · @endforeach
    {{ count($report['rows']) }} row(s)
</p>
<table class="grid">
    <thead><tr>@foreach($report['headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse($report['rows'] as $row)<tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
    @empty<tr><td colspan="{{ count($report['headers']) }}">No records.</td></tr>@endforelse
    </tbody>
</table>
@endsection
