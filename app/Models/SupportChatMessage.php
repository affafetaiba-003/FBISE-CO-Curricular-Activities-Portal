<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportChatMessage extends Model
{
    protected $fillable = ['support_chat_id', 'sender', 'user_id', 'body', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(SupportChat::class, 'support_chat_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Shape sent to the visitor's widget: no staff identities beyond first name. */
    public function toWidget(): array
    {
        return [
            'id' => $this->id,
            'from' => $this->sender,
            'name' => $this->sender === 'staff' ? 'Sports Directorate' : null,
            'body' => $this->body,
            'time' => $this->created_at->format('d M, h:i A'),
        ];
    }
}
