@extends('layouts.dashboard')
@section('title', 'Selections')
@section('header', 'Selected Teams')
@section('subheader', $invitation->reference_no.' · '.$invitation->game->name)
@section('actions')
    <a href="{{ route('admin.invitations.selections.export', [$invitation, 'format' => 'pdf']) }}" class="btn btn-sm btn-outline-primary">Selection List (PDF)</a>
    <a href="{{ route('admin.invitations.selections.export', [$invitation, 'format' => 'xlsx']) }}" class="btn btn-sm btn-outline-primary">Selection List (Excel)</a>
@endsection
@section('content')
@forelse($replies as $r)
    <div class="panel mb-3">
        <div class="panel-head">{{ $r->institute->name }} <span class="small fw-normal">{{ $r->institute->region }} · selected {{ optional($r->selected_at)->format('d M Y') }}
            · <a href="{{ route('admin.replies.letter', $r) }}">Letter</a></span></div>
        @php $selected = $r->players->where('pivot.is_selected', true); @endphp
        @if($selected->isNotEmpty())
            <ul class="list-group list-group-flush small">@foreach($selected as $p)<li class="list-group-item">{{ $p->name }} s/d/o {{ $p->father_name }} · Class {{ $p->class }} · {{ $p->registration_no }}</li>@endforeach</ul>
        @else
            <div class="panel-body small text-muted">Institute selected (no individual player list).</div>
        @endif
    </div>
@empty
    <div class="panel panel-body text-muted">No teams have been selected for this invitation yet.</div>
@endforelse
@endsection
