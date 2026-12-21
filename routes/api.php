<?php

use App\Models\Game;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| Read-only public API boundary, intended for future integration with the
| main FBISE website (e.g. showing sports news on fbise.edu.pk).
| No student or institute data is exposed here.
*/
Route::get('/user', fn (Request $request) => $request->user())->middleware('auth:sanctum');

Route::prefix('public')->middleware('throttle:60,1')->group(function () {
    Route::get('/games', fn () => Game::active()->orderBy('name')
        ->get(['name', 'slug', 'category', 'gender', 'level', 'max_age', 'min_team_size', 'max_team_size', 'is_running']));

    Route::get('/news', fn () => News::live()->take(20)
        ->get(['title', 'slug', 'category', 'reference_no', 'summary', 'published_at', 'event_date', 'venue'])
        ->map(fn ($n) => $n->toArray() + ['url' => route('news.show', $n)]));
});
