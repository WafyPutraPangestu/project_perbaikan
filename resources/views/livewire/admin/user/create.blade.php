<div>

    {{-- Page Header --}}
    <div class="page-header">
        <div class="flex items-center gap-3 mb-2">
            <a href="{{ route('admin.user.index') }}" wire:navigate class="btn btn-ghost btn-sm btn-icon"
                data-tooltip="Kembali">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <div class="page-header__eyebrow">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                    </svg>
                    Manajemen Users
                </div>
                <h1 class="page-header__title">Tambah User Baru</h1>
            </div>
        </div>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="alert alert-success mb-6 animate-fade-in-down">
            <svg class="alert-icon" width="18" height="18" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <div class="alert-title">Berhasil!</div>{{ session('message') }}
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Form Card --}}
        <div class="lg:col-span-2">
            <div class="card animate-fade-in-up">
                <div class="flex items-center gap-3 mb-6"
                    style="padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-default);">
                    <div
                        style="width:2.5rem;height:2.5rem;background: rgba(217,38,235,0.1);border-radius:var(--radius-lg);display:flex;align-items:center;justify-content:center;color:#d926eb;">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold"
                            style="font-family: var(--font-display); font-size: 1rem; color: var(--text-primary);">
                            Informasi Akun</h3>
                        <p class="text-sm" style="color: var(--text-muted)">Isi detail pengguna baru di bawah ini</p>
                    </div>
                </div>

                <form wire:submit="save" class="flex flex-col gap-5">

                    {{-- Name --}}
                    <div class="form-group">
                        <label class="form-label" for="name">
                            Nama Lengkap
                            <span style="color: var(--color-danger)">*</span>
                        </label>
                        <div class="input-wrapper has-left-icon">
                            <svg class="input-icon-left" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <input type="text" id="name" wire:model="name"
                                class="input @error('name') error @enderror" placeholder="Masukkan nama lengkap"
                                autocomplete="off">
                        </div>
                        @error('name')
                            <span class="form-error">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="form-group">
                        <label class="form-label" for="email">
                            Alamat Email
                            <span style="color: var(--color-danger)">*</span>
                        </label>
                        <div class="input-wrapper has-left-icon">
                            <svg class="input-icon-left" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                            <input type="email" id="email" wire:model="email"
                                class="input @error('email') error @enderror" placeholder="contoh@email.com"
                                autocomplete="off">
                        </div>
                        @error('email')
                            <span class="form-error">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group" x-data="{ show: false }">
                        <label class="form-label" for="password">
                            Password
                            <span style="color: var(--color-danger)">*</span>
                        </label>
                        <div class="input-wrapper has-left-icon has-right-icon">
                            <svg class="input-icon-left" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                            <input :type="show ? 'text' : 'password'" id="password" wire:model="password"
                                class="input @error('password') error @enderror" placeholder="Minimal 6 karakter">
                            <button type="button" class="input-icon-right"
                                style="pointer-events: all; cursor: pointer; background: none; border: none; padding: 0;"
                                @click="show = !show">
                                <svg x-show="!show" width="16" height="16" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="show" width="16" height="16" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="form-error">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                {{ $message }}
                            </span>
                        @enderror
                        <span class="form-hint">Gunakan kombinasi huruf dan angka untuk keamanan lebih baik.</span>
                    </div>

                    {{-- Role --}}
                    <div class="form-group">
                        <label class="form-label" for="role">
                            Role
                            <span style="color: var(--color-danger)">*</span>
                        </label>
                        <div class="input-wrapper has-left-icon">
                            <svg class="input-icon-left" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            <select id="role" wire:model="role"
                                class="input select @error('role') error @enderror">
                                <option value="">Pilih role pengguna</option>
                                <option value="user">User</option>
                                <option value="teknisi">Teknisi</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        @error('role')
                            <span class="form-error">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pt-2"
                        style="border-top: 1px solid var(--border-default); padding-top: 1.25rem;">
                        <a href="{{ route('admin.user.index') }}" wire:navigate class="btn btn-outline">Batal</a>
                        <button type="submit" class="btn btn-primary" wire:loading.class="loading"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove>
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </span>
                            <span wire:loading>Menyimpan...</span>
                            <span wire:loading.remove>Simpan User</span>
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- Info Sidebar --}}
        <div class="flex flex-col gap-4">
            <div class="card-sky animate-fade-in-up delay-100">
                <div class="flex items-center gap-2 mb-3">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2" style="color: #0089ca">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    <span class="font-bold text-sm" style="color: #0089ca; font-family: var(--font-display);">Info
                        Role</span>
                </div>
                <div class="flex flex-col gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="badge badge-neutral">User</span>
                        </div>
                        <p class="text-xs" style="color: var(--text-secondary)">Dapat melaporkan tiket perbaikan dan
                            memantau status aset miliknya.</p>
                    </div>
                    <div style="height:1px;background:rgba(54,202,255,0.2)"></div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="badge badge-lime">Teknisi</span>
                        </div>
                        <p class="text-xs" style="color: var(--text-secondary)">Bertugas menangani tiket, mengubah
                            status, dan mencatat penggunaan komponen.</p>
                    </div>
                    <div style="height:1px;background:rgba(54,202,255,0.2)"></div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="badge badge-sky">Admin</span>
                        </div>
                        <p class="text-xs" style="color: var(--text-secondary)">Akses penuh: kelola user, aset, tiket,
                            komponen, dan laporan sistem.</p>
                    </div>
                </div>
            </div>

            <div class="card-lime animate-fade-in-up delay-150">
                <div class="flex items-center gap-2 mb-2">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2" style="color: #3f7800">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-bold text-sm" style="color: #3f7800; font-family: var(--font-display);">Tips
                        Keamanan</span>
                </div>
                <p class="text-xs" style="color: #3f7800; opacity: 0.8;">Pastikan password minimal 8 karakter dengan
                    kombinasi huruf besar, huruf kecil, dan angka.</p>
            </div>
        </div>

    </div>
</div>
