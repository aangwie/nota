@props(['href', 'active' => false, 'label'])

<a href="{{ $href }}" data-sidebar-link
    @class([
        'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
        'bg-gradient-to-r from-brand-500 to-accent-600 text-white shadow-md shadow-brand-500/25' => $active,
        'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-400 dark:hover:bg-neutral-800/60 dark:hover:text-white' => ! $active,
    ])>
    <span @class([
        'flex h-5 w-5 shrink-0 items-center justify-center transition',
        'text-white' => $active,
        'text-neutral-400 group-hover:text-brand-600 dark:group-hover:text-brand-400' => ! $active,
    ])>
        {!! $icon !!}
    </span>
    <span class="truncate">{{ $label }}</span>
</a>
