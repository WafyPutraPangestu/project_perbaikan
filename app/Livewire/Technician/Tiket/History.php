<?php

namespace App\Livewire\Technician\Tiket;

use App\Models\tickets;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Riwayat Perbaikan')]
class History extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    #[Url(history: true)]
    public $filterPeriod = 'this_month'; // Default bulan ini: all, today, this_month, this_year, custom

    #[Url(history: true)]
    public $filterStatus = 'all'; // all, pending, in-progress, done

    #[Url(history: true)]
    public $dateStart = '';

    #[Url(history: true)]
    public $dateEnd = '';

    public $perPage = 10;

    // Reset pagination ketika filter berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingFilterPeriod()
    {
        $this->resetPage();
    }
    public function updatingFilterStatus()
    {
        $this->resetPage();
    }
    public function updatingDateStart()
    {
        $this->resetPage();
    }
    public function updatingDateEnd()
    {
        $this->resetPage();
    }

    public function render()
    {
        // 1. Query Dasar: Hanya tiket milik teknisi ini
        $baseQuery = tickets::query()->where('technician_id', Auth::id());

        // 2. Terapkan Pencarian (Search)
        if ($this->search) {
            $baseQuery->where(function ($q) {
                $q->where('subject', 'like', '%' . $this->search . '%')
                    ->orWhereHas('asset', function ($assetQ) {
                        $assetQ->where('serial_number', 'like', '%' . $this->search . '%');
                    });
            });
        }

        // 3. Terapkan Filter Periode (Waktu)
        $dateColumn = 'created_at'; // Kita hitung berdasarkan tanggal tiket dibuat

        switch ($this->filterPeriod) {
            case 'today':
                $baseQuery->whereDate($dateColumn, Carbon::today());
                break;
            case 'this_month':
                $baseQuery->whereMonth($dateColumn, Carbon::now()->month)
                    ->whereYear($dateColumn, Carbon::now()->year);
                break;
            case 'this_year':
                $baseQuery->whereYear($dateColumn, Carbon::now()->year);
                break;
            case 'custom':
                if ($this->dateStart && $this->dateEnd) {
                    $baseQuery->whereBetween($dateColumn, [
                        Carbon::parse($this->dateStart)->startOfDay(),
                        Carbon::parse($this->dateEnd)->endOfDay()
                    ]);
                }
                break;
        }

        // 4. Hitung Statistik (Sebelum filter status diterapkan)
        $totalTickets = (clone $baseQuery)->count();
        $doneTickets = (clone $baseQuery)->where('status', 'done')->count();
        $progressTickets = (clone $baseQuery)->whereIn('status', ['pending', 'in-progress'])->count();

        // 5. Terapkan Filter Status untuk Tabel
        if ($this->filterStatus !== 'all') {
            $baseQuery->where('status', $this->filterStatus);
        }

        // 6. Eksekusi Query untuk Pagination
        $tickets = $baseQuery->with(['asset.brands', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.technician.tiket.history', [
            'tickets' => $tickets,
            'totalTickets' => $totalTickets,
            'doneTickets' => $doneTickets,
            'progressTickets' => $progressTickets,
        ]);
    }
}
