<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationRecipient extends Model
{
    protected $fillable = ['invitation_id', 'institute_id', 'seen_at', 'deadline_override', 'reminded_at'];

    protected function casts(): array
    {
        return ['seen_at' => 'datetime', 'deadline_override' => 'datetime', 'reminded_at' => 'datetime'];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class)->withTrashed();
    }

    public function reply(): ?Reply
    {
        return Reply::where('invitation_id', $this->invitation_id)
            ->where('institute_id', $this->institute_id)->first();
    }

    public function effectiveDeadline(): CarbonInterface
    {
        return $this->deadline_override ?? $this->invitation->deadline_at;
    }

    public function isPastDeadline(): bool
    {
        return now()->greaterThan($this->effectiveDeadline());
    }

    /**
     * Tracking status: Not Seen, Seen, Draft, Submitted, Overdue
     * (or the review outcome once FBISE has acted on the reply).
     */
    public function trackingStatus(?Reply $reply = null): string
    {
        $reply ??= $this->reply();

        if ($reply && $reply->status !== 'draft') {
            return $reply->status;
        }
        if ($this->isPastDeadline()) {
            return 'overdue';
        }
        if ($reply) {
            return 'draft';
        }

        return $this->seen_at ? 'seen' : 'not_seen';
    }
}
