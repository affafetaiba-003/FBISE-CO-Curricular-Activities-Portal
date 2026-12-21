@php
    $links = [
        ['institute.dashboard', 'Dashboard', 'institute.dashboard'],
        ['institute.profile.edit', 'Institute Profile', 'institute.profile.*'],
        ['institute.players.index', 'Player Register', 'institute.players.*'],
        ['institute.teams.index', 'Team Profiles', 'institute.teams.*'],
        ['institute.invitations.index', 'Invitations Inbox', 'institute.invitations.*'],
        ['institute.replies.history', 'Submission History', 'institute.replies.*'],
        ['institute.selections.index', 'Selection Letters', 'institute.selections.*'],
        ['institute.queries.index', 'Queries & Messages', 'institute.queries.*'],
        ['notifications.index', 'Notifications', 'notifications.*'],
        ['account.edit', 'Account Settings', 'account.*'],
    ];
@endphp
<div class="nav-section">Institute</div>
@foreach ($links as [$route, $label, $pattern])
    <a href="{{ route($route) }}" class="nav-link @if(request()->routeIs($pattern)) active @endif">
        <span>{{ $label }}</span>
        @if($route === 'notifications.index' && ($unreadCount ?? 0) > 0)<span class="badge rounded-pill text-bg-warning">{{ $unreadCount }}</span>@endif
    </a>
@endforeach
