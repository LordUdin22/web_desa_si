<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>@yield('title', 'Dashboard') | Panel Desa</title>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream">
  <div class="flex min-h-screen">
    <aside class="w-64 bg-moss-dark p-4 text-white">
      <h2 class="mb-6 text-xl font-black">🌾 Panel Desa</h2>
      <nav class="space-y-2">
        <a class="block rounded-lg p-2"
           href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="block rounded-lg p-2"
           href="{{ route('admin.penduduk.index') }}">
          Kependudukan</a>
         <a class="block rounded-lg p-2"
           href="{{ route('admin.surat.index') }}">
          E-Surat</a>
         <a class="block rounded-lg p-2"
           href="{{ route('admin.berita.index') }}">
          Aduan Warga</a>
        @hasrole('admin')
@endhasrole
      </nav>
      <div class="mt-8 border-t border-white/30 pt-4">
        <p class="font-bold">{{ auth()->user()->name }}</p>
        <p class="text-sm">
          {{ auth()->user()->getRoleNames()->first() }}</p>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn-clay mt-3 w-full">Keluar</button>
        </form>
      </div>
    </aside>
    <div class="min-w-0 flex-1">
      <header class="border-b bg-white p-4">
        <h1 class="text-2xl font-black">@yield('title', 'Dashboard')</h1>
      </header>
      <main class="p-5">
        @include('partials.flash')
        @yield('content')
      </main>
    </div>
  </div>
</body>
</html>
