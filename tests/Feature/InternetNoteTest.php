<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\InternetNote;
use App\Models\InternetPackage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InternetNoteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Customer $customer;

    private InternetPackage $package;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->customer = Customer::factory()->create([
            'name' => 'Budi Santoso',
            'internet_number' => '99887766',
            'internet_name' => 'Budi Santoso',
        ]);

        $this->package = InternetPackage::query()->create([
            'name' => 'Paket 10 Mbps',
            'price' => 150000,
        ]);

        Setting::put('company_name', 'PT Sumber Makmur');
        Setting::put('internet_admin_fee', 3000);
    }

    public function test_internet_note_page_can_be_rendered(): void
    {
        $this->actingAs($this->user)
            ->get('/nota-internet')
            ->assertOk()
            ->assertSee('Tambah Nota Internet')
            ->assertSee('Pilih Paket Internet')
            ->assertSee('Jenis Layanan')
            ->assertSee('Indihome/Telkom')
            ->assertSee('Tanggal Bayar')
            ->assertSee('Budi Santoso')
            ->assertSee('Paket 10 Mbps')
            ->assertSee('Daftar Nota Internet');
    }

    public function test_internet_note_can_be_created_with_price_snapshot(): void
    {
        $this->actingAs($this->user)
            ->post('/nota-internet', [
                'customer_id' => $this->customer->id,
                'internet_package_id' => $this->package->id,
                'service_type' => 'CBN',
                'payment_date' => '2026-08-21',
            ])
            ->assertRedirect(route('nota.internet'));

        $note = InternetNote::query()->firstOrFail();

        $this->assertSame($this->customer->id, $note->customer_id);
        $this->assertSame($this->package->id, $note->internet_package_id);
        $this->assertSame('CBN', $note->service_type);
        $this->assertSame('99887766', $note->internet_number);
        $this->assertSame('Budi Santoso', $note->internet_name);
        $this->assertSame('Budi Santoso', $note->customer_name);
        $this->assertSame('Paket 10 Mbps', $note->package_name);
        $this->assertSame(150000, $note->package_price);
        $this->assertSame(3000, $note->admin_fee);
        $this->assertSame(153000, $note->total());
        $this->assertSame('2026-08-21', $note->payment_date->format('Y-m-d'));
        $this->assertMatchesRegularExpression('/^\d{11}$/', $note->note_number);
    }

    public function test_internet_note_can_be_updated_and_deleted(): void
    {
        $note = InternetNote::factory()->create([
            'customer_id' => $this->customer->id,
            'internet_package_id' => $this->package->id,
            'payment_date' => '2026-08-01',
        ]);

        $customer = Customer::factory()->create([
            'name' => 'Siti Aminah',
            'internet_number' => '11223344',
            'internet_name' => 'Siti Aminah',
        ]);

        $package = InternetPackage::query()->create([
            'name' => 'Paket 20 Mbps',
            'price' => 250000,
        ]);

        $this->actingAs($this->user)
            ->put("/nota-internet/{$note->id}", [
                'customer_id' => $customer->id,
                'internet_package_id' => $package->id,
                'service_type' => 'Data Buana Nusantara',
                'payment_date' => '2026-08-21',
            ])
            ->assertRedirect(route('nota.internet'));

        $this->assertDatabaseHas('internet_notes', [
            'id' => $note->id,
            'customer_id' => $customer->id,
            'internet_package_id' => $package->id,
            'service_type' => 'Data Buana Nusantara',
            'internet_number' => '11223344',
            'package_name' => 'Paket 20 Mbps',
            'package_price' => 250000,
        ]);

        $this->assertSame('2026-08-21', $note->fresh()->payment_date->format('Y-m-d'));

        $this->actingAs($this->user)
            ->delete("/nota-internet/{$note->id}")
            ->assertRedirect(route('nota.internet'));

        $this->assertDatabaseMissing('internet_notes', ['id' => $note->id]);
    }

    public function test_internet_note_requires_a_customer_with_an_internet_number(): void
    {
        $customer = Customer::factory()->plnOnly()->create();

        $this->actingAs($this->user)
            ->post('/nota-internet', [
                'customer_id' => $customer->id,
                'internet_package_id' => $this->package->id,
                'payment_date' => '2026-08-21',
            ])
            ->assertSessionHasErrors('customer_id');

        $this->assertDatabaseMissing('internet_notes', ['customer_id' => $customer->id]);
    }

    /**
     * @return array<string, array{0: string|null}>
     */
    public static function invalidServiceTypes(): array
    {
        return [
            'missing' => [null],
            'unknown' => ['Tidak Dikenal'],
        ];
    }

    #[DataProvider('invalidServiceTypes')]
    public function test_internet_note_requires_a_known_service_type(?string $serviceType): void
    {
        $payload = [
            'customer_id' => $this->customer->id,
            'internet_package_id' => $this->package->id,
            'payment_date' => '2026-08-21',
        ];

        if ($serviceType !== null) {
            $payload['service_type'] = $serviceType;
        }

        $this->actingAs($this->user)
            ->post('/nota-internet', $payload)
            ->assertSessionHasErrors(['service_type']);

        $this->assertDatabaseMissing('internet_notes', ['customer_id' => $this->customer->id]);
    }

    public function test_internet_note_can_be_printed_with_indonesian_date(): void
    {
        $note = InternetNote::query()->create([
            'note_number' => '26082109327',
            'service_type' => 'CBN',
            'internet_number' => '99887766',
            'internet_name' => 'Budi Santoso',
            'customer_name' => 'Andi Wijaya',
            'payment_date' => '2026-08-21',
            'package_name' => 'Paket 10 Mbps',
            'package_price' => 150000,
            'admin_fee' => 3000,
        ]);

        foreach ([1, 2, 3] as $model) {
            $response = $this->actingAs($this->user)
                ->get("/nota-internet/{$note->id}/print?model={$model}")
                ->assertOk()
                ->assertSee('data-print-model="'.$model.'"', false)
                ->assertSee('Nota Pembayaran Internet')
                ->assertSee('PT Sumber Makmur')
                ->assertSee('Jenis Layanan')
                ->assertSee('CBN')
                ->assertSee('26082109327')
                ->assertSee($model === 2 ? '21/08/2026' : '21 Agustus 2026')
                ->assertSee('Agustus 2026')
                ->assertSee('99887766')
                ->assertSee('Budi Santoso')
                ->assertDontSee('Andi Wijaya')
                ->assertDontSee('Atas Nama')
                ->assertSee('Paket 10 Mbps')
                ->assertSee('Rp 153.000');

            if ($model === 3) {
                $response->assertSee('nota-watermark-internet');
            }
        }
    }
}
