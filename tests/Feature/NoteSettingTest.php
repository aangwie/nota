<?php

namespace Tests\Feature;

use App\Models\ElectricityTokenPrice;
use App\Models\InternetPackage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteSettingTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_settings_page_can_be_rendered(): void
    {
        $this->actingAs($this->user)
            ->get('/pengaturan-nota')
            ->assertOk()
            ->assertSee('Identitas Perusahaan')
            ->assertSee('Token Listrik')
            ->assertSee('Paket Internet');
    }

    public function test_company_name_can_be_updated(): void
    {
        $this->actingAs($this->user)
            ->put('/pengaturan-nota/perusahaan', ['company_name' => 'PT Sumber Makmur'])
            ->assertRedirect();

        $this->assertSame('PT Sumber Makmur', Setting::get('company_name'));
    }

    public function test_admin_fees_can_be_updated(): void
    {
        $this->actingAs($this->user)
            ->put('/pengaturan-nota/biaya-admin-listrik', ['listrik_admin_fee' => 2500])
            ->assertRedirect();

        $this->actingAs($this->user)
            ->put('/pengaturan-nota/biaya-admin-internet', ['internet_admin_fee' => 3000])
            ->assertRedirect();

        $this->assertSame('2500', Setting::get('listrik_admin_fee'));
        $this->assertSame('3000', Setting::get('internet_admin_fee'));
    }

    public function test_electricity_token_price_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs($this->user)
            ->post('/pengaturan-nota/token', [
                'token_amount' => 20000,
                'price' => 21500,
                'kwh' => 13.7,
            ])
            ->assertRedirect();

        $token = ElectricityTokenPrice::query()->firstOrFail();
        $this->assertSame(20000, $token->token_amount);
        $this->assertSame(21500, $token->price);
        $this->assertEqualsWithDelta(13.7, $token->kwh, 0.001);

        $this->actingAs($this->user)
            ->put("/pengaturan-nota/token/{$token->id}", [
                'token_amount' => 50000,
                'price' => 52500,
                'kwh' => 33.33,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('electricity_token_prices', [
            'id' => $token->id,
            'token_amount' => 50000,
            'price' => 52500,
        ]);
        $this->assertEqualsWithDelta(33.33, $token->fresh()->kwh, 0.001);

        $this->actingAs($this->user)
            ->delete("/pengaturan-nota/token/{$token->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('electricity_token_prices', ['id' => $token->id]);
    }

    public function test_internet_package_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs($this->user)
            ->post('/pengaturan-nota/paket', [
                'name' => 'Paket 10 Mbps',
                'price' => 150000,
            ])
            ->assertRedirect();

        $package = InternetPackage::query()->firstOrFail();
        $this->assertSame('Paket 10 Mbps', $package->name);
        $this->assertSame(150000, $package->price);

        $this->actingAs($this->user)
            ->put("/pengaturan-nota/paket/{$package->id}", [
                'name' => 'Paket 20 Mbps',
                'price' => 250000,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('internet_packages', [
            'id' => $package->id,
            'name' => 'Paket 20 Mbps',
            'price' => 250000,
        ]);

        $this->actingAs($this->user)
            ->delete("/pengaturan-nota/paket/{$package->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('internet_packages', ['id' => $package->id]);
    }
}
