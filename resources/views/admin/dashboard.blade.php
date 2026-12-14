@extends('layouts.admin')
@section('title', 'Dashboard')


@section('content')
@php
    $persen = fn ($n, $t) => $t > 0 ? round($n / $t * 100) : 0;
@endphp


<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat label="Total Penduduk"
        :value="number_format($total)"
        :note="$laki.' laki-laki · '.$perempuan.' perempuan'"
        color="bg-ochre" />


    {{-- <x-stat label="Usia Kerja (15–64)"
        :value="number_format($usiaKerja)"
        :note="$persen($usiaKerja, $total).'% dari penduduk'"
        color="bg-sage" /> --}}


    <x-stat label="E-Surat Pending"
        :value="$suratStatus['Pending'] ?? 0"
        note="Menunggu verifikasi" color="bg-clay/30" />


    <x-stat label="Aduan Diproses"
        :value="$aduanStatus['Proses'] ?? 0"
        note="Sedang ditindaklanjuti" color="bg-lake/30" />
</div>


<div class="mt-6 grid gap-4 md:grid-cols-2">
    <a href="{{ route('admin.surat.index') }}" class="card p-5">
        <h2 class="text-xl font-black">📑 Verifikasi E-Surat</h2>
        <p class="mt-2 text-sm">Periksa permohonan dan perbarui status.</p>
    </a>
    <a href="{{ route('admin.pengaduan.index') }}" class="card p-5">
        <h2 class="text-xl font-black">📢 Tindak Lanjut Aduan</h2>
        <p class="mt-2 text-sm">Baca aduan warga dan berikan respons.</p>
    </a>
</div>


<div class="mt-6 grid gap-4 lg:grid-cols-3">
    <div class="card p-5">
        <h3 class="text-lg font-black">Jenis Kelamin</h3>
        <div class="mt-4 flex h-8 overflow-hidden rounded-full">
            <div class="bg-moss text-white"
                 @style(['width' => $persen($laki, $total) . '%'])>
                {{ $persen($laki, $total) }}%
            </div>
            <div class="flex-1 bg-clay text-white">
                {{ $persen($perempuan, $total) }}%
            </div>
        </div>
        <p class="mt-3 text-sm">Laki-laki: {{ $laki }} · Perempuan: {{ $perempuan }}</p>
    </div>


    <div class="card p-5">
        <h3 class="text-lg font-black">Penduduk per Dusun</h3>
        @foreach ($perDusun as $nama => $jumlah)
            <x-bar :label="$nama" :value="$jumlah" :max="$perDusun->max()" />
        @endforeach
    </div>


    <div class="card p-5">
        <h3 class="text-lg font-black">Status Perkawinan</h3>
        @foreach ($perKawin as $nama => $jumlah)
            <x-bar :label="$nama" :value="$jumlah"
                   :max="$perKawin->max()" color="bg-clay" />
        @endforeach
    </div>
</div>
@endsection
