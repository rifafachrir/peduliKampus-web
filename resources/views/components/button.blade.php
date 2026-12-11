@props(['href' => null])

@php
        $classes = 'flex min-h-11 md:min-h-10 w-full items-center justify-center rounded bg-[#014529] px-4 py-2 text-center text-sm font-semibold text-white';
@endphp

@if ($href)
    <a href="{{ $href }}" class="{{ $classes }} hover:bg-[#075737]">{{ $slot }}</a>

@else
    <button type="button" disabled class="{{ $classes }}">{{ $slot }}</button>

@endif