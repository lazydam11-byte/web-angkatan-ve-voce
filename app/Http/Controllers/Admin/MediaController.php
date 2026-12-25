<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index()
    {
        $mediaItems = Media::latest()->paginate(12);
        return view('admin.media.index', compact('mediaItems'));
    }

    public function create()
    {
        return view('admin.media.create');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'title'      => 'required|string|max:150',
            'caption'    => 'nullable|string|max:1000',
            'type'       => 'required|in:photo,video',
            'event_date' => 'nullable|date',
            'photo'      => 'required_if:type,photo|nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'video_url'  => 'required_if:type,video|nullable|url',
        ]);

        $source = $validated['type'] === 'photo'
            ? $request->file('photo')->store('photos', 'public')
            : $validated['video_url'];

        Media::create([
            'title'       => $validated['title'],
            'caption'     => $validated['caption'] ?? null,
            'type'        => $validated['type'],
            'source'      => $source,
            'event_date'  => $validated['event_date'] ?? null,
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.media.index')->with('success', 'Media berhasil ditambahkan.');
    }

    public function edit(Media $medium)
    {
        return view('admin.media.edit', ['media' => $medium]);
    }

    public function update(Request $request, Media $medium)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:150',
            'caption'    => 'nullable|string|max:1000',
            'event_date' => 'nullable|date',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'video_url'  => $medium->type === 'video' ? 'required|url' : 'nullable',
        ]);

        $source = $medium->source;

        if ($medium->type === 'photo' && $request->hasFile('photo')) {
            Storage::disk('public')->delete($medium->source);
            $source = $request->file('photo')->store('photos', 'public');
        } elseif ($medium->type === 'video') {
            $source = $validated['video_url'];
        }

        $medium->update([
            'title'      => $validated['title'],
            'caption'    => $validated['caption'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'source'     => $source,
        ]);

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
