<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\InvitationRecipient;
use App\Support\Audit;
use App\Support\Notify;
use Illuminate\Support\Facades\DB;

class InvitationPublisher
{
    public function __construct(protected RecipientResolver $resolver) {}

    /** Publish an invitation: create recipient rows and notify each institute. Returns recipient count. */
    public function publish(Invitation $invitation): int
    {
        $institutes = $this->resolver->query($invitation->recipient_criteria ?? ['mode' => 'all'])->with('user')->get();

        DB::transaction(function () use ($invitation, $institutes) {
            foreach ($institutes as $institute) {
                InvitationRecipient::firstOrCreate([
                    'invitation_id' => $invitation->id,
                    'institute_id' => $institute->id,
                ]);
            }
            $invitation->update(['status' => 'published', 'published_at' => now()]);
        });

        $label = $invitation->isAmendment() ? 'Amendment issued' : 'New invitation';
        foreach ($institutes as $institute) {
            Notify::institute(
                $institute,
                $label.': '.$invitation->game->name,
                "{$invitation->reference_no} — {$invitation->subject}. Reply deadline: {$invitation->deadline_at->format('d M Y, h:i A')}.",
                route('institute.invitations.show', $invitation)
            );
        }

        Audit::log(
            $invitation->isAmendment() ? 'amendment_issued' : 'invitation_published',
            "Published {$invitation->reference_no} to {$institutes->count()} institute(s)",
            $invitation
        );

        return $institutes->count();
    }
}
