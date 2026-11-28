<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CargoTrace') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-slate-50">
<div class="min-h-screen lg:grid lg:grid-cols-12">

    {{-- Panel Kiri: Visual Foto Logistik + Live Status Card (7 kolom) --}}
    <aside class="relative hidden lg:flex lg:col-span-7 flex-col justify-between overflow-hidden bg-slate-900 p-12 text-white">
        {{-- Gambar Background Pelabuhan Kontainer --}}
        <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80"
             alt="Cargo Container Port"
             class="absolute inset-0 h-full w-full object-cover opacity-35 mix-blend-luminosity scale-105 transition-transform duration-1000">
        
        {{-- Overlay Gradasi Gelap agar teks tajam --}}
        <div class="absolute inset-0 bg-gradient-to-tr from-slate-950 via-slate-900/90 to-indigo-950/70"></div>

        {{-- Header Logo --}}
        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <x-application-logo class="h-10 w-10 shadow-lg" />
                <div>
                    <span class="text-xl font-extrabold tracking-tight block leading-none">CargoTrace</span>
                    <span class="text-[11px] font-medium text-sky-400 tracking-widest uppercase">Global Logistics OS</span>
                </div>
            </a>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-md px-3.5 py-1.5 text-xs font-medium text-emerald-300 ring-1 ring-white/15">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-ping"></span>
                Sistem Pelacakan Aktif
            </span>
        </div>

        {{-- Konten Tengah + Kartu Preview Pengiriman Nyata --}}
        <div class="relative z-10 my-auto max-w-xl space-y-8">
            <div>
                <h2 class="text-4xl font-extrabold leading-tight tracking-tight">
                    Kendali penuh atas setiap kontainer lintas negara.
                </h2>
                <p class="mt-3 text-base text-slate-300 leading-relaxed">
                    Pantau pergerakan kapal, status bea cukai, dan prediksi keterlambatan dalam satu dashboard terintegrasi.
                </p>
            </div>

            {{-- Mockup Kartu Tracking Nyata (Glassmorphism) --}}
            <div class="rounded-2xl bg-white/10 backdrop-blur-md p-5 ring-1 ring-white/20 shadow-2xl">
                <div class="flex items-center justify-between border-b border-white/10 pb-3.5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500/30 text-indigo-300 ring-1 ring-indigo-400/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Nomor Resi / Container ID</p>
                            <p class="font-mono text-sm font-bold text-white">TRK-8849-IDJKT</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-sky-500/20 px-3 py-1 text-xs font-semibold text-sky-300 ring-1 ring-sky-400/30">
                        In Transit • Laut
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-3 items-center gap-2 text-xs">
                    <div>
                        <p class="text-slate-400">Asal</p>
                        <p class="font-semibold text-white text-sm">Shanghai (CN)</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="text-[10px] text-sky-300 mb-1">ETA: 2 Hari Lagi</span>
                        <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden">
                            <div class="w-3/4 h-full bg-gradient-to-r from-indigo-500 to-sky-400 rounded-full"></div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-slate-400">Tujuan</p>
                        <p class="font-semibold text-white text-sm">Jakarta (ID)</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer Panel Kiri --}}
        <div class="relative z-10 flex items-center justify-between text-xs text-slate-400 border-t border-white/10 pt-4">
            <span>&copy; {{ date('Y') }} CargoTrace Logistics System</span>
            <div class="flex gap-4">
                <span>ISO 28000 Certified</span>
                <span>•</span>
                <span>24/7 Monitoring</span>
            </div>
        </div>
    </aside>

    {{-- Panel Kanan: Area Form Login / Register (5 kolom) --}}
    <main class="lg:col-span-5 flex min-h-screen items-center justify-center bg-slate-50 px-6 py-12 relative">
        {{-- Aksen pola titik halus di background --}}
        <div class="absolute inset-0 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:20px_20px] opacity-40 pointer-events-none"></div>

        <div class="relative z-10 w-full max-w-md">
            {{-- Logo versi Mobile --}}
            <div class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                <x-application-logo class="h-10 w-10" />
                <span class="text-2xl font-extrabold tracking-tight text-slate-900">CargoTrace</span>
            </div>

            <div class="rounded-2xl bg-white p-8 sm:p-10 shadow-xl shadow-slate-200/60 ring-1 ring-slate-200/80">
                {{ $slot }}
            </div>
        </div>
    </main>
</div>
</body>
</html>