<div class="container-app section-sm">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div class="page-header !mb-0 !border-0 !pb-0">
            <span class="page-header__eyebrow">Area Pengguna</span>
            <h1 class="page-header__title">Pantau Tiket</h1>
        </div>
        <a href="{{ route('user.ticket.index') }}" wire:navigate class="btn btn-outline">
            Kembali ke Daftar
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 flex flex-col gap-6">
            <div class="card p-6">
                <h2 class="font-display font-bold text-2xl mb-2">{{ $ticket->subject }}</h2>
                <div class="flex items-center gap-4 text-sm text-muted mb-6">
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        {{ $ticket->created_at->format('d M Y - H:i') }}
                    </div>
                    <div class="flex items-center gap-1">
                        Prioritas:
                        @if ($ticket->priority === 'high')
                            <strong class="text-danger uppercase">High</strong>
                        @elseif($ticket->priority === 'medium')
                            <strong class="text-warning uppercase">Medium</strong>
                        @else
                            <strong class="text-muted uppercase">Low</strong>
                        @endif
                    </div>
                </div>

                <div class="bg-neutral-50 p-4 border border-default rounded-xl">
                    <span class="text-xs font-bold text-muted uppercase tracking-wider block mb-2">Deskripsi
                        Laporan:</span>
                    <p class="text-primary leading-relaxed whitespace-pre-wrap">{{ $ticket->description }}</p>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="font-display font-bold text-lg mb-4">Suku Cadang yang Diganti</h3>
                @if ($ticket->components->count() > 0)
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Komponen</th>
                                    <th>Jumlah</th>
                                    <th>Catatan Teknisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ticket->components as $component)
                                    <tr>
                                        <td class="font-medium">{{ $component->name }}</td>
                                        <td>{{ $component->pivot->quantity }} Pcs</td>
                                        <td class="text-muted text-sm">{{ $component->pivot->notes ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-4 bg-neutral-50 rounded-xl text-center text-sm text-muted">
                        Belum ada suku cadang yang digunakan dalam perbaikan ini.
                    </div>
                @endif
            </div>

            <div class="card p-6">
                <h3 class="font-display font-bold text-lg mb-6">Riwayat Status (Log)</h3>

                @if ($ticket->tickets_logs->count() > 0)
                    <div class="flex flex-col gap-0">
                        @foreach ($ticket->tickets_logs as $index => $log)
                            <div class="flex gap-4 relative">
                                @if (!$loop->last)
                                    <div class="absolute left-4 top-8 bottom-[-16px] w-0.5 bg-neutral-200"></div>
                                @endif

                                <div
                                    class="avatar avatar-md bg-brand-50 text-brand-500 border-4 border-surface z-10 flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </div>

                                <div class="pb-6 w-full">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1">
                                        <h4 class="font-bold text-sm">
                                            Status berubah ke: <span
                                                class="text-brand-600 uppercase">{{ $log->status_to }}</span>
                                        </h4>
                                        <span
                                            class="text-xs text-muted">{{ $log->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                    <p class="text-sm text-muted">
                                        Diperbarui oleh: <strong>{{ $log->changer->name ?? 'Sistem' }}</strong>
                                    </p>
                                    @if ($log->notes)
                                        <div
                                            class="mt-2 p-3 bg-neutral-50 border border-default rounded-lg text-sm text-primary italic">
                                            "{{ $log->notes }}"
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-muted italic">Belum ada pembaruan status.</p>
                @endif
            </div>
        </div>

        <div class="lg:col-span-1 flex flex-col gap-6">
            <div class="card-gradient-brand text-center">
                <span class="block text-white/80 text-sm font-bold uppercase tracking-wider mb-2">Status Saat Ini</span>
                <h3 class="font-display font-bold text-3xl uppercase tracking-widest mb-4">
                    {{ str_replace('-', ' ', $ticket->status) }}
                </h3>

                <div class="bg-black/20 rounded-xl p-4 backdrop-blur-sm text-left">
                    <span class="block text-xs font-bold text-white/70 uppercase mb-1">Ditugaskan Kepada:</span>
                    @if ($ticket->technician)
                        <div class="flex items-center gap-3">
                            <div class="avatar avatar-sm bg-white text-brand-600">
                                {{ substr($ticket->technician->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-white text-sm">{{ $ticket->technician->name }}</p>
                                <p class="text-xs text-white/80">Teknisi</p>
                            </div>
                        </div>
                    @else
                        <span class="text-sm italic text-white/80">Belum ditugaskan (Menunggu Admin)</span>
                    @endif
                </div>
            </div>

            <div class="card p-0">
                <div class="p-4 bg-neutral-50 border-b border-default">
                    <span class="text-xs font-bold text-muted uppercase tracking-wider">Perangkat Terkait</span>
                </div>
                <div class="p-5 flex items-center gap-4">
                    <div class="avatar avatar-xl avatar-sky">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                    <div>
                        @if ($ticket->asset)
                            <h4 class="font-bold font-mono text-primary mb-1">{{ $ticket->asset->serial_number }}</h4>
                            <p class="text-xs text-muted">{{ $ticket->asset->brands->name ?? 'No Brand' }}</p>
                            <a href="{{ route('user.asset.show', $ticket->asset->id) }}" wire:navigate
                                class="text-brand-500 text-xs font-semibold hover:underline mt-2 inline-block">Lihat
                                Detail Alat &rarr;</a>
                        @else
                            <span class="text-sm italic text-danger">Data Asset telah dihapus.</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
