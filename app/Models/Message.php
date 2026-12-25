<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'sender_alias',
        'recipient',
        'content',
        'report_count',
        'hidden_at',
        'reviewed_at',
    ];

    protected $casts = [
        'hidden_at'   => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function reports(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function isHidden(): bool
    {
        return ! is_null($this->hidden_at);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
