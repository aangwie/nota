<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\ElectricityNote;
use App\Models\ElectricityTokenPrice;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ElectricNoteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->customer = Customer::factory()->create([
            'name' => 'Budi Santoso',
            'pln_name' => 'Budi Santoso',
            'pln_number' => '12345678901234',
            'meter_number' => '99887766554433',
        ]);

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
        ElectricityNote::query()->create([
            'customer_id' => $this->customer->id,
            'pln_number' => $this->customer->pln_number,
            'meter_number' => $this->customer->meter_number,
            'customer_name' => $this->customer->name,
            'purchase_date' => '2026-12-02',
            'token_amount' => 20000,
            'token_price' => 21500,
            'admin_fee' => 2500,
        ]);

        $this->actingAs($this->user)
            ->get('/nota-listrik')
            ->assertOk()
            ->assertSee('Tambah Nota Listrik')
            ->assertSee('Data Pelanggan')
            ->assertSee('Budi Santoso')
            ->assertSee('Daftar Nota Listrik');
    }

    public function test_electric_note_can_be_created_with_price_snapshot(): void
    {
        $this->actingAs($this->user)
            ->post('/nota-listrik', [
                'customer_id' => $this->customer->id,
                'purchase_date' => '2026-12-02',
                'token_amount' => 20000,
            ])
            ->assertRedirect(route('nota.listrik'));

        $note = ElectricityNote::query()->firstOrFail();

        $this->assertSame($this->customer->id, $note->customer_id);
        $this->assertSame('12345678901234', $note->pln_number);
        $this->assertSame('99887766554433', $note->meter_number);
        $this->assertSame('Budi Santoso', $note->pln_name);
        $this->assertSame('Budi Santoso', $note->customer_name);
        $this->assertSame(20000, $note->token_amount);
        $this->assertSame(21500, $note->token_price);
        $this->assertSame(2500, $note->admin_fee);
        $this->assertSame(24000, $note->total());
        $this->assertEqualsWithDelta(13.7, $note->kwh, 0.001);
        $this->assertMatchesRegularExpression('/^\d{11}$/', $note->note_number);
        $this->assertMatchesRegularExpression('/^\d{4}(-\d{4}){4}$/', $note->token_code);
    }

    public function test_note_number_uses_entry_year_month_hour_minute_and_random_code(): void
    {
        $number = ElectricityNote::generateNoteNumber(Carbon::parse('2026-12-08 08:30:00'));

        $this->assertMatchesRegularExpression('/^26120830\d{3}$/', $number);
    }

    public function test_electric_note_can_be_updated_and_deleted(): void
    {
        $note = ElectricityNote::query()->create([
            'customer_id' => $this->customer->id,
            'pln_number' => '12345678901234',
            'meter_number' => '99887766554433',
            'customer_name' => 'Budi Santoso',
            'purchase_date' => '2026-12-01',
            'token_amount' => 20000,
            'token_price' => 21500,
            'admin_fee' => 2500,
        ]);

        $customer = Customer::factory()->create([
            'name' => 'Siti Aminah',
            'pln_name' => 'Siti Aminah',
            'pln_number' => '55556666777788',
            'meter_number' => '112233445566',
        ]);

        $this->actingAs($this->user)
            ->put("/nota-listrik/{$note->id}", [
                'customer_id' => $customer->id,
                'purchase_date' => '2026-12-03',
                'token_amount' => 20000,
            ])
            ->assertRedirect(route('nota.listrik'));

        $this->assertDatabaseHas('electricity_notes', [
            'id' => $note->id,
            'customer_id' => $customer->id,
            'pln_number' => '55556666777788',
            'meter_number' => '112233445566',
            'pln_name' => 'Siti Aminah',
            'customer_name' => 'Siti Aminah',
        ]);

        $this->assertSame('2026-12-03', $note->fresh()->purchase_date->format('Y-m-d'));
        $this->assertMatchesRegularExpression('/^\d{4}(-\d{4}){4}$/', $note->fresh()->token_code);

        $this->actingAs($this->user)
            ->delete("/nota-listrik/{$note->id}")
            ->assertRedirect(route('nota.listrik'));

        $this->assertDatabaseMissing('electricity_notes', ['id' => $note->id]);
    }

    public function test_electric_note_requires_a_customer_with_a_pln_number(): void
    {
        $customer = Customer::factory()->internetOnly()->create();

        $this->actingAs($this->user)
            ->post('/nota-listrik', [
                'customer_id' => $customer->id,
                'purchase_date' => '2026-12-02',
                'token_amount' => 20000,
            ])
            ->assertSessionHasErrors('customer_id');

        $this->assertDatabaseMissing('electricity_notes', ['customer_id' => $customer->id]);
    }

    public function test_electric_note_can_be_printed(): void
    {
        $note = ElectricityNote::query()->create([
            'note_number' => '26120830927',
            'pln_number' => '99998888777766',
            'meter_number' => '112233445566',
            'pln_name' => 'Siti Aminah',
            'customer_name' => 'Andi Wijaya',
            'purchase_date' => '2026-12-02',
            'token_amount' => 20000,
            'token_code' => '4657-8765-3984-2388-9098',
            'kwh' => 13.7,
            'token_price' => 21500,
            'admin_fee' => 2500,
        ]);

        foreach ([1, 2, 3] as $model) {
            $response = $this->actingAs($this->user)
                ->get("/nota-listrik/{$note->id}/print?model={$model}")
                ->assertOk()
                ->assertSee('data-print-model="'.$model.'"', false)
                ->assertSee('Nota Pembayaran Listrik')
                ->assertSee('PT Sumber Makmur')
                ->assertSee('26120830927')
                ->assertSee('ID Pelanggan')
                ->assertSee('Nomor Meter')
                ->assertSee('112233445566')
                ->assertSee('Nama Pelanggan')
                ->assertSee('Siti Aminah')
                ->assertDontSee('Andi Wijaya')
                ->assertSee('4657-8765-3984-2388-9098')
                ->assertSee('13,70 kWh')
                ->assertSee('Rp 24.000');

            if ($model === 3) {
                $response->assertSee('nota-watermark-electric');
            }
        }
    }

    public function test_unknown_print_model_falls_back_to_the_first_model(): void
    {
        $note = ElectricityNote::query()->create([
            'note_number' => '26120830928',
            'pln_number' => '99998888777766',
            'meter_number' => '112233445566',
            'customer_name' => 'Andi Wijaya',
            'purchase_date' => '2026-12-02',
            'token_amount' => 20000,
            'token_code' => '4657-8765-3984-2388-9098',
            'kwh' => 13.7,
            'token_price' => 21500,
            'admin_fee' => 2500,
        ]);

        $this->actingAs($this->user)
            ->get("/nota-listrik/{$note->id}/print?model=99")
            ->assertOk()
            ->assertSee('data-print-model="1"', false);
    }
}
