<div class="container-app section-sm">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div class="page-header !mb-0 !border-0 !pb-0">
            <span class="page-header__eyebrow">Manajemen</span>
            <h1 class="page-header__title">Detail Asset</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.asset.edit', $asset->id) }}" wire:navigate class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Edit Asset
            </a>
            <a href="{{ route('admin.asset.index') }}" wire:navigate class="btn btn-outline">Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 flex flex-col gap-6">
            <div class="card p-0">
                <div class="p-6 bg-neutral-50 border-b border-default text-center">
                    <div class="avatar avatar-2xl avatar-brand mb-4 mx-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                    <h2 class="font-display font-bold text-xl">{{ $asset->serial_number }}</h2>
                    <p class="text-muted text-sm">{{ $asset->brands->name ?? 'No Brand' }}</p>

                    <div class="mt-4">
                        @if ($asset->status === 'active')
                            <span class="badge badge-success badge-dot">Active</span>
                        @elseif($asset->status === 'maintenance')
                            <span class="badge badge-warning badge-dot">Maintenance</span>
                        @else
                            <span class="badge badge-danger badge-dot">{{ ucfirst($asset->status) }}</span>
                        @endif
                    </div>
                </div>

                <div class="p-6 flex flex-col gap-4">
                    <div>
                        <span class="text-xs font-bold text-muted uppercase tracking-wider block mb-1">Pengguna /
                            Pemilik</span>
                        @if ($asset->user)
                            <div class="flex items-center gap-3 mt-2">
                                <div class="avatar avatar-sm avatar-sky">
                                    {{ substr($asset->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-sm">{{ $asset->user->name }}</p>
                                    <p class="text-xs text-muted">{{ $asset->user->email }}</p>
                                </div>
                            </div>
                        @else
                            <span class="text-sm italic text-muted">Tersedia di Gudang</span>
                        @endif
                    </div>

                    <div class="divider !my-1"></div>

                    <div>
                        <span
                            class="text-xs font-bold text-muted uppercase tracking-wider block mb-2">Spesifikasi</span>

                        @php
                            // Cek apakah spesifikasi berbentuk string JSON, jika iya decode jadi array
                            $specs = is_string($asset->specifications)
                                ? json_decode($asset->specifications, true)
                                : $asset->specifications;
                        @endphp

                        @if (!empty($specs) && is_array($specs))
                            <ul class="text-sm flex flex-col gap-2">
                                @foreach ($specs as $key => $value)
                                    <li
                                        class="flex justify-between items-start border-b border-default border-dashed pb-1">
                                        <span class="text-muted capitalize">{{ str_replace('_', ' ', $key) }}</span>
                                        <span class="font-medium text-right max-w-[60%]">
                                            {{ is_array($value) ? json_encode($value) : $value }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <span class="text-sm italic text-muted">Tidak ada spesifikasi tercatat.</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="card h-full">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-display font-bold text-lg">Riwayat Tiket Perbaikan</h3>
                    <span class="badge badge-outline-brand">{{ $asset->tickets->count() }} Tiket</span>
                </div>

                @if ($asset->tickets->count() > 0)
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Teknisi</th>
                                    <th>Status</th>
                                    <th>Prioritas</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($asset->tickets as $ticket)
                                    <tr>
                                        <td class="font-medium">{{ $ticket->subject }}</td>
                                        <td>
                                            @if ($ticket->technician)
                                                {{ $ticket->technician->name }}
                                            @else
                                                <span class="text-muted text-xs italic">Belum ditugaskan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($ticket->status === 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @elseif($ticket->status === 'in-progress')
                                                <span class="badge badge-sky">In Progress</span>
                                            @elseif($ticket->status === 'done')
                                                <span class="badge badge-success">Done</span>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div
                        class="flex flex-col items-center justify-center py-12 text-center border-2 border-dashed border-default rounded-xl">
                        <div class="avatar avatar-lg bg-neutral-100 text-muted mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                        </div>
                        <h4 class="font-bold text-neutral-700">Belum ada riwayat perbaikan</h4>
                        <p class="text-sm text-muted mt-1 max-w-sm">Asset ini belum pernah dilaporkan rusak atau
                            dibuatkan tiket perbaikan.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
