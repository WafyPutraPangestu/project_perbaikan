<div x-data="{ deleteId: null, showDeleteModal: false }">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div>
                <div class="page-header__eyebrow">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    Manajemen Users
                </div>
                <h1 class="page-header__title">Daftar Pengguna</h1>
                <p class="page-header__description">Kelola seluruh akun pengguna, teknisi, dan admin sistem.</p>
            </div>
            <a href="{{ route('admin.user.create') }}" wire:navigate class="btn btn-primary btn-lg">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah User
            </a>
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
                <div class="alert-title">Berhasil!</div>
                {{ session('message') }}
            </div>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="card-stat animate-fade-in-up delay-75">
            <div class="card-stat__icon card-stat__icon--brand">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
            </div>
            <div>
                <div class="card-stat__label">Total Users</div>
                <div class="card-stat__value">{{ \App\Models\User::count() }}</div>
            </div>
        </div>
        <div class="card-stat animate-fade-in-up delay-100">
            <div class="card-stat__icon card-stat__icon--sky">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
            </div>
            <div>
                <div class="card-stat__label">Admin</div>
                <div class="card-stat__value">{{ \App\Models\User::where('role', 'admin')->count() }}</div>
            </div>
        </div>
        <div class="card-stat animate-fade-in-up delay-150">
            <div class="card-stat__icon card-stat__icon--lime">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                </svg>
            </div>
            <div>
                <div class="card-stat__label">Teknisi</div>
                <div class="card-stat__value">{{ \App\Models\User::where('role', 'teknisi')->count() }}</div>
            </div>
        </div>
        <div class="card-stat animate-fade-in-up delay-200">
            <div class="card-stat__icon card-stat__icon--coral">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
            </div>
            <div>
                <div class="card-stat__label">User</div>
                <div class="card-stat__value">{{ \App\Models\User::where('role', 'user')->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="card animate-fade-in-up delay-200">
        {{-- Toolbar --}}
        <div class="flex items-center justify-between gap-3 flex-wrap mb-5">
            <div class="input-wrapper has-left-icon" style="max-width: 320px; width: 100%;">
                <svg class="input-icon-left" width="16" height="16" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama, email, atau role..." class="input">
            </div>
            <div class="flex items-center gap-2">
                <label class="form-label mb-0 text-sm whitespace-nowrap" style="color: var(--text-muted)">Per
                    halaman:</label>
                <select wire:model.live="perPage" class="input select" style="width: auto; padding-right: 2.5rem;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        {{-- Table --}}
        <div class="table-wrapper" style="border-radius: var(--radius-lg); border: 1px solid var(--border-default);">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 48px">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Bergabung</th>
                        <th style="text-align: right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr wire:key="{{ $user->id }}">
                            <td class="text-sm" style="color: var(--text-muted);">
                                {{ $users->firstItem() + $index }}
                            </td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="avatar avatar-sm avatar-brand">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-sm" style="color: var(--text-primary)">
                                            {{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-sm" style="color: var(--text-secondary)">{{ $user->email }}</span>
                            </td>
                            <td>
                                @if ($user->role === 'admin')
                                    <span class="badge badge-sky badge-dot">Admin</span>
                                @elseif($user->role === 'teknisi')
                                    <span class="badge badge-lime badge-dot">Teknisi</span>
                                @else
                                    <span class="badge badge-neutral badge-dot">User</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-sm" style="color: var(--text-muted)">
                                    {{ $user->created_at->format('d M Y') }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.user.edit', $user->id) }}" wire:navigate
                                        class="btn btn-secondary btn-sm btn-icon" data-tooltip="Edit">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-icon"
                                        style="background: rgba(239,68,68,0.08); color: #dc2626; border: 1px solid rgba(239,68,68,0.15);"
                                        data-tooltip="Hapus"
                                        @click="deleteId = '{{ $user->id }}'; showDeleteModal = true">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="flex flex-col items-center justify-center py-16 gap-3"
                                    style="color: var(--text-muted)">
                                    <svg width="48" height="48" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1" style="opacity: 0.3">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                    </svg>
                                    <p class="font-semibold text-base" style="color: var(--text-secondary)">Tidak ada
                                        user ditemukan</p>
                                    <p class="text-sm">Coba ubah kata kunci pencarian</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($users->hasPages())
            <div class="mt-5">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal-overlay" x-show="showDeleteModal" x-cloak @keydown.escape.window="showDeleteModal = false"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="modal" style="max-width: 400px;" @click.outside="showDeleteModal = false"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            <div class="modal-header">
                <div class="flex items-center gap-3">
                    <div
                        style="width:2.5rem;height:2.5rem;background:rgba(239,68,68,0.1);border-radius:var(--radius-lg);display:flex;align-items:center;justify-content:center;color:#dc2626;flex-shrink:0;">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <h2 class="modal-title">Hapus User</h2>
                </div>
                <button class="modal-close" @click="showDeleteModal = false">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <p class="text-sm" style="color: var(--text-secondary)">
                Apakah kamu yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan dan semua data terkait
                akan ikut terhapus.
            </p>
            <div class="modal-footer">
                <button class="btn btn-outline" @click="showDeleteModal = false">Batal</button>
                <button class="btn btn-coral" @click="$wire.delete(deleteId); showDeleteModal = false">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

</div>
