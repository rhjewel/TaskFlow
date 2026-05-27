@props(['priority'])

@php
    $classes = [
        'low' => 'bg-gray-100 text-gray-700',
        'medium' => 'bg-blue-100 text-blue-700',
        'high' => 'bg-orange-100 text-orange-700',
        'urgent' => 'bg-red-100 text-red-700',
    ][$priority] ?? 'bg-gray-100 text-gray-700';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {$classes}"]) }}>
    {{ str($priority)->title() }}
</span>
