@extends('layouts.app')

@section('title', 'Pengaturan Nota')
@section('subtitle', 'Atur identitas, harga token listrik, dan paket internet')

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

        <section class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <div class="flex items-start gap-4 border-b border-neutral-200 p-6 dark:border-neutral-800">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold">Identitas Perusahaan</h2>
                    <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">Nama ini akan ditampilkan pada kop nota pembayaran.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('pengaturan.nota.company') }}" class="p-6">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">
                    <div>
                        <label for="company_name" class="mb-1.5 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Nama Perusahaan</label>
                        <input id="company_name" name="company_name" type="text" value="{{ old('company_name', $companyName) }}"
                            placeholder="Contoh: PT Sumber Makmur" required
                            class="block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                        @error('company_name')
                            <p class="mt-1.5 text-sm text-accent-600 dark:text-accent-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-500 to-accent-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-500/25 transition hover:from-brand-600 hover:to-accent-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        Simpan
                    </button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <div class="flex items-start gap-4 border-b border-neutral-200 p-6 dark:border-neutral-800">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 14.25 2.25 12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold">Token Listrik</h2>
                    <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">Atur biaya admin dan daftar harga token listrik.</p>
                </div>
            </div>

            <div class="grid gap-6 p-6 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-1">
                    <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
                        <h3 class="text-sm font-bold">Biaya Admin Listrik</h3>
                        <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Biaya tambahan yang dikenakan per nota listrik.</p>
                        <form method="POST" action="{{ route('pengaturan.nota.admin-listrik') }}" class="mt-3 space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-neutral-400">Rp</span>
                                <input name="listrik_admin_fee" type="number" min="0" step="1" required
                                    value="{{ old('listrik_admin_fee', $listrikAdminFee) }}"
                                    class="block w-full rounded-lg border border-neutral-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800" />
                            </div>
                            @error('listrik_admin_fee')
                                <p class="text-sm text-accent-600 dark:text-accent-400">{{ $message }}</p>
                            @enderror
                            <button type="submit"
                                class="w-full rounded-lg bg-brand-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-brand-700">
                                Simpan Biaya Admin
                            </button>
                        </form>
                    </div>

                    <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
                        <h3 class="text-sm font-bold">Tambah Harga Token</h3>
                        <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Masukkan nominal token, harga jual, dan KWh yang didapat.</p>
                        <form method="POST" action="{{ route('pengaturan.nota.token.store') }}" class="mt-3 space-y-3">
                            @csrf
                            <div>
                                <label for="token_amount" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nominal Token</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-neutral-400">Rp</span>
                                    <input id="token_amount" name="token_amount" type="number" min="1" step="1" required
                                        value="{{ old('token_amount') }}" placeholder="20000"
                                        class="block w-full rounded-lg border border-neutral-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800" />
                                </div>
                            </div>
                            <div>
                                <label for="token_price" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Harga Jual</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-neutral-400">Rp</span>
                                    <input id="token_price" name="price" type="number" min="0" step="1" required
                                        value="{{ old('price') }}" placeholder="21000"
                                        class="block w-full rounded-lg border border-neutral-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800" />
                                </div>
                            </div>
                            <div>
                                <label for="token_kwh" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">KWh Didapat</label>
                                <div class="relative">
                                    <input id="token_kwh" name="kwh" type="number" min="0" step="0.01" required
                                        value="{{ old('kwh') }}" placeholder="13.70"
                                        class="block w-full rounded-lg border border-neutral-300 bg-white py-2 pl-3 pr-12 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800" />
                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-sm font-semibold text-neutral-400">kWh</span>
                                </div>
                            </div>
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-brand-500 to-accent-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:from-brand-600 hover:to-accent-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Tambah Harga
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                        <div class="flex items-center justify-between border-b border-neutral-200 bg-neutral-50 px-4 py-3 dark:border-neutral-700 dark:bg-neutral-800/40">
                            <div>
                                <h3 class="text-sm font-bold">Daftar Harga Token Listrik</h3>
                                <p class="text-xs text-neutral-500 dark:text-neutral-400">Output harga token yang tersimpan.</p>
                            </div>
                            <span class="rounded-full bg-brand-100 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:bg-brand-950/60 dark:text-brand-300">{{ $tokenPrices->count() }} data</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-neutral-200 text-sm dark:divide-neutral-700">
                                <thead class="bg-white dark:bg-neutral-900">
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">
                                        <th class="px-4 py-3">No</th>
                                        <th class="px-4 py-3">Nominal Token</th>
                                        <th class="px-4 py-3">Harga Jual</th>
                                        <th class="px-4 py-3">KWh</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                                    @forelse ($tokenPrices as $index => $token)
                                        <tr class="bg-white transition hover:bg-neutral-50 dark:bg-neutral-900 dark:hover:bg-neutral-800/40">
                                            <td class="px-4 py-3 text-neutral-500 dark:text-neutral-400">{{ $index + 1 }}</td>
                                            <td class="px-4 py-3 font-semibold">Rp {{ number_format($token->token_amount, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-neutral-700 dark:text-neutral-300">Rp {{ number_format($token->price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-neutral-700 dark:text-neutral-300">{{ number_format($token->kwh, 2, ',', '.') }} kWh</td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center justify-end gap-1">
                                                    <button type="button" data-row-toggle="edit-token-{{ $token->id }}"
                                                        class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-brand-950/40">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('pengaturan.nota.token.destroy', $token) }}"
                                                        data-confirm="Hapus harga token ini?" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-500/10 dark:text-accent-400">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr id="edit-token-{{ $token->id }}" class="hidden bg-neutral-50 dark:bg-neutral-800/40">
                                            <td colspan="5" class="px-4 py-3">
                                                <form method="POST" action="{{ route('pengaturan.nota.token.update', $token) }}"
                                                    class="flex flex-col gap-2 sm:flex-row sm:items-end">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="flex-1">
                                                        <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nominal Token</label>
                                                        <input name="token_amount" type="number" min="1" step="1" required value="{{ $token->token_amount }}"
                                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                    </div>
                                                    <div class="flex-1">
                                                        <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Harga Jual</label>
                                                        <input name="price" type="number" min="0" step="1" required value="{{ $token->price }}"
                                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                    </div>
                                                    <div class="flex-1">
                                                        <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">KWh Didapat</label>
                                                        <input name="kwh" type="number" min="0" step="0.01" required value="{{ $token->kwh }}"
                                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button type="submit"
                                                            class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-700">Simpan</button>
                                                        <button type="button" data-row-cancel="edit-token-{{ $token->id }}"
                                                            class="rounded-lg border border-neutral-300 px-3 py-1.5 text-xs font-semibold text-neutral-600 transition hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700">Batal</button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="bg-white dark:bg-neutral-900">
                                            <td colspan="5" class="px-4 py-12 text-center">
                                                <p class="text-sm font-semibold">Belum ada harga token</p>
                                                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Tambahkan harga token melalui form di samping.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <div class="flex items-start gap-4 border-b border-neutral-200 p-6 dark:border-neutral-800">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-500/10 text-accent-600 dark:bg-accent-950/50 dark:text-accent-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold">Paket Internet</h2>
                    <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">Atur biaya admin dan daftar paket internet.</p>
                </div>
            </div>

            <div class="grid gap-6 p-6 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-1">
                    <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
                        <h3 class="text-sm font-bold">Biaya Admin Paket Internet</h3>
                        <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Biaya tambahan yang dikenakan per nota internet.</p>
                        <form method="POST" action="{{ route('pengaturan.nota.admin-internet') }}" class="mt-3 space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-neutral-400">Rp</span>
                                <input name="internet_admin_fee" type="number" min="0" step="1" required
                                    value="{{ old('internet_admin_fee', $internetAdminFee) }}"
                                    class="block w-full rounded-lg border border-neutral-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800" />
                            </div>
                            @error('internet_admin_fee')
                                <p class="text-sm text-accent-600 dark:text-accent-400">{{ $message }}</p>
                            @enderror
                            <button type="submit"
                                class="w-full rounded-lg bg-brand-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-brand-700">
                                Simpan Biaya Admin
                            </button>
                        </form>
                    </div>

                    <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
                        <h3 class="text-sm font-bold">Tambah Paket Internet</h3>
                        <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Masukkan nama paket dan harga paketnya.</p>
                        <form method="POST" action="{{ route('pengaturan.nota.package.store') }}" class="mt-3 space-y-3">
                            @csrf
                            <div>
                                <label for="package_name" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nama Paket</label>
                                <input id="package_name" name="name" type="text" required
                                    value="{{ old('name') }}" placeholder="Contoh: Paket 10 Mbps"
                                    class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                            </div>
                            <div>
                                <label for="package_price" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Harga Paket</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-neutral-400">Rp</span>
                                    <input id="package_price" name="price" type="number" min="0" step="1" required
                                        value="{{ old('price') }}" placeholder="150000"
                                        class="block w-full rounded-lg border border-neutral-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800" />
                                </div>
                            </div>
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-brand-500 to-accent-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:from-brand-600 hover:to-accent-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Tambah Paket
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                        <div class="flex items-center justify-between border-b border-neutral-200 bg-neutral-50 px-4 py-3 dark:border-neutral-700 dark:bg-neutral-800/40">
                            <div>
                                <h3 class="text-sm font-bold">Daftar Paket Internet</h3>
                                <p class="text-xs text-neutral-500 dark:text-neutral-400">Output paket dan harga yang tersimpan.</p>
                            </div>
                            <span class="rounded-full bg-accent-500/10 px-2.5 py-0.5 text-xs font-semibold text-accent-700 dark:bg-accent-950/60 dark:text-accent-300">{{ $packages->count() }} data</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-neutral-200 text-sm dark:divide-neutral-700">
                                <thead class="bg-white dark:bg-neutral-900">
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">
                                        <th class="px-4 py-3">No</th>
                                        <th class="px-4 py-3">Nama Paket</th>
                                        <th class="px-4 py-3">Harga Paket</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                                    @forelse ($packages as $index => $package)
                                        <tr class="bg-white transition hover:bg-neutral-50 dark:bg-neutral-900 dark:hover:bg-neutral-800/40">
                                            <td class="px-4 py-3 text-neutral-500 dark:text-neutral-400">{{ $index + 1 }}</td>
                                            <td class="px-4 py-3 font-semibold">{{ $package->name }}</td>
                                            <td class="px-4 py-3 text-neutral-700 dark:text-neutral-300">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center justify-end gap-1">
                                                    <button type="button" data-row-toggle="edit-package-{{ $package->id }}"
                                                        class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-brand-950/40">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('pengaturan.nota.package.destroy', $package) }}"
                                                        data-confirm="Hapus paket internet ini?" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-500/10 dark:text-accent-400">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr id="edit-package-{{ $package->id }}" class="hidden bg-neutral-50 dark:bg-neutral-800/40">
                                            <td colspan="4" class="px-4 py-3">
                                                <form method="POST" action="{{ route('pengaturan.nota.package.update', $package) }}"
                                                    class="flex flex-col gap-2 sm:flex-row sm:items-end">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="flex-1">
                                                        <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nama Paket</label>
                                                        <input name="name" type="text" required value="{{ $package->name }}"
                                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                    </div>
                                                    <div class="flex-1">
                                                        <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Harga Paket</label>
                                                        <input name="price" type="number" min="0" step="1" required value="{{ $package->price }}"
                                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button type="submit"
                                                            class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-700">Simpan</button>
                                                        <button type="button" data-row-cancel="edit-package-{{ $package->id }}"
                                                            class="rounded-lg border border-neutral-300 px-3 py-1.5 text-xs font-semibold text-neutral-600 transition hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700">Batal</button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="bg-white dark:bg-neutral-900">
                                            <td colspan="4" class="px-4 py-12 text-center">
                                                <p class="text-sm font-semibold">Belum ada paket internet</p>
                                                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Tambahkan paket melalui form di samping.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
