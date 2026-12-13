@props([
    'tone' => 'slate',
])

@php
    $toneClasses = [
        'slate' => 'border-slate-200 bg-slate-100 text-slate-700',
        'blue' => 'border-blue-200 bg-blue-50 text-blue-700',
        'emerald' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'amber' => 'border-amber-200 bg-amber-50 text-amber-700',
        'rose' => 'border-rose-200 bg-rose-50 text-rose-700',
    ];

    $classes = $toneClasses[$tone] ?? $toneClasses['slate'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $slot }}
</span>
