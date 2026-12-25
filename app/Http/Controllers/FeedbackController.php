<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeedbackController extends Controller
{
    // Form kirim saran (untuk user yang sudah login)
    public function create()
    {
        return view('feedback.create');
    }

    // Simpan saran ke database dengan type = 'private'
    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // disk local = privat, tidak bisa dibuka lewat URL publik
        $path = $request->file('photo')?->store('saran', 'local');
        abort_if($path === false, 500, 'Gagal menyimpan foto.');


        Message::create([
            'user_id'      => $request->user()->id,
            'type'         => 'private',
            'sender_alias' => $request->user()->name,
            'content'      => $validated['content'],
            'photo'        => $path,
        ]);

        return redirect()->route('feedback.create')->with('success', 'Terima kasih! Masukanmu sudah terkirim ke admin.');
    }

    // Halaman daftar saran (KHUSUS ADMIN)
    public function index()
    {
        $feedbackList = Message::with('user')
            ->where('type', 'private')
            ->latest()
            ->paginate(15);

        return view('admin.feedback.index', compact('feedbackList'));
    }

    // Foto lampiran (KHUSUS ADMIN)
    public function photo(Message $message)
    {
        abort_unless($message->type === 'private' && $message->photo, 404);

        return Storage::disk('local')->response($message->photo);
    }

    // Hapus saran (KHUSUS ADMIN)
    public function destroy(Message $message)
    {
        if ($message->type !== 'private') {
            abort(404);
        }

        if ($message->photo) {
            Storage::disk('local')->delete($message->photo);
        }

        $message->delete();

        return redirect()->route('admin.feedback.index')->with('success', 'Masukan berhasil dihapus.');
    }
}
