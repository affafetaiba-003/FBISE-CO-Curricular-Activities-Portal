<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\SportEvent;
use App\Support\Ticker;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $games = Game::query()
            ->when($request->q, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->when($request->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.games.index', ['games' => $games]);
    }

    public function create()
    {
        return view('admin.games.form', ['game' => new Game(['min_team_size' => 1, 'max_team_size' => 1, 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $game = Game::create($data);
        $this->syncSeasonEvent($game);
        Audit::log('game_created', "Added game {$game->name}".$this->scheduleNote($game), $game);

        return redirect()->route('admin.games.show', $game)->with('success', 'Game added.');
    }

    public function show(Game $game)
    {
        return view('admin.games.show', $this->scheduleData($game));
    }

    public function edit(Game $game)
    {
        return view('admin.games.form', $this->scheduleData($game));
    }

    /** Invitations (with their deadlines) and events of this game, shown beside the schedule fields. */
    protected function scheduleData(Game $game): array
    {
        return [
            'game' => $game,
            'invitations' => $game->invitations()->latest()->take(10)->get(),
            'events' => $game->events()->orderByDesc('starts_on')->take(10)->get(),
        ];
    }

    public function update(Request $request, Game $game)
    {
        $data = $this->validated($request, $game);
        $game->update($data);
        $this->syncSeasonEvent($game);
        Audit::log('game_updated', "Updated game {$game->name}".$this->scheduleNote($game), $game);

        return redirect()->route('admin.games.show', $game)->with('success', 'Game updated.');
    }

    public function toggleRunning(Game $game)
    {
        $game->update(['is_running' => ! $game->is_running]);
        Audit::log('game_running_changed', "{$game->name} marked as ".($game->is_running ? 'currently running' : 'not running'), $game);

        return back()->with('success', $game->is_running ? 'Marked as currently running.' : 'No longer marked as running.');
    }

    protected function validated(Request $request, ?Game $game = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(array_keys(config('portal.game_categories')))],
            'gender' => ['required', Rule::in(array_keys(config('portal.game_genders')))],
            'level' => ['required', Rule::in(array_keys(config('portal.game_levels')))],
            'max_age' => ['nullable', 'integer', 'min:5', 'max:30'],
            'min_team_size' => ['required', 'integer', 'min:1', 'max:100'],
            'max_team_size' => ['required', 'integer', 'gte:min_team_size', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'eligibility' => ['nullable', 'string', 'max:5000'],
            'rules' => ['nullable', 'string', 'max:20000'],
            'rules_document' => ['nullable', 'file', 'mimes:pdf', 'max:'.config('portal.uploads.document_max_kb')],
            'is_active' => ['nullable', 'boolean'],
            'is_running' => ['nullable', 'boolean'],
            // schedule & deadlines
            'nomination_deadline' => ['nullable', 'date'],
            'event_title' => ['nullable', 'string', 'max:200'],
            'event_starts_on' => ['nullable', 'date', 'required_with:event_ends_on,event_venue'],
            'event_ends_on' => ['nullable', 'date', 'after_or_equal:event_starts_on'],
            'event_venue' => ['nullable', 'string', 'max:255'],
            'event_region' => ['nullable', Rule::in(config('portal.regions'))],
        ], [
            'event_starts_on.required_with' => 'Enter the event start date.',
            'event_ends_on.after_or_equal' => 'The end date cannot be before the start date.',
        ]);

        if (! empty($data['nomination_deadline']) && ! empty($data['event_starts_on'])
            && \Illuminate\Support\Carbon::parse($data['nomination_deadline'])->gt(\Illuminate\Support\Carbon::parse($data['event_starts_on'])->endOfDay())) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'nomination_deadline' => 'Nominations must close on or before the event start date.',
            ]);
        }
        $data['is_active'] = $request->boolean('is_active');
        $data['is_running'] = $request->boolean('is_running');

        if ($request->hasFile('rules_document')) {
            if ($game?->rules_document) {
                Storage::disk('public')->delete($game->rules_document);
            }
            $data['rules_document'] = $request->file('rules_document')->store('game-rules', 'public');
        } else {
            unset($data['rules_document']);
        }

        return $data;
    }

    /**
     * Keeps one "season" event on the Events & Trials timeline in step with the dates on the game page.
     * Clearing the dates hides that event instead of deleting it.
     */
    protected function syncSeasonEvent(Game $game): void
    {
        $event = $game->seasonEvent;

        if (! $game->event_starts_on) {
            $event?->update(['is_published' => false]);
            Ticker::forget();

            return;
        }

        $values = [
            'title' => $game->event_title ?: $game->name.' Championship '.$game->event_starts_on->year,
            'type' => 'tournament',
            'game_id' => $game->id,
            'region' => $game->event_region,
            'venue' => $game->event_venue,
            'starts_on' => $game->event_starts_on,
            'ends_on' => $game->event_ends_on,
            'description' => $game->nomination_deadline
                ? 'Nominations through institutes close on '.$game->nomination_deadline->format('d M Y, h:i A').'.'
                : null,
            'is_published' => $game->is_active,
        ];

        if ($event) {
            $event->update($values);
        } else {
            $event = SportEvent::create($values + ['status' => 'scheduled']);
            $game->forceFill(['season_event_id' => $event->id])->saveQuietly();
        }
        Ticker::forget();
    }

    protected function scheduleNote(Game $game): string
    {
        $parts = array_filter([
            $game->nomination_deadline ? 'deadline '.$game->nomination_deadline->format('d M Y H:i') : null,
            $game->eventDateRange() ? 'event '.$game->eventDateRange() : null,
        ]);

        return $parts ? ' ('.implode(', ', $parts).')' : '';
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;
        while (Game::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
