<?php

namespace App\Services;

use App\Models\Institute;
use Illuminate\Database\Eloquent\Builder;

/**
 * Turns the recipient criteria chosen on the invitation form into a list of institutes.
 * Only approved institutes with an active account can receive invitations.
 */
class RecipientResolver
{
    public function query(array $criteria): Builder
    {
        $query = Institute::query()->active();
        $mode = $criteria['mode'] ?? 'all';

        if ($mode === 'selected') {
            return $query->whereIn('id', $criteria['institute_ids'] ?? [0]);
        }

        if ($mode === 'filtered') {
            if (! empty($criteria['regions'])) {
                $query->whereIn('region', $criteria['regions']);
            }
            if (! empty($criteria['types'])) {
                $query->whereIn('type', $criteria['types']);
            }
            if (! empty($criteria['categories'])) {
                $query->whereIn('category', $criteria['categories']);
            }
        }

        return $query;
    }

    public function count(array $criteria): int
    {
        return $this->query($criteria)->count();
    }

    public static function describe(?array $criteria): string
    {
        $criteria ??= ['mode' => 'all'];

        return match ($criteria['mode'] ?? 'all') {
            'selected' => count($criteria['institute_ids'] ?? []).' individually selected institute(s)',
            'filtered' => collect([
                ! empty($criteria['regions']) ? 'Regions: '.implode(', ', $criteria['regions']) : null,
                ! empty($criteria['types']) ? 'Type: '.implode(', ', array_map('ucfirst', $criteria['types'])) : null,
                ! empty($criteria['categories']) ? 'Category: '.implode(', ', array_map(fn ($c) => config('portal.institute_categories')[$c] ?? $c, $criteria['categories'])) : null,
            ])->filter()->implode(' · ') ?: 'All registered institutes',
            default => 'All registered institutes',
        };
    }
}
