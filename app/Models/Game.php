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
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_running' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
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
