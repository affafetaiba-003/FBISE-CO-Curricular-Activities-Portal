<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    protected $fillable = [
        'institute_id', 'game_id', 'name', 'gender', 'level',
        'coach_name', 'coach_phone', 'manager_name', 'manager_phone',
    ];

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class)->withTrashed();
    }

    public function players(): BelongsToMany
    {
        return $this->belongsToMany(Player::class);
    }
}
