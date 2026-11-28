<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'CargoTrace') }} — Sistem Pelacakan Kargo Lintas Negara</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 bg-white/85 backdrop-blur-lg border-b border-slate-200/80">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-3.5">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <x-application-logo class="h-9 w-9" />
                <div>
                    <span class="text-lg font-extrabold tracking-tight text-slate-900 block leading-none">CargoTrace</span>
                    <span class="text-[10px] font-semibold uppercase tracking-widest text-indigo-600">Logistics Platform</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#simulasi" class="hover:text-indigo-600 transition">Simulasi Lacak</a>
                <a href="#fitur" class="hover:text-indigo-600 transition">Fitur Sistem</a>
                <a href="#peran" class="hover:text-indigo-600 transition">Akses Peran</a>
            </div>

            <nav class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 font-semibold text-slate-700 hover:text-indigo-600 transition">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white shadow-md shadow-indigo-600/20 hover:bg-indigo-500 transition">
                            Daftar Gratis
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <main>
        {{-- HERO SECTION DENGAN GAMBAR KARGO NYATA --}}
        <section class="relative overflow-hidden bg-slate-900 pt-16 pb-24 lg:pt-24 lg:pb-32 text-white">
            {{-- Background Grid & Glow --}}
            <div class="absolute inset-0 bg-[radial-gradient(#334155_1px,transparent_1px)] [background-size:24px_24px] opacity-30"></div>
            <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-indigo-600/30 blur-3xl"></div>
            <div class="absolute bottom-0 left-10 h-80 w-80 rounded-full bg-sky-500/20 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-6">
                <div class="grid items-center gap-12 lg:grid-cols-12">
                    
                    {{-- Kolom Teks Kiri --}}
                    <div class="lg:col-span-6 space-y-6">
                        <div class="inline-flex items-center gap-2 rounded-full bg-indigo-500/15 px-3.5 py-1.5 text-xs font-semibold text-indigo-300 ring-1 ring-indigo-400/30">
                            <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                            Real-Time International Freight Tracking
                        </div>

                        <h1 class="text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-[3.25rem]">
                            Pantau pengiriman lintas negara <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-sky-400">tanpa titik buta.</span>
                        </h1>

                        <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl">
                            CargoTrace menghubungkan customer, operator logistik, dan administrator dalam satu platform untuk melacak kontainer, memprediksi ETA, dan menangani kendala bea cukai lebih cepat.
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500 transition">
                                    Masuk ke Dashboard
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500 transition">
                                    Mulai Kirim Barang
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </a>
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-6 py-3.5 text-sm font-semibold text-white ring-1 ring-white/20 hover:bg-white/15 transition">
                                    Masuk Akun
                                </a>
                            @endauth
                        </div>

                        {{-- Statistik Mini --}}
                        <div class="grid grid-cols-3 gap-6 border-t border-slate-800 pt-6">
                            <div>
                                <p class="text-2xl font-extrabold text-white">140+</p>
                                <p class="text-xs text-slate-400">Pelabuhan Terhubung</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-sky-400">99.2%</p>
                                <p class="text-xs text-slate-400">Akurasi Prediksi ETA</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-emerald-400">&lt; 5 mnt</p>
                                <p class="text-xs text-slate-400">Deteksi Delay Dini</p>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Visual Kanan: Foto Kapal Kargo + Kartu Floating --}}
                    <div class="lg:col-span-6 relative">
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl ring-1 ring-white/15">
                            <img src="https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=1200&q=85"
                                 alt="Kapal Kontainer Kargo Internasional"
                                 class="w-full h-[420px] object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                            
                            {{-- Info Kapal di Bagian Bawah Gambar --}}
                            <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between rounded-xl bg-slate-900/90 backdrop-blur-md p-4 ring-1 ring-white/15">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-500/20 text-emerald-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </span>
                                    <div>
                                        <p class="text-xs text-slate-400">Vessel: MV Pacific Horizon</p>
                                        <p class="text-sm font-bold text-white">Bea Cukai Tanjung Priok — Lolos Inspeksi</p>
                                    </div>
                                </div>
                                <span class="hidden sm:inline-block rounded-lg bg-emerald-500/20 px-2.5 py-1 text-xs font-semibold text-emerald-300">
                                    On Schedule
                                </span>
                            </div>
                        </div>

                        {{-- Floating Card Kanan Atas (Cuaca & Rute) --}}
                        <div class="hidden sm:flex items-center gap-3 absolute -top-5 -right-5 rounded-xl bg-white p-3.5 text-slate-900 shadow-xl ring-1 ring-slate-200">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold uppercase text-slate-400">Cuaca Selat Malaka</p>
                                <p class="text-xs font-bold text-slate-800">Cerah • Gelombang 0.8m</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- WIDGET SIMULASI PELACAKAN INTERAKTIF (Biar terasa seperti web aplikasi sungguhan) --}}
        <section id="simulasi" class="mx-auto max-w-5xl px-6 -mt-12 relative z-20"
                 x-data="{
                    selected: 'CN-ID',
                    shipments: {
                        'CN-ID': {
                            code: 'CG-2026-8821',
                            route: 'Shanghai, China → Jakarta, Indonesia',
                            status: 'In Transit (Laut)',
                            badgeColor: 'bg-sky-100 text-sky-700',
                            eta: '30 Nov 2026, 14:00 WIB',
                            progress: '72%',
                            steps: [
                                { time: '24 Nov, 09:15', title: 'Kontainer dimuat ke kapal MV Nusantara', loc: 'Yangshan Deepwater Port, CN', done: true },
                                { time: '27 Nov, 18:40', title: 'Transit & Pemeriksaan Dokumen Manifest', loc: 'Port of Singapore, SG', done: true },
                                { time: 'Saat Ini', title: 'Menuju Pelabuhan Tanjung Priok', loc: 'Laut Jawa (Kecepatan 18 Knot)', done: false }
                            ]
                        },
                        'JP-SG': {
                            code: 'CG-2026-9044',
                            route: 'Tokyo, Japan → Surabaya, Indonesia',
                            status: 'Exception: Delay Cuaca',
                            badgeColor: 'bg-amber-100 text-amber-700',
                            eta: '03 Des 2026 (+6 Jam)',
                            progress: '45%',
                            steps: [
                                { time: '26 Nov, 11:00', title: 'Berangkat dari Terminal Oi', loc: 'Port of Tokyo, JP', done: true },
                                { time: '28 Nov, 08:20', title: 'Penyesuaian Rute (Gelombang Tinggi)', loc: 'Laut Filipina', done: true },
                                { time: 'Estimasi', title: 'Sandar di Terminal Teluk Lamong', loc: 'Surabaya, ID', done: false }
                            ]
                        }
                    }
                 }">
            <div class="rounded-2xl bg-white p-6 sm:p-8 shadow-xl shadow-slate-200/70 ring-1 ring-slate-200">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Simulasi Live Tracking Shipment</h2>
                        <p class="text-xs text-slate-500">Pilih sampel pengiriman di bawah untuk melihat bagaimana CargoTrace menampilkan timeline & ETA.</p>
                    </div>
                    <div class="flex gap-2">
                        <button @click="selected = 'CN-ID'"
                                :class="selected === 'CN-ID' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="rounded-lg px-3.5 py-2 text-xs font-semibold transition">
                            #CG-2026-8821 (Normal)
                        </button>
                        <button @click="selected = 'JP-SG'"
                                :class="selected === 'JP-SG' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="rounded-lg px-3.5 py-2 text-xs font-semibold transition">
                            #CG-2026-9044 (Delay)
                        </button>
                    </div>
                </div>

                {{-- Detail Shipment Terpilih --}}
                <div class="mt-6 grid gap-6 md:grid-cols-12 items-start">
                    <div class="md:col-span-5 rounded-xl bg-slate-50 p-5 ring-1 ring-slate-200/70 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-sm font-bold text-indigo-600" x-text="shipments[selected].code"></span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                  :class="shipments[selected].badgeColor"
                                  x-text="shipments[selected].status"></span>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Rute Pengiriman</p>
                            <p class="text-sm font-bold text-slate-800" x-text="shipments[selected].route"></p>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-500">Progres Perjalanan</span>
                                <span class="font-bold text-slate-800" x-text="shipments[selected].progress"></span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-slate-200 overflow-hidden">
                                <div class="h-full bg-indigo-600 rounded-full transition-all duration-500"
                                     :style="'width: ' + shipments[selected].progress"></div>
                            </div>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70">
                            <p class="text-xs text-slate-400">Estimasi Tiba (ETA)</p>
                            <p class="text-sm font-bold text-slate-900" x-text="shipments[selected].eta"></p>
                        </div>
                    </div>

                    {{-- Timeline Step --}}
                    <div class="md:col-span-7 space-y-4 pl-2">
                        <template x-for="(step, idx) in shipments[selected].steps" :key="idx">
                            <div class="relative flex gap-4">
                                <div class="flex flex-col items-center">
                                    <span :class="step.done ? 'bg-indigo-600 ring-indigo-100' : 'bg-amber-500 ring-amber-100 animate-pulse'"
                                          class="h-3.5 w-3.5 rounded-full ring-4 mt-1"></span>
                                    <div x-show="idx < 2" class="w-0.5 flex-1 bg-slate-200 my-1"></div>
                                </div>
                                <div class="pb-3">
                                    <span class="text-[11px] font-semibold text-slate-400" x-text="step.time"></span>
                                    <p class="text-sm font-bold text-slate-800" x-text="step.title"></p>
                                    <p class="text-xs text-slate-500" x-text="step.loc"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- FITUR UNGGULAN DENGAN IKON VISUAL --}}
        <section id="fitur" class="mx-auto max-w-7xl px-6 py-20">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Kapabilitas Platform</span>
                <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Dirancang untuk akurasi logistik</h2>
                <p class="mt-3 text-sm text-slate-600">Semua pencatatan status, perhitungan keterlambatan, dan laporan kinerja terintegrasi otomatis.</p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $features = [
                        [
                            'title' => 'Timeline Pelacakan Immutable',
                            'text' => 'Setiap perubahan status dan titik lokasi tercatat berurutan dengan timestamp dan tidak bisa ditimpa sembarangan.',
                            'color' => 'bg-indigo-50 text-indigo-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                        ],
                        [
                            'title' => 'Kalkulasi ETA & Delay Otomatis',
                            'text' => 'Keterlambatan dihitung berdasarkan aturan SLA yang transparan, lengkap dengan alasan dan selisih waktu.',
                            'color' => 'bg-sky-50 text-sky-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>'
                        ],
                        [
                            'title' => 'Exception Management',
                            'text' => 'Gangguan seperti penahanan bea cukai atau cuaca buruk dicatat sebagai tiket insiden dan dipantau hingga tuntas.',
                            'color' => 'bg-amber-50 text-amber-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>'
                        ],
                        [
                            'title' => 'Peta Rute & Cuaca Maritim',
                            'text' => 'Visualisasi jalur pelayaran atau penerbangan beserta posisi terakhir shipment dan kondisi cuaca pelabuhan.',
                            'color' => 'bg-emerald-50 text-emerald-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>'
                        ],
                        [
                            'title' => 'Laporan KPI & Ekspor CSV',
                            'text' => 'Evaluasi ketepatan waktu pengiriman (On-Time Delivery) bulanan dan unduh data mentah untuk audit.',
                            'color' => 'bg-purple-50 text-purple-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'
                        ],
                        [
                            'title' => 'Notifikasi Real-Time',
                            'text' => 'Customer dan tim operasional langsung menerima peringatan saat barang tiba di pelabuhan atau terjadi kendala.',
                            'color' => 'bg-rose-50 text-rose-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>'
                        ],
                    ];
                @endphp

                @foreach ($features as $f)
                    <div class="group rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 hover:shadow-md hover:ring-indigo-200 transition">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl {{ $f['color'] }}">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $f['icon'] !!}
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-indigo-600 transition">{{ $f['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $f['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- TIGA PERAN DENGAN FOTO ILUSTRASI NYATA --}}
        <section id="peran" class="bg-white py-20 border-t border-slate-200/80">
            <div class="mx-auto max-w-7xl px-6">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Ekosistem Terpadu</span>
                    <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Satu sistem, tiga peran utama</h2>
                    <p class="mt-3 text-sm text-slate-600">Hak akses terpisah untuk menjaga keamanan data dan kelancaran operasional.</p>
                </div>

                <div class="grid gap-8 md:grid-cols-3">
                    @php
                        $roles = [
                            [
                                'role' => 'Customer',
                                'badge' => 'Pengirim & Penerima',
                                'text' => 'Memesan layanan pengiriman, mengunggah dokumen barang, dan memantau posisi kontainer secara mandiri.',
                                'img' => 'https://images.unsplash.com/photo-1556740758-90de374c12ad?auto=format&fit=crop&w=800&q=80'
                            ],
                            [
                                'role' => 'Logistics Operator',
                                'badge' => 'Tim Lapangan & Hub',
                                'text' => 'Memperbarui titik koordinat tracking, menyesuaikan jadwal ETA, dan menyelesaikan exception di pelabuhan.',
                                'img' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=800&q=80'
                            ],
                            [
                                'role' => 'Administrator',
                                'badge' => 'Manajemen & Audit',
                                'text' => 'Mengelola data master pelabuhan, hak akses pengguna, audit log sistem, dan memantau laporan KPI.',
                                'img' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80'
                            ],
                        ];
                    @endphp

                    @foreach ($roles as $r)
                        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-slate-50/50 shadow-sm hover:shadow-lg transition">
                            <div class="h-44 overflow-hidden relative">
                                <img src="{{ $r['img'] }}" alt="{{ $r['role'] }}" class="h-full w-full object-cover hover:scale-105 transition duration-500">
                                <span class="absolute top-3 left-3 rounded-lg bg-slate-900/80 backdrop-blur px-2.5 py-1 text-[11px] font-semibold text-white">
                                    {{ $r['badge'] }}
                                </span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-indigo-700">{{ $r['role'] }}</h3>
                                <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $r['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-slate-900 text-slate-400 py-10 border-t border-slate-800">
        <div class="mx-auto max-w-7xl px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2.5 text-white">
                <x-application-logo class="h-7 w-7" />
                <span class="font-bold tracking-tight">CargoTrace</span>
            </div>
            <p class="text-xs">&copy; {{ date('Y') }} CargoTrace International Logistics. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>