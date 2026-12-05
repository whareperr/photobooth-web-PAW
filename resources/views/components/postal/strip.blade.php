
@props([
    'blue' => false,
    'frame' => null,
])

@php
    $frameName = $frame ?? ($blue ? 'powder-blue' : 'chocolate');
@endphp

<div class="pc-strip pc-strip--{{ $frameName }}">
    <img
        class="pc-strip__image"
        src="{{ asset('images/frames/' . $frameName . '.png') }}"
        alt="{{ ucfirst(str_replace('-', ' ', $frameName)) }} photobooth frame"
        draggable="false"
    >
</div>
