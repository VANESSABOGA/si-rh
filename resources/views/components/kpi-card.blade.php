@props(['label', 'value', 'color' => 'indigo'])

@php
    $colors = [
        'indigo' => 'text-indigo-600 dark:text-indigo-400',
        'green'  => 'text-green-600 dark:text-green-400',
        'amber'  => 'text-amber-600 dark:text-amber-400',
        'red'    => 'text-red-600 dark:text-red-400',
    ];
    $colorClass = $colors[$color] ?? $colors['indigo'];
@endphp

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $label }}</p>
    <p class="mt-2 text-3xl font-semibold {{ $colorClass }}">{{ $value }}</p>
</div>
