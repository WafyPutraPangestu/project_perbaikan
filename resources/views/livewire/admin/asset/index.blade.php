<div class="container-app section-sm">
    <div class="page-header">
        <span class="page-header__eyebrow">Manajemen</span>
        <h1 class="page-header__title">Daftar Asset</h1>
        <p class="page-header__description">Kelola semua perangkat dan asset yang terdaftar dalam sistem untuk keperluan
            perbaikan dan pemeliharaan.</p>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success mb-6">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <div>
                <div class="alert-title">Berhasil!</div>
                {{ session('message') }}
            </div>
        </div>
    @endif

    <div class="card">
        <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
            <div class="flex gap-4 w-full md:w-auto">
                <div class="form-group w-full md:w-64">
                    <div class="input-wrapper has-left-icon">
                        <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" wire:model.live="search" class="input"
                            placeholder="Cari Serial Number / Brand...">
                    </div>
                </div>
                <div class="form-group">
                    <select wire:model.live="perPage" class="input select">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            <a href="{{ route('admin.asset.create') }}" wire:navigate class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Asset
            </a>
        </div>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Serial Number</th>
                        <th>Brand</th>
                        <th>Pengguna</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assets as $asset)
                        <tr>
                            <td class="font-mono font-medium">{{ $asset->serial_number }}</td>
                            <td>
                                <span class="badge badge-neutral">{{ $asset->brands->name ?? '-' }}</span>
                            </td>
                            <td>
                                @if ($asset->user)
                                    <div class="flex items-center gap-2">
                                        <div class="avatar avatar-sm avatar-brand">
                                            {{ substr($asset->user->name, 0, 1) }}
                                        </div>
                                        <span class="font-medium">{{ $asset->user->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted italic">Tidak ada (Tersedia)</span>
                                @endif
                            </td>
                            <td>
                                @if ($asset->status === 'active')
                                    <span class="badge badge-success badge-dot">Active</span>
                                @elseif($asset->status === 'maintenance')
                                    <span class="badge badge-warning badge-dot">Maintenance</span>
                                @else
                                    <span class="badge badge-danger badge-dot">{{ ucfirst($asset->status) }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.asset.show', $asset->id) }}" wire:navigate
                                        class="btn btn-ghost btn-icon btn-sm text-info" data-tooltip="Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.asset.edit', $asset->id) }}" wire:navigate
                                        class="btn btn-ghost btn-icon btn-sm text-warning" data-tooltip="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </a>
                                    <button wire:click="delete('{{ $asset->id }}')"
                                        wire:confirm="Apakah Anda yakin ingin menghapus asset ini?"
                                        class="btn btn-ghost btn-icon btn-sm text-danger" data-tooltip="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path
                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-muted">
                                Tidak ada asset yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $assets->links() }}
        </div>
    </div>
</div>
