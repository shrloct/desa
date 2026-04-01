@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1 bg-red-50 p-3 rounded-lg border border-red-200 mt-2']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-center gap-1">
                <span>⚠️</span> {{ $message }}
            </li>
        @endforeach
    </ul>
@endif
