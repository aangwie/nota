<?php

namespace Tests\Feature;

use App\Models\ElectricityNote;
use App\Models\ElectricityTokenPrice;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectricNoteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        ElectricityTokenPrice::query()->create([
            'token_amount' => 20000,
            'price' => 21500,
            'kwh' => 13.7,
        ]);

        Setting::put('company_name', 'PT Sumber Makmur');
        Setting::put('listrik_admin_fee', 2500);
    }

    public function test_electric_note_page_can_be_rendered(): void
    {
        $this->actingAs($this->user)
            ->get('/nota-listrik')
            ->assertOk()
            ->assertSee('Tambah Nota Listrik')
            ->assertSee('Daftar Nota Listrik');
    }

    public function test_electric_note_can_be_created_with_price_snapshot(): void
    {
        $this->actingAs($this->user)
            ->post('/nota-listrik', [
                'pln_number' => '12345678901234',
                'customer_name' => 'Budi Santoso',
                'purchase_date' => '2026-12-02',
                'token_amount' => 20000,
            ])
            ->assertRedirect(route('nota.listrik'));

        $note = ElectricityNote::query()->firstOrFail();

        $this->assertSame('12345678901234', $note->pln_number);
        $this->assertSame('Budi Santoso', $note->customer_name);
        $this->assertSame(20000, $note->token_amount);
        $this->assertSame(21500, $note->token_price);
        $this->assertSame(2500, $note->admin_fee);
        $this->assertSame(24000, $note->total());
        $this->assertEqualsWithDelta(13.7, $note->kwh, 0.001);
        $this->assertMatchesRegularExpression('/^\d{4}(-\d{4}){4}$/', $note->token_code);
    }

    public function test_electric_note_can_be_updated_and_deleted(): void
    {
        $note = ElectricityNote::query()->create([
            'pln_number' => '11112222333344',
            'customer_name' => 'Siti Aminah',
            'purchase_date' => '2026-12-01',
            'token_amount' => 20000,
            'token_price' => 21500,
            'admin_fee' => 2500,
        ]);

        $this->actingAs($this->user)
            ->put("/nota-listrik/{$note->id}", [
                'pln_number' => '55556666777788',
                'customer_name' => 'Siti Aminah',
                'purchase_date' => '2026-12-03',
                'token_amount' => 20000,
            ])
            ->assertRedirect(route('nota.listrik'));

        $this->assertDatabaseHas('electricity_notes', [
            'id' => $note->id,
            'pln_number' => '55556666777788',
        ]);

        $this->assertSame('2026-12-03', $note->fresh()->purchase_date->format('Y-m-d'));
        $this->assertMatchesRegularExpression('/^\d{4}(-\d{4}){4}$/', $note->fresh()->token_code);

        $this->actingAs($this->user)
            ->delete("/nota-listrik/{$note->id}")
            ->assertRedirect(route('nota.listrik'));

        $this->assertDatabaseMissing('electricity_notes', ['id' => $note->id]);
    }

    public function test_electric_note_can_be_printed(): void
    {
        $note = ElectricityNote::query()->create([
            'pln_number' => '99998888777766',
            'customer_name' => 'Andi Wijaya',
            'purchase_date' => '2026-12-02',
            'token_amount' => 20000,
            'token_code' => '4657-8765-3984-2388-9098',
            'kwh' => 13.7,
            'token_price' => 21500,
            'admin_fee' => 2500,
        ]);

        $this->actingAs($this->user)
            ->get("/nota-listrik/{$note->id}/print")
            ->assertOk()
            ->assertSee('Nota Pembayaran Listrik')
            ->assertSee('PT Sumber Makmur')
            ->assertSee('Andi Wijaya')
            ->assertSee('4657-8765-3984-2388-9098')
            ->assertSee('13,70 kWh')
            ->assertSee('Rp 24.000');
    }
}
