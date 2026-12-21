@php
    $item = fn ($route, $label, $pattern = null, $badge = 0) => [$route, $label, $pattern ?? $route, $badge];
    $sections = [
        'Overview' => [
            $item('admin.dashboard', 'Dashboard'),
        ],
        'Sports Administration' => [
            $item('admin.institutes.index', 'Institutes', 'admin.institutes.*', $pendingRegistrations ?? 0),
            $item('admin.games.index', 'Games', 'admin.games.*'),
            $item('admin.invitations.index', 'Invitations & Tracking', 'admin.invitations.*'),
            $item('admin.replies.index', 'Submitted Replies & Selection', 'admin.replies.*'),
            $item('admin.queries.index', 'Institute Queries', 'admin.queries.*', $openQueries ?? 0),
            $item('admin.support.index', 'Support Chat', 'admin.support.*', $unreadSupport ?? 0),
        ],
        'Website Content' => [
            $item('admin.news.index', 'News & Announcements', 'admin.news.*'),
            $item('admin.events.index', 'Events & Trials', 'admin.events.*'),
            $item('admin.athletes.index', 'Athlete Spotlight', 'admin.athletes.*'),
            $item('admin.gallery.index', 'Gallery', 'admin.gallery.*'),
            $item('admin.faqs.index', 'FAQs', 'admin.faqs.*'),
            $item('admin.contact-messages.index', 'Contact Messages', 'admin.contact-messages.*'),
        ],
        'Records' => [
            $item('admin.reports.index', 'Reports & Exports', 'admin.reports.*'),
            $item('admin.audit.index', 'Activity Logs', 'admin.audit.*'),
            $item('notifications.index', 'Notifications', 'notifications.*'),
        ],
        'System' => array_filter([
            auth()->user()->isSuperAdmin() ? $item('admin.users.index', 'Administrators', 'admin.users.*') : null,
            $item('admin.settings.edit', 'Settings', 'admin.settings.*'),
            $item('account.edit', 'My Profile', 'account.*'),
        ]),
    ];
@endphp
@foreach ($sections as $title => $links)
    <div class="nav-section">{{ $title }}</div>
    @foreach ($links as [$route, $label, $pattern, $badge])
        <a href="{{ route($route) }}" class="nav-link @if(request()->routeIs($pattern)) active @endif">
            <span>{{ $label }}</span>
            @if($badge > 0)<span class="badge rounded-pill text-bg-warning">{{ $badge }}</span>@endif
        </a>
    @endforeach
@endforeach
