@props(['grade', 'href' => null])

@php
    $value = $grade->grade;
    $tone = match (true) {
        $value === 'n'   => 'border-dashed border-slate-400 bg-slate-100 text-slate-600',
        (int) $value >= 8 => 'border-emerald-300 bg-emerald-50 text-emerald-800',
        (int) $value >= 5 => 'border-amber-300 bg-amber-50 text-amber-800',
        default          => 'border-rose-300 bg-rose-50 text-rose-700',
    };
    $title = ($value === 'n' ? 'Kavējums' : 'Atzīme ' . $value) . ' · ' . $grade->created_at->format('d.m.Y');
    $classes = "inline-flex h-8 min-w-8 items-center justify-center rounded border px-1.5 text-sm font-semibold tabular-nums {$tone}";
@endphp

@if ($href)
    <a href="{{ $href }}" title="{{ $title }}" class="{{ $classes }} transition hover:-translate-y-0.5 hover:shadow">{{ $value }}</a>
@else
    <span title="{{ $title }}" class="{{ $classes }}">{{ $value }}</span>
@endif
