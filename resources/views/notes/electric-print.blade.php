<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Listrik #{{ str_pad($note->id, 5, '0', STR_PAD_LEFT) }} &middot; {{ $companyName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; color: #171717 !important; padding: 0 !important; }
            .nota-card { box-shadow: none !important; border: none !important; background: #ffffff !important; }
        }
    </style>
</head>
<body class="min-h-full bg-neutral-100 p-4 text-neutral-900 antialiased sm:p-6">
    <div class="mx-auto max-w-md">
        <div class="no-print mb-4 flex items-center justify-between">
            <a href="{{ route('nota.listrik') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-neutral-300 bg-white px-3.5 py-2 text-sm font-semibold text-neutral-700 shadow-sm transition hover:bg-neutral-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-brand-500 to-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-brand-500/25 transition hover:from-brand-600 hover:to-accent-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659" />
                </svg>
                Cetak Nota
            </button>
        </div>

        <div class="nota-card rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm print:p-0">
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
                    <span class="font-mono font-semibold">#{{ str_pad($note->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-neutral-500">Tanggal Beli</span>
                    <span class="font-semibold">{{ $note->purchase_date->translatedFormat('d F Y') }}</span>
                </div>
            </div>

            <div class="mt-4 space-y-2 border-t border-dashed border-neutral-300 pt-4 text-sm">
                <div class="flex items-start justify-between gap-4">
                    <span class="text-neutral-500">Nomor PLN</span>
                    <span class="text-right font-mono font-semibold">{{ $note->pln_number }}</span>
                </div>
                <div class="flex items-start justify-between gap-4">
                    <span class="text-neutral-500">Nama Pelanggan</span>
                    <span class="text-right font-semibold">{{ $note->customer_name }}</span>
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
    </div>
</body>
</html>
