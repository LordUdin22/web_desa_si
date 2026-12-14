<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#254936">


    <title>{{ config('desa.nama') }} | Portal Desa Digital</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="bg-cream text-ink antialiased">


    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 border-b-2 border-ink/10 bg-paper/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">


            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-moss text-2xl text-white">
                    🌾
                </div>


                <div>
                    <h1 class="text-lg font-black leading-tight">
                        {{ config('desa.nama') }}
                    </h1>
                    <p class="text-xs font-semibold text-ink/60">
                        Portal Desa Digital
                    </p>
                </div>
            </a>


            <nav class="hidden items-center gap-7 text-sm font-bold md:flex">
                <a href="#beranda" class="transition hover:text-moss">Beranda</a>
                <a href="#layanan" class="transition hover:text-moss">Layanan</a>
                <a href="#tentang" class="transition hover:text-moss">Tentang</a>
            </nav>


            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ auth()->user()->hasAnyRole(['admin', 'staff'])
                        ? route('admin.dashboard')
                        : route('akun') }}"
                       class="btn-primary">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden rounded-xl px-4 py-2 text-sm font-bold transition hover:bg-sage md:inline-block">
                        Masuk
                    </a>


                    <a href="{{ route('register') }}" class="btn-primary">
                        Daftar
                    </a>
                @endauth
            </div>


        </div>
    </header>


    {{-- HERO SECTION --}}
    <section id="beranda" class="relative overflow-hidden bg-moss-dark">


        <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-sage/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-ochre/10 blur-3xl"></div>


        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 md:grid-cols-2 md:py-28">


            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold text-sage">
                    <span class="h-2 w-2 rounded-full bg-ochre"></span>
                    PELAYANAN DESA DIGITAL
                </span>


                <h2 class="mt-7 text-4xl font-black leading-tight text-white md:text-6xl">
                    Pelayanan Desa
                    <span class="text-ochre">Lebih Mudah,</span>
                    Lebih Dekat.
                </h2>


                <p class="mt-6 max-w-xl text-base leading-relaxed text-white/75 md:text-lg">
                    Selamat datang di {{ config('desa.nama') }}.
                    Akses berbagai informasi dan layanan administrasi desa
                    secara lebih mudah, cepat, dan transparan melalui satu portal digital.
                </p>


                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-ochre px-6 py-3 font-black text-ink shadow-lg transition hover:-translate-y-1 hover:shadow-xl">
                        Mulai Layanan →
                    </a>


                    <a href="#layanan"
                       class="rounded-xl border border-white/40 px-6 py-3 font-bold text-white transition hover:bg-white/10">
                        Jelajahi Layanan
                    </a>
                </div>


                <div class="mt-10 flex flex-wrap gap-8 border-t border-white/20 pt-7">
                    <div>
                        <p class="text-2xl font-black text-white">24/7</p>
                        <p class="mt-1 text-xs text-white/60">Akses Portal</p>
                    </div>


                    <div>
                        <p class="text-2xl font-black text-white">Online</p>
                        <p class="mt-1 text-xs text-white/60">Pengajuan Layanan</p>
                    </div>


                    <div>
                        <p class="text-2xl font-black text-white">Mudah</p>
                        <p class="mt-1 text-xs text-white/60">Akses Informasi</p>
                    </div>
                </div>
            </div>


            {{-- HERO VISUAL --}}
            <div class="relative mx-auto w-full max-w-lg">


                <div class="absolute -right-5 -top-5 h-32 w-32 rounded-full bg-ochre/20 blur-2xl"></div>


                <div class="relative rounded-[2rem] border border-white/20 bg-white/10 p-5 shadow-2xl backdrop-blur">


                    <div class="rounded-2xl bg-paper p-5">


                        <div class="flex items-center justify-between border-b border-ink/10 pb-4">
                            <div>
                                <p class="text-xs font-bold text-ink/50">PORTAL LAYANAN</p>
                                <h3 class="mt-1 text-xl font-black">Desa Digital</h3>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sage text-2xl">
                                🏡
                            </div>
                        </div>


                        <div class="mt-5 rounded-2xl bg-sage/40 p-5">
                            <p class="text-sm font-bold text-moss">
                                Selamat Datang, Warga!
                            </p>
                            <p class="mt-2 text-2xl font-black">
                                Ada yang bisa kami bantu?
                            </p>
                            <p class="mt-2 text-sm text-ink/60">
                                Semua layanan desa kini lebih mudah diakses.
                            </p>
                        </div>


                        <div class="mt-5 grid grid-cols-2 gap-3">


                            <div class="rounded-xl border border-ink/10 bg-white p-4">
                                <div class="text-2xl">📄</div>
                                <p class="mt-3 text-sm font-black">E-Surat</p>
                                <p class="mt-1 text-xs text-ink/50">Pengajuan surat online</p>
                            </div>


                            <div class="rounded-xl border border-ink/10 bg-white p-4">
                                <div class="text-2xl">📢</div>
                                <p class="mt-3 text-sm font-black">Pengaduan</p>
                                <p class="mt-1 text-xs text-ink/50">Sampaikan aspirasi</p>
                            </div>


                            <div class="rounded-xl border border-ink/10 bg-white p-4">
                                <div class="text-2xl">📰</div>
                                <p class="mt-3 text-sm font-black">Berita Desa</p>
                                <p class="mt-1 text-xs text-ink/50">Informasi terkini</p>
                            </div>


                            <div class="rounded-xl border border-ink/10 bg-white p-4">
                                <div class="text-2xl">👥</div>
                                <p class="mt-3 text-sm font-black">Data Warga</p>
                                <p class="mt-1 text-xs text-ink/50">Informasi kependudukan</p>
                            </div>


                        </div>


                        <div class="mt-5 flex items-center gap-3 rounded-xl bg-moss p-4 text-white">
                            <div class="text-2xl">✓</div>
                            <div>
                                <p class="text-sm font-black">Layanan Lebih Praktis</p>
                                <p class="text-xs text-white/70">Dari mana saja dan kapan saja</p>
                            </div>
                        </div>


                    </div>
                </div>


                <div class="absolute -bottom-6 -left-5 rounded-2xl bg-ochre p-4 shadow-xl">
                    <p class="text-xs font-bold text-ink/70">LAYANAN PUBLIK</p>
                    <p class="mt-1 text-lg font-black text-ink">Lebih Transparan ✨</p>
                </div>


            </div>


        </div>
    </section>


    {{-- LAYANAN --}}
    <section id="layanan" class="bg-cream px-5 py-20">


        <div class="mx-auto max-w-7xl">


            <div class="mx-auto max-w-2xl text-center">
                <span class="text-xs font-black uppercase tracking-widest text-moss">
                    Layanan Kami
                </span>


                <h2 class="mt-3 text-3xl font-black md:text-4xl">
                    Semua Kebutuhan Desa dalam Satu Portal
                </h2>


                <p class="mt-4 leading-relaxed text-ink/60">
                    Manfaatkan berbagai fasilitas digital untuk mempermudah
                    kebutuhan administrasi dan komunikasi dengan pemerintah desa.
                </p>
            </div>


            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">


                <div class="card p-6 transition hover:-translate-y-2 hover:shadow-xl">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-sage text-3xl">
                        📄
                    </div>
                    <h3 class="mt-5 text-lg font-black">Layanan E-Surat</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink/60">
                        Ajukan surat keterangan secara online tanpa harus datang langsung ke kantor desa.
                    </p>
                </div>


                <div class="card p-6 transition hover:-translate-y-2 hover:shadow-xl">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-ochre/30 text-3xl">
                        📢
                    </div>
                    <h3 class="mt-5 text-lg font-black">Pengaduan Warga</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink/60">
                        Sampaikan aspirasi, keluhan, dan laporan untuk ditindaklanjuti oleh perangkat desa.
                    </p>
                </div>


                <div class="card p-6 transition hover:-translate-y-2 hover:shadow-xl">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-clay/20 text-3xl">
                        📰
                    </div>
                    <h3 class="mt-5 text-lg font-black">Informasi Desa</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink/60">
                        Dapatkan informasi kegiatan, pengumuman, dan berita terbaru dari desa.
                    </p>
                </div>


                <div class="card p-6 transition hover:-translate-y-2 hover:shadow-xl">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-lake/20 text-3xl">
                        👥
                    </div>
                    <h3 class="mt-5 text-lg font-black">Layanan Warga</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink/60">
                        Akses akun pribadi untuk melihat riwayat permohonan dan status pelayanan.
                    </p>
                </div>


            </div>


        </div>
    </section>


    {{-- TENTANG --}}
    <section id="tentang" class="bg-paper px-5 py-20">


        <div class="mx-auto grid max-w-7xl items-center gap-12 md:grid-cols-2">


            <div>
                <span class="text-xs font-black uppercase tracking-widest text-moss">
                    Tentang Portal
                </span>


                <h2 class="mt-3 text-3xl font-black leading-tight md:text-4xl">
                    Mewujudkan Pelayanan Desa yang Modern dan Terintegrasi
                </h2>


                <p class="mt-5 leading-relaxed text-ink/60">
                    Portal Desa Digital merupakan sarana informasi dan pelayanan
                    berbasis teknologi yang dirancang untuk mendekatkan pelayanan
                    pemerintah desa kepada masyarakat.
                </p>


                <p class="mt-4 leading-relaxed text-ink/60">
                    Melalui sistem ini, warga dapat mengakses layanan administrasi,
                    menyampaikan pengaduan, dan memperoleh informasi desa secara
                    lebih praktis.
                </p>


                <a href="{{ route('register') }}" class="btn-primary mt-7 inline-block">
                    Buat Akun Sekarang →
                </a>
            </div>


            <div class="grid grid-cols-2 gap-4">


                <div class="rounded-3xl bg-moss p-7 text-white">
                    <div class="text-4xl">🏡</div>
                    <h3 class="mt-5 text-lg font-black">Dekat dengan Warga</h3>
                    <p class="mt-2 text-sm text-white/70">
                        Mempermudah komunikasi antara warga dan pemerintah desa.
                    </p>
                </div>


                <div class="mt-10 rounded-3xl bg-ochre p-7 text-ink">
                    <div class="text-4xl">⚡</div>
                    <h3 class="mt-5 text-lg font-black">Lebih Efisien</h3>
                    <p class="mt-2 text-sm text-ink/70">
                        Proses pelayanan dapat dilakukan secara digital.
                    </p>
                </div>


                <div class="-mt-10 rounded-3xl bg-sage p-7 text-ink">
                    <div class="text-4xl">🔒</div>
                    <h3 class="mt-5 text-lg font-black">Akses Terarah</h3>
                    <p class="mt-2 text-sm text-ink/70">
                        Layanan disesuaikan dengan hak akses pengguna.
                    </p>
                </div>


                <div class="rounded-3xl bg-clay p-7 text-white">
                    <div class="text-4xl">📱</div>
                    <h3 class="mt-5 text-lg font-black">Mudah Diakses</h3>
                    <p class="mt-2 text-sm text-white/80">
                        Dapat digunakan melalui perangkat komputer maupun ponsel.
                    </p>
                </div>


            </div>


        </div>
    </section>


    {{-- CTA --}}
    <section class="bg-moss-dark px-5 py-16">
        <div class="mx-auto max-w-5xl rounded-3xl border border-white/15 bg-white/5 p-8 text-center md:p-12">


            <span class="text-4xl">🌾</span>


            <h2 class="mt-5 text-3xl font-black text-white md:text-4xl">
                Mari Manfaatkan Layanan Digital Desa
            </h2>


            <p class="mx-auto mt-4 max-w-2xl leading-relaxed text-white/70">
                Daftarkan akun Anda dan nikmati kemudahan mengakses
                berbagai layanan {{ config('desa.nama') }}.
            </p>


            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('register') }}"
                   class="rounded-xl bg-ochre px-7 py-3 font-black text-ink transition hover:-translate-y-1">
                    Daftar Akun Warga
                </a>


                <a href="{{ route('login') }}"
                   class="rounded-xl border border-white/40 px-7 py-3 font-bold text-white transition hover:bg-white/10">
                    Login
                </a>
            </div>


        </div>
    </section>


    {{-- FOOTER --}}
    <footer class="bg-ink px-5 py-10 text-white">


        <div class="mx-auto grid max-w-7xl gap-8 md:grid-cols-3">


            <div>
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sage text-2xl">
                        🌾
                    </div>


                    <div>
                        <h3 class="font-black">{{ config('desa.nama') }}</h3>
                        <p class="text-xs text-white/50">Portal Desa Digital</p>
                    </div>
                </div>


                <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/60">
                    Sistem informasi dan pelayanan digital untuk mendukung
                    pelayanan publik desa yang lebih mudah dan transparan.
                </p>
            </div>


            <div>
                <h3 class="font-black">Navigasi</h3>
                <div class="mt-4 space-y-2 text-sm text-white/60">
                    <p><a href="#beranda" class="hover:text-white">Beranda</a></p>
                    <p><a href="#layanan" class="hover:text-white">Layanan</a></p>
                    <p><a href="#tentang" class="hover:text-white">Tentang Portal</a></p>
                </div>
            </div>


            <div>
                <h3 class="font-black">Akses Pengguna</h3>
                <div class="mt-4 space-y-2 text-sm text-white/60">
                    <p><a href="{{ route('login') }}" class="hover:text-white">Login Pengguna</a></p>
                    <p><a href="{{ route('register') }}" class="hover:text-white">Registrasi Warga</a></p>
                </div>
            </div>


        </div>


        <div class="mx-auto mt-10 max-w-7xl border-t border-white/10 pt-6 text-center text-xs text-white/40">
            &copy; {{ date('Y') }} {{ config('desa.nama') }}.
            Portal Desa Digital. Seluruh hak cipta dilindungi.
        </div>


    </footer>


</body>
</html>
