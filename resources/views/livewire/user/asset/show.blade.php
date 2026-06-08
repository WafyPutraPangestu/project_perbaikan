<div class="container-app section-sm">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div class="page-header !mb-0 !border-0 !pb-0">
            <span class="page-header__eyebrow">Area Pengguna</span>
            <h1 class="page-header__title">Detail Asset Saya</h1>
        </div>
        <div class="flex gap-2">
            <a href="#" class="btn btn-coral">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                    </path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                Laporkan Kerusakan
            </a>
            <a href="{{ route('user.asset.index') }}" wire:navigate class="btn btn-outline">Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 flex flex-col gap-6">
            <div class="card p-0">
                <div class="p-6 bg-gradient-to-br from-brand-50 to-sky-50 border-b border-default text-center">
                    <div class="avatar avatar-2xl avatar-brand mb-4 mx-auto shadow-lg shadow-brand-500/20">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                    <h2 class="font-display font-bold text-xl">{{ $asset->serial_number }}</h2>
                    <p class="text-muted text-sm font-medium">{{ $asset->brands->name ?? 'Tanpa Brand' }}</p>

                    <div class="mt-4">
                        @if ($asset->status === 'active')
                            <span class="badge badge-success badge-dot">Siap Digunakan (Active)</span>
                        @elseif($asset->status === 'maintenance')
                            <span class="badge badge-warning badge-dot">Sedang Maintenance</span>
                        @else
                            <span class="badge badge-danger badge-dot">{{ ucfirst($asset->status) }}</span>
                        @endif
                    </div>
                </div>

                <div class="p-6">
                    <span class="text-xs font-bold text-muted uppercase tracking-wider block mb-3">Spesifikasi
                        Perangkat</span>

                    @php
                        // Memastikan format spesifikasi sudah dalam bentuk array
                        $specs = is_string($asset->specifications)
                            ? json_decode($asset->specifications, true)
                            : $asset->specifications;
                    @endphp

                    @if (!empty($specs) && is_array($specs))
                        <ul class="text-sm flex flex-col gap-2">
                            @foreach ($specs as $key => $value)
                                <li class="flex justify-between items-start border-b border-default border-dashed pb-1">
                                    <span class="text-muted capitalize">{{ str_replace('_', ' ', $key) }}</span>
                                    <span
                                        class="font-medium text-right max-w-[60%]">{{ is_array($value) ? json_encode($value) : $value }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-sm italic text-muted bg-neutral-50 p-3 rounded-lg block text-center">Tidak ada
                            spesifikasi khusus tercatat.</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="card h-full">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-display font-bold text-lg">Riwayat Laporan Perbaikan</h3>
                    <span class="badge badge-neutral">{{ $asset->tickets->count() }} Tiket Laporan</span>
                </div>

                @if ($asset->tickets->count() > 0)
                    <div class="flex flex-col gap-3">
                        @foreach ($asset->tickets->sortByDesc('created_at') as $ticket)
                            <div class="p-4 border border-default rounded-xl hover:bg-neutral-50 transition-colors">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-2">
                                    <h4 class="font-bold text-primary">{{ $ticket->subject }}</h4>

                                    <div class="flex gap-2">
                                        @if ($ticket->priority === 'high')
                                            <span class="badge badge-danger">High Priority</span>
                                        @elseif($ticket->priority === 'medium')
                                            <span class="badge badge-warning">Medium</span>
                                        @endif

                                        @if ($ticket->status === 'pending')
                                            <span class="badge badge-warning">Menunggu</span>
                                        @elseif($ticket->status === 'in-progress')
                                            <span class="badge badge-sky">Sedang Dikerjakan</span>
                                        @elseif($ticket->status === 'done')
                                            <span class="badge badge-success">Selesai</span>
                                        @else
                                            <span class="badge badge-neutral">{{ ucfirst($ticket->status) }}</span>
                                        @endif
                                    </div>
                                </div>

                                <p class="text-sm text-muted line-clamp-2 mb-3">{{ $ticket->description }}</p>

                                <div
                                    class="flex items-center justify-between text-xs border-t border-default border-dashed pt-3">
                                    <div class="flex items-center gap-1.5 text-muted">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                        {{ $ticket->created_at->format('d M Y - H:i') }}
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span class="text-muted">Teknisi:</span>
                                        @if ($ticket->technician)
                                            <span
                                                class="font-semibold text-primary">{{ $ticket->technician->name }}</span>
                                        @else
                                            <span class="italic text-muted">Mencari teknisi...</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="avatar avatar-lg bg-success/10 text-success mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <h4 class="font-bold text-neutral-700">Perangkat Anda Sehat!</h4>
                        <p class="text-sm text-muted mt-1 max-w-sm">Belum ada riwayat kerusakan atau laporan tiket
                            perbaikan untuk perangkat ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
