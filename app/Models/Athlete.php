<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Athlete extends Model
{
    public const CATEGORIES = [
        'record' => 'Record Breaker',
        'champion' => 'Champion',
        'talent' => 'Rising Talent',
    ];

    protected $fillable = [
        'name', 'slug', 'institute_id', 'institute_name', 'game_id', 'region', 'level', 'category', 'headline',
        'story', 'stats', 'timeline', 'photo_path', 'consent_confirmed', 'is_featured', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'stats' => 'array',
            'timeline' => 'array',
            'consent_confirmed' => 'boolean',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class)->withTrashed();
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class)->withTrashed();
    }

    /** Public profiles need both the published flag and recorded consent. */
    public function scopeVisible($query)
    {
        return $query->where('is_published', true)->where('consent_confirmed', true);
    }

    public function instituteLabel(): string
    {
        return $this->institute?->name ?? (string) $this->institute_name;
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/'.$this->photo_path) : null;
    }
}
