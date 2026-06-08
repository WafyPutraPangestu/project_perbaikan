<div class="container-app section-sm">
    <div
        class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-6 border-b border-default pb-4">
        <div class="page-header !mb-0 !border-0 !pb-0 !pt-0">
            <span class="page-header__eyebrow">Sistem Admin</span>
            <h1 class="page-header__title">Dashboard Terpusat</h1>
            <p class="page-header__description text-sm mt-1">Pantau performa perbaikan, metrik teknisi, dan inventaris
                komponen.</p>
        </div>

        <div class="flex gap-3 w-full md:w-auto bg-neutral-50 p-2 rounded-xl border border-default">
            <div class="form-group w-full md:w-32">
                <select wire:model.live="selectedYear" class="input select !py-1.5 !text-sm !bg-surface">
                    @foreach ($availableYears as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group w-full md:w-40">
                <select wire:model.live="selectedMonth" class="input select !py-1.5 !text-sm !bg-surface">
                    <option value="all">Semua Bulan</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}">{{ Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="tabs tabs--underline mb-8 overflow-x-auto">
        <div class="tabs__list w-full md:w-auto">
            <button wire:click="$set('activeTab', 'overview')"
                class="tabs__tab {{ $activeTab === 'overview' ? 'active' : '' }}">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Overview
                </div>
            </button>
            <button wire:click="$set('activeTab', 'retrospective')"
                class="tabs__tab {{ $activeTab === 'retrospective' ? 'active' : '' }}">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                    </svg>
                    Retrospective
                </div>
            </button>
            <button wire:click="$set('activeTab', 'technicians')"
                class="tabs__tab {{ $activeTab === 'technicians' ? 'active' : '' }}">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Performa Teknisi
                </div>
            </button>
            <button wire:click="$set('activeTab', 'inventory')"
                class="tabs__tab {{ $activeTab === 'inventory' ? 'active' : '' }}">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                    Inventory Suku Cadang
                </div>
            </button>
        </div>
    </div>

    <div class="animate-fade-in-up">

        @if ($activeTab === 'overview')

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="card-stat">
                    <div class="card-stat__icon card-stat__icon--brand">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <div>
                        <span class="card-stat__label">Total Tiket Masuk</span>
                        <span class="card-stat__value block mt-1">{{ number_format($kpis['total_tickets']) }}</span>
                    </div>
                </div>

                <div class="card-stat">
                    <div class="card-stat__icon card-stat__icon--lime">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <div>
                        <span class="card-stat__label">Tiket Selesai (Done)</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="card-stat__value">{{ number_format($kpis['done']) }}</span>
                            <span
                                class="text-xs font-bold text-success bg-success/10 px-2 py-0.5 rounded-full">{{ $kpis['resolution_rate'] }}%
                                Rate</span>
                        </div>
                    </div>
                </div>

                <div class="card-stat">
                    <div class="card-stat__icon card-stat__icon--coral">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div>
                        <span class="card-stat__label">Antrean & Proses</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span
                                class="card-stat__value">{{ number_format($kpis['pending'] + $kpis['in_progress']) }}</span>
                        </div>
                    </div>
                </div>

                <div class="card-stat">
                    <div class="card-stat__icon card-stat__icon--sky">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div>
                        <span class="card-stat__label">Rata-rata Waktu Selesai</span>
                        <span
                            class="card-stat__value block mt-1">{{ $kpis['avg_resolution_h'] ? $kpis['avg_resolution_h'] . ' Jam' : '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="card lg:col-span-1">
                    <h3 class="font-display font-bold text-lg mb-4">Prioritas Tiket</h3>
                    @if (empty($priorityBreak))
                        <p class="text-sm text-muted italic">Belum ada data pada periode ini.</p>
                    @else
                        <div class="flex flex-col gap-4">
                            @foreach (['high' => 'danger', 'medium' => 'warning', 'low' => 'neutral'] as $pri => $color)
                                @php $count = data_get($priorityBreak, $pri, 0); @endphp
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span
                                            class="font-semibold uppercase text-{{ $color }}">{{ $pri }}</span>
                                        <span class="font-bold">{{ $count }} Tiket</span>
                                    </div>
                                    <div class="progress progress--sm">
                                        <div class="progress__bar bg-{{ $color }}"
                                            style="width: {{ $kpis['total_tickets'] > 0 ? ($count / $kpis['total_tickets']) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="card lg:col-span-2">
                    <h3 class="font-display font-bold text-lg mb-4">Tren Tiket per Bulan ({{ $selectedYear }})</h3>
                    <div class="w-full overflow-x-auto">
                        <div class="min-w-[600px] flex items-end gap-2 h-40 pt-4">
                            @foreach ($monthlyTrend as $m)
                                @php
                                    $mTotal = $m['pending'] + $m['in_progress'] + $m['done'] + $m['cancelled'];
                                    $maxTotal = max(
                                        array_sum(array_column($monthlyTrend, 'pending')) +
                                            array_sum(array_column($monthlyTrend, 'in_progress')) +
                                            array_sum(array_column($monthlyTrend, 'done')),
                                        1,
                                    ); // fallback 1 to prevent div by 0 for UI max
                                    // Local max for scaling:
                                    $localMax = 0;
                                    foreach ($monthlyTrend as $t) {
                                        $tt = $t['pending'] + $t['in_progress'] + $t['done'];
                                        if ($tt > $localMax) {
                                            $localMax = $tt;
                                        }
                                    }
                                    if ($localMax == 0) {
                                        $localMax = 1;
                                    }
                                    $heightPercent = ($mTotal / $localMax) * 100;
                                @endphp
                                <div class="flex-1 flex flex-col items-center gap-2 group cursor-pointer"
                                    data-tooltip="Total: {{ $mTotal }}">
                                    <div class="w-full bg-neutral-100 rounded-t-md relative flex flex-col justify-end overflow-hidden"
                                        style="height: 100%; min-height: 100px;">
                                        @if ($mTotal > 0)
                                            <div style="height: {{ $heightPercent }}%; width: 100%;"
                                                class="flex flex-col justify-end">
                                                <div class="bg-success w-full transition-all"
                                                    style="height: {{ ($m['done'] / $mTotal) * 100 }}%"
                                                    title="Done: {{ $m['done'] }}"></div>
                                                <div class="bg-warning w-full transition-all"
                                                    style="height: {{ (($m['pending'] + $m['in_progress']) / $mTotal) * 100 }}%"
                                                    title="Proses: {{ $m['pending'] + $m['in_progress'] }}"></div>
                                            </div>
                                        @endif
                                    </div>
                                    <span class="text-xs text-muted font-medium">{{ $m['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex gap-4 mt-4 justify-center text-xs text-muted">
                            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-sm bg-success"></span>
                                Selesai</span>
                            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-sm bg-warning"></span>
                                Pending / Proses</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-0">
                <div class="p-5 border-b border-default flex justify-between items-center">
                    <h3 class="font-display font-bold text-lg">Tiket Terbaru Masuk</h3>
                </div>
                <div class="table-wrapper !border-0 !rounded-none">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Asset / Masalah</th>
                                <th>Pelapor</th>
                                <th>Teknisi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTickets as $ticket)
                                <tr>
                                    <td class="text-xs text-muted">{{ $ticket->created_at->format('d M Y') }}</td>
                                    <td>
                                        <span
                                            class="font-mono text-sm text-primary">{{ data_get($ticket->asset, 'serial_number', 'N/A') }}</span>
                                        <span
                                            class="block text-xs font-bold text-muted truncate max-w-[200px]">{{ $ticket->subject }}</span>
                                    </td>
                                    <td class="text-sm">{{ data_get($ticket->user, 'name', 'Admin') }}</td>
                                    <td class="text-sm">
                                        @if ($ticket->technician)
                                            <span
                                                class="text-brand-600 font-medium">{{ $ticket->technician->name }}</span>
                                        @else
                                            <span class="text-muted italic text-xs">Belum di-assign</span>
                                        @endif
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-6">Belum ada data tiket.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif($activeTab === 'retrospective')
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="card">
                    <h3 class="font-display font-bold text-lg mb-5">Performa Kuartal (Quarterly) - {{ $selectedYear }}
                    </h3>
                    <div class="flex flex-col gap-4">
                        @foreach ($quarterly as $q)
                            <div
                                class="bg-neutral-50 p-4 border border-default rounded-xl flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-primary block mb-1">{{ $q['label'] }}</span>
                                    <span class="text-sm text-muted">Total: {{ $q['total'] }} Tiket | Selesai:
                                        {{ $q['done'] }}</span>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="font-display font-bold text-xl {{ $q['rate'] >= 80 ? 'text-success' : ($q['rate'] >= 50 ? 'text-warning' : 'text-danger') }}">{{ $q['rate'] }}%</span>
                                    <span class="text-xs text-muted block">Resolution Rate</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card p-0 h-fit">
                    <div class="p-5 border-b border-default">
                        <h3 class="font-display font-bold text-lg">Year-over-Year Summary</h3>
                    </div>
                    <div class="table-wrapper !border-0 !rounded-none">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Total Laporan</th>
                                    <th>Rate Selesai</th>
                                    <th>Rata-rata Waktu</th>
                                    <th>Komponen Dipakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (array_reverse($retrospective) as $y)
                                    <tr class="{{ $y['year'] == $selectedYear ? 'bg-brand-50/50' : '' }}">
                                        <td class="font-bold text-primary">{{ $y['year'] }}</td>
                                        <td>{{ $y['total'] }}</td>
                                        <td>
                                            <span
                                                class="badge {{ $y['rate'] >= 80 ? 'badge-success' : 'badge-warning' }}">{{ $y['rate'] }}%</span>
                                        </td>
                                        <td class="text-sm text-muted">
                                            {{ $y['avg_hours'] ? $y['avg_hours'] . ' Jam' : '-' }}</td>
                                        <td class="text-sm">{{ $y['comp_used'] }} Pcs</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @elseif($activeTab === 'technicians')
            <div class="card p-0">
                <div class="p-5 border-b border-default">
                    <h3 class="font-display font-bold text-lg">Top Performa Teknisi (All Time)</h3>
                    <p class="text-sm text-muted">Daftar teknisi berdasarkan penyelesaian tiket terbanyak.</p>
                </div>
                <div class="table-wrapper !border-0 !rounded-none">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>Nama Teknisi</th>
                                <th>Total Ditugaskan</th>
                                <th>Selesai (Done)</th>
                                <th class="w-1/3">Completion Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topTechnicians as $index => $tech)
                                <tr>
                                    <td class="font-bold text-muted">#{{ $index + 1 }}</td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="avatar avatar-sm avatar-brand">
                                                {{ substr(data_get($tech, 'name'), 0, 1) }}</div>
                                            <span
                                                class="font-medium text-primary">{{ data_get($tech, 'name') }}</span>
                                        </div>
                                    </td>
                                    <td>{{ data_get($tech, 'assigned') }} Tiket</td>
                                    <td class="font-bold text-success">{{ data_get($tech, 'done') }} Tiket</td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="progress progress--sm w-full">
                                                <div class="progress__bar bg-brand-500"
                                                    style="width: {{ data_get($tech, 'rate') }}%"></div>
                                            </div>
                                            <span
                                                class="text-xs font-bold text-muted w-8">{{ data_get($tech, 'rate') }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-6">Belum ada data teknisi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif($activeTab === 'inventory')
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="card p-0 border-t-4 border-t-danger">
                    <div class="p-5 border-b border-default flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" class="text-danger" stroke-width="2">
                            <path
                                d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                            </path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <h3 class="font-display font-bold text-lg">Peringatan Stok Menipis</h3>
                    </div>
                    <div class="p-5">
                        @if (empty($lowStock))
                            <div class="alert alert-success">
                                <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" width="20"
                                    height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                <div>Semua stok komponen dalam batas aman (> 5).</div>
                            </div>
                        @else
                            <ul class="flex flex-col gap-3">
                                @foreach ($lowStock as $item)
                                    <li
                                        class="flex justify-between items-center bg-danger/5 border border-danger/20 p-3 rounded-lg">
                                        <span class="font-medium text-primary">{{ data_get($item, 'name') }}</span>
                                        <span class="badge badge-danger">Sisa: {{ data_get($item, 'stock') }}
                                            Pcs</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <div class="card p-0">
                    <div class="p-5 border-b border-default">
                        <h3 class="font-display font-bold text-lg">Komponen Paling Sering Digunakan</h3>
                    </div>
                    <div class="table-wrapper !border-0 !rounded-none">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Suku Cadang / Komponen</th>
                                    <th class="text-right">Total Digunakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topComponents as $comp)
                                    <tr>
                                        <td class="font-medium text-primary">{{ data_get($comp, 'name') }}</td>
                                        <td class="text-right">
                                            <span
                                                class="font-bold text-sky-600 bg-sky-50 px-3 py-1 rounded-full text-xs">{{ data_get($comp, 'total_used') }}
                                                Pcs</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-6">Belum ada komponen yang
                                            digunakan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        @endif

    </div>
</div>
