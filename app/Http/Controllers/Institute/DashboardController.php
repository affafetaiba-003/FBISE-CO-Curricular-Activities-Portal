<?php

namespace App\Http\Controllers\Institute;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $institute = $this->institute();
        $recipients = $institute->recipients()->with(['invitation.game'])
            ->whereHas('invitation', fn ($q) => $q->published())->get();
        $replies = $institute->replies()->get()->keyBy('invitation_id');

        $rows = $recipients->map(fn ($r) => [
            'recipient' => $r,
            'reply' => $replies->get($r->invitation_id),
            'status' => $r->trackingStatus($replies->get($r->invitation_id)),
        ]);

        $pending = $rows->filter(fn ($row) => in_array($row['status'], ['not_seen', 'seen', 'draft', 'returned'], true)
            || ($row['status'] === 'submitted' && ! $row['recipient']->isPastDeadline()))
            ->sortBy(fn ($row) => $row['recipient']->effectiveDeadline())->values();

        return view('institute.dashboard', [
            'institute' => $institute,
            'stats' => [
                'received' => $recipients->count(),
                'pending' => $rows->filter(fn ($r) => in_array($r['status'], ['not_seen', 'seen', 'draft'], true))->count(),
                'submitted' => $replies->where('status', 'submitted')->count(),
                'returned' => $replies->where('status', 'returned')->count(),
                'approved' => $replies->where('status', 'approved')->count(),
                'selected' => $replies->where('status', 'selected')->count(),
                'unread' => auth()->user()->unreadNotifications()->count(),
            ],
            'pending' => $pending,
        ]);
    }
}
