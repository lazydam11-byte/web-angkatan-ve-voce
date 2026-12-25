<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function edit()
    {
        return view('admin.about', ['about' => About::firstOrNew()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'banner'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'description'  => 'nullable|string|max:3000',
            'achievements' => 'nullable|string|max:3000',
        ]);

        $about = About::firstOrNew();
        $old = $about->banner;
        unset($data['banner']);

        if ($request->hasFile('banner')) {
            $path = $request->file('banner')->store('banners', 'public');
            abort_if($path === false, 500, 'Gagal menyimpan foto.');
            $data['banner'] = $path;
        }

        $about->fill($data)->save();

        if ($old && $old !== $about->banner) {
            Storage::disk('public')->delete($old);
        }

        return back()->with('success', 'About Us diperbarui.');
    }
}
