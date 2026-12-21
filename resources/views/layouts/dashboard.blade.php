<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | FBISE Sports Portal</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
</head>
<body class="dash-body">
<a href="#main" class="skip-link">Skip to main content</a>
@php $user = auth()->user(); @endphp
<header class="dash-header d-flex align-items-center px-3 gap-3 sticky-top">
    <button class="btn btn-sm btn-outline-light d-lg-none" data-sidebar-toggle aria-label="Menu">Menu</button>
    <a href="{{ route($user->dashboardRoute()) }}" class="d-flex align-items-center gap-2">
        <img src="{{ asset(config('portal.logo')) }}" alt="FBISE" class="fb-logo p-1">
        <span class="fw-semibold d-none d-sm-inline">FBISE Sports Management Portal</span>
    </a>
    <div class="ms-auto d-flex align-items-center gap-3">
        <a href="{{ route('home') }}" class="small d-none d-md-inline" target="_blank">View public site</a>
        <a href="{{ route('notifications.index') }}" class="position-relative small" aria-label="Notifications">
            Notifications
            @if(($unreadCount ?? 0) > 0)<span class="badge rounded-pill text-bg-warning ms-1">{{ $unreadCount }}</span>@endif
        </a>
        <div class="dropdown">
            <a href="#" class="dropdown-toggle small" data-bs-toggle="dropdown" aria-expanded="false">{{ $user->isInstitute() ? \Illuminate\Support\Str::limit($user->institute?->name, 28) : $user->name }}</a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small text-muted">{{ $user->roleLabel() }}</span></li>
                <li><a class="dropdown-item" href="{{ route('account.edit') }}">Account Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Sign out</button></form></li>
            </ul>
        </div>
    </div>
</header>

<div class="d-flex">
    <nav class="dash-sidebar py-2" aria-label="Dashboard navigation">
        @if ($user->isAdmin())
            @include('partials.admin-nav')
        @else
            @include('partials.institute-nav')
        @endif
    </nav>
    <main id="main" class="dash-main p-3 p-lg-4">
        @hasSection('header')
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h1 class="dash-title">@yield('header')</h1>
                    @hasSection('subheader')<div class="text-muted small">@yield('subheader')</div>@endif
                </div>
                <div class="d-flex gap-2 flex-wrap">@yield('actions')</div>
            </div>
        @endif
        @include('partials.flash')
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
