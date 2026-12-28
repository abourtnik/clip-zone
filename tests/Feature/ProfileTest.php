<?php

namespace Tests\Feature;

use App\Enums\ProfileSection;
use App\Enums\VideoStatus;
use App\Models\User;
use App\Models\Video;
use App\Notifications\Account\PasswordUpdate;
use App\Notifications\Account\VerifyUpdatedEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->actingAs($this->user);
    }

    #[Test]
    public function dashboard_page()
    {
        $this
            ->get(route('profile.index'))
            ->assertStatus(200);
    }

    #[Test]
    public function videos_page()
    {
        $response = $this->get(route('profile.videos.index'));

        $response->assertStatus(200);
    }

    #[Test]
    public function videos_create_page()
    {
        $video = Video::factory()
            ->for($this->user)
            ->withStatus(VideoStatus::DRAFT)
            ->create();

        $response = $this->get(route('profile.videos.create', $video));

        $response->assertStatus(200);
    }

    #[Test]
    public function videos_edit_page()
    {
        $video = Video::factory()
            ->for($this->user)
            ->withStatus(VideoStatus::PUBLIC)
            ->create();

        $response = $this->get(route('profile.videos.edit', $video));

        $response->assertStatus(200);
    }

    #[Test]
    public function playlist_page()
    {
        $response = $this->get(route('profile.videos.index'));

        $response->assertStatus(200);
    }

    #[Test]
    public function subscribers_page()
    {
        $response = $this->get(route('profile.subscribers'));

        $response->assertStatus(200);
    }

    #[Test]
    public function comments_page()
    {
        $response = $this->get(route('profile.comments.index'));

        $response->assertStatus(200);
    }

    #[Test]
    public function activity_page()
    {
        $response = $this->get(route('profile.activity.index'));

        $response->assertStatus(200);
    }

    #[Test]
    public function reports_page()
    {
        $response = $this->get(route('profile.reports.index'));

        $response->assertStatus(200);
    }

    #[Test]
    public function invoices_page()
    {
        $response = $this->get(route('profile.invoices.index'));

        $response->assertStatus(200);
    }

    #[Test]
    public function profile_page()
    {
        $this
            ->get(route('profile.edit'))
            ->assertStatus(200);
    }

    #[Test]
    public function update_profile(): void
    {
        Notification::fake();
        Storage::fake('local');

        $this
            ->from(ProfileSection::PROFILE->editUrl())
            ->put(ProfileSection::PROFILE->editUrl(), [
                'username' => $this->user->username,
                'slug' => $this->user->slug,
                'email' => 'new_email@example.com',
                'avatar' => UploadedFile::fake()->image('avatar.jpg', 98, 98),
            ])->assertRedirectBackWithoutErrors();

        Storage::disk('local')->assertCount(User::AVATAR_FOLDER, 1);

        Notification::assertSentTo(
            [$this->user], VerifyUpdatedEmail::class
        );
    }

    #[Test]
    public function update_channel(): void
    {
        Storage::fake('local');

        $this
            ->from(ProfileSection::CHANNEL->editUrl())
            ->put(ProfileSection::CHANNEL->editUrl(), [
                'description' => 'test',
                'website' => 'test.fr',
                'show_subscribers' => false,
                'banner' => UploadedFile::fake()->image('banner.jpg', 1060, 175),
            ])->assertRedirectBackWithoutErrors();

        $this->user->refresh();

        $this->assertEquals('test', $this->user->description);
        $this->assertEquals('test.fr', $this->user->website);
        $this->assertFalse($this->user->show_subscribers);

        Storage::disk('local')->assertCount(User::BANNER_FOLDER, 1);
    }

    #[Test]
    public function update_notifications(): void
    {
        $this
            ->from(ProfileSection::NOTIFICATIONS->editUrl())
            ->put(ProfileSection::NOTIFICATIONS->editUrl(), [
                'marketing_notifications' => true,
            ])->assertRedirectBackWithoutErrors();

        $this->user->refresh();

        $this->assertTrue($this->user->accepts_marketing);
    }

    #[Test]
    public function update_password(): void
    {
        Notification::fake();

        $this
            ->from(ProfileSection::PASSWORD->editUrl())
            ->post(route('profile.update.password'), [
                'current_password' => 'password',
                'new_password' => 'new-password',
                'new_password_confirmation' => 'new-password',
            ])->assertRedirectBackWithoutErrors();

        $this->user->refresh();

        $this->assertTrue(Hash::check('new-password', $this->user->password));

        Notification::assertSentToOnce($this->user, PasswordUpdate::class);
    }

    #[Test]
    public function delete_account(): void
    {
        Notification::fake();

        $this
            ->from(ProfileSection::DELETE->editUrl())
            ->delete(route('profile.delete'), [
                'current_password' => 'password',
            ])->assertRedirectToRoute('pages.home');

        $this->user->refresh();

        $this->assertTrue($this->user->trashed());
    }
}
