@props(['active' => false, 'href' => '#'])

@php
    $classes = $active
        ? 'inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg text-indigo-700 bg-indigo-50 transition-colors duration-150'
        : 'inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg text-gray-600 hover:text-indigo-600 hover:bg-gray-50 transition-colors duration-150';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
