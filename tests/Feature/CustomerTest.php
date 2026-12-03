<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_customer_page_can_be_rendered(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Budi Santoso',
            'pln_number' => '12345678901234',
            'meter_number' => '99887766554433',
        ]);

        $this->actingAs($this->user)
            ->get('/data-pelanggan')
            ->assertOk()
            ->assertSee('Data Pelanggan')
            ->assertSee('ID Pelanggan')
            ->assertSee('Nomor Meter')
            ->assertSee('Budi Santoso')
            ->assertSee($customer->pln_number)
            ->assertSee($customer->meter_number);
    }

    public function test_customer_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs($this->user)
            ->post('/data-pelanggan', [
                'name' => 'Siti Aminah',
                'pln_number' => '11112222333344',
                'meter_number' => '1234567890',
                'pln_name' => 'Siti Aminah',
                'internet_number' => '99887766',
                'internet_name' => 'Siti Aminah',
            ])
            ->assertRedirect();

        $customer = Customer::query()->firstOrFail();

        $this->assertSame('Siti Aminah', $customer->name);
        $this->assertSame('11112222333344', $customer->pln_number);
        $this->assertSame('1234567890', $customer->meter_number);
        $this->assertSame('99887766', $customer->internet_number);

        $this->actingAs($this->user)
            ->put("/data-pelanggan/{$customer->id}", [
                'name' => 'Siti Aminah Putri',
                'pln_number' => '55556666777788',
                'meter_number' => '0987654321',
                'pln_name' => 'Siti Aminah Putri',
                'internet_number' => '99887766',
                'internet_name' => 'Siti Aminah Putri',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Siti Aminah Putri',
            'pln_number' => '55556666777788',
            'meter_number' => '0987654321',
            'internet_name' => 'Siti Aminah Putri',
        ]);

        $this->actingAs($this->user)
            ->delete("/data-pelanggan/{$customer->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_customer_number_must_be_unique(): void
    {
        Customer::factory()->create([
            'pln_number' => '11112222333344',
            'internet_number' => '99887766',
        ]);

        $this->actingAs($this->user)
            ->post('/data-pelanggan', [
                'name' => 'Pelanggan Baru',
                'pln_number' => '11112222333344',
                'internet_number' => '99887766',
            ])
            ->assertSessionHasErrors(['pln_number', 'internet_number']);
    }
}
