@extends('layouts.app')

@section('title', 'Nota Internet')
@section('subtitle', 'Kelola nota pembayaran internet')

@section('content')
    <div class="space-y-6">
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900 dark:bg-emerald-950/40">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </span>
                <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-accent-500/30 bg-accent-500/10 p-4">
                <p class="text-sm font-semibold text-accent-700 dark:text-accent-300">Periksa kembali data yang dimasukkan.</p>
                <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-sm text-accent-700/90 dark:text-accent-300/90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($packages->isEmpty())
            <div class="flex flex-col gap-3 rounded-xl border border-amber-300 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-950/40 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-500 text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <p class="text-sm font-medium text-amber-800 dark:text-amber-200">
                        Belum ada paket internet. Tambahkan terlebih dahulu agar nota dapat dibuat.
                    </p>
                </div>
                <a href="{{ route('pengaturan.nota') }}"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-700">
                    Buka Pengaturan Nota
                </a>
            </div>
        @endif

        @if ($customers->isEmpty())
            <div class="flex flex-col gap-3 rounded-xl border border-amber-300 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-950/40 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-500 text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <p class="text-sm font-medium text-amber-800 dark:text-amber-200">
                        Belum ada data pelanggan internet. Tambahkan terlebih dahulu agar nota dapat dibuat.
                    </p>
                </div>
                <a href="{{ route('data.pelanggan') }}"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-700">
                    Buka Data Pelanggan
                </a>
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <div class="flex items-start gap-4 border-b border-neutral-200 p-6 dark:border-neutral-800">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-accent-600 text-white shadow-lg shadow-brand-500/25">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold">Tambah Nota Internet</h2>
                    <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">
                        Harga paket dan biaya admin diambil otomatis dari Pengaturan Nota.
                        @if ($internetAdminFee > 0)
                            Biaya admin saat ini <span class="font-semibold text-neutral-700 dark:text-neutral-300">Rp {{ number_format($internetAdminFee, 0, ',', '.') }}</span>.
                        @endif
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('nota.internet.store') }}" class="p-6">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-[1.8fr_1.8fr_1.3fr_1fr_auto] xl:items-end">
                    <div>
                        <label for="customer_id" class="mb-1.5 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Data Pelanggan</label>
                        <select id="customer_id" name="customer_id" required @disabled($customers->isEmpty())
                            class="block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 disabled:cursor-not-allowed disabled:opacity-60 dark:border-neutral-700 dark:bg-neutral-800">
                            <option value="" disabled @selected(! old('customer_id'))>Pilih data pelanggan internet</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected((string) old('customer_id') === (string) $customer->id)>
                                    {{ $customer->name }} &middot; {{ $customer->internet_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="internet_package_id" class="mb-1.5 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Pilih Paket Internet</label>
                        <select id="internet_package_id" name="internet_package_id" required @disabled($packages->isEmpty())
                            class="block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 disabled:cursor-not-allowed disabled:opacity-60 dark:border-neutral-700 dark:bg-neutral-800">
                            <option value="" disabled @selected(! old('internet_package_id'))>Pilih paket internet</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}" @selected((string) old('internet_package_id') === (string) $package->id)>
                                    {{ $package->name }} &middot; Rp {{ number_format($package->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="service_type" class="mb-1.5 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Jenis Layanan</label>
                        <select id="service_type" name="service_type" required
                            class="block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800">
                            @foreach ($serviceTypes as $serviceType)
                                <option value="{{ $serviceType }}" @selected(old('service_type', $serviceTypes[0]) === $serviceType)>
                                    {{ $serviceType }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="payment_date" class="mb-1.5 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Tanggal Bayar</label>
                        <input id="payment_date" name="payment_date" type="date" required
                            value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                            class="block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800" />
                    </div>
                    <button type="submit" @disabled($packages->isEmpty() || $customers->isEmpty())
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-500 to-accent-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-500/25 transition hover:from-brand-600 hover:to-accent-700 disabled:cursor-not-allowed disabled:opacity-60">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Nota
                    </button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <div class="flex flex-col gap-3 border-b border-neutral-200 p-6 dark:border-neutral-800 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold">Daftar Nota Internet</h2>
                    <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">Cari, urutkan, dan kelola semua nota internet.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-accent-500/10 px-3 py-1 text-xs font-semibold text-accent-700 dark:bg-accent-950/50 dark:text-accent-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent-500"></span>
                    {{ $notes->count() }} nota
                </span>
            </div>

            @if ($notes->isEmpty())
                <div class="flex flex-col items-center px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-400 dark:bg-neutral-800 dark:text-neutral-500">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </span>
                    <p class="mt-4 text-sm font-semibold">Belum ada nota internet</p>
                    <p class="mt-1 max-w-sm text-sm text-neutral-500 dark:text-neutral-400">Gunakan form di atas untuk menambahkan nota internet pertama Anda.</p>
                </div>
            @else
                <div data-datatable data-per-page="10" class="p-4 sm:p-6">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="relative w-full sm:max-w-xs">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-neutral-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </span>
                            <input type="search" data-dt-search placeholder="Cari nota..."
                                class="block w-full rounded-xl border border-neutral-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                        </div>
                        <div class="flex items-center gap-2 text-sm text-neutral-500 dark:text-neutral-400">
                            <label for="per-page" class="shrink-0">Tampilkan</label>
                            <select id="per-page" data-dt-per-page
                                class="rounded-lg border border-neutral-300 bg-white px-2.5 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <span>data</span>
                        </div>
                    </div>

                    <div data-dt-table class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
                        <table class="min-w-full divide-y divide-neutral-200 text-sm dark:divide-neutral-700">
                            <thead class="bg-neutral-50 dark:bg-neutral-800/40">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">
                                    <th class="px-4 py-3">
                                        <button type="button" data-dt-sort data-col="0" data-type="text"
                                            class="inline-flex items-center gap-1.5 font-semibold uppercase tracking-wide transition hover:text-brand-600 dark:hover:text-brand-400">
                                            Nomor Internet
                                            <svg data-dt-sort-icon class="h-3.5 w-3.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 15 3.75 3.75L15.75 15M8.25 9 12 5.25 15.75 9" />
                                            </svg>
                                        </button>
                                    </th>
                                    <th class="px-4 py-3">
                                        <button type="button" data-dt-sort data-col="1" data-type="text"
                                            class="inline-flex items-center gap-1.5 font-semibold uppercase tracking-wide transition hover:text-brand-600 dark:hover:text-brand-400">
                                            Pelanggan
                                            <svg data-dt-sort-icon class="h-3.5 w-3.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 15 3.75 3.75L15.75 15M8.25 9 12 5.25 15.75 9" />
                                            </svg>
                                        </button>
                                    </th>
                                    <th class="px-4 py-3">
                                        <button type="button" data-dt-sort data-col="2" data-type="text"
                                            class="inline-flex items-center gap-1.5 font-semibold uppercase tracking-wide transition hover:text-brand-600 dark:hover:text-brand-400">
                                            Paket Internet
                                            <svg data-dt-sort-icon class="h-3.5 w-3.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 15 3.75 3.75L15.75 15M8.25 9 12 5.25 15.75 9" />
                                            </svg>
                                        </button>
                                    </th>
                                    <th class="px-4 py-3">
                                        <button type="button" data-dt-sort data-col="3" data-type="date"
                                            class="inline-flex items-center gap-1.5 font-semibold uppercase tracking-wide transition hover:text-brand-600 dark:hover:text-brand-400">
                                            Tanggal Bayar
                                            <svg data-dt-sort-icon class="h-3.5 w-3.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 15 3.75 3.75L15.75 15M8.25 9 12 5.25 15.75 9" />
                                            </svg>
                                        </button>
                                    </th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody data-dt-body class="divide-y divide-neutral-100 dark:divide-neutral-800">
                                @foreach ($notes as $note)
                                    <tr data-dt-row class="bg-white transition hover:bg-neutral-50 dark:bg-neutral-900 dark:hover:bg-neutral-800/40">
                                        <td class="px-4 py-3 font-mono font-semibold">{{ $note->internet_number }}</td>
                                        <td class="px-4 py-3">
                                            <span class="block font-semibold">{{ $note->customer_name }}</span>
                                            <span class="block text-xs text-neutral-500 dark:text-neutral-400">{{ $note->internet_name ?: 'Atas nama belum diisi' }}</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="block font-semibold">{{ $note->package_name }}</span>
                                            <span class="block text-xs text-neutral-500 dark:text-neutral-400">Rp {{ number_format($note->package_price, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-neutral-600 dark:text-neutral-300" data-sort-value="{{ $note->payment_date->timestamp }}">
                                            {{ $note->payment_date->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-end gap-1">
                                                <a href="{{ route('nota.internet.print', $note) }}" target="_blank" rel="noopener"
                                                    data-print-select
                                                    data-print-url="{{ route('nota.internet.print', $note) }}"
                                                    data-print-title="Nota Internet {{ $note->note_number }} - {{ $note->customer_name }}"
                                                    title="Cetak nota" aria-label="Cetak nota"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-neutral-500 transition hover:bg-brand-50 hover:text-brand-600 dark:text-neutral-400 dark:hover:bg-brand-950/40 dark:hover:text-brand-400">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659" />
                                                    </svg>
                                                </a>
                                                <button type="button" data-row-toggle="edit-note-{{ $note->id }}"
                                                    title="Edit nota" aria-label="Edit nota"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-neutral-500 transition hover:bg-amber-50 hover:text-amber-600 dark:text-neutral-400 dark:hover:bg-amber-950/40 dark:hover:text-amber-400">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                                    </svg>
                                                </button>
                                                <form method="POST" action="{{ route('nota.internet.destroy', $note) }}"
                                                    data-confirm="Hapus nota ini?" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus nota" aria-label="Hapus nota"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-neutral-500 transition hover:bg-accent-500/10 hover:text-accent-600 dark:text-neutral-400 dark:hover:text-accent-400">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="edit-note-{{ $note->id }}" data-dt-edit class="hidden bg-neutral-50 dark:bg-neutral-800/40">
                                        <td colspan="5" class="px-4 py-4">
                                            <form method="POST" action="{{ route('nota.internet.update', $note) }}"
                                                class="grid gap-2 sm:grid-cols-2 xl:grid-cols-[1.8fr_1.8fr_1.3fr_1fr_auto] xl:items-end">
                                                @csrf
                                                @method('PUT')
                                                @php($selectedCustomerId = $note->customer_id ?? $customers->firstWhere('internet_number', $note->internet_number)?->id)
                                                @php($selectedPackageId = $note->internet_package_id ?? $packages->firstWhere('name', $note->package_name)?->id)
                                                <div>
                                                    <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Data Pelanggan</label>
                                                    <select name="customer_id" required
                                                        class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800">
                                                        <option value="" disabled @selected(! $selectedCustomerId)>Pilih data pelanggan</option>
                                                        @foreach ($customers as $customer)
                                                            <option value="{{ $customer->id }}" @selected((string) $selectedCustomerId === (string) $customer->id)>
                                                                {{ $customer->name }} &middot; {{ $customer->internet_number }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Paket Internet</label>
                                                    <select name="internet_package_id" required
                                                        class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800">
                                                        <option value="" disabled @selected(! $selectedPackageId)>Pilih paket internet</option>
                                                        @foreach ($packages as $package)
                                                            <option value="{{ $package->id }}" @selected((string) $selectedPackageId === (string) $package->id)>
                                                                {{ $package->name }} &middot; Rp {{ number_format($package->price, 0, ',', '.') }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Jenis Layanan</label>
                                                    <select name="service_type" required
                                                        class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800">
                                                        @foreach ($serviceTypes as $serviceType)
                                                            <option value="{{ $serviceType }}" @selected($note->service_type === $serviceType)>
                                                                {{ $serviceType }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Tanggal Bayar</label>
                                                    <input name="payment_date" type="date" required value="{{ $note->payment_date->format('Y-m-d') }}"
                                                        class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                </div>
                                                <div class="flex gap-2">
                                                    <button type="submit"
                                                        class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-700">Simpan</button>
                                                    <button type="button" data-row-cancel="edit-note-{{ $note->id }}"
                                                        class="rounded-lg border border-neutral-300 px-3 py-1.5 text-xs font-semibold text-neutral-600 transition hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700">Batal</button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div data-dt-empty class="hidden rounded-xl border border-dashed border-neutral-300 px-6 py-12 text-center dark:border-neutral-700">
                        <p class="text-sm font-semibold">Tidak ada data yang cocok</p>
                        <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Coba ubah kata kunci pencarian Anda.</p>
                    </div>

                    <div class="mt-4 flex flex-col gap-3 border-t border-neutral-200 pt-4 dark:border-neutral-800 sm:flex-row sm:items-center sm:justify-between">
                        <p data-dt-info class="text-sm text-neutral-500 dark:text-neutral-400"></p>
                        <nav data-dt-pagination class="flex flex-wrap items-center gap-1"></nav>
                    </div>
                </div>
            @endif
        </section>
    </div>
@endsection
