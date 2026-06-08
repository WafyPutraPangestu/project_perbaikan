<div x-data="{ submitted: false }">
    <div class="container-app" style="max-width: 680px; padding-top: 2.5rem; padding-bottom: 4rem;">

        {{-- Breadcrumb --}}
        <nav
            style="display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; color:var(--text-muted); margin-bottom:2rem;">
            <a href="{{ route('admin.komponen.index') }}" wire:navigate
                style="color:var(--text-muted); text-decoration:none; transition:color 150ms ease;"
                onmouseover="this.style.color='#d926eb'" onmouseout="this.style.color='var(--text-muted)'">
                Komponen
            </a>
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m9 18 6-6-6-6" />
            </svg>
            <span style="color:var(--text-secondary); font-weight:600;">Tambah Baru</span>
        </nav>

        {{-- Page Header --}}
        <div style="margin-bottom:2rem;">
            <div class="page-header__eyebrow">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 5v14M5 12h14" />
                </svg>
                Tambah Komponen
            </div>
            <h1 class="page-header__title" style="margin-bottom:0.375rem;">Komponen Baru</h1>
            <p style="font-size:0.95rem; color:var(--text-secondary); margin:0;">
                Tambahkan komponen/suku cadang baru ke inventori sistem.
            </p>
        </div>

        {{-- Flash Message --}}
        @if (session()->has('message'))
            <div class="alert alert-success" style="margin-bottom:1.5rem;">
                <span class="alert-icon">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <div>
                    <p class="alert-title">Berhasil!</p>
                    {{ session('message') }}
                </div>
            </div>
        @endif

        {{-- Main Card --}}
        <div class="card-glass" style="padding:2rem;">
            {{-- Decorative accent line --}}
            <div
                style="position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#d926eb,#36caff,#8ef500); border-radius:var(--radius-xl) var(--radius-xl) 0 0;">
            </div>

            <form wire:submit="save" x-on:submit="submitted = true" novalidate>
                <div style="display:flex; flex-direction:column; gap:1.5rem;">

                    {{-- Nama Komponen --}}
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nama Komponen
                            <span style="color:var(--color-danger); margin-left:2px;">*</span>
                        </label>
                        <div class="input-wrapper has-left-icon">
                            <span class="input-icon-left">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                                    <path stroke="#a8a8c0" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 1-6.23-.693L5 14.5m14.8.8 1.402 1.402c1 1 .03 2.798-1.442 2.798H4.24c-1.47 0-2.441-1.798-1.442-2.798L4.2 15.3" />
                                </svg>
                            </span>
                            <input type="text" id="name" wire:model="name"
                                class="input @error('name') error @enderror"
                                placeholder="contoh: Baterai Laptop, RAM DDR4 8GB..." autocomplete="off" />
                        </div>
                        @error('name')
                            <span class="form-error">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                </svg>
                                {{ $message }}
                            </span>
                        @enderror
                        <span class="form-hint">Masukkan nama komponen yang deskriptif dan mudah dicari.</span>
                    </div>

                    {{-- Stok --}}
                    <div class="form-group">
                        <label for="stock" class="form-label">
                            Stok Awal
                            <span style="color:var(--color-danger); margin-left:2px;">*</span>
                        </label>
                        <div style="display:flex; align-items:stretch; gap:0.75rem;">
                            {{-- Decrement --}}
                            <button type="button" wire:click="decrementStock" class="btn btn-outline btn-icon"
                                style="border-radius:var(--radius-md); flex-shrink:0; width:2.75rem; height:auto;"
                                title="Kurangi">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2.5" d="M5 12h14" />
                                </svg>
                            </button>

                            <div class="input-wrapper has-left-icon" style="flex:1;">
                                <span class="input-icon-left">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                                        <path stroke="#a8a8c0" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                </span>
                                <input type="number" id="stock" wire:model="stock"
                                    class="input @error('stock') error @enderror" min="0" placeholder="0"
                                    style="text-align:center;" />
                            </div>

                            {{-- Increment --}}
                            <button type="button" wire:click="incrementStock" class="btn btn-secondary btn-icon"
                                style="border-radius:var(--radius-md); flex-shrink:0; width:2.75rem; height:auto;"
                                title="Tambah">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                        @error('stock')
                            <span class="form-error">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                </svg>
                                {{ $message }}
                            </span>
                        @enderror
                        <span class="form-hint">Jumlah unit yang tersedia saat ini. Stok akan berkurang otomatis saat
                            digunakan pada tiket.</span>
                    </div>

                    {{-- Stock Preview Badge --}}
                    <div
                        style="display:flex; align-items:center; gap:0.75rem; padding:0.875rem 1rem; background:rgba(217,38,235,0.04); border:1px solid rgba(217,38,235,0.12); border-radius:var(--radius-lg);">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24"
                            style="color:#d926eb; flex-shrink:0;">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                        <p style="font-size:0.85rem; color:var(--text-secondary); margin:0;">
                            Komponen akan dibuat dengan stok awal
                            <strong style="color:#d926eb;" x-text="$wire.stock"></strong>

                            unit.
                            @if ((int) $stock === 0)
                                <span class="badge badge-warning" style="margin-left:0.25rem;">Stok Kosong</span>
                            @elseif((int) $stock < 5)
                                <span class="badge badge-coral" style="margin-left:0.25rem;">Stok Rendah</span>
                            @else
                                <span class="badge badge-success" style="margin-left:0.25rem;">Stok Tersedia</span>
                            @endif
                        </p>
                    </div>

                </div>

                {{-- Divider --}}
                <div class="divider" style="margin-top:2rem; margin-bottom:1.5rem;"></div>

                {{-- Actions --}}
                <div
                    style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <a href="{{ route('admin.komponen.index') }}" wire:navigate class="btn btn-outline">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary" :class="{ 'loading': submitted }"
                        wire:loading.attr="disabled">
                        <span wire:loading.remove>
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                        <span wire:loading.remove>Simpan Komponen</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                </div>

            </form>
        </div>

        {{-- Helper info card --}}
        <div class="card-sky" style="margin-top:1.25rem; padding:1rem 1.25rem;">
            <div style="display:flex; gap:0.75rem; align-items:flex-start;">
                <div class="card-stat__icon card-stat__icon--sky"
                    style="width:2.25rem; height:2.25rem; border-radius:var(--radius-md); flex-shrink:0;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                    </svg>
                </div>
                <div>
                    <p style="font-size:0.8rem; font-weight:700; color:var(--color-sky-700); margin:0 0 0.2rem;">Tips
                    </p>
                    <p style="font-size:0.8rem; color:var(--color-sky-700); margin:0; opacity:0.8;">
                        Stok komponen dapat diperbarui kapan saja melalui halaman edit. Setiap penggunaan pada tiket
                        akan otomatis mengurangi stok yang tersedia.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
