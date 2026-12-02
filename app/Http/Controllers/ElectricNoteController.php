<?php

namespace App\Http\Controllers;

use App\Models\ElectricityNote;
use App\Models\ElectricityTokenPrice;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ElectricNoteController extends Controller
{
    /**
     * Tampilkan halaman nota listrik.
     */
    public function index(): View
    {
        return view('notes.electric', [
            'notes' => ElectricityNote::query()->orderByDesc('purchase_date')->orderByDesc('id')->get(),
            'tokenPrices' => ElectricityTokenPrice::query()->orderBy('token_amount')->get(),
            'listrikAdminFee' => (int) Setting::get('listrik_admin_fee', 0),
        ]);
    }

    /**
     * Simpan nota listrik baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['token_code'] = ElectricityNote::generateTokenCode();

        ElectricityNote::query()->create($data);

        return redirect()->route('nota.listrik')->with('success', 'Nota listrik berhasil ditambahkan.');
    }

    /**
     * Perbarui nota listrik.
     */
    public function update(Request $request, ElectricityNote $note): RedirectResponse
    {
        $data = $this->validated($request);

        if (! $note->token_code) {
            $data['token_code'] = ElectricityNote::generateTokenCode();
        }

        $note->update($data);

        return redirect()->route('nota.listrik')->with('success', 'Nota listrik berhasil diperbarui.');
    }

    /**
     * Hapus nota listrik.
     */
    public function destroy(ElectricityNote $note): RedirectResponse
    {
        $note->delete();

        return redirect()->route('nota.listrik')->with('success', 'Nota listrik berhasil dihapus.');
    }

    /**
     * Tampilkan nota listrik untuk dicetak.
     */
    public function print(ElectricityNote $note): View
    {
        return view('notes.electric-print', [
            'note' => $note,
            'companyName' => Setting::get('company_name', config('app.name')),
        ]);
    }

    /**
     * Validasi data nota dan lengkapi harga token serta biaya admin.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'pln_number' => ['required', 'string', 'max:50'],
            'customer_name' => ['required', 'string', 'max:255'],
            'purchase_date' => ['required', 'date'],
            'token_amount' => ['required', 'integer', 'min:1', 'exists:electricity_token_prices,token_amount'],
        ]);

        $tokenPrice = ElectricityTokenPrice::query()
            ->where('token_amount', $data['token_amount'])
            ->first();

        $data['token_price'] = (int) ($tokenPrice?->price ?? 0);
        $data['kwh'] = (float) ($tokenPrice?->kwh ?? 0);

        $data['admin_fee'] = (int) Setting::get('listrik_admin_fee', 0);

        return $data;
    }
}
