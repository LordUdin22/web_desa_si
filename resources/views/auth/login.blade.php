@extends('layouts.public')
@section('title', 'Masuk')
@section('content')
<div class="card mx-auto max-w-lg p-6 md:p-8">
  <h1 class="text-3xl font-black">Masuk</h1>
  @if ($errors->any())
    <div class="mt-4 rounded-xl bg-red-100 p-3">
      @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
  @endif
  <form method="POST" action="{{ route('login') }}"
        class="mt-5 space-y-4">
    @csrf
    <div>
      <label class="label">Email</label>
      <input type="email" name="email"
             value="{{ old('email') }}" class="input"
             required autofocus>
    </div>
    <div>
      <label class="label">Password</label>
      <input type="password" name="password"
             class="input" required>
    </div>
    <label class="flex items-center gap-2 text-sm">
      <input type="checkbox" name="remember"
             class="h-4 w-4 accent-moss">
      Ingat saya
    </label>
    <button type="submit" class="btn-primary w-full">
      Masuk
    </button>
  </form>
 
  <a href="{{ route('login.google') }}"
     class="btn-light block w-full text-center">
    <span class="font-black text-clay">G</span>
    Masuk dengan Google
  </a>
  <p class="mt-5 text-center text-sm">
      Belum punya akun?
      <a href="{{ route('register') }}"
         class="font-extrabold underline">Daftar sebagai warga</a>
  </p>
</div>
@endsection
