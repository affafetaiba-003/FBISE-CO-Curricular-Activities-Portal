<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SportEvent extends Model
{
    public const TYPES = [
        'tournament' => 'Tournament',
        'trial' => 'Regional Trial',
        'final' => 'Final',
        'camp' => 'Training Camp',
    ];

    public const STATUSES = [
        'scheduled' => 'Scheduled',
        'postponed' => 'Postponed',
        'cancelled' => 'Cancelled',
        'completed' => 'Completed',
    ];

    protected $fillable = [
        'title', 'type', 'game_id', 'invitation_id', 'region', 'venue', 'starts_on', 'ends_on',
        'start_time', 'description', 'status', 'is_published',
    ];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date', 'is_published' => 'boolean'];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class)->withTrashed();
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function scopePublic($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->public()->where(fn ($q) => $q->whereDate('starts_on', '>=', today())
            ->orWhereDate('ends_on', '>=', today()))->orderBy('starts_on');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function dateRange(): string
    {
        if (! $this->ends_on || $this->ends_on->isSameDay($this->starts_on)) {
            return $this->starts_on->format('d M Y');
        }
        if ($this->ends_on->isSameMonth($this->starts_on)) {
            return $this->starts_on->format('d').'–'.$this->ends_on->format('d M Y');
        }

        return $this->starts_on->format('d M').' – '.$this->ends_on->format('d M Y');
    }

    public function isLive(): bool
    {
        return $this->status === 'scheduled' && today()->between($this->starts_on, $this->ends_on ?? $this->starts_on);
    }
}
