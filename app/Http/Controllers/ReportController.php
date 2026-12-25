<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public const AUTO_HIDE_THRESHOLD = 3;

    public function store(Request $request, Message $message)
    {
        if ($message->type !== 'menfess') {
            abort(404);
        }

        // Cegah user melaporkan pesan miliknya sendiri
        if ($message->user_id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak bisa melaporkan pesanmu sendiri.');
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:255',
        ]);

        // Cek apakah user sudah pernah melaporkan pesan ini
        $alreadyReported = Report::where('message_id', $message->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($alreadyReported) {
            return back()->with('error', 'Kamu sudah melaporkan pesan ini sebelumnya.');
        }

        $autoHidden = DB::transaction(function () use ($message, $request, $validated) {
            Report::create([
                'message_id' => $message->id,
                'user_id'    => $request->user()->id,
                'reason'     => $validated['reason'] ?? null,
            ]);

            $reportCount = $message->reports()
                ->when($message->reviewed_at, function ($query, $reviewedAt) {
                    $query->where('created_at', '>', $reviewedAt);
                })
                ->count();

            $message->report_count = $reportCount;

            $shouldHide = is_null($message->hidden_at)
                && $reportCount >= self::AUTO_HIDE_THRESHOLD;

            if ($shouldHide) {
                $message->hidden_at = now();
            }

            $message->save();

            return $shouldHide;
        });

        if ($autoHidden) {
            return back()->with('success', 'Laporan diterima. Pesan ini disembunyikan sementara untuk ditinjau admin.');
        }

        return back()->with('success', 'Laporan berhasil dikirim. Terima kasih telah membantu menjaga komunitas.');
    }
}
