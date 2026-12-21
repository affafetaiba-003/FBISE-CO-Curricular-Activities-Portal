<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvitationQuery extends Model
{
    protected $fillable = ['invitation_id', 'institute_id', 'subject', 'status', 'last_message_at'];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime'];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class)->withTrashed();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(QueryMessage::class)->oldest();
    }

    /** Messages the given user has not read (sent by the other side). */
    public function unreadFor(User $user): int
    {
        return $this->messages()->whereNull('read_at')->where('user_id', '!=', $user->id)->count();
    }
}
