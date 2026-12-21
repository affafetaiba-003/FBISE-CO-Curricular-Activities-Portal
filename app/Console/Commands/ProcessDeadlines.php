<?php

namespace App\Console\Commands;

use App\Models\Invitation;
use App\Services\InvitationPublisher;
use App\Support\Notify;
use Illuminate\Console\Command;

class ProcessDeadlines extends Command
{
    protected $signature = 'portal:process-deadlines';

    protected $description = 'Publish scheduled invitations, send 2-day deadline reminders and notify admins of passed deadlines';

    public function handle(InvitationPublisher $publisher): int
    {
        // 1. Scheduled invitations whose publish time has arrived.
        Invitation::where('status', 'scheduled')->where('publish_at', '<=', now())->get()
            ->each(fn ($inv) => $publisher->publish($inv));

        // 2. Reminders N days before the deadline for institutes that have not submitted.
        $days = (int) config('portal.reminder_days_before_deadline', 2);
        Invitation::published()->whereNull('reminder_sent_at')
            ->whereBetween('deadline_at', [now(), now()->addDays($days)])
            ->with(['recipients.institute.user', 'game'])->get()
            ->each(function (Invitation $inv) {
                foreach ($inv->recipients as $recipient) {
                    if (in_array($recipient->trackingStatus(), ['not_seen', 'seen', 'draft'], true)) {
                        Notify::institute($recipient->institute, 'Deadline approaching: '.$inv->game->name,
                            "Reply to {$inv->reference_no} is due by {$recipient->effectiveDeadline()->format('d M Y, h:i A')}.",
                            route('institute.invitations.show', $inv));
                    }
                }
                $inv->update(['reminder_sent_at' => now()]);
            });

        // 3. Tell admins when a deadline has passed.
        Invitation::published()->whereNull('deadline_notified_at')->where('deadline_at', '<', now())
            ->with('game')->get()
            ->each(function (Invitation $inv) {
                $overdue = $inv->recipients()->get()->filter(fn ($r) => $r->trackingStatus() === 'overdue')->count();
                Notify::admins('Deadline passed: '.$inv->reference_no,
                    "The reply deadline for {$inv->game->name} has passed. {$overdue} institute(s) did not submit.",
                    route('admin.invitations.tracking', $inv));
                $inv->update(['deadline_notified_at' => now()]);
            });

        $this->info('Deadlines processed.');

        return self::SUCCESS;
    }
}
