@props([
    'label',
    'value',
    'max' => 100,
    'color' => 'bg-moss',
])

@php
    $persentase = $max > 0
        ? min(100, ($value / $max) * 100)
        : 0;
@endphp

<div class="mb-4">
    <div class="mb-1 flex justify-between text-sm">
        <span class="font-semibold">{{ $label }}</span>
        <span class="font-bold">{{ $value }}</span>
    </div>

    <div class="h-3 overflow-hidden rounded-full bg-gray-200">
        <div
            class="{{ $color }} h-full rounded-full"
            @style(['width: ' . $persentase . '%'])
        ></div>
    </div>
</div>
