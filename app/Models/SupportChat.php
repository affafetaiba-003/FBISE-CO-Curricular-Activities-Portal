<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportChat extends Model
{
    public const VISITOR_TYPES = [
        'student' => 'Student',
        'institute' => 'School / College staff',
        'parent' => 'Parent / Guardian',
        'other' => 'Other',
    ];

    protected $fillable = ['token', 'name', 'email', 'visitor_type', 'user_id', 'status', 'last_message_at'];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime'];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportChatMessage::class)->orderBy('id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function unreadFromVisitor(): int
    {
        return $this->messages()->where('sender', 'visitor')->whereNull('read_at')->count();
    }

    public function visitorTypeLabel(): string
    {
        return self::VISITOR_TYPES[$this->visitor_type] ?? ucfirst($this->visitor_type);
    }
}
