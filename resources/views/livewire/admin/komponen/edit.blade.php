<div x-data="{ submitted: false, confirmDelete: false }">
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
            <span style="color:var(--text-secondary); font-weight:600;">Edit</span>
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m9 18 6-6-6-6" />
            </svg>
            <span class="badge badge-neutral" style="font-size:0.7rem;">{{ $komponen->name }}</span>
        </nav>

        {{-- Page Header --}}
        <div
            style="margin-bottom:2rem; display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <div>
                <div class="page-header__eyebrow">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                    Edit Komponen
                </div>
                <h1 class="page-header__title" style="margin-bottom:0.375rem;">{{ $komponen->name }}</h1>
                <p
                    style="font-size:0.875rem; color:var(--text-muted); margin:0; display:flex; align-items:center; gap:0.5rem;">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Terakhir diperbarui: {{ $komponen->updated_at->diffForHumans() }}
                </p>
            </div>
            {{-- Current stock display --}}
            <div class="card-stat" style="min-width:140px; padding:0.875rem 1.125rem;">
                <div
                    class="card-stat__icon {{ $komponen->stock === 0 ? 'card-stat__icon--coral' : ($komponen->stock < 5 ? 'card-stat__icon--brand' : 'card-stat__icon--lime') }}">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                </div>
                <div>
                    <p class="card-stat__label">Stok Saat Ini</p>
                    <p class="card-stat__value">{{ $komponen->stock }}</p>
                </div>
            </div>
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
            {{-- Decorative gradient bar --}}
            <div
                style="position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#36caff,#d926eb); border-radius:var(--radius-xl) var(--radius-xl) 0 0;">
            </div>

            <form wire:submit="update" x-on:submit="submitted = true" novalidate>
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
                                class="input @error('name') error @enderror" placeholder="Nama komponen..."
                                autocomplete="off" />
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
                    </div>

                    {{-- Stok --}}
                    <div class="form-group">
                        <label for="stock" class="form-label">
                            Jumlah Stok
                            <span style="color:var(--color-danger); margin-left:2px;">*</span>
                        </label>

                        {{-- Stock slider + number combo --}}
                        <div style="display:flex; align-items:stretch; gap:0.75rem;">
                            <button type="button" wire:click="$set('stock', max(0, (int)$stock - 1))"
                                class="btn btn-outline btn-icon"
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

                            <button type="button" wire:click="$set('stock', (int)$stock + 1)"
                                class="btn btn-secondary btn-icon"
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

                        {{-- Progress bar as visual stock indicator --}}
                        <div style="margin-top:0.625rem;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.3rem;">
                                <span style="font-size:0.75rem; color:var(--text-muted);">Indikator Stok</span>
                                <span style="font-size:0.75rem; font-weight:600; color:var(--text-secondary);">
                                    {{ $stock }} unit
                                </span>
                            </div>
                            <div
                                class="progress {{ $stock === 0 ? 'progress--coral' : ($stock < 5 ? '' : 'progress--lime') }}">
                                <div class="progress__bar"
                                    style="width: {{ min(100, max(4, ($stock / max(1, max($komponen->stock, 20))) * 100)) }}%">
                                </div>
                            </div>
                            <div style="display:flex; justify-content:flex-end; margin-top:0.35rem;">
                                @if ((int) $stock === 0)
                                    <span class="badge badge-danger badge-dot">Stok Habis</span>
                                @elseif((int) $stock < 5)
                                    <span class="badge badge-warning badge-dot">Stok Rendah</span>
                                @else
                                    <span class="badge badge-success badge-dot">Stok Aman</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Change summary --}}
                    @if ($name !== $komponen->name || (int) $stock !== $komponen->stock)
                        <div class="alert alert-brand" style="padding:0.875rem 1rem;">
                            <span class="alert-icon">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                            </span>
                            <div style="font-size:0.82rem;">
                                <p class="alert-title" style="font-size:0.82rem;">Perubahan Terdeteksi</p>
                                <div style="display:flex; flex-direction:column; gap:0.25rem; margin-top:0.2rem;">
                                    @if ($name !== $komponen->name)
                                        <span>Nama: <s style="opacity:0.6;">{{ $komponen->name }}</s> →
                                            <strong>{{ $name ?: '...' }}</strong></span>
                                    @endif
                                    @if ((int) $stock !== $komponen->stock)
                                        <span>Stok: <s style="opacity:0.6;">{{ $komponen->stock }}</s> →
                                            <strong>{{ $stock }}</strong>
                                            @if ((int) $stock > $komponen->stock)
                                                <span class="badge badge-success"
                                                    style="margin-left:0.25rem;">+{{ (int) $stock - $komponen->stock }}</span>
                                            @else
                                                <span class="badge badge-coral"
                                                    style="margin-left:0.25rem;">{{ (int) $stock - $komponen->stock }}</span>
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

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
                                    stroke-width="2"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                        <span wire:loading.remove>Perbarui Komponen</span>
                        <span wire:loading>Memperbarui...</span>
                    </button>
                </div>

            </form>
        </div>

        {{-- Meta info footer card --}}
        <div class="card" style="margin-top:1.25rem; padding:1rem 1.25rem; border-color:var(--border-default);">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem;">
                <div style="display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                            style="color:var(--text-muted);">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <span style="font-size:0.78rem; color:var(--text-muted);">Dibuat</span>
                        <span
                            style="font-size:0.78rem; font-weight:600; color:var(--text-secondary);">{{ $komponen->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                            style="color:var(--text-muted);">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <span style="font-size:0.78rem; color:var(--text-muted);">Diperbarui</span>
                        <span
                            style="font-size:0.78rem; font-weight:600; color:var(--text-secondary);">{{ $komponen->updated_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <span style="font-size:0.75rem; color:var(--text-muted);">ID:</span>
                    <code
                        style="font-family:var(--font-mono); font-size:0.72rem; background:var(--color-neutral-100); padding:0.15rem 0.4rem; border-radius:var(--radius-xs); color:var(--text-secondary);">{{ $komponen->id }}</code>
                </div>
            </div>
        </div>

    </div>
</div>
