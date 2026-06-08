<div class="container-app section-sm">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div class="page-header !mb-0 !border-0 !pb-0">
            <span class="page-header__eyebrow">Manajemen Tiket</span>
            <h1 class="page-header__title">Detail Resolusi Tiket</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button wire:click="deleteTicket"
                wire:confirm="Anda yakin ingin menghapus tiket ini permanen? Semua log dan data penggunaan komponen di tiket ini akan ikut terhapus."
                class="btn btn-outline hover:!border-danger hover:!text-danger hover:!bg-danger/5">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
                Hapus Tiket
            </button>
            <a href="{{ route('admin.tiket.index') }}" wire:navigate class="btn btn-primary">
                Kembali ke Daftar
            </a>
        </div>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 flex flex-col gap-6">

            <div class="card p-6 border-l-4 border-l-brand-500">
                <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-4">
                    <h2 class="font-display font-bold text-2xl text-primary">{{ $ticket->subject }}</h2>
                    <div class="flex gap-2">
                        @if ($ticket->priority === 'high')
                            <span class="badge badge-danger">High Priority</span>
                        @elseif($ticket->priority === 'medium')
                            <span class="badge badge-warning">Medium</span>
                        @else
                            <span class="badge badge-neutral">Low Priority</span>
                        @endif

                        @if ($ticket->status === 'pending')
                            <span class="badge badge-warning badge-dot">Pending</span>
                        @elseif($ticket->status === 'in-progress')
                            <span class="badge badge-sky badge-dot">In Progress</span>
                        @elseif($ticket->status === 'done')
                            <span class="badge badge-success badge-dot">Done</span>
                        @endif
                    </div>
                </div>

                <div
                    class="bg-neutral-50 p-4 rounded-xl border border-default text-primary whitespace-pre-wrap leading-relaxed">
                    {{ $ticket->description }}
                </div>

                <div class="mt-4 flex flex-wrap gap-4 text-xs font-medium text-muted">
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        Dilaporkan: {{ $ticket->created_at->format('d M Y, H:i') }}
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 2v6h-6"></path>
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                            <path d="M3 3v5h5"></path>
                        </svg>
                        Terakhir Update: {{ $ticket->updated_at->diffForHumans() }}
                    </div>
                </div>
            </div>

            <div class="card p-0">
                <div class="p-5 border-b border-default flex items-center justify-between">
                    <h3 class="font-display font-bold text-lg">Suku Cadang yang Digunakan</h3>
                    <span class="badge badge-neutral">{{ $ticket->components->sum('pivot.quantity') }} Total Item</span>
                </div>
                @if ($ticket->components->count() > 0)
                    <div class="table-wrapper !border-0 !rounded-none">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Suku Cadang</th>
                                    <th>Kuantitas</th>
                                    <th>Catatan Teknisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ticket->components as $component)
                                    <tr>
                                        <td class="font-bold text-primary">{{ $component->name }}</td>
                                        <td><span class="badge badge-sky">{{ $component->pivot->quantity }} Pcs</span>
                                        </td>
                                        <td class="text-sm text-muted italic">
                                            {{ $component->pivot->notes ?? 'Tanpa catatan' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-8 text-center text-muted text-sm">
                        Teknisi belum / tidak menggunakan suku cadang apapun untuk tiket ini.
                    </div>
                @endif
            </div>

            <div class="card p-6">
                <h3 class="font-display font-bold text-lg mb-6">Timeline Resolusi (Logs)</h3>

                @if ($ticket->tickets_logs->count() > 0)
                    <div class="flex flex-col gap-0">
                        @foreach ($ticket->tickets_logs as $index => $log)
                            <div class="flex gap-4 relative">
                                @if (!$loop->last)
                                    <div class="absolute left-4 top-8 bottom-[-16px] w-0.5 bg-neutral-200"></div>
                                @endif

                                <div
                                    class="avatar avatar-md z-10 flex-shrink-0 border-4 border-surface {{ str_contains($log->notes, 'Admin Override') ? 'bg-coral-100 text-coral-600' : 'bg-brand-50 text-brand-600' }}">
                                    @if (str_contains($log->notes, 'Admin Override'))
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="3">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    @endif
                                </div>

                                <div class="pb-6 w-full">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1">
                                        <h4 class="font-bold text-sm text-primary">
                                            Status: <span
                                                class="uppercase text-muted line-through">{{ $log->status_from }}</span>
                                            &rarr; <span class="uppercase text-brand-600">{{ $log->status_to }}</span>
                                        </h4>
                                        <span
                                            class="text-xs font-semibold text-muted">{{ $log->created_at->format('d M Y, H:i:s') }}</span>
                                    </div>
                                    <p class="text-xs font-medium text-muted mb-2">
                                        Aktor: <strong
                                            class="{{ $log->changer && $log->changer->role === 'admin' ? 'text-coral-600' : 'text-primary' }}">{{ $log->changer->name ?? 'Sistem' }}
                                            ({{ $log->changer->role ?? 'N/A' }})</strong>
                                    </p>
                                    @if ($log->notes)
                                        <div
                                            class="p-3 bg-neutral-50 border border-default rounded-lg text-sm text-primary">
                                            {!! str_contains($log->notes, 'Admin Override')
                                                ? '<strong class="text-coral-600">Admin Override:</strong> ' . str_replace('Admin Override: ', '', $log->notes)
                                                : $log->notes !!}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-muted italic bg-neutral-50 p-4 rounded-xl text-center">Belum ada log
                        pergerakan tiket.</p>
                @endif
            </div>

        </div>

        <div class="lg:col-span-1 flex flex-col gap-6">

            <div class="card border-2 border-brand-200 shadow-glow-brand">
                <h3 class="font-display font-bold text-lg mb-1 flex items-center gap-2 text-brand-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z">
                        </path>
                    </svg>
                    Admin Override
                </h3>
                <p class="text-xs text-muted mb-4">Gunakan form ini untuk merubah penugasan, status, atau prioritas
                    secara paksa.</p>

                <form wire:submit="updateTicket" class="flex flex-col gap-4">
                    <div class="form-group">
                        <label class="form-label text-xs">Penugasan Teknisi</label>
                        <select wire:model="technician_id" class="input select text-sm">
                            <option value="">-- Kosongkan (Unassign) --</option>
                            @foreach ($technicians as $tech)
                                <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                            @endforeach
                        </select>
                        @error('technician_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label text-xs">Ubah Status</label>
                        <select wire:model="status" class="input select text-sm">
                            <option value="pending">Pending</option>
                            <option value="in-progress">In Progress</option>
                            <option value="done">Done</option>
                        </select>
                        @error('status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label text-xs">Ubah Prioritas</label>
                        <select wire:model="priority" class="input select text-sm">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High (Urgent)</option>
                        </select>
                        @error('priority')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-full mt-2">
                        <span wire:loading.remove wire:target="updateTicket">Simpan Perubahan</span>
                        <span wire:loading wire:target="updateTicket" class="livewire-loading">Menyimpan...</span>
                    </button>
                </form>
            </div>

            <div class="card p-0">
                <div class="p-4 bg-neutral-50 border-b border-default">
                    <span class="text-xs font-bold text-muted uppercase tracking-wider">Informasi Pelapor</span>
                </div>
                <div class="p-5 flex items-center gap-4">
                    @if ($ticket->user)
                        <div class="avatar avatar-xl avatar-sky">
                            {{ substr($ticket->user->name, 0, 1) }}
                        </div>
                        <div class="w-full">
                            <h4 class="font-bold text-primary mb-0.5">{{ $ticket->user->name }}</h4>
                            <p class="text-xs text-muted font-medium">{{ $ticket->user->email }}</p>
                            <span
                                class="badge badge-outline-brand mt-2 text-[0.65rem]">{{ strtoupper($ticket->user->role) }}</span>
                        </div>
                    @else
                        <div class="text-danger text-sm italic w-full text-center">Akun Pelapor telah dihapus dari
                            sistem.</div>
                    @endif
                </div>
            </div>

            <div class="card p-0">
                <div class="p-4 bg-neutral-50 border-b border-default">
                    <span class="text-xs font-bold text-muted uppercase tracking-wider">Target Asset</span>
                </div>
                <div class="p-5">
                    @if ($ticket->asset)
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <h4 class="font-bold font-mono text-primary text-lg">
                                    {{ $ticket->asset->serial_number }}</h4>
                                <p class="text-xs text-muted">{{ $ticket->asset->brands->name ?? 'No Brand' }}</p>
                            </div>
                            <div class="avatar avatar-md bg-neutral-100 text-muted">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2">
                                    </rect>
                                    <line x1="8" y1="21" x2="16" y2="21"></line>
                                    <line x1="12" y1="17" x2="12" y2="21"></line>
                                </svg>
                            </div>
                        </div>
                        <a href="{{ route('admin.asset.show', $ticket->asset->id) }}" wire:navigate
                            class="btn btn-outline btn-sm w-full">
                            Buka Detail Asset
                        </a>
                    @else
                        <div class="text-danger text-sm italic w-full text-center">Data Asset telah dihapus dari
                            sistem.</div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
