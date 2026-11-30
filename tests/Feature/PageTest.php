<?php

namespace Tests\Feature;

use App\Console\Commands\PublishScheduledVideos;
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
            ->forUser()
            ->private()
            ->create();

        $this
            ->get($video->route)
            ->assertStatus(404);
    }

    public function test_scheduled_video_show(): void
    {
        $video = Video::factory()
            ->forUser()
            ->scheduled(now()->addMinutes(30))
            ->create();

        $this
            ->get($video->route)
            ->assertStatus(404);
    }

    public function test_deleted_video_show(): void
    {
        $video = Video::factory()
            ->forUser()
            ->deleted()
            ->create();

        $this
            ->get($video->route)
            ->assertStatus(404);
    }


    public function test_video_show(): void
    {
        $video = Video::factory()
            ->forUser()
            ->public()
            ->create();

        $this
            ->get($video->route)
            ->assertStatus(200);
    }

    public function test_scheduled_video_become_public_show(): void
    {
        $scheduledAt = now()->addMinutes(30);

        $video = Video::factory()
            ->forUser()
            ->scheduled($scheduledAt)
            ->create();

        $this->travelTo($scheduledAt);

        $this->artisan(PublishScheduledVideos::class)->assertSuccessful();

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
