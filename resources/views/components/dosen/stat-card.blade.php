@props([
    'label',
    'value',
    'description' => null,
    'tone' => 'slate',
])

@php
    $toneStyles = [
        'slate' => [
            'icon' => 'bg-slate-100 text-slate-700',
            'value' => 'text-slate-900',
        ],
        'blue' => [
            'icon' => 'bg-blue-50 text-blue-600',
            'value' => 'text-slate-900',
        ],
        'emerald' => [
            'icon' => 'bg-emerald-50 text-emerald-600',
            'value' => 'text-slate-900',
        ],
        'amber' => [
            'icon' => 'bg-amber-50 text-amber-600',
            'value' => 'text-amber-600',
        ],
    ];

    $style = $toneStyles[$tone] ?? $toneStyles['slate'];
@endphp

<article {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-shadow hover:shadow-sm']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
            <p @class(['mt-2 text-3xl font-bold tracking-tight', $style['value']])>
                {{ $value }}
            </p>
        </div>

        @isset($icon)
            <div @class(['flex h-11 w-11 shrink-0 items-center justify-center rounded-xl', $style['icon']])>
                {{ $icon }}
            </div>
        @endisset
    </div>

    @if ($description)
        <p class="mt-3 text-xs text-slate-500">{{ $description }}</p>
    @endif
</article>
