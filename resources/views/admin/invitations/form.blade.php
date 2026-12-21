@extends('layouts.dashboard')
@section('title', 'Invitation')
@section('header', $invitation->exists ? 'Edit Draft '.$invitation->reference_no : ($parent ? 'Issue Amendment to '.$parent->reference_no : 'New Invitation'))
@section('subheader', 'The reference number is generated automatically. Published invitations cannot be edited.')
@section('content')
@php
    $criteria = old('recipient_mode') ? [
        'mode' => old('recipient_mode'), 'regions' => old('regions', []), 'types' => old('types', []),
        'categories' => old('categories', []), 'institute_ids' => old('institute_ids', []),
    ] : ($invitation->recipient_criteria ?? ['mode' => 'all']);
    $mode = $criteria['mode'] ?? 'all';
@endphp
<form method="POST" enctype="multipart/form-data"
      action="{{ $invitation->exists ? route('admin.invitations.update', $invitation) : route('admin.invitations.store') }}"
      data-recipient-form data-count-url="{{ route('admin.invitations.recipient-count') }}">
    @csrf @if($invitation->exists) @method('PUT') @endif
    @if($parent)<input type="hidden" name="parent_id" value="{{ $parent->id }}">@endif
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="panel mb-3">
                <div class="panel-head">Letter</div>
                <div class="panel-body">
                    @if($parent)<div class="alert alert-info small">This amendment will be linked to <strong>{{ $parent->reference_no }}</strong>. The original invitation stays unchanged.</div>@endif
                    <div class="row">
                        @include('partials.field', ['name' => 'game_id', 'label' => 'Related game', 'type' => 'select', 'options' => $games->pluck('name', 'id')->all(), 'value' => $invitation->game_id, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                        @include('partials.field', ['name' => 'reply_type', 'label' => 'Reply form type', 'type' => 'select', 'options' => config('portal.reply_types'), 'value' => $invitation->reply_type, 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                        @include('partials.field', ['name' => 'subject', 'label' => 'Subject', 'value' => $invitation->subject, 'required' => true, 'wrap' => 'col-12 mb-3'])
                        @include('partials.field', ['name' => 'body', 'label' => 'Invitation body', 'type' => 'textarea', 'rows' => 10, 'value' => $invitation->body, 'required' => true, 'wrap' => 'col-12 mb-3'])
                    </div>
                </div>
            </div>
            <div class="panel">
                <div class="panel-head">Recipients <span class="fw-normal small">Selected: <strong id="recipient-count">…</strong> active institute(s)</span></div>
                <div class="panel-body">
                    @foreach(['all' => 'All registered institutes', 'filtered' => 'Filter by region / type / category', 'selected' => 'Select individual institutes'] as $k => $v)
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="recipient_mode" id="rm_{{ $k }}" value="{{ $k }}" @checked($mode === $k)><label class="form-check-label" for="rm_{{ $k }}">{{ $v }}</label></div>
                    @endforeach
                    <div data-recipient-panel="filtered" class="mt-3 {{ $mode === 'filtered' ? '' : 'd-none' }}">
                        <div class="row">
                            <div class="col-md-5"><div class="small fw-semibold mb-1">Regions</div>
                                @foreach(config('portal.regions') as $r)<div class="form-check"><input class="form-check-input" type="checkbox" name="regions[]" value="{{ $r }}" id="reg{{ $loop->index }}" @checked(in_array($r, $criteria['regions'] ?? []))><label class="form-check-label small" for="reg{{ $loop->index }}">{{ $r }}</label></div>@endforeach</div>
                            <div class="col-md-3"><div class="small fw-semibold mb-1">Type</div>
                                @foreach(config('portal.institute_types') as $k => $v)<div class="form-check"><input class="form-check-input" type="checkbox" name="types[]" value="{{ $k }}" id="t{{ $k }}" @checked(in_array($k, $criteria['types'] ?? []))><label class="form-check-label small" for="t{{ $k }}">{{ $v }}s only</label></div>@endforeach</div>
                            <div class="col-md-4"><div class="small fw-semibold mb-1">Category</div>
                                @foreach(config('portal.institute_categories') as $k => $v)<div class="form-check"><input class="form-check-input" type="checkbox" name="categories[]" value="{{ $k }}" id="c{{ $k }}" @checked(in_array($k, $criteria['categories'] ?? []))><label class="form-check-label small" for="c{{ $k }}">{{ $v }}</label></div>@endforeach</div>
                        </div>
                        <p class="small text-muted mt-2 mb-0">Leave a group empty to include all of it.</p>
                    </div>
                    <div data-recipient-panel="selected" class="mt-3 {{ $mode === 'selected' ? '' : 'd-none' }}">
                        <input id="institute-search" class="form-control form-control-sm mb-2" placeholder="Search institutes…" aria-label="Search institutes">
                        <div class="border rounded p-2" style="max-height: 280px; overflow-y: auto">
                            @forelse($institutes as $i)
                                <div class="form-check" data-institute-row="{{ strtolower($i->name.' '.$i->region) }}">
                                    <input class="form-check-input" type="checkbox" name="institute_ids[]" value="{{ $i->id }}" id="inst{{ $i->id }}" @checked(in_array($i->id, array_map('intval', $criteria['institute_ids'] ?? [])))>
                                    <label class="form-check-label small" for="inst{{ $i->id }}">{{ $i->name }} <span class="text-muted">· {{ $i->region }} · {{ $i->typeLabel() }}</span></label>
                                </div>
                            @empty
                                <p class="small text-muted mb-0">No active institutes yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="panel mb-3">
                <div class="panel-head">Dates</div>
                <div class="panel-body">
                    @include('partials.field', ['name' => 'deadline_at', 'label' => 'Reply deadline (date & time)', 'type' => 'datetime-local', 'value' => optional($invitation->deadline_at)->format('Y-m-d\TH:i'), 'required' => true])
                    @include('partials.field', ['name' => 'eligibility_cutoff_date', 'label' => 'Age eligibility cut-off date', 'type' => 'date', 'value' => optional($invitation->eligibility_cutoff_date)->format('Y-m-d'), 'help' => 'Player age is calculated on this date. Leave empty to use the default from Settings.'])
                    @include('partials.field', ['name' => 'publish_at', 'label' => 'Schedule publication (optional)', 'type' => 'datetime-local', 'value' => optional($invitation->publish_at)->format('Y-m-d\TH:i')])
                </div>
            </div>
            <div class="panel mb-3">
                <div class="panel-head">Documents</div>
                <div class="panel-body">
                    @include('partials.field', ['name' => 'letter', 'label' => 'Signed official letter (PDF)', 'type' => 'file', 'attrs' => 'accept="application/pdf"', 'help' => $invitation->letter_name ? 'Current: '.$invitation->letter_name : null])
                    @include('partials.field', ['name' => 'attachments[]', 'id' => 'attachments', 'label' => 'Supporting documents (up to 5)', 'type' => 'file', 'attrs' => 'multiple accept=".pdf,.jpg,.jpeg,.png"'])
                </div>
            </div>
            <div class="panel">
                <div class="panel-body d-grid gap-2">
                    <button name="action" value="draft" class="btn btn-outline-primary">Save as Draft</button>
                    <button name="action" value="schedule" class="btn btn-outline-primary">Schedule Publication</button>
                    <button name="action" value="publish" class="btn btn-primary" data-confirm="Publish this invitation now? Published invitations cannot be edited — changes must be issued as an amendment.">Publish Now</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
