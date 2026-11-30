<?php

namespace Tests\Feature;

use App\Enums\VideoStatus;
use App\Models\Subtitle;
use App\Models\Thumbnail;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideoTest extends TestCase
{
    use RefreshDatabase;

    private Video $video;
    private User $user;

    public function setUp() : void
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

        $this->created_video = Video::factory()->public()->create([
            'category_id' => null,
            'language' => null,
            'user_id' => $this->user->id,
            'allow_comments' => true,
            'show_likes' => true,
        ]);

        $this->thumbnail = Thumbnail::factory()->generated()->create([
            'video_id' => $this->video->id,
            'is_active' => true
        ]);
    }

    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_created_public_video() :void
    {
        $response = $this->actingAs($this->user)->post(route('user.videos.store', $this->video), [
            ...$this->video->toArray(),
            ...[
                'status' => VideoStatus::PUBLIC->value,
                'thumbnail' => $this->thumbnail->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::all()->first();

        $this->assertEquals(VideoStatus::PUBLIC, $updated->status);
        $this->assertNotNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_created_private_video() :void
    {
        $response = $this->actingAs($this->user)->post(route('user.videos.store', $this->video), [
            ...$this->video->toArray(),
            ...[
                'status' => VideoStatus::PRIVATE->value,
                'thumbnail' => $this->thumbnail->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::all()->first();

        $this->assertEquals(VideoStatus::PRIVATE, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_created_protected_video() :void
    {
        $response = $this->actingAs($this->user)->post(route('user.videos.store', $this->video), [
            ...$this->video->toArray(),
            ...[
                'status' => VideoStatus::UNLISTED->value,
                'thumbnail' => $this->thumbnail->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::all()->first();

        $this->assertEquals(VideoStatus::UNLISTED, $updated->status);
        $this->assertNotNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_created_scheduled_video() :void
    {
        $response = $this->actingAs($this->user)->post(route('user.videos.store', $this->video), [
            ...$this->video->toArray(),
            ...[
                'status' => VideoStatus::SCHEDULED->value,
                'scheduled_at' => Carbon::now()->addMinutes(30),
                'thumbnail' => $this->thumbnail->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::all()->first();

        $this->assertEquals(VideoStatus::SCHEDULED, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertNotNull($updated->scheduled_at);
    }

    public function test_updated_public_video_to_public_video() :void
    {
        $date = now()->subMinute();

        $video = Video::factory()->public($date)->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::PUBLIC->value,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::PUBLIC, $updated->status);
        $this->assertTrue($date->is($updated->published_at));
        $this->assertNull($updated->scheduled_at);
    }

    public function test_updated_public_video_to_private_video() :void
    {
        $date = Carbon::now()->subMinute(1);

        $video = Video::factory()->public($date)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::PRIVATE->value,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::PRIVATE, $updated->status);
        $this->assertTrue($date->is($updated->published_at));
        $this->assertNull($updated->scheduled_at);
    }

    public function test_updated_public_video_to_unlisted_video() :void
    {
        $date = Carbon::now()->subMinute(1);

        $video = Video::factory()->public($date)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::UNLISTED->value,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::UNLISTED, $updated->status);
        $this->assertTrue($date->is($updated->published_at));
        $this->assertNull($updated->scheduled_at);
    }

    public function test_updated_public_video_to_scheduled_video() :void
    {
        $date = Carbon::now()->subMinute(1);
        $scheduled_at = Carbon::now()->addMinutes(30);

        $video = Video::factory()->public($date)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::SCHEDULED->value,
                'scheduled_at' => $scheduled_at,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::SCHEDULED, $updated->status);
        $this->assertTrue($date->is($updated->published_at));
        $this->assertTrue($scheduled_at->is($updated->scheduled_at));
    }

    public function test_updated_private_video_to_public_video() :void
    {
        $video = Video::factory()->private()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::PUBLIC->value,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::PUBLIC, $updated->status);
        $this->assertNotNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_updated_private_video_to_private_video() :void
    {
        $video = Video::factory()->private()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::PRIVATE->value,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::PRIVATE, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_updated_private_video_to_unlisted_video() :void
    {
        $video = Video::factory()->private()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::UNLISTED->value,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::UNLISTED, $updated->status);
        $this->assertNotNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_updated_private_video_to_scheduled_video() :void
    {
        $scheduled_at = Carbon::now()->addMinutes(30);

        $video = Video::factory()->private()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::SCHEDULED->value,
                'scheduled_at' => $scheduled_at,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::SCHEDULED, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertTrue($updated->scheduled_at->is($scheduled_at));
    }

    public function test_updated_scheduled_video_to_public_video() :void
    {
        $scheduled_at = Carbon::now()->addMinutes(30);

        $video = Video::factory()->scheduled($scheduled_at)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::PUBLIC->value,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::PUBLIC, $updated->status);
        $this->assertNotNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_updated_scheduled_video_to_private_video() :void
    {
        $scheduled_at = Carbon::now()->addMinutes(30);

        $video = Video::factory()->scheduled($scheduled_at)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::PRIVATE->value,
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::PRIVATE, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertNull($updated->scheduled_at);
    }

    public function test_updated_scheduled_video_to_scheduled_video() :void
    {
        $scheduled_at = Carbon::now()->addMinutes(30);

        $video = Video::factory()->scheduled($scheduled_at)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('user.videos.update', $video), [
            ...$video->toArray(),
            ...[
                'status' => VideoStatus::SCHEDULED->value,
                'scheduled_at' => Carbon::now()->addMinutes(40),
                'thumbnail' => Thumbnail::factory()->active()->create(['video_id' => $video->id])->id,
            ]
        ]);

        $response->assertRedirect(route('user.videos.index'));

        $updated = Video::find($video->id);

        $this->assertEquals(VideoStatus::SCHEDULED, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertTrue($updated->scheduled_at->is(Carbon::now()->addMinutes(40)));
    }

    public function test_soft_delete_video() :void
    {
        $video = Video::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete(route('user.videos.destroy', $video));

        $response->assertRedirectBack();

        $this->assertSoftDeleted($video);
    }

    public function test_hard_delete_video() :void
    {
        $admin = User::factory()->admin()->create();

        $video = Video::factory()
            ->has(Thumbnail::factory()->generated()->count(3))
            ->has(Subtitle::factory())
            ->create(['user_id' => $admin->id]);

        $response = $this->actingAs($admin)->delete(route('user.videos.destroy', $video));

        $response->assertRedirectBack();

        $this->assertModelMissing($video);

        $this->assertDatabaseMissing('thumbnails', ['video_id' => $video->id]);
        $this->assertDatabaseMissing('subtitles', ['video_id' => $video->id]);

    }
}
