<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_app_setting_page_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/pengaturan-aplikasi')
            ->assertOk()
            ->assertSee('Update dari GitHub')
            ->assertSee('Token GitHub')
            ->assertSee('Perintah Maintenance')
            ->assertSee('php artisan migrate --force')
            ->assertSee('php artisan optimize:clear')
            ->assertSee('php artisan storage:link --force')
            ->assertSee('Log Terminal');
    }

    public function test_github_token_must_follow_the_expected_format(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/pengaturan-aplikasi/github', [
                'github_token' => 'token-tidak-valid',
            ])
            ->assertSessionHasErrors('github_token');

        $this->assertDatabaseMissing('settings', ['key' => 'github_token']);
    }
}
