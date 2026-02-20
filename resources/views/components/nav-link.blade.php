@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center px-3 py-3 my-3 border border-gray-300 rounded-md text-base font-semibold text-green-900 dark:text-gray-100 shadow-sm'
    : 'inline-flex items-center px-3 py-3 my-3 text-base font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
