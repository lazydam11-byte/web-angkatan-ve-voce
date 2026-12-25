<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MenfessController extends Controller
{
    public function index()
    {
        $menfessList = Message::where('type', 'menfess')
            ->whereNull('hidden_at')
            ->withCount('likes')
            ->latest()
            ->paginate(12);

        // Ambil daftar ID pesan yang sudah pernah dilaporkan user login (biar tombolnya bisa berubah status)
        $reportedIds = auth()->check()
            ? auth()->user()->reports()->pluck('message_id')->all()
            : [];

        $likedIds = auth()->check()
            ? auth()->user()->likedMessages()->pluck('messages.id')->all()
            : [];

        return view('menfess.index', compact('menfessList', 'reportedIds', 'likedIds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_alias' => 'nullable|string|max:50',
            'recipient'    => 'required|string|max:50',
            'content'      => 'required|string|max:500',
        ]);

        Message::create([
            'user_id'      => $request->user()->id,
            'type'         => 'menfess',
            'sender_alias' => ($validated['sender_alias'] ?? null) ?: 'Anonim',
            'recipient'    => $validated['recipient'] ?? null,
            'content'      => $validated['content'],
        ]);

        return redirect()->route('menfess.index')->with('success', 'Menfess berhasil dikirim!');
    }

    public function destroy(Message $message)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang boleh menghapus menfess.');
        }

        $message->delete();

        return redirect()->route('menfess.index')->with('success', 'Menfess berhasil dihapus.');
    }
}
