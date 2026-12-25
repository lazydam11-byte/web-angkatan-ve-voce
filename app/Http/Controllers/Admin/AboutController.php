<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function edit()
    {
        return view('admin.about', [
            'about'   => About::firstOrNew(),
            'classes' => Category::where('name', 'like', 'MIPA%')->orWhere('name', 'like', 'IPS%')->orWhere('name', 'BAHASA')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'banner'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'description'  => 'nullable|string|max:3000',
            'achievements' => 'nullable|string|max:3000',
            'class_photos'   => 'nullable|array',
            'class_photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        foreach ($request->file('class_photos', []) as $id => $file) {
            $category = Category::findOrFail($id);
            $previous = $category->photo;
            $path = $file->store('kelas', 'public');
            abort_if($path === false, 500, 'Gagal menyimpan foto.');
            $category->update(['photo' => $path]);

            if ($previous) {
                Storage::disk('public')->delete($previous);
            }
        }

        unset($data['class_photos']);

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
