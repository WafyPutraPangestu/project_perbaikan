<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Asset;
use App\Models\Tickets;
use App\Models\User;
use App\Models\Components;
use App\Models\Brands;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Dashboard extends Component
{
    // ── Filters ──────────────────────────────────────────────────
    public int    $selectedYear;
    public string $selectedMonth = 'all';
    public string $activeTab     = 'overview';   // overview | retrospective | technicians | inventory

    // ── Retrospective ────────────────────────────────────────────
    public string $retroPeriod = 'monthly';      // monthly | quarterly | yearly

    public function mount(): void
    {
        $this->selectedYear = now()->year;
    }

    // ── Overview KPIs ─────────────────────────────────────────────
    public function getKpisProperty(): array
    {
        $now   = now();
        $start = $this->selectedMonth === 'all'
            ? Carbon::create($this->selectedYear)->startOfYear()
            : Carbon::create($this->selectedYear, (int) $this->selectedMonth)->startOfMonth();
        $end = $this->selectedMonth === 'all'
            ? Carbon::create($this->selectedYear)->endOfYear()
            : Carbon::create($this->selectedYear, (int) $this->selectedMonth)->endOfMonth();

        $tickets     = Tickets::whereBetween('created_at', [$start, $end]);
        $totalTicket = $tickets->count();
        $done        = (clone $tickets)->where('status', 'done')->count();
        $pending     = (clone $tickets)->where('status', 'pending')->count();
        $inProgress  = (clone $tickets)->where('status', 'in-progress')->count();

        // Avg resolution time in hours for done tickets in period
        $avgResolution = Tickets::whereBetween('created_at', [$start, $end])
            ->where('status', 'done')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_hours')
            ->value('avg_hours');

        // Component usage total quantity in period
        $componentUsed = DB::table('component_ticket')
            ->join('tickets', 'tickets.id', '=', 'component_ticket.tickets_id')
            ->whereBetween('tickets.created_at', [$start, $end])
            ->sum('component_ticket.quantity');

        return [
            'total_tickets'    => $totalTicket,
            'done'             => $done,
            'pending'          => $pending,
            'in_progress'      => $inProgress,
            'resolution_rate'  => $totalTicket > 0 ? round(($done / $totalTicket) * 100, 1) : 0,
            'avg_resolution_h' => $avgResolution ? round($avgResolution, 1) : null,
            'component_used'   => $componentUsed,
            'total_assets'     => Asset::count(),
            'total_users'      => User::where('role', 'user')->count(),
            'total_technicians' => User::where('role', 'teknisi')->count(),
        ];
    }

    // ── Monthly Trend (for selected year) ────────────────────────
    public function getMonthlyTrendProperty(): array
    {
        $rows = Tickets::whereYear('created_at', $this->selectedYear)
            ->selectRaw('MONTH(created_at) as month, status, COUNT(*) as total')
            ->groupBy('month', 'status')
            ->get();

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[$m] = ['label' => Carbon::create(null, $m)->format('M'), 'pending' => 0, 'in_progress' => 0, 'done' => 0, 'cancelled' => 0];
        }
        foreach ($rows as $r) {
            $months[$r->month][$r->status] = $r->total;
        }
        return array_values($months);
    }

    // ── Priority Breakdown ────────────────────────────────────────
    public function getPriorityBreakdownProperty(): array
    {
        $start = Carbon::create($this->selectedYear)->startOfYear();
        $end   = Carbon::create($this->selectedYear)->endOfYear();

        return Tickets::whereBetween('created_at', [$start, $end])
            ->selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority')
            ->toArray();
    }

    // ── Top Technicians ───────────────────────────────────────────
    public function getTopTechniciansProperty(): array
    {
        return User::where('role', 'teknisi')
            ->withCount([
                'assignedTickets as total_assigned',
                'assignedTickets as total_done' => fn($q) => $q->where('status', 'done'),
            ])
            ->orderByDesc('total_done')
            ->limit(10)
            ->get()
            ->map(fn($t) => [
                'name'     => $t->name,
                'assigned' => $t->total_assigned,
                'done'     => $t->total_done,
                'rate'     => $t->total_assigned > 0 ? round(($t->total_done / $t->total_assigned) * 100) : 0,
            ])
            ->toArray();
    }

    // ── Low-Stock Components ──────────────────────────────────────
    public function getLowStockProperty(): array
    {
        return Components::where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(8)
            ->get(['name', 'stock'])
            ->toArray();
    }

    // ── Top Used Components ───────────────────────────────────────
    public function getTopComponentsProperty(): array
    {
        return DB::table('component_ticket')
            ->join('components', 'components.id', '=', 'component_ticket.components_id')
            ->selectRaw('components.name, SUM(component_ticket.quantity) as total_used')
            ->groupBy('components.id', 'components.name')
            ->orderByDesc('total_used')
            ->limit(8)
            ->get()
            ->toArray();
    }

    // ── Retrospective: year-over-year summary ─────────────────────
    public function getRetrospectiveProperty(): array
    {
        $currentYear = $this->selectedYear;
        $years = range(max(2020, $currentYear - 4), $currentYear);
        $data  = [];

        foreach ($years as $yr) {
            $tickets   = Tickets::whereYear('created_at', $yr);
            $total     = (clone $tickets)->count();
            $done      = (clone $tickets)->where('status', 'done')->count();
            $avg       = Tickets::whereYear('created_at', $yr)
                ->where('status', 'done')
                ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_h')
                ->value('avg_h');
            $compUsed = DB::table('component_ticket')
                ->join('tickets', 'tickets.id', '=', 'component_ticket.tickets_id')
                ->whereYear('tickets.created_at', $yr)
                ->sum('component_ticket.quantity');

            $data[] = [
                'year'         => $yr,
                'total'        => $total,
                'done'         => $done,
                'rate'         => $total > 0 ? round(($done / $total) * 100, 1) : 0,
                'avg_hours'    => $avg ? round($avg, 1) : null,
                'comp_used'    => $compUsed,
            ];
        }
        return $data;
    }

    // ── Quarterly Breakdown ───────────────────────────────────────
    public function getQuarterlyProperty(): array
    {
        $data = [];
        for ($q = 1; $q <= 4; $q++) {
            $startMonth = ($q - 1) * 3 + 1;
            $start = Carbon::create($this->selectedYear, $startMonth)->startOfMonth();
            $end   = (clone $start)->addMonths(3)->subDay()->endOfDay();

            $tickets = Tickets::whereBetween('created_at', [$start, $end]);
            $total   = (clone $tickets)->count();
            $done    = (clone $tickets)->where('status', 'done')->count();

            $data[] = [
                'label' => "Q{$q} {$this->selectedYear}",
                'total' => $total,
                'done'  => $done,
                'rate'  => $total > 0 ? round(($done / $total) * 100, 1) : 0,
            ];
        }
        return $data;
    }

    // ── Available Years ───────────────────────────────────────────
    public function getAvailableYearsProperty(): array
    {
        $minYear = Tickets::min(DB::raw('YEAR(created_at)')) ?? now()->year;
        return range(now()->year, max((int) $minYear, now()->year - 5));
    }

    // ── Recent Tickets ────────────────────────────────────────────
    public function getRecentTicketsProperty()
    {
        return Tickets::with(['user', 'asset.brands', 'technician'])
            ->latest()
            ->limit(7)
            ->get();
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'kpis'            => $this->kpis,
            'monthlyTrend'    => $this->monthlyTrend,
            'priorityBreak'   => $this->priorityBreakdown,
            'topTechnicians'  => $this->topTechnicians,
            'lowStock'        => $this->lowStock,
            'topComponents'   => $this->topComponents,
            'retrospective'   => $this->retrospective,
            'quarterly'       => $this->quarterly,
            'availableYears'  => $this->availableYears,
            'recentTickets'   => $this->recentTickets,
        ]);
    }
}
