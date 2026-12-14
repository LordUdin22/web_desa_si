@if (session('success'))
<div class="mb-4 rounded-xl border-2 border-ink bg-sage px-4 py-3
font-bold shadow-hard-sm">✓ {{ session('success') }}</div>
@endif
@if ($errors->any())
<div class="mb-4 rounded-xl border-2 border-ink bg-clay/20 px-4 py-3
text-sm shadow-hard-sm">
<p class="font-extrabold">Periksa kembali isian Anda:</p>
<ul class="mt-1 list-disc pl-5">
@foreach ($errors->all() as $e)
<li>{{ $e }}</li>
@endforeach
</ul>
</div>
@endif
