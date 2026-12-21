<?php

namespace App\Support;

use App\Models\News;
use App\Models\SportEvent;
use Illuminate\Support\Facades\Cache;

/**
 * Items for the scrolling announcement ticker: published announcements plus
 * upcoming trials and matches. Cached briefly so every page view stays cheap.
 */
class Ticker
{
    public static function items(): array
    {
        return Cache::remember('portal.ticker', 60, function () {
            $news = News::live()->whereIn('category', ['announcement', 'notification', 'event', 'news'])->take(6)->get()
                ->map(fn ($n) => [
                    'label' => $n->categoryLabel(),
                    'text' => $n->title,
                    'url' => route('news.show', $n),
                ]);

            $events = SportEvent::upcoming()->with('game')->take(6)->get()
                ->map(fn ($e) => [
                    'label' => $e->isLive() ? 'Today' : $e->typeLabel(),
                    'text' => $e->title.' — '.$e->dateRange().($e->venue ? ', '.$e->venue : '').($e->status === 'postponed' ? ' (postponed)' : ''),
                    'url' => route('events.index').'#event-'.$e->id,
                ]);

            return $events->concat($news)->values()->all();
        });
    }

    public static function forget(): void
    {
        Cache::forget('portal.ticker');
    }
}
