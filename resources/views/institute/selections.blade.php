@extends('layouts.dashboard')
@section('title', 'Selection Letters')
@section('header', 'Selection Letters')
@section('content')
@forelse($replies as $r)
    <div class="panel mb-3">
        <div class="panel-head">{{ $r->invitation->game->name }} <span class="small fw-normal">{{ $r->invitation->reference_no }} · selected {{ optional($r->selected_at)->format('d M Y') }}</span>
            <a href="{{ route('institute.selections.letter', $r->id) }}" class="btn btn-sm btn-primary">Download Letter (PDF)</a></div>
        @php $sel = $r->players->where('pivot.is_selected', true); @endphp
        @if($sel->isNotEmpty())
            <ul class="list-group list-group-flush small">@foreach($sel as $p)<li class="list-group-item">{{ $p->name }} · Class {{ $p->class }} · {{ $p->registration_no }}</li>@endforeach</ul>
        @endif
    </div>
@empty
    <div class="panel panel-body text-muted">No selections yet. When FBISE selects your team, the letter will appear here.</div>
@endforelse
@endsection
