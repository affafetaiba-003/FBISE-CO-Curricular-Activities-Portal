<?php

namespace App\Providers;

use App\Models\InvitationQuery;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Counters shown in the dashboard header and sidebar.
        View::composer('layouts.dashboard', function ($view) {
            $user = auth()->user();
            if (! $user) {
                return;
            }
            $view->with('unreadCount', $user->unreadNotifications()->count());
            $view->with('openQueries', $user->isAdmin()
                ? InvitationQuery::where('status', 'open')->count()
                : 0);
            $view->with('pendingRegistrations', $user->isAdmin()
                ? \App\Models\Institute::where('status', 'pending')->count()
                : 0);
            $view->with('unreadSupport', $user->isAdmin()
                ? \App\Models\SupportChatMessage::where('sender', 'visitor')->whereNull('read_at')->distinct()->count('support_chat_id')
                : 0);
        });

        // Ticker items for every public page
        View::composer('layouts.public', function ($view) {
            try {
                $view->with('tickerItems', \App\Support\Ticker::items());
            } catch (\Throwable $e) {
                $view->with('tickerItems', []); // e.g. before migrations have run
            }
        });
    }
}
