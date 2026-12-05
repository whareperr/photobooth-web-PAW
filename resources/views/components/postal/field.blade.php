@props(['name', 'label', 'type' => 'text', 'placeholder' => '', 'hint' => null])
<div class="pc-field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        placeholder="{{ $placeholder }}"
        @if ($type !== 'password') value="{{ old($name) }}" @endif
        {{ $attributes->class(['is-invalid' => $errors->has($name)]) }}
        required
    >
    @error($name)
        <p class="pc-error" role="alert">{{ $message }}</p>
    @else
        @if ($hint)
            <small>{{ $hint }}</small>
        @endif
    @enderror
</div>
