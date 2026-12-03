<x-print-layout :title="'Nota Internet '.$note->note_number.' - '.$companyName" :back-route="route('nota.internet')" max-width="max-w-lg">
    <div data-print-model="3" class="nota-card relative overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-xl print:rounded-none print:border-0 print:shadow-none">
        <x-print-watermark id="nota-watermark-internet" :text="$companyName" />

        <header class="relative z-10 bg-gradient-to-r from-accent-600 via-accent-500 to-brand-500 p-6 text-white">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/30">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 2 4.5 13.5H11l-1 8.5 8.5-11.5H12l1-8.5Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h1 class="truncate text-lg font-extrabold leading-tight">{{ $companyName }}</h1>
                    <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Nota Pembayaran Internet</p>
                </div>
                <span class="ml-auto rounded-lg bg-white/15 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide ring-1 ring-white/25">Internet</span>
            </div>
        </header>

        <div class="relative z-10 p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">No. Nota</p>
                    <p class="mt-0.5 font-mono text-sm font-bold">{{ $note->note_number }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Tanggal Bayar</p>
                    <p class="mt-0.5 text-sm font-bold">{{ $note->payment_date->translatedFormat('d F Y') }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Bulan dan Tahun</p>
                    <p class="mt-0.5 text-sm font-bold">{{ $note->payment_date->translatedFormat('F Y') }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Jenis Layanan</p>
                    <p class="mt-0.5 text-sm font-bold">{{ $note->service_type ?: '-' }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Nomor Internet</p>
                    <p class="mt-0.5 font-mono text-sm font-bold">{{ $note->internet_number }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50 sm:col-span-2">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Nama Pelanggan</p>
                    <p class="mt-0.5 text-sm font-bold">{{ $note->internet_name ?: $note->customer?->internet_name ?: '-' }}</p>
                </div>
                <div class="rounded-xl bg-accent-500/10 p-3 dark:bg-accent-950/40 sm:col-span-2">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-accent-700 dark:text-accent-300">Paket Internet</p>
                    <p class="mt-0.5 text-sm font-extrabold text-accent-800 dark:text-accent-200">{{ $note->package_name }}</p>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <div class="space-y-1.5 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-neutral-500">Harga Paket</span>
                        <span class="font-semibold">Rp {{ number_format($note->package_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-neutral-500">Biaya Admin</span>
                        <span class="font-semibold">Rp {{ number_format($note->admin_fee, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="mt-3 flex items-center justify-between border-t border-dashed border-neutral-300 pt-3 dark:border-neutral-600">
                    <span class="text-sm font-bold uppercase tracking-wide">Total Pembayaran</span>
                    <span class="text-lg font-extrabold">Rp {{ number_format($note->total(), 0, ',', '.') }}</span>
                </div>
            </div>

            <footer class="mt-5 text-center text-xs text-neutral-500">
                <p>Terima kasih atas pembayaran Anda.</p>
                <p class="mt-0.5">Dicetak pada {{ now()->translatedFormat('d F Y H:i') }}.</p>
            </footer>
        </div>
    </div>
</x-print-layout>
