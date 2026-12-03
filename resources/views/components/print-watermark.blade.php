@props([
    'id',
    'text',
])

<div aria-hidden="true"
    class="pointer-events-none absolute inset-0 z-0 overflow-hidden text-neutral-900"
    style="-webkit-print-color-adjust: exact; print-color-adjust: exact;">
    <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <pattern id="{{ $id }}" width="420" height="190" patternUnits="userSpaceOnUse" patternTransform="rotate(-28)">
                <text x="20" y="100" fill="currentColor" font-family="Arial, Helvetica, sans-serif"
                    font-size="20" font-weight="700" letter-spacing="1" opacity="0.1">{{ $text }}</text>
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#{{ $id }})" />
    </svg>
</div>
