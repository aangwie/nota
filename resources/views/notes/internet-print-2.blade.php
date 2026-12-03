<x-print-layout :title="'Nota Internet '.$note->note_number.' - '.$companyName" :back-route="route('nota.internet')" max-width="max-w-sm">
    <div data-print-model="2" class="nota-card rounded-xl border-2 border-dashed border-neutral-400 bg-white px-5 py-6 font-mono text-[13px] leading-relaxed shadow-sm print:border-0 print:p-0">
        <header class="text-center">
            <p class="text-base font-extrabold uppercase tracking-widest">{{ $companyName }}</p>
            <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-neutral-500">Nota Pembayaran Internet</p>
            <p class="mt-2 text-[11px] text-neutral-500">*** {{ $note->note_number }} ***</p>
        </header>

        <div class="my-4 border-t border-dashed border-neutral-400"></div>

        <div class="space-y-1">
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">No. Nota</span>
                <span class="text-right font-bold">{{ $note->note_number }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Tanggal Bayar</span>
                <span class="text-right font-bold">{{ $note->payment_date->translatedFormat('d/m/Y') }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Bulan dan Tahun</span>
                <span class="text-right font-bold">{{ $note->payment_date->translatedFormat('F Y') }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Jenis Layanan</span>
                <span class="text-right font-bold">{{ $note->service_type ?: '-' }}</span>
            </div>
        </div>

        <div class="my-4 border-t border-dashed border-neutral-400"></div>

        <div class="space-y-1">
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Nomor Internet</span>
                <span class="text-right font-bold">{{ $note->internet_number }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Nama Pelanggan</span>
                <span class="text-right font-bold">{{ $note->internet_name ?: $note->customer?->internet_name ?: '-' }}</span>
            </div>
            <div class="flex items-start justify-between gap-3">
                <span class="text-neutral-500">Paket Internet</span>
                <span class="text-right font-bold">{{ $note->package_name }}</span>
            </div>
        </div>

        <div class="my-4 border-t border-dashed border-neutral-400"></div>

        <div class="space-y-1">
            <div class="flex items-center justify-between gap-3">
                <span class="text-neutral-500">Harga Paket</span>
                <span>Rp {{ number_format($note->package_price, 0, ',', '.') }}</span>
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
