<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InternetNoteController extends Controller
{
    /**
     * Tampilkan halaman nota internet.
     */
    public function index(): View
    {
        return view('notes.internet');
    }
}
