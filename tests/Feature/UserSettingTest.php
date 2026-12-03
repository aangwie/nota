<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_user_settings_page(): void
    {
        $this->get(route('pengaturan.user'))->assertRedirect(route('login'));
    }

    public function test_user_settings_page_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('pengaturan.user'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee('Email Login')
            ->assertSee('Password Login');
    }

    public function test_user_can_update_email_with_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password-lama',
        ]);

        $this->actingAs($user)
            ->put(route('pengaturan.user.email'), [
                'email' => 'email-baru@example.com',
                'email_current_password' => 'password-lama',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Email berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'email-baru@example.com',
        ]);
    }

    public function test_user_cannot_update_email_with_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password-lama',
            'email' => 'email-lama@example.com',
        ]);

        $this->actingAs($user)
            ->from(route('pengaturan.user'))
            ->put(route('pengaturan.user.email'), [
                'email' => 'email-baru@example.com',
                'email_current_password' => 'password-salah',
            ])
            ->assertRedirect(route('pengaturan.user'))
            ->assertSessionHasErrors('email_current_password');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'email-lama@example.com',
        ]);
    }

    public function test_user_cannot_update_email_to_another_users_email(): void
    {
        $user = User::factory()->create([
            'password' => 'password-lama',
            'email' => 'email-lama@example.com',
        ]);
        $otherUser = User::factory()->create();

        $this->actingAs($user)
            ->put(route('pengaturan.user.email'), [
                'email' => $otherUser->email,
                'email_current_password' => 'password-lama',
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'email-lama@example.com',
        ]);
    }

    public function test_email_is_stored_in_lowercase(): void
    {
        $user = User::factory()->create([
            'password' => 'password-lama',
        ]);

        $this->actingAs($user)
            ->put(route('pengaturan.user.email'), [
                'email' => 'Email-Baru@Example.COM',
                'email_current_password' => 'password-lama',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'email-baru@example.com',
        ]);
    }

    public function test_user_can_update_password_with_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password-lama',
        ]);

        $this->actingAs($user)
            ->put(route('pengaturan.user.password'), [
                'current_password' => 'password-lama',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Password berhasil diperbarui.');

        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
        $this->assertFalse(Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_user_cannot_update_password_with_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password-lama',
        ]);

        $this->actingAs($user)
            ->put(route('pengaturan.user.password'), [
                'current_password' => 'password-salah',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_user_cannot_update_password_with_mismatched_confirmation(): void
    {
        $user = User::factory()->create([
            'password' => 'password-lama',
        ]);

        $this->actingAs($user)
            ->put(route('pengaturan.user.password'), [
                'current_password' => 'password-lama',
                'password' => 'password-baru',
                'password_confirmation' => 'password-lain',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }
}
