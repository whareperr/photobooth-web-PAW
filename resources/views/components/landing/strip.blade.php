
@props(['frame'])

@php
    $frameImage = strtolower(str_replace(' ', '-', $frame['name']));
@endphp

<div {{ $attributes->class(['lp-strip']) }}
     aria-label="{{ $frame['name'] }} photo strip">
    <img
        class="lp-strip-image"
        src="{{ asset('images/frames/' . $frameImage . '.png') }}"
        alt="{{ $frame['name'] }} photo strip"
        draggable="false"
    >
</div>
