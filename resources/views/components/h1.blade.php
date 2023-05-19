@props(['clases'])

@php
$classes = 'mb-4 text-4xl font-extrabold leading-none tracking-tight text-gray-900 md:text-5xl lg:text-6xl dark:text-white';
@endphp

<h1 {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</h1>
