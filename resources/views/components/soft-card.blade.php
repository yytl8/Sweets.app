@props(['icon' => 'fas fa-box', 'title' => 'العنوان', 'value' => '0', 'color' => 'blue'])

@php
    $bgColors = [
        'blue' => 'bg-blue-50',
        'green' => 'bg-green-50',
        'yellow' => 'bg-yellow-50',
        'teal' => 'bg-teal-50',
        'red' => 'bg-red-50',
        'purple' => 'bg-purple-50',
        'gray' => 'bg-gray-50',
    ];
    $iconBgColors = [
        'blue' => 'bg-blue-100 text-blue-600',
        'green' => 'bg-green-100 text-green-600',
        'yellow' => 'bg-yellow-100 text-yellow-600',
        'teal' => 'bg-teal-100 text-teal-600',
        'red' => 'bg-red-100 text-red-600',
        'purple' => 'bg-purple-100 text-purple-600',
        'gray' => 'bg-gray-100 text-gray-600',
    ];

    $cardBg = $bgColors[$color] ?? 'bg-gray-50';
    $iconBg = $iconBgColors[$color] ?? 'bg-gray-100 text-gray-600';
@endphp

<div class="w-full md:w-64 border border-gray-200 rounded-xl p-5 flex items-center gap-4 transition transform hover:scale-105 hover:shadow-lg {{ $cardBg }}">
    <div class="w-12 h-12 flex items-center justify-center rounded-full {{ $iconBg }}">
        <i class="{{ $icon }} text-xl animate-pulse"></i>
    </div>
    <div class="text-right flex-1">
        <h4 class="text-sm text-gray-600">{{ $title }}</h4>
        <p class="text-lg font-bold text-gray-900">{{ $value }}</p>
    </div>
</div>
