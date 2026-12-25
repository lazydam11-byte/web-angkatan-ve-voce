<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index()
    {
        $mediaItems = Media::with('category')->latest()->paginate(12);
        return view('admin.media.index', compact('mediaItems'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.media.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title'       => 'required|string|max:150',
            'caption'     => 'nullable|string|max:1000',
            'type'        => 'required|in:photo,video',
            'photo'       => 'required_if:type,photo|nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'video_url'   => ['required_if:type,video', 'nullable', 'regex:'.Media::YOUTUBE_REGEX],
        ]);

        $source = $validated['type'] === 'photo'
            ? $request->file('photo')->store('photos', 'public')
            : $validated['video_url'];

        Media::create([
            'category_id' => $validated['category_id'] ?? null,
            'title'       => $validated['title'],
            'caption'     => $validated['caption'] ?? null,
            'type'        => $validated['type'],
            'source'      => $source,
            'uploaded_by' => $request->user()->id,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.media.index')->with('success', 'Media berhasil ditambahkan.');
    }

    public function edit(Media $medium)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.media.edit', [
            'media' => $medium,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Media $medium)
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title'       => 'required|string|max:150',
            'caption'     => 'nullable|string|max:1000',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'video_url'   => $medium->type === 'video' ? ['required', 'regex:'.Media::YOUTUBE_REGEX] : ['nullable'],
        ]);

        $source = $medium->source;

        if ($medium->type === 'photo' && $request->hasFile('photo')) {
            $source = $request->file('photo')->store('photos', 'public');
            abort_if($source === false, 500, 'Gagal menyimpan foto.');
        } elseif ($medium->type === 'video') {
            $source = $validated['video_url'];
        }

        $oldSource = $medium->source;

        $medium->update([
            'category_id' => $validated['category_id'] ?? null,
            'title'       => $validated['title'],
            'caption'     => $validated['caption'] ?? null,
            'source'      => $source,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        if ($medium->type === 'photo' && $oldSource !== $source) {
            Storage::disk('public')->delete($oldSource);
        }

        return redirect()->route('admin.media.index')->with('success', 'Media berhasil diperbarui.');
    }

    public function destroy(Media $medium)
    {
        if ($medium->type === 'photo') {
            Storage::disk('public')->delete($medium->source);
        }

        $medium->delete();

        return redirect()->route('admin.media.index')->with('success', 'Media berhasil dihapus.');
    }
}
