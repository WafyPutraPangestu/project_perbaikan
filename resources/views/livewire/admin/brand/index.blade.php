<div>

    {{-- Page Header --}}
    <div class="page-header"
        style="display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
        <div>
            <div class="page-header__eyebrow">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                    viewBox="0 0 24 24">
                    <path
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 0 1 0 2.828l-7 7a2 2 0 0 1-2.828 0l-7-7A1.994 1.994 0 0 1 3 12V7a4 4 0 0 1 4-4z" />
                </svg>
                Master Data
            </div>
            <h1 class="page-header__title">Manajemen Brand</h1>
            <p class="page-header__description">Kelola daftar brand perangkat yang terdaftar dalam sistem.</p>
        </div>
        <a href="{{ route('admin.brand.create') }}" wire:navigate class="btn btn-primary btn-lg">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Brand
        </a>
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
            <button @click="show=false"
                style="margin-left:auto; background:none; border:none; cursor:pointer; color:inherit; opacity:.6; padding:.2rem;">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    {{-- Toolbar --}}
    <div class="card" style="padding:1.25rem 1.5rem; margin-bottom:1.5rem;">
        <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap; justify-content:space-between;">

            {{-- Search --}}
            <div class="input-wrapper has-left-icon" style="max-width:320px; flex:1; min-width:200px;">
                <span class="input-icon-left">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <path stroke-linecap="round" d="M21 21l-4.35-4.35" />
                    </svg>
                </span>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari brand..."
                    class="input" />
            </div>

            {{-- Per page + count --}}
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <span style="font-size:.8rem; color:var(--text-muted); white-space:nowrap;">Tampilkan</span>
                <select wire:model.live="perPage" class="input select" style="width:auto; padding-right:2.25rem;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span style="font-size:.8rem; color:var(--text-muted); white-space:nowrap;">entri</span>
            </div>

        </div>
    </div>

    {{-- Table --}}
    <div class="table-wrapper" style="margin-bottom:1.5rem;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:56px;">#</th>
                    <th>Nama Brand</th>
                    <th>Dibuat Pada</th>
                    <th style="text-align:right; width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $index => $brand)
                    <tr wire:key="{{ $brand->id }}" class="reveal revealed">
                        <td>
                            <span style="font-family:var(--font-mono); font-size:.78rem; color:var(--text-muted);">
                                {{ $data->firstItem() + $index }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:.75rem;">
                                <div
                                    style="width:2.25rem; height:2.25rem; border-radius:var(--radius-md); background:rgba(217,38,235,.1); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <svg width="16" height="16" fill="none" stroke="#d926eb" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 0 1 0 2.828l-7 7a2 2 0 0 1-2.828 0l-7-7A1.994 1.994 0 0 1 3 12V7a4 4 0 0 1 4-4z" />
                                    </svg>
                                </div>
                                <span style="font-weight:600; color:var(--text-primary);">{{ $brand->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-neutral">
                                {{ $brand->created_at->format('d M Y') }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; justify-content:flex-end; gap:.5rem;">
                                <a href="{{ route('admin.brand.edit', $brand->id) }}" wire:navigate
                                    class="btn btn-secondary btn-sm" data-tooltip="Edit Brand">
                                    <svg width="14" height="14" fill="none" stroke="currentColor"
                                        stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </a>

                                <button x-data
                                    @click="
                                            if(confirm('Yakin ingin menghapus brand «{{ addslashes($brand->name) }}»? Tindakan ini tidak bisa dibatalkan.')) {
                                                $wire.delete('{{ $brand->id }}')
                                            }
                                        "
                                    class="btn btn-coral btn-sm" data-tooltip="Hapus Brand">
                                    <svg width="14" height="14" fill="none" stroke="currentColor"
                                        stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:4rem 1.5rem; text-align:center;">
                            <div style="display:flex; flex-direction:column; align-items:center; gap:.75rem;">
                                <div
                                    style="width:3.5rem; height:3.5rem; border-radius:var(--radius-xl); background:var(--color-neutral-100); display:flex; align-items:center; justify-content:center; color:var(--text-muted);">
                                    <svg width="24" height="24" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                                <p style="font-weight:600; color:var(--text-secondary); margin:0;">Tidak ada brand
                                    ditemukan</p>
                                @if ($search)
                                    <p style="font-size:.85rem; color:var(--text-muted); margin:0;">Coba ubah kata
                                        kunci pencarian.</p>
                                @else
                                    <a href="{{ route('admin.brand.create') }}" wire:navigate
                                        class="btn btn-primary btn-sm" style="margin-top:.25rem;">Tambah Brand
                                        Pertama</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div>
        {{ $data->links() }}
    </div>

</div>
