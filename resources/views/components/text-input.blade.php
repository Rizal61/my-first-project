@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'glass-input block mt-1 w-full rounded-md shadow-sm']) !!}>
