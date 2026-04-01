@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' => 'border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 focus:ring-2 rounded-xl shadow-sm py-3 px-4 transition-all duration-200 bg-white'
]) !!}>
