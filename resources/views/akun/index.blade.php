@extends('layouts.public')
@section('title', 'Akun Saya')


@section('content')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-4xl font-black">
            Halo, {{ auth()->user()->name }} 👋
        </h1>
        <p class="text-ink/70">
            Pantau permohonan surat dan aduan Anda di sini.
        </p>
    </div>
    <div class="flex gap-2">
        {{-- <a href="{{ route('surat.public') }}" class="btn-primary">
            + Ajukan Surat
        </a>
        <a href="{{ route('pengaduan.public') }}" class="btn-light">
            + Aduan
        </a> --}}
    </div>
</div>


<div class="mt-8 grid gap-6 lg:grid-cols-2">
    <section class="card p-5">
        <h2 class="text-xl font-black">📑 Permohonan Surat</h2>
        <div class="mt-4 space-y-3">
            @forelse ($surats as $s)
                <div class="rounded-xl border-2 border-ink bg-white p-3">
                    <div class="flex justify-between gap-2">
                        <span class="font-mono text-xs font-bold">
                            {{ $s->nomor_tiket }}
                        </span>
                        <x-badge :status="$s->status" />
                    </div>
                    <p class="mt-1 font-extrabold">{{ $s->label_jenis }}</p>
                    <p class="text-sm text-ink/70">{{ $s->keperluan }}</p>
                </div>
            @empty
                <p class="text-sm text-ink/60">Belum ada permohonan surat.</p>
            @endforelse
        </div>
    </section>


    <section class="card p-5">
        <h2 class="text-xl font-black">📢 Riwayat Aduan</h2>
        <div class="mt-4 space-y-3">
            @forelse ($pengaduans as $a)
                <div class="rounded-xl border-2 border-ink bg-white p-3">
                    <div class="flex justify-between gap-2">
                        <span class="font-mono text-xs font-bold">
                            {{ $a->kode_pengaduan }}
                        </span>
                        <x-badge :status="$a->status" />
                    </div>
                    <p class="mt-1 font-extrabold">{{ $a->judul }}</p>
                    <p class="text-sm text-ink/70">{{ $a->isi }}</p>
                </div>
            @empty
                <p class="text-sm text-ink/60">Belum ada aduan.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
