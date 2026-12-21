<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Invitation;
use App\Models\SportEvent;
use App\Support\Audit;
use App\Support\Ticker;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SportEventController extends Controller
{
    public function index(Request $request)
    {
        $events = SportEvent::with('game')
            ->when($request->when === 'past', fn ($q) => $q->whereDate('starts_on', '<', today())->orderByDesc('starts_on'),
                fn ($q) => $q->where(fn ($w) => $w->whereDate('starts_on', '>=', today())->orWhereDate('ends_on', '>=', today()))->orderBy('starts_on'))
            ->paginate(25)->withQueryString();

        return view('admin.events.index', ['events' => $events]);
    }

    public function create()
    {
        return view('admin.events.form', $this->formData(new SportEvent([
            'type' => request('game') ? 'trial' : 'tournament', 'status' => 'scheduled', 'is_published' => true,
            'game_id' => request()->integer('game') ?: null,
        ])));
    }

    public function store(Request $request)
    {
        $event = SportEvent::create($this->validated($request));
        Ticker::forget();
        Audit::log('event_created', "Added event: {$event->title} ({$event->dateRange()})", $event);

        return redirect()->route('admin.events.index')->with('success', 'Event added to the timeline.');
    }

    public function edit(SportEvent $event)
    {
        return view('admin.events.form', $this->formData($event));
    }

    public function update(Request $request, SportEvent $event)
    {
        $event->update($this->validated($request));
        Ticker::forget();
        Audit::log('event_updated', "Updated event: {$event->title}", $event);

        return redirect()->route('admin.events.index')->with('success', 'Event updated.');
    }

    public function destroy(SportEvent $event)
    {
        Ticker::forget();
        Audit::log('event_deleted', "Removed event: {$event->title}", $event);
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event removed.');
    }

    protected function formData(SportEvent $event): array
    {
        return [
            'event' => $event,
            'games' => Game::orderBy('name')->get(),
            'invitations' => Invitation::published()->latest()->get(['id', 'reference_no', 'subject']),
        ];
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'type' => ['required', Rule::in(array_keys(SportEvent::TYPES))],
            'game_id' => ['nullable', 'exists:games,id'],
            'invitation_id' => ['nullable', 'exists:invitations,id'],
            'region' => ['nullable', Rule::in(config('portal.regions'))],
            'venue' => ['nullable', 'string', 'max:255'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
            'start_time' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(array_keys(SportEvent::STATUSES))],
            'is_published' => ['nullable', 'boolean'],
        ]);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
