<div class="container-app section-sm">
    <div class="page-header">
        <span class="page-header__eyebrow">Laporan Teknisi</span>
        <h1 class="page-header__title">Riwayat Perbaikan</h1>
        <p class="page-header__description">Lihat rekaman data performa dan seluruh tiket perbaikan yang pernah Anda
            tangani.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card-stat">
            <div class="card-stat__icon card-stat__icon--brand">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
            </div>
            <div>
                <span class="card-stat__label">Total Penugasan</span>
                <span class="card-stat__value block mt-1">{{ $totalTickets }}</span>
            </div>
        </div>

        <div class="card-stat">
            <div class="card-stat__icon card-stat__icon--sky">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
            <div>
                <span class="card-stat__label">Masih Berjalan</span>
                <span class="card-stat__value block mt-1">{{ $progressTickets }}</span>
            </div>
        </div>

        <div class="card-stat">
            <div class="card-stat__icon card-stat__icon--lime">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div>
                <span class="card-stat__label">Berhasil Diselesaikan</span>
                <span class="card-stat__value block mt-1">{{ $doneTickets }}</span>
            </div>
        </div>
    </div>

    <div class="card p-0 overflow-hidden">

        <div
            class="p-5 border-b border-default bg-neutral-50 flex flex-col lg:flex-row lg:items-end justify-between gap-4">

            <div class="flex flex-col md:flex-row gap-4 w-full lg:w-auto">
                <div class="form-group w-full md:w-64">
                    <label class="form-label text-xs">Pencarian</label>
                    <div class="input-wrapper has-left-icon">
                        <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" wire:model.live.debounce.500ms="search" class="input py-2"
                            placeholder="Cari tiket...">
                    </div>
                </div>

                <div class="form-group w-full md:w-48">
                    <label class="form-label text-xs">Periode Waktu</label>
                    <select wire:model.live="filterPeriod" class="input select py-2">
                        <option value="all">Semua Waktu</option>
                        <option value="today">Hari Ini</option>
                        <option value="this_month">Bulan Ini</option>
                        <option value="this_year">Tahun Ini</option>
                        <option value="custom">Pilih Tanggal (Custom)</option>
                    </select>
                </div>

                @if ($filterPeriod === 'custom')
                    <div class="form-group w-full md:w-40 animate-fade-in-left">
                        <label class="form-label text-xs">Dari Tanggal</label>
                        <input type="date" wire:model.live="dateStart" class="input py-2 text-sm">
                    </div>
                    <div class="form-group w-full md:w-40 animate-fade-in-left">
                        <label class="form-label text-xs">Sampai Tanggal</label>
                        <input type="date" wire:model.live="dateEnd" class="input py-2 text-sm">
                    </div>
                @endif
            </div>

            <div class="flex flex-col md:flex-row gap-4 w-full lg:w-auto">
                <div class="form-group w-full md:w-48">
                    <label class="form-label text-xs">Status Tiket</label>
                    <select wire:model.live="filterStatus" class="input select py-2">
                        <option value="all">Semua Status</option>
                        <option value="pending">Menunggu (Pending)</option>
                        <option value="in-progress">Proses (In Progress)</option>
                        <option value="done">Selesai (Done)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="table-wrapper !border-0 !rounded-none">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Perangkat (SN)</th>
                        <th>Masalah</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-neutral-50 transition-colors">
                            <td class="text-xs font-medium text-muted">
                                {{ $ticket->created_at->format('d M Y') }}<br>
                                <span class="font-normal">{{ $ticket->created_at->format('H:i') }}</span>
                            </td>
                            <td>
                                @if ($ticket->asset)
                                    <span
                                        class="font-mono font-medium text-sm text-primary">{{ $ticket->asset->serial_number }}</span>
                                    <span
                                        class="block text-xs text-muted">{{ $ticket->asset->brands->name ?? 'No Brand' }}</span>
                                @else
                                    <span class="text-danger italic text-xs">Asset Dihapus</span>
                                @endif
                            </td>
                            <td>
                                <span class="font-bold text-sm text-primary">{{ $ticket->subject }}</span>
                                <span
                                    class="block text-xs text-muted truncate max-w-[200px]">{{ $ticket->description }}</span>
                            </td>
                            <td>
                                @if ($ticket->status === 'pending')
                                    <span class="badge badge-warning badge-dot">Pending</span>
                                @elseif($ticket->status === 'in-progress')
                                    <span class="badge badge-sky badge-dot">In Progress</span>
                                @elseif($ticket->status === 'done')
                                    <span class="badge badge-success badge-dot">Done</span>
                                @else
                                    <span class="badge badge-neutral">{{ ucfirst($ticket->status) }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('technician.tiket.show', $ticket->id) }}" wire:navigate
                                    class="btn btn-ghost btn-sm text-brand-600 font-semibold">
                                    Lihat Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-muted">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="avatar avatar-lg bg-neutral-100 text-muted mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65">
                                            </line>
                                        </svg>
                                    </div>
                                    Tidak ada data riwayat tiket yang sesuai dengan filter.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-default bg-neutral-50 flex items-center justify-between">
            <div class="form-group w-32 hidden md:block">
                <select wire:model.live="perPage" class="input select py-1.5 text-sm">
                    <option value="10">10 Baris</option>
                    <option value="25">25 Baris</option>
                    <option value="50">50 Baris</option>
                </select>
            </div>
            <div class="w-full md:w-auto overflow-x-auto">
                {{ $tickets->links() }}
            </div>
        </div>
    </div>
</div>
