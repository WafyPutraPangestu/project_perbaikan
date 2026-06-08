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
                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                    </svg>
                    Manajemen Users
                </div>
                <h1 class="page-header__title">Edit User</h1>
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
                    <div class="avatar avatar-lg avatar-brand">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="font-bold"
                            style="font-family: var(--font-display); font-size: 1rem; color: var(--text-primary);">
                            {{ $user->name }}</h3>
                        <p class="text-sm" style="color: var(--text-muted)">{{ $user->email }}</p>
                    </div>
                    <div class="ml-auto">
                        @if ($user->role === 'admin')
                            <span class="badge badge-sky badge-dot">Admin</span>
                        @elseif($user->role === 'teknisi')
                            <span class="badge badge-lime badge-dot">Teknisi</span>
                        @else
                            <span class="badge badge-neutral badge-dot">User</span>
                        @endif
                    </div>
                </div>

                <form wire:submit="update" class="flex flex-col gap-5">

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

                    {{-- Password (optional) --}}
                    <div class="form-group" x-data="{ show: false }">
                        <label class="form-label" for="password">
                            Password Baru
                            <span class="form-label-optional">(opsional)</span>
                        </label>
                        <div class="input-wrapper has-left-icon has-right-icon">
                            <svg class="input-icon-left" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                            <input :type="show ? 'text' : 'password'" id="password" wire:model="password"
                                class="input @error('password') error @enderror"
                                placeholder="Kosongkan jika tidak ingin mengubah">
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
                        <span class="form-hint">Biarkan kosong jika tidak ingin mengganti password saat ini.</span>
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
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                </svg>
                            </span>
                            <span wire:loading>Menyimpan...</span>
                            <span wire:loading.remove>Simpan Perubahan</span>
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- Info Sidebar --}}
        <div class="flex flex-col gap-4">

            {{-- User Meta --}}
            <div class="card animate-fade-in-up delay-100">
                <h4 class="font-bold text-sm mb-4"
                    style="font-family: var(--font-display); color: var(--text-primary);">Detail Akun</h4>
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs" style="color: var(--text-muted)">ID User</span>
                        <code class="text-xs"
                            style="background: var(--color-neutral-100); padding: 0.2rem 0.5rem; border-radius: var(--radius-sm); color: var(--text-secondary); font-family: var(--font-mono);">
                            {{ substr($user->id, 0, 8) }}...
                        </code>
                    </div>
                    <div style="height:1px;background:var(--border-default)"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs" style="color: var(--text-muted)">Bergabung</span>
                        <span class="text-xs font-medium"
                            style="color: var(--text-secondary)">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    <div style="height:1px;background:var(--border-default)"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs" style="color: var(--text-muted)">Terakhir Update</span>
                        <span class="text-xs font-medium"
                            style="color: var(--text-secondary)">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                    <div style="height:1px;background:var(--border-default)"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs" style="color: var(--text-muted)">Email Verified</span>
                        @if ($user->email_verified_at)
                            <span class="badge badge-success badge-dot"
                                style="font-size: 0.65rem;">Terverifikasi</span>
                        @else
                            <span class="badge badge-warning badge-dot" style="font-size: 0.65rem;">Belum</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Danger Zone --}}
            <div class="card animate-fade-in-up delay-150"
                style="border-color: rgba(239,68,68,0.2); background: rgba(239,68,68,0.02);">
                <div class="flex items-center gap-2 mb-3">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2" style="color: #dc2626">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <span class="font-bold text-sm" style="color: #dc2626; font-family: var(--font-display);">Zona
                        Bahaya</span>
                </div>
                <p class="text-xs mb-3" style="color: var(--text-secondary)">Menghapus akun ini bersifat permanen dan
                    tidak dapat dipulihkan.</p>
                <a href="{{ route('admin.user.index') }}" wire:navigate class="btn btn-sm"
                    style="width:100%;justify-content:center;background:rgba(239,68,68,0.08);color:#dc2626;border:1px solid rgba(239,68,68,0.2);">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    Hapus Akun Ini
                </a>
            </div>

        </div>

    </div>
</div>
