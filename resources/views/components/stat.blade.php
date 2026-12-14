@props([
  'label',
  'value',
  'note' => null,
  'color' => 'bg-white',
])
 
<div class="card {{ $color }} p-5">
  <p class="text-sm font-bold text-ink/70">
    {{ $label }}
  </p>
 
  <h2 class="mt-2 text-3xl font-black text-ink">
    {{ $value }}
  </h2>
 
  @if ($note)
    <p class="mt-2 text-xs font-semibold text-ink/70">
      {{ $note }}
    </p>
  @endif
</div>
