<x-print-layout :title="'Nota Listrik '.$note->note_number.' - '.$companyName" :back-route="route('nota.listrik')">
    <div data-print-model="1" class="nota-card rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm print:p-0">
        <header class="border-b border-dashed border-neutral-300 pb-4 text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-accent-600 text-white">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 2 4.5 13.5H11l-1 8.5 8.5-11.5H12l1-8.5Z" />
                </svg>
            </span>
            <h1 class="mt-3 text-lg font-extrabold leading-tight">{{ $companyName }}</h1>
            <p class="mt-0.5 text-sm font-semibold uppercase tracking-wide text-brand-600">Nota Pembayaran Listrik</p>
        </header>

        <div class="mt-4 space-y-2 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-neutral-500">No. Nota</span>
                <span class="font-mono font-semibold">{{ $note->note_number }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-neutral-500">Tanggal Beli</span>
                <span class="font-semibold">{{ $note->purchase_date->translatedFormat('d F Y') }}</span>
            </div>
        </div>

        <div class="mt-4 space-y-2 border-t border-dashed border-neutral-300 pt-4 text-sm">
            <div class="flex items-start justify-between gap-4">
                <span class="text-neutral-500">ID Pelanggan</span>
                <span class="text-right font-mono font-semibold">{{ $note->pln_number }}</span>
            </div>
            <div class="flex items-start justify-between gap-4">
                <span class="text-neutral-500">Nomor Meter</span>
                <span class="text-right font-mono font-semibold">{{ $note->meter_number ?: '-' }}</span>
            </div>
            <div class="flex items-start justify-between gap-4">
                <span class="text-neutral-500">Nama Pelanggan</span>
                <span class="text-right font-semibold">{{ $note->pln_name ?: $note->customer?->pln_name ?: '-' }}</span>
            </div>
            <div class="flex items-start justify-between gap-4">
                <span class="text-neutral-500">Nominal Token</span>
                <span class="text-right font-semibold">Rp {{ number_format($note->token_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-start justify-between gap-4">
                <span class="text-neutral-500">KWh Didapat</span>
                <span class="text-right font-semibold">{{ number_format($note->kwh, 2, ',', '.') }} kWh</span>
            </div>
        </div>

        @if ($note->token_code)
            <div class="mt-3 rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-center">
                <p class="text-xs font-semibold uppercase tracking-wide text-brand-700">Kode Token</p>
                <p class="mt-1 font-mono text-base font-extrabold tracking-widest text-brand-800">{{ $note->token_code }}</p>
            </div>
        @endif

        <div class="mt-4 space-y-2 border-t border-dashed border-neutral-300 pt-4 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-neutral-500">Harga Token</span>
                <span>Rp {{ number_format($note->token_price, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-neutral-500">Biaya Admin</span>
                <span>Rp {{ number_format($note->admin_fee, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between border-t-2 border-neutral-900 pt-3">
            <span class="text-base font-bold">Total Pembayaran</span>
            <span class="text-base font-extrabold">Rp {{ number_format($note->total(), 0, ',', '.') }}</span>
        </div>

        <footer class="mt-6 border-t border-dashed border-neutral-300 pt-4 text-center text-xs text-neutral-500">
            <p>Terima kasih atas pembayaran Anda.</p>
            <p class="mt-0.5">Nota ini dicetak pada {{ now()->translatedFormat('d F H:i') }}.</p>
        </footer>
    </div>
</x-print-layout>
