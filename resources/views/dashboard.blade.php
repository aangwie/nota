@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas nota Anda')

@section('content')
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-500 via-brand-600 to-accent-600 p-6 text-white shadow-lg shadow-brand-500/20 sm:p-8">
            <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-20 right-24 h-56 w-56 rounded-full bg-accent-800/30 blur-3xl"></div>

            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-white/80">{{ now()->translatedFormat('l, d F Y') }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">
                        Halo, {{ auth()->user()->name }}
                    </h2>
                    <p class="mt-2 max-w-xl text-sm text-white/80">
                        Selamat datang di panel administrasi nota. Kelola nota pembayaran listrik dan internet dengan mudah di satu tempat.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('nota.listrik') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-brand-700 shadow-sm transition hover:bg-brand-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Nota Listrik
                    </a>
                    <a href="{{ route('nota.internet') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-white/30 backdrop-blur transition hover:bg-white/25">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Nota Internet
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @php
                $stats = [
                    ['label' => 'Total Nota Listrik', 'value' => '0', 'hint' => 'Semua nota tersimpan', 'tone' => 'brand'],
                    ['label' => 'Total Nota Internet', 'value' => '0', 'hint' => 'Semua nota tersimpan', 'tone' => 'accent'],
                    ['label' => 'Pendapatan Bulan Ini', 'value' => 'Rp 0', 'hint' => 'Total nota lunas', 'tone' => 'emerald'],
                    ['label' => 'Belum Dibayar', 'value' => '0', 'hint' => 'Menunggu pembayaran', 'tone' => 'amber'],
                ];
            @endphp

            @foreach ($stats as $stat)
                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">{{ $stat['label'] }}</p>
                            <p class="mt-2 text-2xl font-extrabold tracking-tight">{{ $stat['value'] }}</p>
                        </div>
                        <span @class([
                            'flex h-11 w-11 items-center justify-center rounded-xl',
                            'bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400' => $stat['tone'] === 'brand',
                            'bg-accent-500/10 text-accent-600 dark:bg-accent-950/50 dark:text-accent-400' => $stat['tone'] === 'accent',
                            'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400' => $stat['tone'] === 'emerald',
                            'bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400' => $stat['tone'] === 'amber',
                        ])>
                            @if ($stat['tone'] === 'brand')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 14.25 2.25 12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                                </svg>
                            @elseif ($stat['tone'] === 'accent')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z" />
                                </svg>
                            @elseif ($stat['tone'] === 'emerald')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            @else
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            @endif
                        </span>
                    </div>
                    <p class="mt-4 text-xs text-neutral-500 dark:text-neutral-400">{{ $stat['hint'] }}</p>
                </div>
            @endforeach
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="flex h-full flex-col rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="flex items-center justify-between border-b border-neutral-200 px-5 py-4 dark:border-neutral-800">
                        <div>
                            <h3 class="text-sm font-bold">Nota Terbaru</h3>
                            <p class="text-xs text-neutral-500 dark:text-neutral-400">Daftar nota yang baru dibuat</p>
                        </div>
                        <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 dark:bg-brand-950/50 dark:text-brand-300">0 nota</span>
                    </div>
                    <div class="flex flex-1 flex-col items-center justify-center px-6 py-14 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-400 dark:bg-neutral-800 dark:text-neutral-500">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </span>
                        <p class="mt-4 text-sm font-semibold">Belum ada nota</p>
                        <p class="mt-1 max-w-sm text-sm text-neutral-500 dark:text-neutral-400">Nota yang Anda buat akan muncul di sini. Mulai dengan membuat nota listrik atau internet.</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex h-full flex-col rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="border-b border-neutral-200 px-5 py-4 dark:border-neutral-800">
                        <h3 class="text-sm font-bold">Aksi Cepat</h3>
                        <p class="text-xs text-neutral-500 dark:text-neutral-400">Pintasan menu yang sering dipakai</p>
                    </div>
                    <div class="space-y-2 p-3">
                        @php
                            $actions = [
                                ['label' => 'Buat Nota Listrik', 'desc' => 'Nota pembayaran listrik', 'route' => 'nota.listrik', 'tone' => 'brand'],
                                ['label' => 'Buat Nota Internet', 'desc' => 'Nota pembayaran internet', 'route' => 'nota.internet', 'tone' => 'accent'],
                                ['label' => 'Pengaturan Nota', 'desc' => 'Atur format dan data nota', 'route' => 'pengaturan.nota', 'tone' => 'neutral'],
                                ['label' => 'Pengaturan Aplikasi', 'desc' => 'Identitas dan preferensi', 'route' => 'pengaturan.aplikasi', 'tone' => 'neutral'],
                            ];
                        @endphp
                        @foreach ($actions as $action)
                            <a href="{{ route($action['route']) }}"
                                class="group flex items-center gap-3 rounded-xl p-3 transition hover:bg-neutral-50 dark:hover:bg-neutral-800/60">
                                <span @class([
                                    'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl',
                                    'bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400' => $action['tone'] === 'brand',
                                    'bg-accent-500/10 text-accent-600 dark:bg-accent-950/50 dark:text-accent-400' => $action['tone'] === 'accent',
                                    'bg-neutral-100 text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400' => $action['tone'] === 'neutral',
                                ])>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold">{{ $action['label'] }}</span>
                                    <span class="block truncate text-xs text-neutral-500 dark:text-neutral-400">{{ $action['desc'] }}</span>
                                </span>
                                <svg class="h-4 w-4 shrink-0 text-neutral-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500 dark:text-neutral-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
