<div class="container-app section-sm">
    <div class="page-header">
        <span class="page-header__eyebrow">Manajemen</span>
        <h1 class="page-header__title">Kelola Tiket Masuk</h1>
        <p class="page-header__description">Tugaskan teknisi, pantau status perbaikan, dan kelola antrean laporan
            kerusakan.</p>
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

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="card p-4 border-l-4 border-l-danger flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-muted uppercase tracking-wider">Belum Ditugaskan</span>
                <h3 class="font-display font-bold text-2xl text-danger mt-1">{{ $countUnassigned }}</h3>
            </div>
            <div class="avatar avatar-md bg-danger/10 text-danger">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
            </div>
        </div>
        <div class="card p-4 border-l-4 border-l-warning flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-muted uppercase tracking-wider">Menunggu (Pending)</span>
                <h3 class="font-display font-bold text-2xl text-warning mt-1">{{ $countPending }}</h3>
            </div>
            <div class="avatar avatar-md bg-warning/10 text-warning">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
        </div>
        <div class="card p-4 border-l-4 border-l-coral-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-muted uppercase tracking-wider">High Priority (Urgent)</span>
                <h3 class="font-display font-bold text-2xl text-coral-600 mt-1">{{ $countUrgent }}</h3>
            </div>
            <div class="avatar avatar-md bg-coral-100 text-coral-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                    </path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            </div>
        </div>
    </div>

    <div class="card p-0 overflow-hidden">

        <div class="p-4 border-b border-default bg-neutral-50 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            <div class="form-group xl:col-span-2">
                <div class="input-wrapper has-left-icon">
                    <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" wire:model.live.debounce.300ms="search" class="input py-2 text-sm"
                        placeholder="Cari Pelapor, Subjek, atau Serial Number...">
                </div>
            </div>

            <div class="form-group">
                <select wire:model.live="assignment" class="input select py-2 text-sm">
                    <option value="all">Semua Penugasan</option>
                    <option value="unassigned">Belum Ditugaskan</option>
                    <option value="assigned">Sudah Ditugaskan</option>
                </select>
            </div>

            <div class="form-group">
                <select wire:model.live="status" class="input select py-2 text-sm">
                    <option value="all">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="in-progress">In Progress</option>
                    <option value="done">Done</option>
                </select>
            </div>

            <div class="form-group">
                <select wire:model.live="priority" class="input select py-2 text-sm">
                    <option value="all">Semua Prioritas</option>
                    <option value="high">High (Urgent)</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
            </div>
        </div>

        <div class="table-wrapper !border-0 !rounded-none">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-1/4">Masalah & Asset</th>
                        <th>Pelapor</th>
                        <th>Prioritas & Status</th>
                        <th class="w-1/4">Penugasan Teknisi</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr
                            class="{{ $ticket->status === 'done' ? 'bg-neutral-50/50' : ($ticket->priority === 'high' ? 'bg-coral-50/20' : '') }}">

                            <td>
                                <div class="flex flex-col gap-1">
                                    <span class="font-bold text-primary text-sm line-clamp-1"
                                        title="{{ $ticket->subject }}">{{ $ticket->subject }}</span>
                                    @if ($ticket->asset)
                                        <div class="flex items-center gap-2 text-xs text-muted font-mono">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2">
                                                <rect x="2" y="3" width="20" height="14" rx="2"
                                                    ry="2"></rect>
                                                <line x1="8" y1="21" x2="16" y2="21">
                                                </line>
                                                <line x1="12" y1="17" x2="12" y2="21">
                                                </line>
                                            </svg>
                                            {{ $ticket->asset->serial_number }}
                                        </div>
                                    @else
                                        <span class="text-xs italic text-danger">Asset Dihapus</span>
                                    @endif
                                    <span
                                        class="text-[0.65rem] text-muted">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                                </div>
                            </td>

                            <td>
                                @if ($ticket->user)
                                    <div class="flex items-center gap-2">
                                        <div class="avatar avatar-sm avatar-brand">
                                            {{ substr($ticket->user->name, 0, 1) }}</div>
                                        <div class="flex flex-col">
                                            <span
                                                class="text-sm font-medium text-primary">{{ $ticket->user->name }}</span>
                                            <span class="text-xs text-muted">{{ $ticket->user->email }}</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-xs italic text-muted">User Dihapus</span>
                                @endif
                            </td>

                            <td>
                                <div class="flex flex-col items-start gap-1">
                                    @if ($ticket->priority === 'high')
                                        <span class="badge badge-danger text-[0.65rem] py-0">High Priority</span>
                                    @elseif($ticket->priority === 'medium')
                                        <span class="badge badge-warning text-[0.65rem] py-0">Medium</span>
                                    @else
                                        <span class="badge badge-neutral text-[0.65rem] py-0">Low Priority</span>
                                    @endif

                                    @if ($ticket->status === 'pending')
                                        <span class="badge badge-warning badge-dot mt-1">Pending</span>
                                    @elseif($ticket->status === 'in-progress')
                                        <span class="badge badge-sky badge-dot mt-1">In Progress</span>
                                    @elseif($ticket->status === 'done')
                                        <span class="badge badge-success badge-dot mt-1">Done</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                @if ($ticket->status === 'done')
                                    <div class="flex items-center gap-2 text-sm">
                                        <div class="avatar avatar-xs bg-success/20 text-success"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="3">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg></div>
                                        <span
                                            class="font-medium text-muted">{{ $ticket->technician->name ?? 'Selesai' }}</span>
                                    </div>
                                @else
                                    <select wire:change="assignTechnician('{{ $ticket->id }}', $event.target.value)"
                                        class="input select py-1.5 text-xs font-medium w-full {{ !$ticket->technician_id ? 'border-danger/50 bg-danger/5' : 'border-brand-300 bg-brand-50/30' }}">
                                        <option value="">-- Tugaskan Teknisi --</option>
                                        @foreach ($technicians as $tech)
                                            <option value="{{ $tech->id }}"
                                                {{ $ticket->technician_id === $tech->id ? 'selected' : '' }}>
                                                {{ $tech->name }}
                                                ({{ $tech->assignedTickets()->where('status', 'in-progress')->count() }}
                                                aktif)
                                            </option>
                                        @endforeach
                                    </select>
                                    @if (!$ticket->technician_id)
                                        <span class="text-[0.65rem] text-danger mt-1 block font-semibold">* Wajib
                                            ditugaskan</span>
                                    @endif
                                @endif
                            </td>

                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.tiket.show', $ticket->id) }}"
                                        class="btn btn-ghost btn-icon btn-sm text-info" data-tooltip="Detail Log">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </a>

                                    <button wire:click="delete('{{ $ticket->id }}')"
                                        wire:confirm="Hapus tiket ini secara permanen?"
                                        class="btn btn-ghost btn-icon btn-sm text-danger" data-tooltip="Hapus Tiket">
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
                            <td colspan="5" class="text-center py-12 text-muted">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="avatar avatar-lg bg-neutral-100 text-muted mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"
                                                ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6">
                                            </line>
                                            <line x1="8" y1="2" x2="8" y2="6">
                                            </line>
                                            <line x1="3" y1="10" x2="21" y2="10">
                                            </line>
                                        </svg>
                                    </div>
                                    Tidak ada tiket yang sesuai dengan filter pencarian Anda.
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
