<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Game;
use App\Models\Institute;
use App\Models\Invitation;
use App\Models\InvitationQuery;
use App\Models\InvitationRecipient;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $openRecipients = InvitationRecipient::with(['invitation', 'institute'])
            ->whereHas('invitation', fn ($q) => $q->published())->get();
        $statuses = $openRecipients->map(fn ($r) => $r->trackingStatus());

        $upcoming = Invitation::published()->where('deadline_at', '>=', now())
            ->with('game')->withCount('recipients')->orderBy('deadline_at')->take(8)->get()
            ->each(function (Invitation $inv) {
                $inv->submitted_count = $inv->replies()->where('status', '!=', 'draft')->count();
            });

        return view('admin.dashboard', [
            'stats' => [
                'institutes' => Institute::count(),
                'active_institutes' => Institute::active()->count(),
                'pending_registrations' => Institute::where('status', 'pending')->count(),
                'active_invitations' => Invitation::published()->where('deadline_at', '>=', now())->count(),
                'pending_replies' => $statuses->filter(fn ($s) => in_array($s, ['not_seen', 'seen', 'draft'], true))->count(),
                'overdue' => $statuses->filter(fn ($s) => $s === 'overdue')->count(),
                'awaiting_review' => $statuses->filter(fn ($s) => $s === 'submitted')->count(),
                'open_queries' => InvitationQuery::where('status', 'open')->count(),
                'running_games' => Game::active()->where('is_running', true)->count(),
            ],
            'upcoming' => $upcoming,
            'activity' => AuditLog::with('user')->latest('created_at')->take(10)->get(),
        ]);
    }
}
