<x-print-layout :title="'Nota Listrik '.$note->note_number.' - '.$companyName" :back-route="route('nota.listrik')" max-width="max-w-lg">
    <div data-print-model="3" class="nota-card relative overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-xl print:rounded-none print:border-0 print:shadow-none">
        <x-print-watermark id="nota-watermark-electric" :text="$companyName" />

        <header class="relative z-10 bg-gradient-to-r from-brand-600 via-brand-500 to-accent-600 p-6 text-white">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/30">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 2 4.5 13.5H11l-1 8.5 8.5-11.5H12l1-8.5Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h1 class="truncate text-lg font-extrabold leading-tight">{{ $companyName }}</h1>
                    <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Nota Pembayaran Listrik</p>
                </div>
                <span class="ml-auto rounded-lg bg-white/15 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide ring-1 ring-white/25">Listrik</span>
            </div>
        </header>

        <div class="relative z-10 p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">No. Nota</p>
                    <p class="mt-0.5 font-mono text-sm font-bold">{{ $note->note_number }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Tanggal Beli</p>
                    <p class="mt-0.5 text-sm font-bold">{{ $note->purchase_date->translatedFormat('d F Y') }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">ID Pelanggan</p>
                    <p class="mt-0.5 font-mono text-sm font-bold">{{ $note->pln_number }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Nomor Meter</p>
                    <p class="mt-0.5 font-mono text-sm font-bold">{{ $note->meter_number ?: '-' }}</p>
                </div>
                <div class="rounded-xl bg-neutral-50 p-3 dark:bg-neutral-800/50 sm:col-span-2">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-neutral-500">Nama Pelanggan</p>
                    <p class="mt-0.5 text-sm font-bold">{{ $note->pln_name ?: $note->customer?->pln_name ?: '-' }}</p>
                </div>
                <div class="rounded-xl bg-brand-50 p-3 dark:bg-brand-950/40">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-brand-700 dark:text-brand-300">Nominal Token</p>
                    <p class="mt-0.5 text-sm font-extrabold text-brand-800 dark:text-brand-200">Rp {{ number_format($note->token_amount, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl bg-brand-50 p-3 dark:bg-brand-950/40">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-brand-700 dark:text-brand-300">KWh Didapat</p>
                    <p class="mt-0.5 text-sm font-extrabold text-brand-800 dark:text-brand-200">{{ number_format($note->kwh, 2, ',', '.') }} kWh</p>
                </div>
            </div>

            @if ($note->token_code)
                <div class="mt-4 rounded-xl border border-neutral-900 bg-neutral-900 px-4 py-4 text-center text-white">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-white/60">Kode Token</p>
                    <p class="mt-1 font-mono text-lg font-extrabold tracking-widest">{{ $note->token_code }}</p>
                </div>
            @endif

            <div class="mt-4 rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <div class="space-y-1.5 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-neutral-500">Harga Token</span>
                        <span class="font-semibold">Rp {{ number_format($note->token_price, 0, ',', '.') }}</span>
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
