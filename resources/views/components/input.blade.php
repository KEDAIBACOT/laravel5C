@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null])
@php($key = str_replace(['[', ']'], ['.', ''], $name))
<label for="{{ $name }}" class="form-label">{{ $label }}</label>
<input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" @if ($type !== 'password') value="{{ old($key, $value) }}" @endif {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($key)]) }}>
@error($key)<div class="invalid-feedback">{{ $message }}</div>@enderror
@if ($help)<div class="form-text">{{ $help }}</div>@endif
