<?php

namespace Tests\Feature\Video;

use App\Enums\VideoStatus;
use App\Models\Thumbnail;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CreateVideoTest extends TestCase
{
    use RefreshDatabase;

    private Video $video;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('thumbnails');

        $this->user = User::factory()->create();

        $this->video = Video::factory()->create([
            'status' => VideoStatus::DRAFT,
            'category_id' => null,
            'language' => null,
            'user_id' => $this->user->id,
            'allow_comments' => true,
            'show_likes' => true,
        ]);

        $this->thumbnail = Thumbnail::factory()->generated()->create([
            'video_id' => $this->video->id,
            'is_active' => true,
        ]);
    }

    /**
     * A basic feature test example.
     */
    public function test_created_public_video(): void
    {
        $response = $this->actingAs($this->user)->post(route('profile.videos.store', $this->video), [
            ...$this->video->toArray(),
            ...[
                'status' => VideoStatus::PUBLIC->value,
                'thumbnail' => $this->thumbnail->id,
            ],
        ]);

        $response->assertRedirect(route('profile.videos.index'));

        $updated = Video::all()->first();

        $this->assertEquals(VideoStatus::PUBLIC, $updated->status);
        $this->assertNotNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_created_private_video(): void
    {
        $response = $this->actingAs($this->user)->post(route('profile.videos.store', $this->video), [
            ...$this->video->toArray(),
            ...[
                'status' => VideoStatus::PRIVATE->value,
                'thumbnail' => $this->thumbnail->id,
            ],
        ]);

        $response->assertRedirect(route('profile.videos.index'));

        $updated = Video::all()->first();

        $this->assertEquals(VideoStatus::PRIVATE, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_created_protected_video(): void
    {
        $response = $this->actingAs($this->user)->post(route('profile.videos.store', $this->video), [
            ...$this->video->toArray(),
            ...[
                'status' => VideoStatus::UNLISTED->value,
                'thumbnail' => $this->thumbnail->id,
            ],
        ]);

        $response->assertRedirect(route('profile.videos.index'));

        $updated = Video::all()->first();

        $this->assertEquals(VideoStatus::UNLISTED, $updated->status);
        $this->assertNotNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_created_scheduled_video(): void
    {
        $response = $this->actingAs($this->user)->post(route('profile.videos.store', $this->video), [
            ...$this->video->toArray(),
            ...[
                'status' => VideoStatus::SCHEDULED->value,
                'scheduled_at' => Carbon::now()->addMinutes(30),
                'thumbnail' => $this->thumbnail->id,
            ],
        ]);

        $response->assertRedirect(route('profile.videos.index'));

        $updated = Video::all()->first();

        $this->assertEquals(VideoStatus::SCHEDULED, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertNotNull($updated->scheduled_at);
    }
}
