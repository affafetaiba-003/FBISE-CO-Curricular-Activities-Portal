@extends('layouts.dashboard')
@section('title', 'FAQ')
@section('header', $faq->exists ? 'Edit FAQ' : 'Add FAQ')
@section('content')
<form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="panel" style="max-width: 820px">
    @csrf @if($faq->exists) @method('PUT') @endif
    <div class="panel-body"><div class="row">
        @include('partials.field', ['name' => 'category', 'label' => 'Category', 'value' => $faq->category, 'required' => true, 'wrap' => 'col-md-8 mb-3', 'help' => 'e.g. Registration, Login, Team Nomination'])
        @include('partials.field', ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'value' => $faq->sort_order, 'wrap' => 'col-md-4 mb-3'])
        @include('partials.field', ['name' => 'question', 'label' => 'Question', 'value' => $faq->question, 'required' => true, 'wrap' => 'col-12 mb-3'])
        @include('partials.field', ['name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rows' => 5, 'value' => $faq->answer, 'required' => true, 'wrap' => 'col-12 mb-3'])
    </div>
    <div class="form-check mb-3"><input type="hidden" name="is_published" value="0"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub" @checked(old('is_published', $faq->is_published))><label class="form-check-label" for="pub">Published</label></div>
    <button class="btn btn-primary">Save</button></div>
</form>
@endsection
