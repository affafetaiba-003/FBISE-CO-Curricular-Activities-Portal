<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invitation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference_no', 'parent_id', 'game_id', 'subject', 'body', 'reply_type', 'status',
        'recipient_criteria', 'eligibility_cutoff_date', 'publish_at', 'published_at', 'deadline_at',
        'letter_path', 'letter_name', 'reminder_sent_at', 'deadline_notified_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'recipient_criteria' => 'array',
            'eligibility_cutoff_date' => 'date',
            'publish_at' => 'datetime',
            'published_at' => 'datetime',
            'deadline_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'deadline_notified_at' => 'datetime',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class)->withTrashed();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Invitation::class, 'parent_id');
    }

    public function amendments(): HasMany
    {
        return $this->hasMany(Invitation::class, 'parent_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(InvitationRecipient::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(InvitationAttachment::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }

    public function queries(): HasMany
    {
        return $this->hasMany(InvitationQuery::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isAmendment(): bool
    {
        return $this->parent_id !== null;
    }

    public function replyTypeLabel(): string
    {
        return config('portal.reply_types')[$this->reply_type] ?? $this->reply_type;
    }

    public function eligibilityCutoff(): CarbonInterface
    {
        return $this->eligibility_cutoff_date
            ?? Setting::date('eligibility_cutoff_date')
            ?? now()->endOfYear();
    }
}
