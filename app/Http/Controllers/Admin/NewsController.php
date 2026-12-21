<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\News;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $items = News::query()
            ->when($request->category, fn ($q, $v) => $q->where('category', $v))
            ->when($request->q, fn ($q, $v) => $q->where('title', 'like', "%{$v}%"))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.news.index', ['items' => $items]);
    }

    public function create()
    {
        return view('admin.news.form', ['item' => new News(['category' => 'news', 'is_published' => true, 'published_at' => now()]), 'games' => Game::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['title']);
        $data['created_by'] = auth()->id();
        $item = News::create($data);
        Audit::log('news_created', "Created {$item->categoryLabel()}: {$item->title}", $item);

        return redirect()->route('admin.news.index')->with('success', 'Saved.');
    }

    public function edit(News $news)
    {
        return view('admin.news.form', ['item' => $news, 'games' => Game::orderBy('name')->get()]);
    }

    public function update(Request $request, News $news)
    {
        $news->update($this->validated($request, $news));
        Audit::log('news_updated', "Updated: {$news->title}", $news);

        return redirect()->route('admin.news.index')->with('success', 'Updated.');
    }

    public function destroy(News $news)
    {
        Audit::log('news_deleted', "Removed: {$news->title}", $news);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Removed.');
    }

    protected function validated(Request $request, ?News $news = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(config('portal.news_categories')))],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:30000'],
            'event_date' => ['nullable', 'date'],
            'venue' => ['nullable', 'string', 'max:255'],
            'game_id' => ['nullable', 'exists:games,id'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'attachment' => ['nullable', 'file', 'mimes:pdf', 'max:'.config('portal.uploads.document_max_kb')],
        ]);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? now();

        if ($request->hasFile('attachment')) {
            if ($news?->attachment_path) {
                Storage::disk('public')->delete($news->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('news', 'public');
            $data['attachment_name'] = $request->file('attachment')->getClientOriginalName();
        }
        unset($data['attachment']);

        return $data;
    }

    protected function slug(string $title): string
    {
        $base = Str::slug(Str::limit($title, 80, '')) ?: 'item';
        $slug = $base;
        $i = 2;
        while (News::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
