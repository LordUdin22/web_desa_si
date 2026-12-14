@props(['status'])
 
@php
  $warna = match (strtolower($status)) {
    'pending' => 'bg-yellow-100 text-yellow-800',
    'diproses', 'proses' => 'bg-blue-100 text-blue-800',
    'selesai', 'disetujui' => 'bg-green-100 text-green-800',
    'ditolak' => 'bg-red-100 text-red-800',
    default => 'bg-gray-100 text-gray-800',
  };
@endphp
 
<span {{ $attributes->merge([
  'class' => 'rounded-full px-3 py-1 text-xs font-bold ' . $warna
]) }}>
  {{ ucfirst($status) }}
</span>
