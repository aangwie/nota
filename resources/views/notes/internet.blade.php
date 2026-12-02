@extends('layouts.app')

@section('title', 'Nota Internet')
@section('subtitle', 'Kelola nota pembayaran internet')

@section('content')
    <x-page-placeholder
        title="Nota Internet"
        subtitle="Buat dan kelola nota pembayaran tagihan internet."
        heading="Halaman nota internet belum diisi"
        description="Fitur pembuatan nota internet akan tersedia di sini. Silakan sampaikan detail kebutuhan nota internet agar halaman ini dapat dilengkapi.">
        <x-slot:icon>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z" />
            </svg>
        </x-slot:icon>

        <a href="{{ route('dashboard') }}"
            class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-brand-500 to-accent-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-500/25 transition hover:from-brand-600 hover:to-accent-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Dashboard
        </a>
    </x-page-placeholder>
@endsection
