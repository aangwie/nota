@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('subtitle', 'Kelola data pelanggan PLN dan internet')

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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold">Data Pelanggan</h2>
                    <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">Data PLN dipakai pada nota listrik, data internet dipakai pada nota internet.</p>
                </div>
            </div>

            <div class="grid gap-6 p-6 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-1">
                    <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
                        <h3 class="text-sm font-bold">Tambah Pelanggan</h3>
                        <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Isi data pelanggan. Kolom nomor dan atas nama boleh dikosongkan sesuai layanan.</p>
                        <form method="POST" action="{{ route('data.pelanggan.store') }}" class="mt-3 space-y-3">
                            @csrf
                            <div>
                                <label for="customer_name" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nama Pelanggan</label>
                                <input id="customer_name" name="name" type="text" required
                                    value="{{ old('name') }}" placeholder="Nama pelanggan"
                                    class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                            </div>

                            <div class="rounded-lg border border-neutral-200 bg-white p-3 dark:border-neutral-700 dark:bg-neutral-900/40">
                                <p class="text-xs font-bold uppercase tracking-wide text-brand-600 dark:text-brand-400">PLN</p>
                                <div class="mt-2 space-y-3">
                                    <div>
                                        <label for="pln_number" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">ID Pelanggan</label>
                                        <input id="pln_number" name="pln_number" type="text"
                                            value="{{ old('pln_number') }}" placeholder="ID pelanggan listrik"
                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                                    </div>
                                    <div>
                                        <label for="meter_number" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nomor Meter</label>
                                        <input id="meter_number" name="meter_number" type="text"
                                            value="{{ old('meter_number') }}" placeholder="Nomor meter listrik"
                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                                    </div>
                                    <div>
                                        <label for="pln_name" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Atas Nama (PLN)</label>
                                        <input id="pln_name" name="pln_name" type="text"
                                            value="{{ old('pln_name') }}" placeholder="Nama pada akun PLN"
                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-lg border border-neutral-200 bg-white p-3 dark:border-neutral-700 dark:bg-neutral-900/40">
                                <p class="text-xs font-bold uppercase tracking-wide text-accent-600 dark:text-accent-400">Internet</p>
                                <div class="mt-2 space-y-3">
                                    <div>
                                        <label for="internet_number" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nomor Internet</label>
                                        <input id="internet_number" name="internet_number" type="text"
                                            value="{{ old('internet_number') }}" placeholder="Nomor pelanggan internet"
                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                                    </div>
                                    <div>
                                        <label for="internet_name" class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Atas Nama (Internet)</label>
                                        <input id="internet_name" name="internet_name" type="text"
                                            value="{{ old('internet_name') }}" placeholder="Nama pada akun internet"
                                            class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                                    </div>
                                </div>
                            </div>

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-brand-500 to-accent-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:from-brand-600 hover:to-accent-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Tambah Pelanggan
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                        <div class="flex items-center justify-between border-b border-neutral-200 bg-neutral-50 px-4 py-3 dark:border-neutral-700 dark:bg-neutral-800/40">
                            <div>
                                <h3 class="text-sm font-bold">Daftar Pelanggan</h3>
                                <p class="text-xs text-neutral-500 dark:text-neutral-400">Data pelanggan yang tersimpan.</p>
                            </div>
                            <span class="rounded-full bg-brand-100 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:bg-brand-950/60 dark:text-brand-300">{{ $customers->count() }} data</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-neutral-200 text-sm dark:divide-neutral-700">
                                <thead class="bg-white dark:bg-neutral-900">
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">
                                        <th class="px-4 py-3">No</th>
                                        <th class="px-4 py-3">Nama Pelanggan</th>
                                        <th class="px-4 py-3">Listrik</th>
                                        <th class="px-4 py-3">Internet</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                                    @forelse ($customers as $index => $customer)
                                        <tr class="bg-white transition hover:bg-neutral-50 dark:bg-neutral-900 dark:hover:bg-neutral-800/40">
                                            <td class="px-4 py-3 text-neutral-500 dark:text-neutral-400">{{ $index + 1 }}</td>
                                            <td class="px-4 py-3 font-semibold">{{ $customer->name }}</td>
                                            <td class="px-4 py-3 text-neutral-700 dark:text-neutral-300">
                                                <span class="block font-mono">ID: {{ $customer->pln_number ?: '-' }}</span>
                                                <span class="block font-mono text-xs">Meter: {{ $customer->meter_number ?: '-' }}</span>
                                                <span class="block text-xs text-neutral-500 dark:text-neutral-400">{{ $customer->pln_name ?: 'Atas nama belum diisi' }}</span>
                                            </td>
                                            <td class="px-4 py-3 text-neutral-700 dark:text-neutral-300">
                                                <span class="block font-mono">{{ $customer->internet_number ?: '-' }}</span>
                                                <span class="block text-xs text-neutral-500 dark:text-neutral-400">{{ $customer->internet_name ?: 'Atas nama belum diisi' }}</span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center justify-end gap-1">
                                                    <button type="button" data-row-toggle="edit-customer-{{ $customer->id }}"
                                                        class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-brand-950/40">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('data.pelanggan.destroy', $customer) }}"
                                                        data-confirm="Hapus data pelanggan ini?" class="inline">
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
                                        <tr id="edit-customer-{{ $customer->id }}" class="hidden bg-neutral-50 dark:bg-neutral-800/40">
                                            <td colspan="5" class="px-4 py-4">
                                                <form method="POST" action="{{ route('data.pelanggan.update', $customer) }}"
                                                    class="space-y-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                                                        <div class="sm:col-span-2 xl:col-span-1">
                                                            <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nama Pelanggan</label>
                                                            <input name="name" type="text" required value="{{ $customer->name }}"
                                                                class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                        </div>
                                                        <div>
                                                            <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">ID Pelanggan</label>
                                                            <input name="pln_number" type="text" value="{{ $customer->pln_number }}"
                                                                class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                        </div>
                                                        <div>
                                                            <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nomor Meter</label>
                                                            <input name="meter_number" type="text" value="{{ $customer->meter_number }}"
                                                                class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                        </div>
                                                        <div>
                                                            <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Atas Nama (PLN)</label>
                                                            <input name="pln_name" type="text" value="{{ $customer->pln_name }}"
                                                                class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                        </div>
                                                        <div>
                                                            <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Nomor Internet</label>
                                                            <input name="internet_number" type="text" value="{{ $customer->internet_number }}"
                                                                class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                        </div>
                                                        <div>
                                                            <label class="mb-1 block text-xs font-semibold text-neutral-600 dark:text-neutral-400">Atas Nama (Internet)</label>
                                                            <input name="internet_name" type="text" value="{{ $customer->internet_name }}"
                                                                class="block w-full rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-600 dark:bg-neutral-800" />
                                                        </div>
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button type="submit"
                                                            class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-700">Simpan</button>
                                                        <button type="button" data-row-cancel="edit-customer-{{ $customer->id }}"
                                                            class="rounded-lg border border-neutral-300 px-3 py-1.5 text-xs font-semibold text-neutral-600 transition hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700">Batal</button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="bg-white dark:bg-neutral-900">
                                            <td colspan="5" class="px-4 py-12 text-center">
                                                <p class="text-sm font-semibold">Belum ada data pelanggan</p>
                                                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Tambahkan pelanggan melalui form di samping.</p>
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
