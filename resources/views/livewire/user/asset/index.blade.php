<div class="container-app section-sm">
    <div class="page-header flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="page-header__eyebrow">Area Pengguna</span>
            <h1 class="page-header__title">Asset Saya</h1>
            <p class="page-header__description">Daftar perangkat dan alat kerja yang ditugaskan kepada Anda.</p>
        </div>

        <div class="form-group w-full md:w-72">
            <div class="input-wrapper has-left-icon">
                <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" wire:model.live="search" class="input"
                    placeholder="Cari serial number atau brand...">
            </div>
        </div>
    </div>

    @if ($assets->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($assets as $item)
                <div class="card flex flex-col h-full">
                    <div class="flex justify-between items-start mb-4">
                        <div class="avatar avatar-lg avatar-brand">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>

                        @if ($item->status === 'active')
                            <span class="badge badge-success badge-dot">Active</span>
                        @elseif($item->status === 'maintenance')
                            <span class="badge badge-warning badge-dot">Maintenance</span>
                        @else
                            <span class="badge badge-danger badge-dot">{{ ucfirst($item->status) }}</span>
                        @endif
                    </div>

                    <div class="mb-4 flex-grow">
                        <h3 class="font-display font-bold text-lg mb-1">{{ $item->serial_number }}</h3>
                        <p class="text-sm text-muted font-medium">{{ $item->brands->name ?? 'Tanpa Brand' }}</p>
                    </div>

                    <div class="divider !my-3"></div>

                    <div class="flex items-center justify-between mt-auto pt-2">
                        <div>
                            @php
                                $latestTicket = $item->tickets->first();
                            @endphp
                            @if ($latestTicket && in_array($latestTicket->status, ['pending', 'in-progress']))
                                <span class="text-xs font-semibold text-warning flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    Sedang Perbaikan
                                </span>
                            @else
                                <span class="text-xs font-semibold text-success flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                    </svg>
                                    Siap Digunakan
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('user.asset.show', $item->id) }}" wire:navigate
                            class="btn btn-outline btn-sm">
                            Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $assets->links() }}
        </div>
    @else
        <div
            class="flex flex-col items-center justify-center py-16 text-center border-2 border-dashed border-default rounded-xl bg-surface">
            <div class="avatar avatar-xl bg-neutral-100 text-muted mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
            </div>
            <h3 class="font-display font-bold text-xl mb-2">Belum Ada Asset</h3>
            <p class="text-muted max-w-md">Tidak ada perangkat atau alat yang saat ini ditugaskan kepada Anda. Hubungi
                administrator jika ini adalah sebuah kesalahan.</p>
        </div>
    @endif
</div>
