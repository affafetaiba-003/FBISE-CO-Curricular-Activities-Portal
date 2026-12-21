<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryMedia;
use App\Models\Game;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.gallery.index', ['albums' => GalleryAlbum::withCount('media')->latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.gallery.form', ['album' => new GalleryAlbum(['year' => now()->year, 'is_published' => true]), 'games' => Game::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $base = Str::slug($data['title']) ?: 'album';
        $slug = $base;
        $i = 2;
        while (GalleryAlbum::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        $album = GalleryAlbum::create($data + ['slug' => $slug]);
        Audit::log('album_created', "Created album {$album->title}", $album);

        return redirect()->route('admin.gallery.show', $album)->with('success', 'Album created. Now add photos or video links.');
    }

    public function show(GalleryAlbum $gallery)
    {
        return view('admin.gallery.show', ['album' => $gallery->load('media')]);
    }

    public function edit(GalleryAlbum $gallery)
    {
        return view('admin.gallery.form', ['album' => $gallery, 'games' => Game::orderBy('name')->get()]);
    }

    public function update(Request $request, GalleryAlbum $gallery)
    {
        $gallery->update($this->validated($request));

        return redirect()->route('admin.gallery.show', $gallery)->with('success', 'Album updated.');
    }

    public function destroy(GalleryAlbum $gallery)
    {
        foreach ($gallery->media as $m) {
            if ($m->path) {
                Storage::disk('public')->delete($m->path);
            }
        }
        Audit::log('album_deleted', "Removed album {$gallery->title}", $gallery);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Album removed.');
    }

    public function upload(Request $request, GalleryAlbum $gallery)
    {
        $request->validate([
            'photos' => ['required_without:video_url', 'array', 'max:20'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('portal.uploads.photo_max_kb')],
            'video_url' => ['nullable', 'url', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $order = (int) $gallery->media()->max('sort_order');
        foreach ($request->file('photos', []) as $photo) {
            $gallery->media()->create([
                'type' => 'image',
                'path' => $this->storeCompressed($photo),
                'caption' => $request->caption,
                'sort_order' => ++$order,
            ]);
        }
        if ($request->filled('video_url')) {
            $gallery->media()->create(['type' => 'video', 'video_url' => $request->video_url, 'caption' => $request->caption, 'sort_order' => ++$order]);
        }

        return back()->with('success', 'Media added to the album.');
    }

    public function removeMedia(GalleryMedia $media)
    {
        if ($media->path) {
            Storage::disk('public')->delete($media->path);
        }
        $media->delete();

        return back()->with('success', 'Item removed.');
    }

    /** Resize large photos to max 1600px wide and re-encode as JPEG (uses PHP GD). */
    protected function storeCompressed(UploadedFile $file): string
    {
        $path = 'gallery/'.Str::uuid().'.jpg';
        try {
            $src = imagecreatefromstring(file_get_contents($file->getRealPath()));
            if ($src === false) {
                throw new \RuntimeException('Unreadable image');
            }
            $w = imagesx($src);
            $h = imagesy($src);
            $max = 1600;
            if ($w > $max) {
                $nh = (int) round($h * $max / $w);
                $dst = imagecreatetruecolor($max, $nh);
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $max, $nh, $w, $h);
                imagedestroy($src);
                $src = $dst;
            }
            ob_start();
            imagejpeg($src, null, 82);
            imagedestroy($src);
            Storage::disk('public')->put($path, ob_get_clean());

            return $path;
        } catch (\Throwable) {
            return $file->store('gallery', 'public');
        }
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_name' => ['nullable', 'string', 'max:255'],
            'game_id' => ['nullable', 'exists:games,id'],
            'year' => ['required', 'integer', 'min:2000', 'max:'.(now()->year + 1)],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
