<div>

    {{-- ===== HERO SECTION ===== --}}
    <section class="hero">
        {{-- Floating Orbs --}}
        <div class="hero__orb hero__orb-1"></div>
        <div class="hero__orb hero__orb-2"></div>
        <div class="hero__orb hero__orb-3"></div>

        <div class="container-app" style="position:relative; z-index:1;">
            {{-- Badge --}}
            <div class="hero__tag">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                Platform Service Laptop #1
            </div>

            {{-- Headline --}}
            <h1 class="hero__title">
                Laptop Bermasalah?<br>
                <span class="gradient-text">FIXIT Solusinya.</span>
            </h1>

            {{-- Subheadline --}}
            <p class="hero__subtitle">
                Kelola tiket perbaikan, lacak progres secara real-time, dan dapatkan
                layanan servis laptop profesional — semua dalam satu platform.
            </p>

            {{-- CTA Buttons --}}
            <div class="hero__actions">
                @guest
                    <a href="{{ route('login') }}" wire:navigate class="btn btn-primary btn-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        Mulai Sekarang
                    </a>
                    <a href="#fitur" class="btn btn-outline btn-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Pelajari Fitur
                    </a>
                @endguest

                @auth
                    @can('user')
                        <a href="{{ route('user.ticket.index') }}" wire:navigate class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            Lihat Tiket Saya
                        </a>
                        <a href="{{ route('user.asset.index') }}" wire:navigate class="btn btn-outline btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                            Aset Saya
                        </a>
                    @endcan

                    @can('admin')
                        <a href="{{ route('admin.admin.dashboard') }}" wire:navigate class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            Dashboard Admin
                        </a>
                        <a href="{{ route('admin.tiket.index') }}" wire:navigate class="btn btn-outline btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Manajemen Tiket
                        </a>
                    @endcan

                    @can('teknisi')
                        <a href="{{ route('technician.tiket.index') }}" wire:navigate class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            Tiket Aktif
                        </a>
                        <a href="{{ route('technician.tiket.history') }}" wire:navigate class="btn btn-outline btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            History Perbaikan
                        </a>
                    @endcan
                @endauth
            </div>
        </div>
    </section>

    {{-- ===== STATS BAR ===== --}}
    <section class="section-sm">
        <div class="container-app">
            <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:1rem;">

                <div class="card-stat animate-fade-in-up delay-100">
                    <div class="card-stat__icon card-stat__icon--brand">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <div>
                        <div class="card-stat__label">Total Tiket</div>
                        <div class="card-stat__value">{{ number_format($totalTiket) }}</div>
                    </div>
                </div>

                <div class="card-stat animate-fade-in-up delay-200">
                    <div class="card-stat__icon card-stat__icon--lime">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div>
                        <div class="card-stat__label">Selesai Diperbaiki</div>
                        <div class="card-stat__value">{{ number_format($tiketSelesai) }}</div>
                    </div>
                </div>

                <div class="card-stat animate-fade-in-up delay-300">
                    <div class="card-stat__icon card-stat__icon--coral">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </div>
                    <div>
                        <div class="card-stat__label">Aset Terdaftar</div>
                        <div class="card-stat__value">{{ number_format($totalAset) }}</div>
                    </div>
                </div>

                <div class="card-stat animate-fade-in-up delay-400">
                    <div class="card-stat__icon card-stat__icon--sky">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <div class="card-stat__label">Teknisi Aktif</div>
                        <div class="card-stat__value">{{ number_format($totalTeknisi) }}</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ===== FITUR UNGGULAN ===== --}}
    <section id="fitur" class="section">
        <div class="container-app">

            <div class="animate-fade-in-up" style="text-align:center; margin-bottom:3rem;">
                <span class="badge badge-brand badge-dot" style="margin-bottom:0.75rem;">Fitur Unggulan</span>
                <h2>Semua yang Kamu Butuhkan<br>untuk <span class="gradient-text">Servis Laptop</span></h2>
                <p style="color:var(--text-secondary); max-width:48ch; margin-inline:auto; margin-top:0.75rem;">
                    Platform lengkap untuk manajemen perbaikan laptop — dari pengajuan tiket hingga selesai.
                </p>
            </div>

            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1.5rem;">

                {{-- Card 1: Highlight Gradient Brand --}}
                <div class="card-gradient-brand animate-fade-in-up delay-100" style="padding:2rem;">
                    <div style="position:relative; z-index:1;">
                        <div style="width:3rem; height:3rem; border-radius:var(--radius-lg); background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; margin-bottom:1.25rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <h3 style="color:white; margin-bottom:0.5rem; font-size:1.25rem;">Ticketing System</h3>
                        <p style="color:rgba(255,255,255,0.85); font-size:0.95rem; line-height:1.6;">
                            Ajukan tiket perbaikan dengan mudah, lengkap dengan deskripsi kerusakan, foto, dan prioritas. Admin langsung menerima notifikasi.
                        </p>
                    </div>
                </div>

                {{-- Card 2: Glass --}}
                <div class="card-glass animate-fade-in-up delay-200" style="padding:2rem;">
                    <div style="width:3rem; height:3rem; border-radius:var(--radius-lg); background:rgba(142,245,0,0.12); display:flex; align-items:center; justify-content:center; margin-bottom:1.25rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#55a000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </div>
                    <h3 style="margin-bottom:0.5rem; font-size:1.25rem;">Manajemen Aset</h3>
                    <p style="color:var(--text-secondary); font-size:0.95rem; line-height:1.6;">
                        Daftarkan laptop dan perangkat kamu. Lacak riwayat perbaikan, garansi, dan status aset secara terpusat.
                    </p>
                </div>

                {{-- Card 3: Glass --}}
                <div class="card-glass animate-fade-in-up delay-300" style="padding:2rem;">
                    <div style="width:3rem; height:3rem; border-radius:var(--radius-lg); background:rgba(54,202,255,0.12); display:flex; align-items:center; justify-content:center; margin-bottom:1.25rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0089ca" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <h3 style="margin-bottom:0.5rem; font-size:1.25rem;">Tracking Real-Time</h3>
                    <p style="color:var(--text-secondary); font-size:0.95rem; line-height:1.6;">
                        Pantau progres perbaikan laptop dari awal hingga selesai. Status update langsung terlihat di dashboard kamu.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- ===== HOW IT WORKS ===== --}}
    <section class="section" style="background:var(--bg-surface); border-top:1px solid var(--border-default); border-bottom:1px solid var(--border-default);">
        <div class="container-app">

            <div class="animate-fade-in-up" style="text-align:center; margin-bottom:3rem;">
                <span class="badge badge-sky badge-dot" style="margin-bottom:0.75rem;">Cara Kerja</span>
                <h2>Tiga Langkah <span class="gradient-text">Mudah</span></h2>
                <p style="color:var(--text-secondary); max-width:42ch; margin-inline:auto; margin-top:0.75rem;">
                    Proses perbaikan laptop jadi simpel dan transparan.
                </p>
            </div>

            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:2rem;">

                {{-- Step 1 --}}
                <div class="animate-fade-in-up delay-100" style="text-align:center;">
                    <div style="width:4rem; height:4rem; border-radius:50%; background:linear-gradient(135deg,rgba(217,38,235,0.12),rgba(54,202,255,0.12)); display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-family:var(--font-display); font-size:1.5rem; font-weight:800; color:var(--color-brand-500);">
                        1
                    </div>
                    <h4 style="margin-bottom:0.5rem;">Buat Tiket</h4>
                    <p style="color:var(--text-secondary); font-size:0.9rem; line-height:1.6; max-width:28ch; margin-inline:auto;">
                        Deskripsikan kerusakan laptop kamu dan ajukan tiket perbaikan secara online.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="animate-fade-in-up delay-200" style="text-align:center;">
                    <div style="width:4rem; height:4rem; border-radius:50%; background:linear-gradient(135deg,rgba(142,245,0,0.15),rgba(54,202,255,0.12)); display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-family:var(--font-display); font-size:1.5rem; font-weight:800; color:var(--color-lime-600);">
                        2
                    </div>
                    <h4 style="margin-bottom:0.5rem;">Teknisi Bekerja</h4>
                    <p style="color:var(--text-secondary); font-size:0.9rem; line-height:1.6; max-width:28ch; margin-inline:auto;">
                        Tim teknisi profesional kami langsung menangani laptop kamu sesuai prioritas.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="animate-fade-in-up delay-300" style="text-align:center;">
                    <div style="width:4rem; height:4rem; border-radius:50%; background:linear-gradient(135deg,rgba(54,202,255,0.15),rgba(217,38,235,0.08)); display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-family:var(--font-display); font-size:1.5rem; font-weight:800; color:var(--color-sky-500);">
                        3
                    </div>
                    <h4 style="margin-bottom:0.5rem;">Selesai & Ambil</h4>
                    <p style="color:var(--text-secondary); font-size:0.9rem; line-height:1.6; max-width:28ch; margin-inline:auto;">
                        Dapat notifikasi selesai, lihat laporan perbaikan, dan ambil laptop kamu.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- ===== CTA BANNER ===== --}}
    <section class="section">
        <div class="container-app">
            <div class="card-gradient-brand animate-fade-in-up" style="padding:3rem 2.5rem; text-align:center;">
                <div style="position:relative; z-index:1;">
                    <h2 style="color:white; margin-bottom:0.75rem;">Kelola Perbaikan Laptop Lebih Efisien</h2>
                    <p style="color:rgba(255,255,255,0.85); max-width:50ch; margin-inline:auto; margin-bottom:2rem; font-size:1.05rem; line-height:1.7;">
                        Bergabunglah dengan ratusan pengguna yang sudah mempercayakan servis laptop mereka kepada FIXIT. Transparan, cepat, dan profesional.
                    </p>
                    <div style="display:flex; align-items:center; justify-content:center; gap:1rem; flex-wrap:wrap;">
                        @guest
                            <a href="{{ route('login') }}" wire:navigate class="btn btn-lg" style="background:white; color:var(--color-brand-500); font-weight:700; box-shadow:var(--shadow-lg);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                                Login
                            </a>
                        @endguest
                        @auth
                            @can('user')
                                <a href="{{ route('user.ticket.index') }}" wire:navigate class="btn btn-lg" style="background:white; color:var(--color-brand-500); font-weight:700; box-shadow:var(--shadow-lg);">
                                    Buat Tiket Sekarang
                                </a>
                            @endcan
                            @can('admin')
                                <a href="{{ route('admin.admin.dashboard') }}" wire:navigate class="btn btn-lg" style="background:white; color:var(--color-brand-500); font-weight:700; box-shadow:var(--shadow-lg);">
                                    Buka Dashboard
                                </a>
                            @endcan
                            @can('teknisi')
                                <a href="{{ route('technician.tiket.index') }}" wire:navigate class="btn btn-lg" style="background:white; color:var(--color-brand-500); font-weight:700; box-shadow:var(--shadow-lg);">
                                    Lihat Tiket Aktif
                                </a>
                            @endcan
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FINAL CTA ===== --}}
    @guest
        <section class="section-sm" style="padding-bottom:4rem;">
            <div class="container-app">
                <div class="animate-fade-in-up" style="text-align:center;">
                    <h3 style="margin-bottom:0.5rem;">Siap Memperbaiki Laptopmu?</h3>
                    <p style="color:var(--text-secondary); max-width:40ch; margin-inline:auto; margin-bottom:1.5rem;">
                        Login ke akun kamu untuk mengajukan tiket perbaikan sekarang.
                    </p>
                    <a href="{{ route('login') }}" wire:navigate class="btn btn-primary btn-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        Login Sekarang
                    </a>
                </div>
            </div>
        </section>
    @endguest

    {{-- ===== RESPONSIVE GRID FIX (inline) ===== --}}
    <style>
        @media (max-width: 768px) {
            [style*="grid-template-columns:repeat(4"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }
            [style*="grid-template-columns:repeat(3"] {
                grid-template-columns: 1fr !important;
            }
        }
        @media (max-width: 480px) {
            [style*="grid-template-columns:repeat(4"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

</div>
