<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\GalleryAlbum;
use App\Models\Game;
use App\Models\News;
use App\Models\SportEvent;
use App\Support\Ticker;
use App\Support\Notify;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'games' => Game::active()->orderBy('name')->get(),
            'announcements' => News::live()->whereIn('category', ['announcement', 'notification'])->take(5)->get(),
            'news' => News::live()->whereIn('category', ['news', 'event'])->take(3)->get(),
            'upcoming' => SportEvent::upcoming()->with('game')->take(5)->get(),
            'featured' => Athlete::visible()->with(['game', 'institute'])->orderByDesc('is_featured')->orderBy('sort_order')->first(),
            'athletes' => Athlete::visible()->with(['game', 'institute'])->orderByDesc('is_featured')->orderBy('sort_order')->skip(1)->take(3)->get(),
            'albums' => GalleryAlbum::where('is_published', true)->latest()->take(4)->get(),
            'runningGames' => Game::active()->where('is_running', true)->get(),
            'stats' => [
                'games' => Game::active()->count(),
                'institutes' => \App\Models\Institute::approved()->count(),
                'events' => SportEvent::upcoming()->count(),
            ],
        ]);
    }

    public function spotlight(Request $request)
    {
        $athletes = Athlete::visible()->with(['game', 'institute'])
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->game, fn ($q, $g) => $q->where('game_id', $g))
            ->when($request->region, fn ($q, $r) => $q->where('region', $r))
            ->orderByDesc('is_featured')->orderBy('sort_order')->latest()->paginate(12)->withQueryString();

        return view('public.spotlight.index', [
            'athletes' => $athletes,
            'games' => Game::whereIn('id', Athlete::visible()->whereNotNull('game_id')->select('game_id'))->orderBy('name')->get(['id', 'name']),
            'regions' => Athlete::visible()->whereNotNull('region')->distinct()->orderBy('region')->pluck('region'),
        ]);
    }

    public function athlete(Athlete $athlete)
    {
        abort_unless($athlete->is_published && $athlete->consent_confirmed, 404);

        return view('public.spotlight.show', [
            'athlete' => $athlete->load(['game', 'institute']),
            'more' => Athlete::visible()->whereKeyNot($athlete->id)->where('game_id', $athlete->game_id)->take(3)->get(),
        ]);
    }

    public function events(Request $request)
    {
        $when = $request->query('when') === 'past' ? 'past' : 'upcoming';
        $events = SportEvent::public()->with('game')
            ->when($request->game, fn ($q, $g) => $q->where('game_id', $g))
            ->when($request->region, fn ($q, $r) => $q->where('region', $r))
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($when === 'past',
                fn ($q) => $q->whereRaw('COALESCE(ends_on, starts_on) < ?', [today()->toDateString()])->orderByDesc('starts_on'),
                fn ($q) => $q->whereRaw('COALESCE(ends_on, starts_on) >= ?', [today()->toDateString()])->orderBy('starts_on'))
            ->get();

        return view('public.events.index', [
            'events' => $events,
            'months' => $events->groupBy(fn ($e) => $e->starts_on->format('F Y')),
            'when' => $when,
            'games' => Game::whereIn('id', SportEvent::public()->whereNotNull('game_id')->select('game_id'))->orderBy('name')->get(['id', 'name']),
            'regions' => config('portal.regions'),
        ]);
    }

    public function ticker()
    {
        return response()->json(['items' => Ticker::items()]);
    }

    public function about()
    {
        return view('public.about');
    }

    public function games()
    {
        return view('public.games.index', ['games' => Game::active()->orderBy('name')->get()]);
    }

    public function game(Game $game)
    {
        abort_unless($game->is_active, 404);

        return view('public.games.show', [
            'game' => $game,
            'related' => News::live()->where('game_id', $game->id)->take(5)->get(),
        ]);
    }

    public function notices(Request $request)
    {
        $query = News::live()->whereIn('category', ['announcement', 'notification', 'event']);

        return view('public.news.index', [
            'items' => $query->paginate(12),
            'title' => 'Invitations / Notifications',
            'intro' => 'Official sports notifications and announcements published by the FBISE Sports Directorate. Invitation letters addressed to institutes are available in each institute\'s portal inbox.',
        ]);
    }

    public function news()
    {
        return view('public.news.index', [
            'items' => News::live()->paginate(12),
            'title' => 'News & Announcements',
            'intro' => null,
        ]);
    }

    public function newsShow(News $news)
    {
        abort_unless($news->is_published && (! $news->published_at || $news->published_at->isPast()), 404);

        return view('public.news.show', ['item' => $news]);
    }

    public function gallery(Request $request)
    {
        $albums = GalleryAlbum::where('is_published', true)
            ->when($request->year, fn ($q, $y) => $q->where('year', $y))
            ->when($request->game, fn ($q, $g) => $q->where('game_id', $g))
            ->latest()->paginate(12)->withQueryString();

        return view('public.gallery.index', [
            'albums' => $albums,
            'years' => GalleryAlbum::where('is_published', true)->distinct()->orderByDesc('year')->pluck('year'),
            'games' => Game::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function album(GalleryAlbum $album)
    {
        abort_unless($album->is_published, 404);

        return view('public.gallery.show', ['album' => $album->load('media')]);
    }

    public function faqs()
    {
        return view('public.faqs', [
            'groups' => Faq::where('is_published', true)->orderBy('category')->orderBy('sort_order')->get()->groupBy('category'),
        ]);
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
        ]);
        ContactMessage::create($data);
        Notify::admins('New contact message', "{$data['name']}: {$data['subject']}", route('admin.contact-messages.index'));

        return back()->with('success', 'Thank you. Your message has been sent to the FBISE Sports Directorate.');
    }
}
