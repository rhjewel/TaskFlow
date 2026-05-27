@props(['status'])

@php
    $classes = [
        'pending' => 'bg-gray-100 text-gray-700',
        'in_progress' => 'bg-blue-100 text-blue-700',
        'completed' => 'bg-green-100 text-green-700',
        'cancelled' => 'bg-red-100 text-red-700',
        'active' => 'bg-green-100 text-green-700',
        'archived' => 'bg-gray-100 text-gray-700',
    ][$status] ?? 'bg-gray-100 text-gray-700';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {$classes}"]) }}>
    {{ str($status)->replace('_', ' ')->title() }}
</span>
