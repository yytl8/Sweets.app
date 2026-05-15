@props([
    'color' => 'blue',
    'href' => null,
    'type' => 'button'
])

@php
    $colors = [
        'blue' => 'bg-blue-500 hover:bg-blue-600 text-white',
        'green' => 'bg-green-500 hover:bg-green-600 text-white',
        'red' => 'bg-red-500 hover:bg-red-600 text-white',
        'gray' => 'bg-gray-500 hover:bg-gray-600 text-white',
    ];

    $btnClass = $colors[$color] ?? 'bg-blue-500 hover:bg-blue-600 text-white';
@endphp

@if ($href)
    <a href="{{ $href }}"
       {{ $attributes->merge([
           'class' => "inline-block px-5 py-2 rounded-lg shadow text-sm font-medium transition $btnClass"
       ]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}"
        {{ $attributes->merge([
            'class' => "px-5 py-2 rounded-lg shadow text-sm font-medium transition $btnClass"
        ]) }}>
        {{ $slot }}
    </button>
@endif
