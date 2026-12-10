<?php

namespace App\Models;

use App\Enums\ThumbnailStatus;
use Database\Factories\ThumbnailFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin IdeHelperThumbnail
 */
class Thumbnail extends Model
{
    /** @use HasFactory<ThumbnailFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => ThumbnailStatus::class,
        'is_active' => 'boolean',
    ];

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn () => route('video.thumbnails', ['video' => $this->video, 'thumbnail' => $this])
        );
    }
}
