<?php

namespace App\Console\Commands;

use App\Enums\VideoStatus;
use App\Events\Video\VideoPublished;
use App\Models\Video;
use Illuminate\Console\Command;

class PublishScheduledVideos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'videos:publish-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish scheduled videos whose scheduled_at date has passed';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle() : int
    {
        Video::query()
            ->where('status', VideoStatus::SCHEDULED)
            ->where('scheduled_at', '<=', now())
            ->lazyById()
            ->each(function (Video $video) {

                $IsFirstPublication = is_null($video->published_at);

                $video->update([
                   'status' => VideoStatus::PUBLIC,
                   'published_at' => $video->published_at ?? now()
                ]);

                VideoPublished::dispatchIf($IsFirstPublication, $video);

                $this->info(now()->format('Y-m-d H:i:s') . " - Video : {$video->title} ({$video->id}) published.");
            });

        return self::SUCCESS;
    }
}
