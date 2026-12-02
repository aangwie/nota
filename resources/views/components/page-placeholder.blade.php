@props(['title', 'subtitle', 'heading', 'description'])

<div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
    <div class="flex flex-col gap-4 border-b border-neutral-200 p-6 dark:border-neutral-800 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-accent-600 text-white shadow-lg shadow-brand-500/25">
                {!! $icon !!}
            </span>
            <div>
                <h2 class="text-lg font-bold leading-tight">{{ $title }}</h2>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">{{ $subtitle }}</p>
            </div>
        </div>
        <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 dark:bg-brand-950/50 dark:text-brand-300">
            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
            Segera hadir
        </span>
    </div>

    <div class="flex flex-col items-center px-6 py-16 text-center">
        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-400 dark:bg-neutral-800 dark:text-neutral-500">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
            </svg>
        </span>
        <h3 class="mt-5 text-base font-semibold">{{ $heading }}</h3>
        <p class="mt-1.5 max-w-md text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">{{ $description }}</p>

        {{ $slot }}
    </div>
</div>
