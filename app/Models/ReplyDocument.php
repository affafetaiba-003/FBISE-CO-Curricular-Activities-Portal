<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReplyDocument extends Model
{
    protected $fillable = ['reply_id', 'path', 'original_name'];

    public function reply(): BelongsTo
    {
        return $this->belongsTo(Reply::class);
    }
}
