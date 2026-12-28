<?php

namespace Tests\Feature\Auth;

use App\Notifications\Account\VerifyEmailQueued;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_register_view(): void
    {
        $this
            ->get(route('registration'))
            ->assertViewIs('auth.register');
    }

    public function test_register_success(): void
    {
        Notification::fake();

        $this
            ->post(route('registration.perform'), [
                'username' => 'test',
                'email' => 'test@test.fr',
                'password' => 'aaaaaaaa',
                'password_confirmation' => 'aaaaaaaa',
                'cgu' => true,
            ])
            ->assertRedirectToRoute('profile.edit');

        $this->assertDatabaseCount('users', 1);

        $this->assertDatabaseHas('users', [
            'email' => 'test@test.fr',
        ]);

        Notification::assertSentTimes(VerifyEmailQueued::class, 1);
    }
}
