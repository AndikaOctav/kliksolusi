@props([
    'size' => 'md',
    'badge' => null,
    'badgeClass' => 'bg-brand-infoBg text-brand-infoText',
])

@php
    $iconSize = $size === 'sm' ? 'w-8 h-8' : 'w-9 h-9';
    $textSize = $size === 'sm' ? 'text-sm' : 'text-lg sm:text-xl';
@endphp

<a href="/" {{ $attributes->merge(['class' => 'flex items-center gap-2.5 shrink-0 rounded-lg py-1']) }}>
    <svg class="{{ $iconSize }} shrink-0" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle cx="20" cy="20" r="20" fill="#0A0A0A"/>
        <!-- Document outline -->
        <path d="M12.5 10.5H20.5L24.5 14.5V28.5C24.5 29.0523 24.0523 29.5 23.5 29.5H12.5C11.9477 29.5 11.5 29.0523 11.5 28.5V11.5C11.5 10.9477 11.9477 10.5 12.5 10.5Z" stroke="#FFFFFF" stroke-width="1.8" stroke-linejoin="round"/>
        <path d="M20.5 10.5V14.5H24.5" stroke="#FFFFFF" stroke-width="1.8" stroke-linejoin="round"/>
        <line x1="14.5" y1="17.5" x2="18.5" y2="17.5" stroke="#FFFFFF" stroke-width="1.7" stroke-linecap="round"/>
        <line x1="14.5" y1="21" x2="18" y2="21" stroke="#FFFFFF" stroke-width="1.7" stroke-linecap="round"/>
        <line x1="14.5" y1="24.5" x2="17.5" y2="24.5" stroke="#FFFFFF" stroke-width="1.7" stroke-linecap="round"/>
        <!-- Globe badge on bottom-right of document -->
        <circle cx="24" cy="24.5" r="6" fill="#0A0A0A" stroke="#FFFFFF" stroke-width="1.7"/>
        <ellipse cx="24" cy="24.5" rx="2.6" ry="5.8" stroke="#FFFFFF" stroke-width="1.3"/>
        <line x1="18.3" y1="24.5" x2="29.7" y2="24.5" stroke="#FFFFFF" stroke-width="1.3"/>
        <path d="M19.3 21.3C20.6 22 22.2 22.3 24 22.3C25.8 22.3 27.4 22 28.7 21.3" stroke="#FFFFFF" stroke-width="1.1"/>
        <path d="M19.3 27.7C20.6 27 22.2 26.7 24 26.7C25.8 26.7 27.4 27 28.7 27.7" stroke="#FFFFFF" stroke-width="1.1"/>
    </svg>
    <div class="leading-none">
        <span class="block {{ $textSize }} font-extrabold tracking-tight text-brand-dark">KlikSolusi</span>
        @if ($badge)
            <span class="inline-block mt-1 px-1.5 py-0.5 rounded {{ $badgeClass }} text-[10px] font-bold uppercase">{{ $badge }}</span>
        @endif
    </div>
</a>
