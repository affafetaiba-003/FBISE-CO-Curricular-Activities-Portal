@extends('layouts.public')
@section('title', 'FAQs')
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / FAQs</div>
        <h1>Frequently asked questions</h1>
        <p>Can't find your answer? Use the <strong>Need help?</strong> button at the bottom of the page to ask the Sports Directorate.</p>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <div class="fb-prose" style="max-width: 820px">
            @forelse ($groups as $category => $faqs)
                <h2 class="@if($loop->first) mt-0 @endif">{{ $category }}</h2>
                <div class="accordion accordion-flush border-top mb-4" id="faq-{{ $loop->index }}">
                    @foreach ($faqs as $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}" aria-expanded="false">{{ $faq->question }}</button></h3>
                            <div id="faq{{ $faq->id }}" class="accordion-collapse collapse" data-bs-parent="#faq-{{ $loop->parent->index }}"><div class="accordion-body letter-body">{{ $faq->answer }}</div></div>
                        </div>
                    @endforeach
                </div>
            @empty
                <p class="fb-empty">FAQs will be published soon.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
