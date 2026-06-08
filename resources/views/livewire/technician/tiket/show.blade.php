<div class="container-app section-sm">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div class="page-header !mb-0 !border-0 !pb-0">
            <span class="page-header__eyebrow">Workspace Teknisi</span>
            <h1 class="page-header__title">Detail Perbaikan</h1>
        </div>
        <a href="{{ route('technician.tiket.index') }}" wire:navigate class="btn btn-outline">
            Kembali ke Daftar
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

    @if (session()->has('error'))
        <div class="alert alert-danger mb-6">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="15" y1="9" x2="9" y2="15"></line>
                <line x1="9" y1="9" x2="15" y2="15"></line>
            </svg>
            <div>
                <div class="alert-title">Gagal!</div>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 flex flex-col gap-6">

            <div class="card p-6 border-l-4 border-l-brand-500">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="font-display font-bold text-2xl">{{ $ticket->subject }}</h2>
                    @if ($ticket->priority === 'high')
                        <span class="badge badge-danger">Urgent</span>
                    @endif
                </div>
                <div
                    class="bg-neutral-50 p-4 rounded-xl border border-default text-primary whitespace-pre-wrap leading-relaxed">
                    {{ $ticket->description }}</div>

                <div class="mt-4 flex gap-4 text-sm text-muted">
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        Pelapor: <strong>{{ $ticket->user->name ?? 'Admin / Tanpa User' }}</strong>
                    </div>
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        Dilaporkan: {{ $ticket->created_at->format('d M Y') }}
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="font-display font-bold text-lg mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="#d926eb" stroke-width="2">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                    </svg>
                    Pembaruan Progres (Log)
                </h3>
                <form wire:submit="updateStatus" class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label">Ubah Status Menjadi</label>
                            <select wire:model="new_status" class="input select">
                                <option value="pending">Pending (Menunggu)</option>
                                <option value="in-progress">In Progress (Sedang Dikerjakan)</option>
                                <option value="done">Done (Selesai)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Catatan Perbaikan <span class="form-label-optional">(Wajib jika
                                    ada perubahan)</span></label>
                            <input type="text" wire:model="status_notes" class="input"
                                placeholder="Cth: Mengganti thermal paste, install ulang OS...">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-fit mt-2">
                        <span wire:loading.remove wire:target="updateStatus">Simpan Pembaruan</span>
                        <span wire:loading wire:target="updateStatus" class="livewire-loading">Menyimpan...</span>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-default border-dashed">
                    <span class="text-xs font-bold text-muted uppercase tracking-wider block mb-4">Riwayat Perubahan
                        Status</span>
                    <div class="flex flex-col gap-3">
                        @forelse($ticket->tickets_logs as $log)
                            <div
                                class="flex justify-between items-start text-sm bg-neutral-50 p-3 rounded-lg border border-default">
                                <div>
                                    <span class="badge badge-outline-brand mb-1">{{ strtoupper($log->status_from) }}
                                        &rarr; {{ strtoupper($log->status_to) }}</span>
                                    <p class="text-primary italic mt-1 text-xs">"{{ $log->notes ?? 'Tanpa catatan' }}"
                                    </p>
                                </div>
                                <span class="text-xs text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        @empty
                            <p class="text-xs italic text-muted">Belum ada riwayat update status.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 flex flex-col gap-6">

            <div class="card p-0">
                <div class="p-4 bg-neutral-50 border-b border-default text-center">
                    <span class="text-xs font-bold text-muted uppercase tracking-wider block mb-2">Target
                        Perbaikan</span>
                    <h3 class="font-display font-bold text-xl font-mono text-primary">
                        {{ $ticket->asset->serial_number ?? 'N/A' }}</h3>
                    <p class="text-sm text-muted">{{ $ticket->asset->brands->name ?? 'No Brand' }}</p>
                </div>
                <div class="p-4 text-sm">
                    @php
                        // Memastikan format spesifikasi menjadi array
                        $specs =
                            $ticket->asset && is_string($ticket->asset->specifications)
                                ? json_decode($ticket->asset->specifications, true)
                                : $ticket->asset->specifications ?? null;
                    @endphp

                    @if (!empty($specs) && is_array($specs))
                        <ul class="flex flex-col gap-2">
                            @foreach ($specs as $key => $value)
                                <li
                                    class="flex justify-between items-start border-b border-default border-dashed pb-1">
                                    <span class="text-muted capitalize">{{ str_replace('_', ' ', $key) }}</span>
                                    <span class="font-medium text-right text-primary max-w-[60%]">
                                        {{ is_array($value) ? json_encode($value) : $value }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-sm italic text-muted block text-center">Tidak ada spesifikasi
                            tercatat.</span>
                    @endif
                </div>
            </div>

            <div class="card p-6 border-t-4 border-t-sky-400">
                <h3 class="font-display font-bold text-lg mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="#36caff" stroke-width="2">
                        <path
                            d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z">
                        </path>
                    </svg>
                    Gunakan Suku Cadang
                </h3>

                <form wire:submit="addComponent" class="flex flex-col gap-4">
                    <div class="form-group">
                        <label class="form-label">Komponen Tersedia</label>
                        <select wire:model="selected_component"
                            class="input select @error('selected_component') error @enderror">
                            <option value="">-- Pilih Komponen --</option>
                            @foreach ($availableComponents as $comp)
                                <option value="{{ $comp->id }}">{{ $comp->name }} (Sisa Stok:
                                    {{ $comp->stock }})</option>
                            @endforeach
                        </select>
                        @error('selected_component')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jumlah Digunakan (Qty)</label>
                        <input type="number" wire:model="component_qty" min="1"
                            class="input @error('component_qty') error @enderror">
                        @error('component_qty')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan Pemasangan <span
                                class="form-label-optional">(Opsional)</span></label>
                        <input type="text" wire:model="component_notes" class="input"
                            placeholder="Cth: Dipasang di slot 1">
                    </div>

                    <button type="submit" class="btn btn-sky w-full mt-2"
                        {{ $ticket->status === 'done' ? 'disabled' : '' }}>
                        <span wire:loading.remove wire:target="addComponent">+ Catat Komponen</span>
                        <span wire:loading wire:target="addComponent" class="livewire-loading">Memproses...</span>
                    </button>

                    @if ($ticket->status === 'done')
                        <span class="text-xs text-danger text-center mt-1 font-semibold">Tiket telah selesai. Tidak
                            dapat menambah komponen.</span>
                    @endif
                </form>

                <div class="mt-6 pt-5 border-t border-default border-dashed">
                    <span class="text-xs font-bold text-muted uppercase tracking-wider block mb-3">Suku Cadang
                        Terpakai:</span>
                    @if ($ticket->components->count() > 0)
                        <ul class="flex flex-col gap-2">
                            @foreach ($ticket->components as $item)
                                <li class="text-sm bg-sky-50/50 p-3 border border-sky-100 rounded-lg">
                                    <div class="flex justify-between items-start font-bold text-sky-900 mb-1">
                                        <span>{{ $item->name }}</span>
                                        <span class="badge badge-sky">{{ $item->pivot->quantity }} Pcs</span>
                                    </div>
                                    @if ($item->pivot->notes)
                                        <p class="text-xs text-sky-700 italic border-t border-sky-100 pt-1 mt-1">
                                            Catatan: {{ $item->pivot->notes }}
                                        </p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-xs italic text-muted text-center py-2 bg-neutral-50 rounded-lg">Belum ada suku
                            cadang yang digunakan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
