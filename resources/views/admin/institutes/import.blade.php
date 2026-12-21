@extends('layouts.dashboard')
@section('title', 'Bulk Import Institutes')
@section('header', 'Bulk Import Institutes')
@section('content')
<div class="panel" style="max-width: 760px">
    <div class="panel-body">
        <ol class="small">
            <li>Download the <a href="{{ route('admin.institutes.template') }}">Excel template</a>.</li>
            <li>Fill one institute per row. <strong>region</strong> must match one of: {{ implode(', ', config('portal.regions')) }}.
                <strong>type</strong>: school or college. <strong>category</strong>: boys, girls or coed.</li>
            <li>Upload the file. Duplicates (same email, or same name in the same region) are skipped.</li>
            <li>Imported institutes are marked verified. Use <em>Send login / reset link</em> on each institute to email them a password link.</li>
        </ol>
        <form method="POST" action="{{ route('admin.institutes.import.store') }}" enctype="multipart/form-data">
            @csrf
            @include('partials.field', ['name' => 'file', 'label' => 'Spreadsheet (.xlsx, .xls or .csv)', 'type' => 'file', 'required' => true, 'attrs' => 'accept=".xlsx,.xls,.csv"'])
            <button class="btn btn-primary">Import</button>
        </form>
    </div>
</div>
@endsection
