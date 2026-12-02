<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppSettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan aplikasi.
     */
    public function index(): View
    {
        return view('settings.app');
    }
}
