@extends('layouts.public')
@section('title', 'Daftar Warga')
 
@section('content')
<form method="POST" action="{{ route('register') }}"
      class="card mx-auto max-w-xl space-y-4 p-6 md:p-8">
  @csrf
  <div>
    <h1 class="text-3xl font-black">Daftar Akun Warga</h1>
  </div>
  <div>
    <label class="label">Nama lengkap</label>
    <input name="name" value="{{ old('name') }}"
           class="input" required>
  </div>
  <div>
    <label class="label">Email</label>
    <input type="email" name="email"
           value="{{ old('email') }}" class="input" required>
  </div>
  <div>
   <label class="label">No. HP (opsional)</label>
   <input name="phone" value="{{ old('phone') }}" class="input">
</div>

  <div>
    <label class="label">NIK (16 digit)</label>
    <input name="nik" maxlength="16" inputmode="numeric"
           value="{{ old('nik') }}" class="input" required>
  </div>
  <div class="grid gap-4 sm:grid-cols-2">
    <div>
      <label class="label">Password (min. 8)</label>
      <input type="password" name="password"
             class="input" required>
    </div>
    <div>
      <label class="label">Ulangi password</label>
      <input type="password" name="password_confirmation"
             class="input" required>
    </div>
  </div>
  <button type="submit" class="btn-primary w-full">
    Buat Akun
  </button>
</form>
<div class="card mx-auto mt-4 max-w-xl p-5 text-center">
    <p class="mb-3 text-sm">Atau daftar menggunakan akun Google</p>
    <a href="{{ route('login.google') }}"
       class="btn-light block w-full">G • Daftar dengan Google</a>
    <p class="mt-4 text-sm">
       Sudah punya akun? <a href="{{ route('login') }}"
       class="font-extrabold underline">Masuk</a>
    </p>
</div>
@endsection 
