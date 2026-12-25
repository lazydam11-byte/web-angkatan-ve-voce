<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    protected $fillable = ['photo', 
        'user_id',
        'type',
        'sender_alias',
        'recipient',
        'content',
        'report_count',
        'hidden_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'hidden_at'   => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function likes(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'message_likes')->withTimestamps();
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
