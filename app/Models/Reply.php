<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reply extends Model
{
    public const STATUSES = [
        'draft' => 'Draft',
        'submitted' => 'Submitted',
        'returned' => 'Returned for Correction',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'selected' => 'Selected',
    ];

    protected $fillable = [
        'invitation_id', 'institute_id', 'type', 'status', 'participating', 'non_participation_reason',
        'coach_name', 'coach_phone', 'manager_name', 'manager_phone', 'admin_remarks',
        'acknowledgement_no', 'submitted_at', 'reviewed_at', 'reviewed_by', 'selected_at',
    ];

    protected function casts(): array
    {
        return [
            'participating' => 'boolean',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'selected_at' => 'datetime',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class)->withTrashed();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function players(): BelongsToMany
    {
        return $this->belongsToMany(Player::class)->withPivot('is_selected')->withTrashed();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ReplyDocument::class);
    }

    public function recipient(): ?InvitationRecipient
    {
        return InvitationRecipient::where('invitation_id', $this->invitation_id)
            ->where('institute_id', $this->institute_id)->first();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /** Institutes may edit drafts, returned replies, and submitted replies before the deadline. */
    public function isEditableByInstitute(): bool
    {
        if (in_array($this->status, ['draft', 'returned'], true)) {
            return $this->status === 'returned' || ! ($this->recipient()?->isPastDeadline() ?? true);
        }
        if ($this->status === 'submitted') {
            return ! ($this->recipient()?->isPastDeadline() ?? true);
        }

        return false;
    }
}
