<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') | FBISE {{ config('portal.portal_name') }}</title>
    <meta name="description" content="FBISE Sports Management Portal — sports invitations, events, trials, athlete stories, news and gallery for FBISE affiliated institutions.">
    <meta name="theme-color" content="#0b2545">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/js/app.js'])
</head>
<body>
<a href="#main" class="skip-link">Skip to main content</a>

<div class="fb-utility">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Sports Directorate, {{ config('portal.board_name') }}</span>
        <span>
            <a href="{{ config('portal.main_website') }}" target="_blank" rel="noopener">FBISE Main Website</a>
            <span class="sep">|</span>
            <a href="{{ route('contact') }}">Contact</a>
            <span class="sep">|</span>
            <a href="{{ route('faqs') }}">Help</a>
        </span>
    </div>
</div>

<header class="fb-header">
    <div class="container d-flex align-items-center justify-content-between gap-3 flex-wrap">
        <a href="{{ route('home') }}" class="fb-brand">
            <img src="{{ asset(config('portal.logo')) }}" alt="FBISE emblem" class="fb-logo">
            <div>
                <div class="fb-board">{{ config('portal.board_name') }}</div>
                <div class="fb-portal">Sports <span>Management Portal</span></div>
            </div>
        </a>
        <div class="fb-header-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-3">My Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="link-quiet d-none d-sm-inline">Register your institute</a>
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-3">Login</a>
            @endauth
        </div>
    </div>
</header>

<nav class="navbar navbar-expand-lg fb-nav py-0" aria-label="Main navigation">
    <div class="container">
        <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">Menu</button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav">
                @php
                    $links = [
                        'home' => ['Home', 'home'],
                        'games.index' => ['Sports', 'games.*'],
                        'events.index' => ['Events & Trials', 'events.*'],
                        'spotlight.index' => ['Athlete Spotlight', 'spotlight.*'],
                        'notices.index' => ['Notifications', 'notices.*'],
                        'news.index' => ['News', 'news.*'],
                        'gallery.index' => ['Gallery', 'gallery.*'],
                        'about' => ['About', 'about'],
                        'contact' => ['Contact', 'contact'],
                    ];
                @endphp
                @foreach ($links as $route => [$label, $pattern])
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs($pattern)) active @endif" href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>

@if (! empty($tickerItems))
    <div class="fb-ticker" data-ticker data-src="{{ route('ticker') }}" role="region" aria-label="Latest sports announcements">
        <div class="container">
            <div class="fb-ticker-label"><span class="pulse" aria-hidden="true"></span>Latest</div>
            <div class="fb-ticker-viewport">
                <div class="fb-ticker-track" data-ticker-track>
                    @foreach ($tickerItems as $t)
                        <a class="fb-ticker-item" href="{{ $t['url'] }}"><span class="t-kind @if($t['label'] === 'Today') today @endif">{{ $t['label'] }}</span><span class="t-text">{{ $t['text'] }}</span></a>
                    @endforeach
                </div>
            </div>
            <button type="button" class="fb-ticker-toggle d-none d-md-inline" data-ticker-toggle aria-pressed="false">Pause</button>
        </div>
    </div>
@endif

<main id="main">
    @include('partials.flash', ['container' => true])
    @yield('content')
</main>

<footer class="fb-footer">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="fb-foot-brand mb-2">FBISE Sports Directorate</div>
                <p class="mb-3">Bringing sports invitations, nominations, trials and results for FBISE affiliated schools and colleges into one place.</p>
                <ul class="list-unstyled mb-0">
                    <li>{{ config('portal.contact.address') }}</li>
                    <li>Phone: {{ config('portal.contact.phone') }}</li>
                    <li>Email: {{ config('portal.contact.email') }}</li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Sports</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('games.index') }}">Sports &amp; Rules</a></li>
                    <li><a href="{{ route('events.index') }}">Events &amp; Trials</a></li>
                    <li><a href="{{ route('spotlight.index') }}">Athlete Spotlight</a></li>
                    <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Students</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('games.index') }}">Eligibility</a></li>
                    <li><a href="{{ route('news.index') }}">Sports News</a></li>
                    <li><a href="{{ route('faqs') }}">FAQs</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Institutions</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('login') }}">Institute Login</a></li>
                    <li><a href="{{ route('register') }}">Registration</a></li>
                    <li><a href="{{ route('notices.index') }}">Notifications</a></li>
                    <li><a href="{{ route('contact') }}">Contact Directorate</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>FBISE</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ config('portal.main_website') }}" target="_blank" rel="noopener">Main Website</a></li>
                    <li><a href="{{ route('about') }}#privacy">Privacy Policy</a></li>
                    <li><a href="{{ route('about') }}#terms">Terms &amp; Conditions</a></li>
                </ul>
                @php $social = array_filter(config('portal.social')); @endphp
                @if ($social)
                    <h5 class="mt-3">Follow FBISE</h5>
                    <ul class="list-unstyled">
                        @foreach ($social as $name => $url)
                            <li><a href="{{ $url }}" target="_blank" rel="noopener">{{ ucfirst($name) }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
    <div class="fb-copy py-3">
        <div class="container d-flex justify-content-between flex-wrap gap-2">
            <span>&copy; {{ now()->year }} {{ config('portal.board_name') }}. All rights reserved.</span>
            <span>Sports Management Portal</span>
        </div>
    </div>
</footer>

@include('partials.support-chat')
@stack('scripts')
</body>
</html>
