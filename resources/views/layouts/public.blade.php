<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Desa Digital')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream text-ink">
  <header class="border-b-2 border-ink bg-paper p-4">
    <div class="mx-auto flex max-w-6xl items-center
                justify-between">
      <a href="{{ route('home') }}"
         class="text-xl font-black">
        🌾 Desa Digital
      </a>
      <nav class="flex items-center gap-3 text-sm font-bold">
        @auth
          <a href="{{ route('akun') }}">Akun Saya</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-light">Keluar</button>
          </form>
        @else
          <a href="{{ route('login') }}">Masuk</a>
          <a href="{{ route('register') }}"
             class="btn-primary">Daftar</a>
        @endauth
      </nav>
    </div>
  </header>
  <main class="mx-auto max-w-6xl px-4 py-8">
    @include('partials.flash')
    @yield('content')
  </main>
</body>
</html>