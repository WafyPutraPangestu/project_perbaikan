<div style="max-width:720px;">

    {{-- Breadcrumb --}}
    <nav
        style="display:flex; align-items:center; gap:.5rem; font-size:.85rem; color:var(--text-muted); margin-bottom:1.75rem;">
        <a href="{{ route('admin.brand.index') }}" wire:navigate
            style="color:var(--text-muted); text-decoration:none; transition:color .15s;"
            onmouseover="this.style.color='#d926eb'" onmouseout="this.style.color='var(--text-muted)'">Manajemen
            Brand</a>
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M9 18l6-6-6-6" />
        </svg>
        <span style="color:var(--text-secondary); font-weight:500;">Edit Brand</span>
    </nav>

    {{-- Page Header --}}
    <div class="page-header" style="padding-bottom:1.25rem; margin-bottom:1.75rem;">
        <div class="page-header__eyebrow">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Edit Data
        </div>
        <h1 class="page-header__title">Edit Brand</h1>
        <p class="page-header__description">
            Ubah nama brand
            <span class="badge badge-brand" style="font-size:.8rem; vertical-align:middle;">{{ $brand->name }}</span>
        </p>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="alert alert-success" style="margin-bottom:1.5rem;" x-data="{ show: true }" x-show="show"
            x-init="setTimeout(() => show = false, 4000)" x-transition.opacity>
            <span class="alert-icon">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <div>
                <div class="alert-title">Berhasil!</div>
                {{ session('message') }}
            </div>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="card" style="padding:2rem;">

        {{-- Decorative accent line (warning/edit color) --}}
        <div
            style="height:3px; background:linear-gradient(90deg,#f59e0b,#ff6b5a,#d926eb); border-radius:999px; margin-bottom:2rem; opacity:.7;">
        </div>

        {{-- Current value info --}}
        <div
            style="display:flex; align-items:center; gap:.75rem; padding:.875rem 1.125rem; background:var(--color-neutral-50); border:1px solid var(--border-default); border-radius:var(--radius-lg); margin-bottom:1.75rem;">
            <div
                style="width:2rem; height:2rem; border-radius:var(--radius-md); background:rgba(245,158,11,.1); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <svg width="15" height="15" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24">
                    <path
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                </svg>
            </div>
            <div>
                <p
                    style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--text-muted); margin:0 0 .1rem;">
                    Nama Saat Ini</p>
                <p style="font-size:.925rem; font-weight:600; color:var(--text-primary); margin:0;">
                    {{ $brand->name }}</p>
            </div>
            <div style="margin-left:auto;">
                <span class="badge badge-neutral">
                    ID #{{ $brand->id }}
                </span>
            </div>
        </div>

        <form wire:submit="update">

            <div class="form-group" style="margin-bottom:1.5rem;">
                <label class="form-label" for="brand-name">
                    Nama Brand Baru
                    <span style="color:var(--color-danger);">*</span>
                </label>
                <p class="form-hint" style="margin-top:.15rem;">Perubahan ini akan mempengaruhi semua aset yang
                    terhubung dengan brand ini.</p>

                <div class="input-wrapper has-left-icon" style="margin-top:.5rem;">
                    <span class="input-icon-left">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </span>
                    <input id="brand-name" wire:model="name" type="text" class="input @error('name') error @enderror"
                        placeholder="Masukkan nama brand baru..." autofocus />
                </div>

                @error('name')
                    <p class="form-error">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <path stroke-linecap="round" d="M12 8v4m0 4h.01" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Live diff preview --}}
            <div x-data style="margin-bottom:1.5rem;">
                <p class="form-hint" style="margin-bottom:.625rem;">Preview perubahan:</p>
                <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
                    <div
                        style="display:inline-flex; align-items:center; gap:.5rem; padding:.4rem .875rem; background:rgba(239,68,68,.06); border:1px solid rgba(239,68,68,.15); border-radius:var(--radius-md);">
                        <svg width="12" height="12" fill="none" stroke="#dc2626" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span
                            style="font-size:.85rem; color:#dc2626; font-weight:500; text-decoration:line-through;">{{ $brand->name }}</span>
                    </div>
                    <svg width="16" height="16" fill="none" stroke="var(--text-muted)" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                    <div
                        style="display:inline-flex; align-items:center; gap:.5rem; padding:.4rem .875rem; background:rgba(34,197,94,.06); border:1px solid rgba(34,197,94,.2); border-radius:var(--radius-md);">
                        <svg width="12" height="12" fill="none" stroke="#16a34a" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span style="font-size:.85rem; color:#16a34a; font-weight:600;"
                            x-text="$wire.name || '...'"></span>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div
                style="display:flex; align-items:center; gap:.75rem; padding-top:1.25rem; border-top:1px solid var(--border-default);">
                <button type="submit" class="btn btn-primary btn-lg" wire:loading.class="loading">
                    <span wire:loading.remove>
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:.3rem;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                    </span>
                    <span wire:loading>Menyimpan...</span>
                    <span wire:loading.remove>Simpan Perubahan</span>
                </button>

                <a href="{{ route('admin.brand.index') }}" wire:navigate class="btn btn-outline btn-lg">
                    Batal
                </a>
            </div>

        </form>
    </div>

    {{-- Danger Zone --}}
    <div class="card"
        style="padding:1.5rem; margin-top:1.5rem; border-color:rgba(239,68,68,.2); background:rgba(239,68,68,.02);">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
            <div>
                <p
                    style="font-weight:700; color:var(--color-danger); font-size:.9rem; margin:0 0 .2rem; display:flex; align-items:center; gap:.4rem;">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Zona Berbahaya
                </p>
                <p style="font-size:.82rem; color:var(--text-muted); margin:0;">Menghapus brand ini juga akan
                    mempengaruhi semua aset yang terhubung.</p>
            </div>
            {{-- Delete can be added from Index, this is just informational --}}
            <a href="{{ route('admin.brand.index') }}" wire:navigate class="btn btn-coral btn-sm">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Hapus dari Daftar
            </a>
        </div>
    </div>

</div>
