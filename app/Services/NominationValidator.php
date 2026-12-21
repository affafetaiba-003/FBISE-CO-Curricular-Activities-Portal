<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\Player;
use Illuminate\Support\Collection;

/**
 * Checks a team nomination against the game's configuration.
 * Returns a list of human-readable errors, e.g. "Player 4 (Ali Khan) is over the permitted age limit."
 */
class NominationValidator
{
    public function validate(Invitation $invitation, Collection $players, int $instituteId): array
    {
        $game = $invitation->game;
        $cutoff = $invitation->eligibilityCutoff();
        $errors = [];

        $count = $players->count();
        if ($count < $game->min_team_size) {
            $errors[] = "{$game->name} needs at least {$game->min_team_size} player(s). You selected {$count}.";
        }
        if ($count > $game->max_team_size) {
            $errors[] = "{$game->name} allows at most {$game->max_team_size} player(s). You selected {$count}.";
        }

        $duplicates = $players->pluck('id')->duplicates();
        if ($duplicates->isNotEmpty()) {
            $errors[] = 'The same player has been selected more than once.';
        }

        foreach ($players->values() as $i => $player) {
            /** @var Player $player */
            $label = 'Player '.($i + 1)." ({$player->name})";

            if ($player->institute_id !== $instituteId) {
                $errors[] = "{$label} does not belong to your institute.";
                continue;
            }
            if (! $player->is_active || $player->trashed()) {
                $errors[] = "{$label} is inactive and cannot be nominated.";
            }
            if ($game->max_age) {
                $age = $player->ageOn($cutoff);
                if ($age > $game->max_age) {
                    $errors[] = "{$label} is over the permitted age limit ({$age} years on {$cutoff->format('d M Y')}; limit {$game->max_age}).";
                }
            }
            if (! in_array($player->gender, $game->allowedPlayerGenders(), true)) {
                $errors[] = "{$label} is not eligible for a {$game->genderLabel()} event.";
            }
            if (! in_array((string) $player->class, $game->allowedClasses(), true)) {
                $errors[] = "{$label} (Class {$player->class}) is not eligible for the {$game->levelLabel()} level.";
            }
        }

        return $errors;
    }
}
