@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-gray-700 text-sm']) }}>
    {{ $value ?? $slot }}
</label>
