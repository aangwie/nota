<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Tampilkan halaman data pelanggan.
     */
    public function index(): View
    {
        return view('customers.index', [
            'customers' => Customer::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Simpan data pelanggan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        Customer::query()->create($this->validated($request));

        return back()->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Perbarui data pelanggan.
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $customer->update($this->validated($request, $customer));

        return back()->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Hapus data pelanggan.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return back()->with('success', 'Data pelanggan berhasil dihapus.');
    }

    /**
     * Validasi data pelanggan.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pln_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('customers', 'pln_number')->ignore($customer),
            ],
            'pln_name' => ['nullable', 'string', 'max:255'],
            'meter_number' => ['nullable', 'string', 'max:50'],
            'internet_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('customers', 'internet_number')->ignore($customer),
            ],
            'internet_name' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
