<?php

namespace App\Http\Controllers\Institute;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    public function index()
    {
        return view('institute.teams.index', ['teams' => $this->institute()->teams()->with('game')->withCount('players')->latest()->get()]);
    }

    public function create()
    {
        return view('institute.teams.form', $this->formData(new Team()));
    }

    public function store(Request $request)
    {
        [$data, $playerIds] = $this->validated($request);
        $team = $this->institute()->teams()->create($data);
        $team->players()->sync($playerIds);

        return redirect()->route('institute.teams.index')->with('success', 'Team profile saved.');
    }

    public function edit(int $team)
    {
        return view('institute.teams.form', $this->formData($this->find($team)->load('players')));
    }

    public function update(Request $request, int $team)
    {
        $model = $this->find($team);
        [$data, $playerIds] = $this->validated($request);
        $model->update($data);
        $model->players()->sync($playerIds);

        return redirect()->route('institute.teams.index')->with('success', 'Team profile updated.');
    }

    public function destroy(int $team)
    {
        $this->find($team)->delete();

        return redirect()->route('institute.teams.index')->with('success', 'Team profile removed.');
    }

    protected function find(int $id): Team
    {
        return $this->institute()->teams()->findOrFail($id);
    }

    protected function formData(Team $team): array
    {
        return [
            'team' => $team,
            'games' => Game::active()->where('category', 'team')->orderBy('name')->get(),
            'players' => $this->institute()->players()->where('is_active', true)->orderBy('name')->get(),
        ];
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'game_id' => ['required', Rule::exists('games', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:120'],
            'coach_name' => ['nullable', 'string', 'max:120'],
            'coach_phone' => ['nullable', 'string', 'max:30'],
            'manager_name' => ['nullable', 'string', 'max:120'],
            'manager_phone' => ['nullable', 'string', 'max:30'],
            'player_ids' => ['array'],
            'player_ids.*' => ['integer'],
        ]);

        $game = Game::findOrFail($data['game_id']);
        $playerIds = $this->institute()->players()->whereIn('id', $data['player_ids'] ?? [])->pluck('id')->all();
        $count = count($playerIds);
        if ($count > 0 && ($count < $game->min_team_size || $count > $game->max_team_size)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'player_ids' => "{$game->name} teams must have between {$game->min_team_size} and {$game->max_team_size} players. You selected {$count}.",
            ]);
        }

        return [
            collect($data)->except('player_ids')->all() + ['gender' => $game->gender, 'level' => $game->level],
            $playerIds,
        ];
    }
}
