@extends('layouts.app')

@section('title', 'Login Admin Dapur — Dimas Ireng Catering')

@section('content')
<main x-data="{ showPassword: false }"
      class="relative min-h-screen flex items-center justify-center px-4 py-10 sm:py-14 overflow-hidden font-sans">

    <div class="fixed inset-0 -z-10">
        <img src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1600&q=80" alt="Latar Belakang Sajian Dimas Ireng" class="w-full h-full object-cover object-center scale-105">
        <div class="absolute inset-0 bg-[#191613]/85 backdrop-blur-[2px]"></div>
    </div>

    <div class="w-full max-w-4xl">
        <div class="mb-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-semibold text-white backdrop-blur-xs transition-colors">
                <span>←</span>
                <span>Kembali ke Halaman Utama</span>
            </a>
        </div>

        <section class="rounded-3xl bg-white shadow-2xl border border-cream-border overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- LEFT PANEL (5 Cols) -->
            <div class="lg:col-span-5 bg-cream border-b lg:border-b-0 lg:border-r border-cream-border p-7 sm:p-10 flex flex-col justify-between">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-cream-border text-[11px] font-semibold text-heritage-primary uppercase tracking-wider">
                        Portal Internal Dapur
                    </span>

                    <div class="flex items-center gap-3 mt-7">
                        <div class="w-11 h-11 rounded-2xl bg-gold-amber text-charcoal flex items-center justify-center font-serif font-bold text-base shadow-xs">
                            DI
                        </div>
                        <div>
                            <span class="font-serif font-bold text-lg text-charcoal block leading-none">Dimas Ireng</span>
                            <span class="font-sans text-[10px] font-semibold uppercase tracking-[0.14em] text-heritage-primary mt-1 block">Admin & Operasional</span>
                        </div>
                    </div>

                    <h1 class="font-serif text-2xl sm:text-[28px] font-bold text-charcoal leading-[1.2] tracking-[-0.015em] mt-6">
                        Panel Manajemen Dapur & Katalog
                    </h1>
                    <p class="font-sans text-xs sm:text-sm font-normal text-charcoal/75 mt-3 leading-relaxed">
                        Akses khusus pengelola Dimas Ireng Catering untuk memperbarui daftar menu, harga paket, serta moderasi ulasan pelanggan.
                    </p>
                </div>

                <div class="mt-8 pt-5 border-t border-cream-border font-sans text-xs text-charcoal/65">
                    <p class="font-semibold text-charcoal">Dapur Utama Malaka Sari</p>
                    <p class="mt-0.5">Kec. Duren Sawit, Jakarta Timur</p>
                </div>
            </div>

            <!-- RIGHT PANEL (7 Cols) -->
            <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
                <div>
                    <span class="font-sans text-xs font-semibold uppercase tracking-wider text-heritage-primary">Autentikasi Pengelola</span>
                    <h2 class="font-serif text-2xl font-bold text-charcoal tracking-[-0.01em] mt-1">Masuk ke Panel Admin</h2>
                    <p class="font-sans text-xs sm:text-sm font-normal text-charcoal/65 mt-1">Masukkan email dan kata sandi akun admin yang terdaftar.</p>
                </div>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('auth.login') }}" class="mt-6 space-y-4 font-sans">
                    @csrf
                    <div>
                        <label for="login_email" class="block text-xs font-semibold text-charcoal mb-1.5">Email Admin</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-charcoal/40 text-sm">@</span>
                            <input id="login_email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="admin@dimasireng.id"
                                   class="w-full h-12 pl-9 pr-4 rounded-xl bg-parchment border border-cream-border text-sm font-normal text-charcoal focus:outline-none focus:border-gold focus:bg-white transition-colors">
                        </div>
                    </div>

                    <div>
                        <label for="login_password" class="block text-xs font-semibold text-charcoal mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="login_password" name="password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password" placeholder="••••••••"
                                   class="w-full h-12 px-4 pr-14 rounded-xl bg-parchment border border-cream-border text-sm font-normal text-charcoal focus:outline-none focus:border-gold focus:bg-white transition-colors">
                            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-3.5 flex items-center text-charcoal/50 hover:text-charcoal text-xs font-medium">
                                <span x-text="showPassword ? 'Tutup' : 'Lihat'"></span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-cream-border text-gold-amber focus:ring-gold">
                            <span class="text-xs font-normal text-charcoal/80">Ingat sesi admin di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full h-12 rounded-xl bg-gold-amber hover:bg-gold text-charcoal text-xs sm:text-sm font-semibold uppercase tracking-wider flex items-center justify-center gap-2 shadow-xs transition-all active:scale-[0.98]">
                        <span>Masuk Panel Admin</span>
                        <span>→</span>
                    </button>
                </form>
            </div>

        </section>
    </div>
</main>
@endsection