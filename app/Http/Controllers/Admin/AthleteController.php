<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use App\Models\Game;
use App\Models\Institute;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Athlete Spotlight. Profiles of students are published only when the institute has
 * confirmed written consent from the student and parent/guardian.
 */
class AthleteController extends Controller
{
    public function index()
    {
        return view('admin.athletes.index', ['athletes' => Athlete::with(['game', 'institute'])->orderByDesc('is_featured')->orderBy('sort_order')->latest()->paginate(25)]);
    }

    public function create()
    {
        return view('admin.athletes.form', $this->formData(new Athlete(['category' => 'talent'])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['name']);
        $athlete = Athlete::create($data);
        $this->savePhoto($request, $athlete);
        Audit::log('athlete_created', "Added spotlight profile: {$athlete->name}", $athlete);

        return redirect()->route('admin.athletes.index')->with('success', 'Spotlight profile saved.');
    }

    public function edit(Athlete $athlete)
    {
        return view('admin.athletes.form', $this->formData($athlete));
    }

    public function update(Request $request, Athlete $athlete)
    {
        $athlete->update($this->validated($request));
        $this->savePhoto($request, $athlete);
        Audit::log('athlete_updated', "Updated spotlight profile: {$athlete->name}", $athlete);

        return redirect()->route('admin.athletes.index')->with('success', 'Spotlight profile updated.');
    }

    public function destroy(Athlete $athlete)
    {
        if ($athlete->photo_path) {
            Storage::disk('public')->delete($athlete->photo_path);
        }
        Audit::log('athlete_deleted', "Removed spotlight profile: {$athlete->name}", $athlete);
        $athlete->delete();

        return redirect()->route('admin.athletes.index')->with('success', 'Profile removed.');
    }

    protected function formData(Athlete $athlete): array
    {
        return [
            'athlete' => $athlete,
            'games' => Game::orderBy('name')->get(),
            'institutes' => Institute::approved()->orderBy('name')->get(['id', 'name']),
        ];
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'institute_id' => ['nullable', 'exists:institutes,id'],
            'institute_name' => ['nullable', 'string', 'max:255', 'required_without:institute_id'],
            'game_id' => ['nullable', 'exists:games,id'],
            'region' => ['nullable', Rule::in(config('portal.regions'))],
            'level' => ['nullable', Rule::in(['ssc', 'hssc'])],
            'category' => ['required', Rule::in(array_keys(Athlete::CATEGORIES))],
            'headline' => ['required', 'string', 'max:200'],
            'story' => ['nullable', 'string', 'max:5000'],
            'stats_text' => ['nullable', 'string', 'max:2000'],
            'timeline_text' => ['nullable', 'string', 'max:4000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('portal.uploads.photo_max_kb')],
            'consent_confirmed' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], ['institute_name.required_without' => 'Choose an institute or type its name.']);

        $data['consent_confirmed'] = $request->boolean('consent_confirmed');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($data['is_published'] && ! $data['consent_confirmed']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'consent_confirmed' => 'A profile can only be published after consent from the student and parent/guardian has been confirmed.',
            ]);
        }

        // "Label | Value" per line
        $data['stats'] = collect(preg_split('/\r?\n/', (string) ($data['stats_text'] ?? '')))
            ->map(fn ($l) => array_map('trim', explode('|', $l, 2)))
            ->filter(fn ($p) => count($p) === 2 && $p[0] !== '' && $p[1] !== '')
            ->map(fn ($p) => ['label' => $p[0], 'value' => $p[1]])->take(6)->values()->all();

        // "Year | Title | Detail" per line
        $data['timeline'] = collect(preg_split('/\r?\n/', (string) ($data['timeline_text'] ?? '')))
            ->map(fn ($l) => array_map('trim', explode('|', $l, 3)))
            ->filter(fn ($p) => count($p) >= 2 && $p[0] !== '' && $p[1] !== '')
            ->map(fn ($p) => ['year' => $p[0], 'title' => $p[1], 'detail' => $p[2] ?? ''])->take(12)->values()->all();

        unset($data['stats_text'], $data['timeline_text'], $data['photo']);

        return $data;
    }

    protected function savePhoto(Request $request, Athlete $athlete): void
    {
        if ($request->hasFile('photo')) {
            if ($athlete->photo_path) {
                Storage::disk('public')->delete($athlete->photo_path);
            }
            $athlete->update(['photo_path' => $request->file('photo')->store('spotlight', 'public')]);
        }
    }

    protected function slug(string $name): string
    {
        $base = Str::slug($name) ?: 'athlete';
        $slug = $base;
        $i = 2;
        while (Athlete::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
