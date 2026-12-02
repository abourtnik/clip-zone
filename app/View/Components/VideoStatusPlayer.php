<?php

namespace App\View\Components;

use App\Models\Video;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class VideoStatusPlayer extends Component
{
    public function __construct(
        public Video $video,
    ) {}

    public function resolveState(): string
    {
        return match (true) {
            $this->video->is_failed => 'failed',
            $this->video->is_uploading => 'processing',
            default => 'ready',
        };
    }

    public function resoleVideoUrl(): ?string
    {
        return $this->resolveState() === 'ready' ? $this->video->file_url : null;
    }

    public function render(): View
    {
        return view('components.video-status-player', [
            'state' => $this->resolveState(),
            'videoUrl' => $this->resoleVideoUrl(),
        ]);
    }
}
