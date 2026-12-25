<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'caption',
        'type',
        'source',
        'uploaded_by',
        'is_featured',
    ];

    public const YOUTUBE_REGEX = '~^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})(?:[?&#/].*)?$~';

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function youtubeEmbedUrl(): ?string
    {
        if ($this->type !== 'video') {
            return null;
        }

        preg_match(self::YOUTUBE_REGEX, $this->source, $matches);

        return isset($matches[1]) ? "https://www.youtube.com/embed/{$matches[1]}" : null;
    }
}
