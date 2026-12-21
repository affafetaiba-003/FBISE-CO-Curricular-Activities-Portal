<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Game extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'category', 'gender', 'level', 'max_age', 'min_team_size', 'max_team_size',
        'description', 'eligibility', 'rules', 'rules_document', 'is_active', 'is_running',
        'nomination_deadline', 'event_title', 'event_starts_on', 'event_ends_on', 'event_venue', 'event_region', 'season_event_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean', 'is_running' => 'boolean',
            'nomination_deadline' => 'datetime', 'event_starts_on' => 'date', 'event_ends_on' => 'date',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function events(): HasMany
    {
        return $this->hasMany(SportEvent::class);
    }

    public function seasonEvent(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(SportEvent::class, 'season_event_id');
    }

    /** True while institutes can still nominate for this season. */
    public function nominationsOpen(): bool
    {
        return $this->nomination_deadline && $this->nomination_deadline->isFuture();
    }

    public function eventDateRange(): ?string
    {
        if (! $this->event_starts_on) {
            return null;
        }
        if (! $this->event_ends_on || $this->event_ends_on->isSameDay($this->event_starts_on)) {
            return $this->event_starts_on->format('d M Y');
        }

        return $this->event_starts_on->format('d M').' – '.$this->event_ends_on->format('d M Y');
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function categoryLabel(): string
    {
        return config('portal.game_categories')[$this->category] ?? $this->category;
    }

    public function genderLabel(): string
    {
        return config('portal.game_genders')[$this->gender] ?? $this->gender;
    }

    public function levelLabel(): string
    {
        return config('portal.game_levels')[$this->level] ?? $this->level;
    }

    public function teamSizeLabel(): string
    {
        return $this->min_team_size === $this->max_team_size
            ? (string) $this->min_team_size
            : $this->min_team_size.'–'.$this->max_team_size;
    }

    /** Player genders allowed to take part in this game. */
    public function allowedPlayerGenders(): array
    {
        return match ($this->gender) {
            'boys' => ['male'],
            'girls' => ['female'],
            default => ['male', 'female'],
        };
    }

    public function allowedClasses(): array
    {
        return config('portal.level_classes')[$this->level] ?? config('portal.level_classes.both');
    }
}
