<?php

namespace Tests\Feature;

use App\Console\Commands\PublishPlannedVideos;
use App\Enums\VideoStatus;
use App\Models\Video;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_home(): void
    {
        $this
            ->get(route('pages.home'))
            ->assertStatus(200);
    }

    public function test_trend(): void
    {
        $this
            ->get(route('pages.trend'))
            ->assertStatus(200);
    }

    public function test_private_video_show(): void
    {
        $video = Video::factory()
            ->private()
            ->forUser()
            ->create();

        $this
            ->get($video->route)
            ->assertStatus(404);
    }

    public function test_planned_video_show(): void
    {
        $video = Video::factory()
            ->scheduled(now()->addMinutes(30))
            ->forUser()
            ->create();

        $this
            ->get($video->route)
            ->assertStatus(404);
    }

    public function test_deleted_video_show(): void
    {
        $video = Video::factory()
            ->deleted()
            ->forUser()
            ->create();

        $this
            ->get($video->route)
            ->assertStatus(404);
    }


    public function test_video_show(): void
    {
        $video = Video::factory()
            ->public()
            ->forUser()
            ->create();

        $this
            ->get($video->route)
            ->assertStatus(200);
    }

    public function test_planned_video_become_public_show(): void
    {
        $scheduledAt = now()->addMinutes(30);

        $video = Video::factory()
            ->scheduled($scheduledAt)
            ->forUser()
            ->withStatus(VideoStatus::PLANNED)
            ->create();

        $this->travelTo($scheduledAt);

        $this->artisan(PublishPlannedVideos::class)->assertSuccessful();

        $this
            ->get($video->route)
            ->assertOk();
    }

    public function test_user_show(): void
    {
        $user = User::factory()->create();

        $this
            ->get($user->route)
            ->assertStatus(200);
    }
}
