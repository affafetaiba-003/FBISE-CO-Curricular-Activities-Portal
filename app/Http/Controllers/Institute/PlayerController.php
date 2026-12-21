<?php

namespace App\Http\Controllers\Institute;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $players = $this->institute()->players()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%{$v}%")->orWhere('registration_no', 'like', "%{$v}%")))
            ->when($request->class, fn ($q, $v) => $q->where('class', $v))
            ->when($request->gender, fn ($q, $v) => $q->where('gender', $v))
            ->orderBy('name')->paginate(25)->withQueryString();

        return view('institute.players.index', ['players' => $players]);
    }

    public function create()
    {
        return view('institute.players.form', ['player' => new Player(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $player = $this->institute()->players()->create($data);
        $this->savePhoto($request, $player);

        return redirect()->route('institute.players.index')->with('success', "{$player->name} added to the player register.");
    }

    public function show(int $player)
    {
        return view('institute.players.show', ['player' => $this->find($player)->load('teams.game')]);
    }

    public function edit(int $player)
    {
        return view('institute.players.form', ['player' => $this->find($player)]);
    }

    public function update(Request $request, int $player)
    {
        $model = $this->find($player);
        $model->update($this->validated($request, $model));
        $this->savePhoto($request, $model);

        return redirect()->route('institute.players.show', $model->id)->with('success', 'Player updated.');
    }

    public function destroy(int $player)
    {
        $model = $this->find($player);
        $model->delete(); // soft delete keeps past nominations intact

        return redirect()->route('institute.players.index')->with('success', 'Player removed from the register.');
    }

    protected function find(int $id): Player
    {
        return $this->institute()->players()->findOrFail($id);
    }

    protected function validated(Request $request, ?Player $player = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'father_name' => ['required', 'string', 'max:120'],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:'.now()->subYears(30)->toDateString()],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'class' => ['required', Rule::in(config('portal.level_classes.both'))],
            'registration_no' => ['required', 'string', 'max:50',
                Rule::unique('players')->where(fn ($q) => $q->where('institute_id', $this->institute()->id)->whereNull('deleted_at'))->ignore($player?->id)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:'.config('portal.uploads.photo_max_kb')],
            'is_active' => ['nullable', 'boolean'],
        ], ['registration_no.unique' => 'A player with this registration number is already in your register.']);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);

        return $data;
    }

    protected function savePhoto(Request $request, Player $player): void
    {
        if ($request->hasFile('photo')) {
            if ($player->photo_path) {
                Storage::disk('local')->delete($player->photo_path);
            }
            // Student photos are private: stored outside the public folder and served through FileController.
            $player->update(['photo_path' => $request->file('photo')->store('players/'.$player->institute_id, 'local')]);
        }
    }
}
