<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Media;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function about()
    {
        return view('about', ['mediaItems' => Media::where('is_featured', true)->latest()->get()]);
    }

    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $activeCategory = $request->query('kategori');

        $mediaItems = Media::with('category')
            ->when($activeCategory, function ($query, $slug) {
                $query->whereHas('category', fn($q) => $q->where('slug', $slug));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('gallery.index', compact('mediaItems', 'categories', 'activeCategory'));
    }
}
