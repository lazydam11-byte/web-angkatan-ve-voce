<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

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
        ]);

        Message::create([
            'user_id'      => $request->user()->id,
            'type'         => 'private',
            'sender_alias' => $request->user()->name,
            'content'      => $validated['content'],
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

    // Hapus saran (KHUSUS ADMIN)
    public function destroy(Message $message)
    {
        if ($message->type !== 'private') {
            abort(404);
        }

        $message->delete();

        return redirect()->route('admin.feedback.index')->with('success', 'Masukan berhasil dihapus.');
    }
}
