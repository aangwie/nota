@extends('layouts.app')

@section('title', 'Pengaturan Aplikasi')
@section('subtitle', 'Update aplikasi dan perintah maintenance')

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

        @if (session('error'))
            <div class="flex items-start gap-3 rounded-xl border border-accent-500/30 bg-accent-500/10 p-4">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-500 text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </span>
                <p class="text-sm font-medium text-accent-700 dark:text-accent-300">{{ session('error') }}</p>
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
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-neutral-900 text-white dark:bg-neutral-800">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.31.678.921.678 1.856 0 1.34-.012 2.42-.012 2.75 0 .268.18.58.688.482A10.02 10.02 0 0 0 22 12.017C22 6.484 17.522 2 12 2Z" clip-rule="evenodd" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold">Update dari GitHub</h2>
                    <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">
                        Tarik perubahan terbaru dari repositori proyek. Token disimpan terenkripsi dan tidak ditampilkan kembali.
                    </p>
                </div>
            </div>

            <div class="p-6">
                <div class="flex flex-col gap-2 rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Repositori Terdeteksi</p>
                        <p class="mt-1 break-all font-mono text-sm font-semibold">{{ $repositoryUrl ?? 'Tidak terdeteksi' }}</p>
                    </div>
                    <span @class([
                        'inline-flex w-fit items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold',
                        'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' => $githubTokenSaved,
                        'bg-neutral-200 text-neutral-600 dark:bg-neutral-700 dark:text-neutral-300' => ! $githubTokenSaved,
                    ])>
                        <span @class([
                            'h-1.5 w-1.5 rounded-full',
                            'bg-emerald-500' => $githubTokenSaved,
                            'bg-neutral-400' => ! $githubTokenSaved,
                        ])></span>
                        {{ $githubTokenSaved ? 'Token tersimpan' : 'Token belum disimpan' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('pengaturan.aplikasi.github') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="github_token" class="mb-1.5 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Token GitHub</label>
                        <input id="github_token" name="github_token" type="password" autocomplete="off" spellcheck="false"
                            placeholder="github_pat_xxxxxxxxxxxxxxxxxxx"
                            class="block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 font-mono text-sm shadow-sm transition placeholder:text-neutral-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-neutral-700 dark:bg-neutral-800 dark:placeholder:text-neutral-500" />
                        <p class="mt-1.5 text-xs text-neutral-500 dark:text-neutral-400">
                            Gunakan personal access token dengan format <span class="font-mono">github_pat_xxxxxxxxxxxxxxxxxxx</span>. Kosongkan jika ingin memakai token yang sudah tersimpan.
                        </p>
                    </div>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-neutral-900/20 transition hover:bg-neutral-800 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-100">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 11.667 0 8.25 8.25 0 0 0 0-11.667m0 0V2.985m0 4.992h-4.992" />
                        </svg>
                        Update dari GitHub
                    </button>
                </form>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <div class="flex items-start gap-4 border-b border-neutral-200 p-6 dark:border-neutral-800">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold">Perintah Maintenance</h2>
                    <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">Jalankan perintah Artisan langsung dari panel ini.</p>
                </div>
            </div>

            <div class="grid gap-4 p-6 md:grid-cols-3">
                <form method="POST" action="{{ route('pengaturan.aplikasi.migrate') }}"
                    class="flex flex-col justify-between rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
                    @csrf
                    <div>
                        <p class="text-sm font-bold">Migrasi Database</p>
                        <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Jalankan pembaruan struktur database.</p>
                        <p class="mt-2 break-all font-mono text-xs text-neutral-500 dark:text-neutral-400">php artisan migrate --force</p>
                    </div>
                    <button type="submit"
                        class="mt-4 inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-brand-700">
                        Jalankan Migrasi
                    </button>
                </form>

                <form method="POST" action="{{ route('pengaturan.aplikasi.clear-cache') }}"
                    class="flex flex-col justify-between rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
                    @csrf
                    <div>
                        <p class="text-sm font-bold">Clear Cache</p>
                        <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Bersihkan cache konfigurasi, route, dan view.</p>
                        <p class="mt-2 break-all font-mono text-xs text-neutral-500 dark:text-neutral-400">php artisan optimize:clear</p>
                    </div>
                    <button type="submit"
                        class="mt-4 inline-flex items-center justify-center gap-2 rounded-lg bg-amber-500 px-3 py-2 text-sm font-semibold text-white transition hover:bg-amber-600">
                        Clear Cache
                    </button>
                </form>

                <form method="POST" action="{{ route('pengaturan.aplikasi.storage-link') }}"
                    class="flex flex-col justify-between rounded-xl border border-neutral-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
                    @csrf
                    <div>
                        <p class="text-sm font-bold">Symlink Storage</p>
                        <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">Buat tautan storage ke folder public.</p>
                        <p class="mt-2 break-all font-mono text-xs text-neutral-500 dark:text-neutral-400">php artisan storage:link --force</p>
                    </div>
                    <button type="submit"
                        class="mt-4 inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Buat Symlink
                    </button>
                </form>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <div class="flex items-center justify-between border-b border-neutral-200 p-6 dark:border-neutral-800">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-neutral-900 text-white dark:bg-neutral-800">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6.75 7.5 3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0 0 21 18V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v12a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-bold">Log Terminal</h2>
                        <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">Output dari perintah terakhir yang dijalankan.</p>
                    </div>
                </div>
                @if (session('terminal_command'))
                    <span @class([
                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold',
                        'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' => (int) session('terminal_exit_code') === 0,
                        'bg-accent-500/10 text-accent-700 dark:bg-accent-950/60 dark:text-accent-300' => (int) session('terminal_exit_code') !== 0,
                    ])>
                        <span @class([
                            'h-1.5 w-1.5 rounded-full',
                            'bg-emerald-500' => (int) session('terminal_exit_code') === 0,
                            'bg-accent-500' => (int) session('terminal_exit_code') !== 0,
                        ])></span>
                        exit {{ session('terminal_exit_code') }}
                    </span>
                @endif
            </div>

            <div class="p-6">
                @if (session('terminal_command'))
                    <div class="overflow-hidden rounded-xl border border-neutral-800 bg-neutral-950">
                        <div class="flex items-center gap-2 border-b border-neutral-800 px-4 py-2.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <span class="ml-2 truncate font-mono text-xs text-neutral-500">terminal</span>
                        </div>
                        <pre class="max-h-96 overflow-auto p-4 font-mono text-xs leading-relaxed text-neutral-200"><span class="text-emerald-400">$</span> {{ session('terminal_command') }}
{{ session('terminal_output') }}</pre>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-neutral-300 px-6 py-12 text-center dark:border-neutral-700">
                        <p class="text-sm font-semibold">Belum ada log terminal</p>
                        <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Jalankan salah satu perintah di atas untuk melihat output-nya di sini.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
