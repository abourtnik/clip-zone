<?php

namespace Tests\Feature\Auth;

use App\Enums\ProfileSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class OAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-123',
            'nickname' => 'john.doe',
            'name' => 'John Doe',
            'email' => 'john.doe@google.com',
            'avatar' => 'https://example.com/avatar.jpg',
        ]));

        Storage::fake('local');

        Http::preventStrayRequests();

        Http::fake([
            'https://example.com/avatar.jpg' => Http::response('fake-image-content', 200),
        ]);
    }

    #[Test]
    public function redirect_provider(): void
    {
        $this
            ->get(route('oauth.connect', ['service' => 'google']))
            ->assertRedirect();
    }

    #[Test]
    public function callback_provider_guest(): void
    {
        $this
            ->get(route('oauth.callback', ['service' => 'google']))
            ->assertRedirectToRoute('profile.index');

        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'username' => 'john.doe',
            'email' => 'john.doe@google.com',
            'google_id' => 'google-123',
        ]);

        Storage::disk('local')
            ->assertCount(User::AVATAR_FOLDER, 1);
    }

    #[Test]
    public function callback_provider_connected(): void
    {
        $this
            ->actingAs($this->user)
            ->get(route('oauth.callback', ['service' => 'google']))
            ->assertRedirect(ProfileSection::SOCIALS->editUrl());

        $this->assertEquals('google-123', $this->user->google_id);
    }

    #[Test]
    public function unlink(): void
    {
        $user = User::factory()->create([
            'google_id' => 'google-123',
        ]);

        $this
            ->actingAs($user)
            ->delete(route('oauth.unlink', ['service' => 'google']))
            ->assertRedirect(ProfileSection::SOCIALS->editUrl());

        $this->assertEquals(null, $this->user->google_id);
    }
}
