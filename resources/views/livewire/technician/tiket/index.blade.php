<div class="container-app section-sm">
    <div class="page-header flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="page-header__eyebrow">Area Teknisi</span>
            <h1 class="page-header__title">Tiket Penugasan Saya</h1>
            <p class="page-header__description">Daftar laporan kerusakan yang menunggu perbaikan dari Anda.</p>
        </div>

        <div class="form-group w-full md:w-72">
            <div class="input-wrapper has-left-icon">
                <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" wire:model.live="search" class="input" placeholder="Cari SN atau Subjek...">
            </div>
        </div>
    </div>

    <div class="card p-0 overflow-hidden">
        <div class="table-wrapper !border-0 !rounded-none">
            <table class="table">
                <thead>
                    <tr>
                        <th>Perangkat (SN)</th>
                        <th>Subjek Laporan</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr class="{{ $ticket->status === 'in-progress' ? 'bg-sky-50/50' : '' }}">
                            <td class="font-mono font-medium text-sm">
                                {{ $ticket->asset->serial_number ?? 'Asset Dihapus' }}
                            </td>
                            <td class="font-bold text-primary">{{ $ticket->subject }}</td>
                            <td>
                                @if ($ticket->user)
                                    <span class="font-medium text-sm">{{ $ticket->user->name }}</span>
                                @else
                                    <span class="text-muted italic text-sm">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                @if ($ticket->status === 'pending')
                                    <span class="badge badge-warning badge-dot">Menunggu</span>
                                @elseif($ticket->status === 'in-progress')
                                    <span class="badge badge-sky badge-dot">Sedang Dikerjakan</span>
                                @elseif($ticket->status === 'done')
                                    <span class="badge badge-success badge-dot">Selesai</span>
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
                            <td class="text-right">
                                <a href="{{ route('technician.tiket.show', $ticket->id) }}" wire:navigate
                                    class="btn btn-primary btn-sm">
                                    Kerjakan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-muted">
                                Tidak ada tiket yang ditugaskan kepada Anda saat ini.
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
