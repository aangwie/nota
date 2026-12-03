<x-print-layout :title="'Nota Listrik '.$note->note_number.' - '.$companyName" :back-route="route('nota.listrik')" max-width="max-w-sm">
    <div data-print-model="2" class="nota-card rounded-xl border-2 border-dashed border-neutral-400 bg-white px-5 py-6 font-mono text-[13px] leading-relaxed shadow-sm print:border-0 print:p-0">
        <header class="text-center">
            <p class="text-base font-extrabold uppercase tracking-widest">{{ $companyName }}</p>
            <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-neutral-500">Nota Pembayaran Listrik</p>
            <p class="mt-2 text-[11px] text-neutral-500">*** {{ $note->note_number }} ***</p>
        </header>

        <div class="my-4 border-t border-dashed border-neutral-400"></div>

        <div class="space-y-1">
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">No. Nota</span>
                <span class="text-right font-bold">{{ $note->note_number }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Tanggal Beli</span>
                <span class="text-right font-bold">{{ $note->purchase_date->translatedFormat('d/m/Y') }}</span>
            </div>
        </div>

        <div class="my-4 border-t border-dashed border-neutral-400"></div>

        <div class="space-y-1">
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">ID Pelanggan</span>
                <span class="text-right font-bold">{{ $note->pln_number }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Nomor Meter</span>
                <span class="text-right font-bold">{{ $note->meter_number ?: '-' }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Nama Pelanggan</span>
                <span class="text-right font-bold">{{ $note->pln_name ?: $note->customer?->pln_name ?: '-' }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Nominal Token</span>
                <span class="text-right font-bold">Rp {{ number_format($note->token_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">KWh Didapat</span>
                <span class="text-right font-bold">{{ number_format($note->kwh, 2, ',', '.') }} kWh</span>
            </div>
        </div>

        @if ($note->token_code)
            <div class="my-4 border-t border-dashed border-neutral-400"></div>
            <div class="text-center">
                <p class="text-[11px] uppercase tracking-wider text-neutral-500">Kode Token</p>
                <p class="mt-1 text-base font-extrabold tracking-widest">{{ $note->token_code }}</p>
            </div>
        @endif

        <div class="my-4 border-t border-dashed border-neutral-400"></div>

        <div class="space-y-1">
            <div class="flex items-center justify-between gap-3">
                <span class="text-neutral-500">Harga Token</span>
                <span>Rp {{ number_format($note->token_price, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="text-neutral-500">Biaya Admin</span>
                <span>Rp {{ number_format($note->admin_fee, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="my-4 border-t-2 border-neutral-900"></div>

        <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-extrabold uppercase">Total</span>
            <span class="font-extrabold">Rp {{ number_format($note->total(), 0, ',', '.') }}</span>
        </div>

        <div class="my-4 border-t border-dashed border-neutral-400"></div>

        <footer class="text-center text-[11px] leading-relaxed text-neutral-500">
            <p>Terima kasih atas pembayaran Anda.</p>
            <p>{{ now()->translatedFormat('d/m/Y H:i') }}</p>
        </footer>
    </div>
</x-print-layout>
