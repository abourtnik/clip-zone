<?php

use App\Enums\SubtitleStatus;
use App\Enums\VideoStatus;
use App\Jobs\CopyVideoToLocal;
use App\Jobs\GenerateSubtitle;
use App\Models\Video;
use Illuminate\Support\Facades\Bus;
use Rappasoft\LaravelPatches\Patch;

class SubtitlesForExisting extends Patch
{
    /**
     * Run the patch.
     */
    public function up(): void
    {
        Video::query()
            ->whereNull('deleted_at')
            ->whereNull('banned_at')
            ->whereNot('status', VideoStatus::FAILED)
            ->whereNotNull('uploaded_at')
            ->whereRelation('user', 'is_admin', false)
            ->whereDoesntHave('subtitles')
            ->where(function ($q) {
                return $q
                    ->whereNotIn('user_id', [11, 16136])
                    ->orWhere('status', VideoStatus::PUBLIC);
            })
            ->chunkById(50, function ($videos) {
                foreach ($videos as $video) {
                    $generatedSubtitle = $video->subtitles()->create([
                        'name' => 'Auto-generated',
                        'status' => SubtitleStatus::PENDING,
                        'is_enabled' => false,
                    ]);

                    Bus::chain([
                        (new CopyVideoToLocal($video))->onQueue('heavy'),
                        new GenerateSubtitle($video, $generatedSubtitle),
                    ])
                        ->onQueue('heavy')
                        ->dispatch();
                }
            });
    }

    /**
     * Reverse the patch.
     */
    public function down(): void {}
}
