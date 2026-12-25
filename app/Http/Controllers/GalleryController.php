<?php

namespace App\Http\Controllers;

use App\Models\Media;

class GalleryController extends Controller
{
    public function index()
    {
        $mediaItems = Media::latest()->paginate(12);
        return view('gallery.index', compact('mediaItems'));
    }
}
