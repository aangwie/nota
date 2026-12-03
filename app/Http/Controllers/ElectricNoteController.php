<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ElectricityNote;
use App\Models\ElectricityTokenPrice;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
            'customers' => Customer::query()
                ->whereNotNull('pln_number')
                ->orderBy('name')
                ->get(),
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

        if (! $note->note_number) {
            $data['note_number'] = ElectricityNote::generateNoteNumber();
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
    public function print(Request $request, ElectricityNote $note): View
    {
        $model = $request->integer('model', 1);
        $model = in_array($model, [1, 2, 3], true) ? $model : 1;

        return view($model === 1 ? 'notes.electric-print' : "notes.electric-print-{$model}", [
            'note' => $note,
            'model' => $model,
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
            'customer_id' => [
                'required',
                'integer',
                Rule::exists('customers', 'id')->whereNotNull('pln_number'),
            ],
            'purchase_date' => ['required', 'date'],
            'token_amount' => ['required', 'integer', 'min:1', 'exists:electricity_token_prices,token_amount'],
        ]);

        $customer = Customer::query()->findOrFail($data['customer_id']);

        $data['pln_number'] = $customer->pln_number;
        $data['meter_number'] = $customer->meter_number;
        $data['pln_name'] = $customer->pln_name;
        $data['customer_name'] = $customer->name;

        $tokenPrice = ElectricityTokenPrice::query()
            ->where('token_amount', $data['token_amount'])
            ->first();

        $data['token_price'] = (int) ($tokenPrice?->price ?? 0);
        $data['kwh'] = (float) ($tokenPrice?->kwh ?? 0);

        $data['admin_fee'] = (int) Setting::get('listrik_admin_fee', 0);

        return $data;
    }
}
