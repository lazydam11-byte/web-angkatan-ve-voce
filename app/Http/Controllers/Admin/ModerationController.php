<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class ModerationController extends Controller
{
    public function index()
    {
        // Ambil menfess yang sedang disembunyikan atau punya laporan baru
        $messages = Message::with(['user', 'reports.user'])
            ->where('type', 'menfess')
            ->where(function ($query) {
                $query->whereNotNull('hidden_at')
                    ->orWhere('report_count', '>', 0);
            })
            ->orderByRaw('hidden_at IS NULL') // yang tersembunyi tampil paling atas
            ->latest('report_count')
            ->paginate(15);

        return view('admin.moderation.index', compact('messages'));
    }

    public function restore(Message $message)
    {
        if ($message->type !== 'menfess') {
            abort(404);
        }

        $message->hidden_at = null;
        $message->reviewed_at = now();
        $message->report_count = 0;
        $message->save();

        return back()->with('success', 'Menfess berhasil dipulihkan.');
    }

    public function destroy(Message $message)
    {
        if ($message->type !== 'menfess') {
            abort(404);
        }

        $message->delete();

        return back()->with('success', 'Menfess berhasil dihapus permanen.');
    }
}
