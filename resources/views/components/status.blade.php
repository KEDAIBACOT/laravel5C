@props(['value'])
<span {{ $attributes->class('badge text-bg-'.\App\Support\Format::color($value)) }}>{{ \App\Support\Format::label($value) }}</span>
