<div class="container-app section-sm">
    <div class="page-header flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="page-header__eyebrow">Area Pengguna</span>
            <h1 class="page-header__title">Tiket Perbaikan Saya</h1>
            <p class="page-header__description">Pantau status laporan kerusakan perangkat Anda di sini.</p>
        </div>

        <a href="{{ route('user.ticket.create') }}" wire:navigate class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Buat Tiket Baru
        </a>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success mb-6">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <div>
                <div class="alert-title">Berhasil!</div>
                {{ session('message') }}
            </div>
        </div>
    @endif

    <div class="card p-0 overflow-hidden">
        <div class="p-4 border-b border-default bg-neutral-50 flex items-center justify-between">
            <div class="form-group w-full max-w-sm">
                <div class="input-wrapper has-left-icon">
                    <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" wire:model.live="search" class="input" placeholder="Cari subjek masalah...">
                </div>
            </div>
        </div>

        <div class="table-wrapper !border-0 !rounded-none">
            <table class="table">
                <thead>
                    <tr>
                        <th>Masalah / Subjek</th>
                        <th>Perangkat</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td class="font-medium text-primary">{{ $ticket->subject }}</td>
                            <td>
                                @if ($ticket->asset)
                                    <span class="font-mono text-xs block">{{ $ticket->asset->serial_number }}</span>
                                @else
                                    <span class="text-muted italic text-xs">Asset dihapus</span>
                                @endif
                            </td>
                            <td>
                                @if ($ticket->status === 'pending')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif($ticket->status === 'in-progress')
                                    <span class="badge badge-sky">Diproses</span>
                                @elseif($ticket->status === 'done')
                                    <span class="badge badge-success">Selesai</span>
                                @else
                                    <span class="badge badge-neutral">{{ ucfirst($ticket->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($ticket->priority === 'high')
                                    <span class="text-danger font-bold text-xs uppercase">High</span>
                                @elseif($ticket->priority === 'medium')
                                    <span class="text-warning font-bold text-xs uppercase">Medium</span>
                                @else
                                    <span class="text-muted font-bold text-xs uppercase">Low</span>
                                @endif
                            </td>
                            <td class="text-xs text-muted">{{ $ticket->created_at->format('d M Y') }}</td>
                            <td class="text-right">
                                <a href="{{ route('user.ticket.show', $ticket->id) }}" wire:navigate
                                    class="btn btn-outline btn-sm">
                                    Pantau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-muted">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="avatar avatar-lg bg-neutral-100 text-muted mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                            <polyline points="10 9 9 9 8 9"></polyline>
                                        </svg>
                                    </div>
                                    Tidak ada tiket perbaikan yang ditemukan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-default bg-neutral-50">
            {{ $tickets->links() }}
        </div>
    </div>
</div>
