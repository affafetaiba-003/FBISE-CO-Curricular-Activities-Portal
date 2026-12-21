@extends('layouts.public')
@section('title', 'Contact')
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / Contact</div>
        <h1>Contact the Sports Directorate</h1>
        <p>For a quick question, the <strong>Need help?</strong> chat is fastest. For anything formal, write to us below. Registered institutes should use <strong>Queries &amp; Messages</strong> in their dashboard for questions about a specific invitation.</p>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <ul class="fb-contact-list">
                    <li><span>Office</span>Sports Directorate, FBISE</li>
                    <li><span>Address</span>{{ config('portal.contact.address') }}</li>
                    <li><span>Phone</span>{{ config('portal.contact.phone') }}</li>
                    <li><span>Email</span>{{ config('portal.contact.email') }}</li>
                </ul>
                @if(config('portal.contact.map_embed_url'))
                    <div class="ratio ratio-4x3 mt-4"><iframe src="{{ config('portal.contact.map_embed_url') }}" title="Map" loading="lazy"></iframe></div>
                @endif
            </div>
            <div class="col-lg-8">
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="row">
                        @include('partials.field', ['name' => 'name', 'label' => 'Your name', 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                        @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                        @include('partials.field', ['name' => 'phone', 'label' => 'Phone (optional)', 'wrap' => 'col-md-6 mb-3'])
                        @include('partials.field', ['name' => 'subject', 'label' => 'Subject', 'required' => true, 'wrap' => 'col-md-6 mb-3'])
                        @include('partials.field', ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'rows' => 6, 'required' => true, 'wrap' => 'col-12 mb-3'])
                    </div>
                    <button class="btn btn-primary px-4">Send message</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
