<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Category;
use App\Models\Media;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function about()
    {
        return view('about', [
            'about'  => About::first(),
            'photos' => Category::whereNotNull('photo')->pluck('photo', 'name'),
        ]);
    }

    public function index(Request $request)
    {
        $categories = Category::orderBy('id')->get();
        $slugs = $categories->pluck('slug')->all();
        $selected = $request->boolean('filter')
            ? array_values(array_intersect($slugs, (array) $request->query('kategori', [])))
            : $slugs;

        $mediaItems = Media::when(count($selected) < count($slugs), fn ($query) => $query
                ->whereHas('category', fn ($q) => $q->whereIn('slug', $selected)))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('gallery.index', compact('mediaItems', 'categories', 'selected'));
    }
}
