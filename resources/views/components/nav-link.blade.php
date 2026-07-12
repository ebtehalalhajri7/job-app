@props(['active'])

@php
    $classes = ($active ?? false)
        ? 'inline-flex items-center px-1 py-2 text-white border-b-2 border-indigo-500 font-medium transition duration-200'
        : 'inline-flex items-center px-1 py-2 text-gray-400 border-b-2 border-transparent hover:text-white hover:border-gray-500 transition duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
