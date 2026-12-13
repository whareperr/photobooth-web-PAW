@props(['frame'])

@php
    $frameImage = strtolower(str_replace(' ', '-', $frame['name']));
@endphp

<div {{ $attributes->class(['lp-strip']) }}
     aria-label="{{ $frame['name'] }} photo strip">
    {{-- foto contoh (hiasan), ada di belakang frame --}}
    @foreach ([1, 2, 3] as $i)
        <img class="lp-strip-photo" src="{{ asset('images/samples/foto-' . $i . '.svg') }}" alt="" draggable="false">
    @endforeach
    <img
        class="lp-strip-image"
        src="{{ asset('images/frames/' . $frameImage . '.png') }}"
        alt="{{ $frame['name'] }} photo strip"
        draggable="false"
    >
</div>
