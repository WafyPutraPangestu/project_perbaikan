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
        <span style="color:var(--text-secondary); font-weight:500;">Tambah Brand</span>
    </nav>

    {{-- Page Header --}}
    <div class="page-header" style="padding-bottom:1.25rem; margin-bottom:1.75rem;">
        <div class="page-header__eyebrow">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Baru
        </div>
        <h1 class="page-header__title">Tambah Brand</h1>
        <p class="page-header__description">Daftarkan brand perangkat baru ke dalam sistem manajemen aset.</p>
    </div>

    {{-- Form Card --}}
    <div class="card" style="padding:2rem;">

        {{-- Decorative accent line --}}
        <div
            style="height:3px; background:linear-gradient(90deg,#d926eb,#36caff,#8ef500); border-radius:999px; margin-bottom:2rem; opacity:.7;">
        </div>

        <form wire:submit="save">

            <div class="form-group" style="margin-bottom:1.5rem;">
                <label class="form-label" for="brand-name">
                    Nama Brand
                    <span style="color:var(--color-danger);">*</span>
                </label>
                <p class="form-hint" style="margin-top:.15rem;">Masukkan nama brand seperti yang tertera pada
                    perangkat (mis. Lenovo, HP, Dell).</p>

                <div class="input-wrapper has-left-icon" style="margin-top:.5rem;">
                    <span class="input-icon-left">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </span>
                    <input id="brand-name" wire:model="name" type="text" class="input @error('name') error @enderror"
                        placeholder="Contoh: Lenovo, HP, Dell, Asus..." autofocus />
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

            {{-- Preview --}}
            <div x-data x-show="$wire.name.length > 0" x-transition style="margin-bottom:1.5rem;">
                <p class="form-hint" style="margin-bottom:.5rem;">Preview:</p>
                <div
                    style="display:inline-flex; align-items:center; gap:.625rem; padding:.5rem 1rem; background:rgba(217,38,235,.06); border:1px solid rgba(217,38,235,.15); border-radius:var(--radius-md);">
                    <div
                        style="width:1.75rem; height:1.75rem; border-radius:var(--radius-sm); background:rgba(217,38,235,.12); display:flex; align-items:center; justify-content:center;">
                        <svg width="13" height="13" fill="none" stroke="#d926eb" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                    <span style="font-weight:600; font-size:.9rem; color:var(--text-primary);"
                        x-text="$wire.name"></span>
                </div>
            </div>

            {{-- Actions --}}
            <div
                style="display:flex; align-items:center; gap:.75rem; padding-top:1.25rem; border-top:1px solid var(--border-default);">
                <button type="submit" class="btn btn-primary btn-lg" wire:loading.class="loading">
                    <span wire:loading.remove>
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:.3rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <span wire:loading>Menyimpan...</span>
                    <span wire:loading.remove>Simpan Brand</span>
                </button>

                <a href="{{ route('admin.brand.index') }}" wire:navigate class="btn btn-outline btn-lg">
                    Batal
                </a>
            </div>

        </form>
    </div>

    {{-- Help note --}}
    <div class="alert alert-info" style="margin-top:1.5rem;">
        <span class="alert-icon">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <path stroke-linecap="round" d="M12 16v-4m0-4h.01" />
            </svg>
        </span>
        <div>
            <div class="alert-title">Catatan</div>
            Nama brand bersifat unik. Pastikan tidak ada duplikasi agar data aset tetap konsisten.
        </div>
    </div>

</div>
