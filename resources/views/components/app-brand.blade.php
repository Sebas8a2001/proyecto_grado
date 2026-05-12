@props([
    'href' => null,
    'variant' => 'header',
])

@php
    $href = $href ?? (auth()->check() ? route('dashboard') : route('home'));
    $hero = $variant === 'hero';
    $iconWrap = $hero ? 'h-12 w-12 sm:h-14 sm:w-14' : 'h-9 w-9 sm:h-10 sm:w-10';
    $textClass = $hero
        ? 'text-xl font-bold tracking-tight text-white sm:text-2xl'
        : 'text-base font-semibold tracking-tight text-teal-100 group-hover:text-teal-50 sm:text-lg';
@endphp

<a
    href="{{ $href }}"
    @class([
        'group inline-flex items-center gap-2.5 rounded-xl outline-none transition ring-teal-400/30 focus-visible:ring-2',
        'min-h-11 py-1' => ! $hero,
    ])
    {{ $attributes }}
    aria-label="{{ config('app.name') }}, ir al inicio"
>
    <span class="{{ $iconWrap }} flex shrink-0 items-center justify-center rounded-xl border border-teal-500/35 bg-gradient-to-br from-teal-500/25 to-slate-900 shadow-inner shadow-teal-900/20">
        <svg class="h-[58%] w-[58%] text-teal-300" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="20" cy="20" r="15" stroke="currentColor" stroke-width="2" opacity="0.9" />
            <circle cx="20" cy="20" r="5.5" fill="currentColor" />
        </svg>
    </span>
    <span class="{{ $textClass }}">{{ config('app.name') }}</span>
</a>
