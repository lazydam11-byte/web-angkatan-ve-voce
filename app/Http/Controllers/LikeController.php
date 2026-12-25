<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Message $message)
    {
        abort_if($message->type !== 'menfess' || $message->isHidden(), 404);

        $message->likes()->toggle($request->user()->id);

        return back();
    }
}
