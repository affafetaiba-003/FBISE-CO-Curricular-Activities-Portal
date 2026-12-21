<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institute extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'name', 'code', 'region', 'type', 'category', 'address',
        'focal_person', 'phone', 'email', 'status', 'rejection_reason', 'approved_at', 'approved_by',
    ];

    protected function casts(): array
    {
        return ['approved_at' => 'datetime'];
    }

    public const REQUIRED_PROFILE_FIELDS = ['name', 'region', 'type', 'category', 'address', 'focal_person', 'phone', 'email'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(InvitationRecipient::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }

    public function queries(): HasMany
    {
        return $this->hasMany(InvitationQuery::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'approved')
            ->whereHas('user', fn ($q) => $q->where('is_active', true));
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function profileCompletion(): int
    {
        $filled = collect(self::REQUIRED_PROFILE_FIELDS)->filter(fn ($f) => filled($this->{$f}))->count();

        return (int) round($filled / count(self::REQUIRED_PROFILE_FIELDS) * 100);
    }

    public function isProfileComplete(): bool
    {
        return $this->profileCompletion() === 100;
    }

    public function typeLabel(): string
    {
        return config('portal.institute_types')[$this->type] ?? ucfirst((string) $this->type);
    }

    public function categoryLabel(): string
    {
        return config('portal.institute_categories')[$this->category] ?? ucfirst((string) $this->category);
    }
}
