<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\InternetNote;
use App\Models\InternetPackage;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InternetNoteController extends Controller
{
    /**
     * Tampilkan halaman nota internet.
     */
    public function index(): View
    {
        return view('notes.internet', [
            'notes' => InternetNote::query()->orderByDesc('payment_date')->orderByDesc('id')->get(),
            'customers' => Customer::query()
                ->whereNotNull('internet_number')
                ->orderBy('name')
                ->get(),
            'packages' => InternetPackage::query()->orderBy('price')->get(),
            'serviceTypes' => InternetNote::SERVICE_TYPES,
            'internetAdminFee' => (int) Setting::get('internet_admin_fee', 0),
        ]);
    }

    /**
     * Simpan nota internet baru.
     */
    public function store(Request $request): RedirectResponse
    {
        InternetNote::query()->create($this->validated($request));

        return redirect()->route('nota.internet')->with('success', 'Nota internet berhasil ditambahkan.');
    }

    /**
     * Perbarui nota internet.
     */
    public function update(Request $request, InternetNote $note): RedirectResponse
    {
        $data = $this->validated($request);

        if (! $note->note_number) {
            $data['note_number'] = InternetNote::generateNoteNumber();
        }

        $note->update($data);

        return redirect()->route('nota.internet')->with('success', 'Nota internet berhasil diperbarui.');
    }

    /**
     * Hapus nota internet.
     */
    public function destroy(InternetNote $note): RedirectResponse
    {
        $note->delete();

        return redirect()->route('nota.internet')->with('success', 'Nota internet berhasil dihapus.');
    }

    /**
     * Tampilkan nota internet untuk dicetak.
     */
    public function print(Request $request, InternetNote $note): View
    {
        $model = $request->integer('model', 1);
        $model = in_array($model, [1, 2, 3], true) ? $model : 1;

        return view($model === 1 ? 'notes.internet-print' : "notes.internet-print-{$model}", [
            'note' => $note,
            'model' => $model,
            'companyName' => Setting::get('company_name', config('app.name')),
        ]);
    }

    /**
     * Validasi data nota dan lengkapi data pelanggan, paket, serta biaya admin.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'customer_id' => [
                'required',
                'integer',
                Rule::exists('customers', 'id')->whereNotNull('internet_number'),
            ],
            'internet_package_id' => ['required', 'integer', 'exists:internet_packages,id'],
            'service_type' => ['required', 'string', Rule::in(InternetNote::SERVICE_TYPES)],
            'payment_date' => ['required', 'date'],
        ]);

        $customer = Customer::query()->findOrFail($data['customer_id']);
        $package = InternetPackage::query()->findOrFail($data['internet_package_id']);

        $data['internet_number'] = $customer->internet_number;
        $data['internet_name'] = $customer->internet_name;
        $data['customer_name'] = $customer->name;
        $data['package_name'] = $package->name;
        $data['package_price'] = (int) $package->price;
        $data['admin_fee'] = (int) Setting::get('internet_admin_fee', 0);

        return $data;
    }
}
