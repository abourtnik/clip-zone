<?php

namespace App\Http\Resources\Video;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Video
 */
class MyVideoListResource extends JsonResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'title' => $this->title,
            'route' => $this->route,
            'short_title' => $this->short_title,
            'thumbnail' => $this->thumbnail_url,
            'formated_duration' => $this->duration,
            'views' => $this->views,
            'date' => $this->date,
            'is_public' => $this->is_public,
            'status' => $this->status,
            'like_count' => $this->likes_count,
            'comments_count' => $this->comments_count,
        ];
    }
}
