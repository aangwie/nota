<?php

namespace App\Http\Controllers;

use App\Models\ElectricityTokenPrice;
use App\Models\InternetPackage;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteSettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan nota.
     */
    public function index(): View
    {
        return view('settings.note', [
            'companyName' => Setting::get('company_name', config('app.name')),
            'listrikAdminFee' => (int) Setting::get('listrik_admin_fee', 0),
            'internetAdminFee' => (int) Setting::get('internet_admin_fee', 0),
            'tokenPrices' => ElectricityTokenPrice::query()->orderBy('token_amount')->get(),
            'packages' => InternetPackage::query()->orderBy('price')->get(),
        ]);
    }

    /**
     * Perbarui nama perusahaan.
     */
    public function updateCompany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        Setting::put('company_name', $data['company_name']);

        return back()->with('success', 'Nama perusahaan berhasil disimpan.');
    }

    /**
     * Perbarui biaya admin listrik.
     */
    public function updateElectricityAdminFee(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'listrik_admin_fee' => ['required', 'integer', 'min:0'],
        ]);

        Setting::put('listrik_admin_fee', (int) $data['listrik_admin_fee']);

        return back()->with('success', 'Biaya admin listrik berhasil disimpan.');
    }

    /**
     * Perbarui biaya admin paket internet.
     */
    public function updateInternetAdminFee(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'internet_admin_fee' => ['required', 'integer', 'min:0'],
        ]);

        Setting::put('internet_admin_fee', (int) $data['internet_admin_fee']);

        return back()->with('success', 'Biaya admin paket internet berhasil disimpan.');
    }

    /**
     * Tambah harga token listrik.
     */
    public function storeToken(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token_amount' => ['required', 'integer', 'min:1', 'unique:electricity_token_prices,token_amount'],
            'price' => ['required', 'integer', 'min:0'],
            'kwh' => ['required', 'numeric', 'min:0'],
        ]);

        ElectricityTokenPrice::query()->create($data);

        return back()->with('success', 'Harga token listrik berhasil ditambahkan.');
    }

    /**
     * Perbarui harga token listrik.
     */
    public function updateToken(Request $request, ElectricityTokenPrice $tokenPrice): RedirectResponse
    {
        $data = $request->validate([
            'token_amount' => ['required', 'integer', 'min:1', 'unique:electricity_token_prices,token_amount,'.$tokenPrice->id],
            'price' => ['required', 'integer', 'min:0'],
            'kwh' => ['required', 'numeric', 'min:0'],
        ]);

        $tokenPrice->update($data);

        return back()->with('success', 'Harga token listrik berhasil diperbarui.');
    }

    /**
     * Hapus harga token listrik.
     */
    public function destroyToken(ElectricityTokenPrice $tokenPrice): RedirectResponse
    {
        $tokenPrice->delete();

        return back()->with('success', 'Harga token listrik berhasil dihapus.');
    }

    /**
     * Tambah paket internet.
     */
    public function storePackage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        InternetPackage::query()->create($data);

        return back()->with('success', 'Paket internet berhasil ditambahkan.');
    }

    /**
     * Perbarui paket internet.
     */
    public function updatePackage(Request $request, InternetPackage $package): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $package->update($data);

        return back()->with('success', 'Paket internet berhasil diperbarui.');
    }

    /**
     * Hapus paket internet.
     */
    public function destroyPackage(InternetPackage $package): RedirectResponse
    {
        $package->delete();

        return back()->with('success', 'Paket internet berhasil dihapus.');
    }
}
