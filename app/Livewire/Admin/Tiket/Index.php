<?php

namespace App\Livewire\Admin\Tiket;

use App\Models\Tickets;
use App\Models\User;
use App\Models\Tickets_logs; // Jika Anda ingin mencatat log penugasan
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manajemen Tiket Masuk')]
class Index extends Component
{
    use WithPagination;

    #[Url(history: true)] public $search = '';
    #[Url(history: true)] public $status = 'all';
    #[Url(history: true)] public $priority = 'all';
    #[Url(history: true)] public $assignment = 'all'; // all, unassigned, assigned
    public $perPage = 10;

    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingStatus()
    {
        $this->resetPage();
    }
    public function updatingPriority()
    {
        $this->resetPage();
    }
    public function updatingAssignment()
    {
        $this->resetPage();
    }

    public function assignTechnician($ticketId, $technicianId)
    {
        $ticket = Tickets::findOrFail($ticketId);
        $oldTechnician = $ticket->technician_id;

        DB::transaction(function () use ($ticket, $technicianId, $oldTechnician) {
            $ticket->update([
                'technician_id' => $technicianId ?: null,
            ]);

            // Opsional: Catat di log bahwa Admin mengubah penugasan teknisi
            $techName = $technicianId ? User::find($technicianId)->name : 'Belum Ditugaskan';
            Tickets_logs::create([
                'ticket_id' => $ticket->id,
                'status_from' => $ticket->status,
                'status_to' => $ticket->status,
                'changed_by_id' => Auth::id(),
                'notes' => 'Admin mengubah penugasan teknisi menjadi: ' . $techName
            ]);
        });

        session()->flash('message', 'Teknisi berhasil ditugaskan untuk tiket tersebut.');
    }

    public function delete($id)
    {
        Tickets::findOrFail($id)->delete();
        session()->flash('message', 'Tiket berhasil dihapus dari sistem.');
    }

    public function render()
    {
        $query = Tickets::with(['user', 'asset.brands', 'technician']);

        // Filter Pencarian (Subjek, SN Asset, Nama Pelapor)
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('subject', 'like', "%{$this->search}%")
                    ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$this->search}%"))
                    ->orWhereHas('asset', fn($aq) => $aq->where('serial_number', 'like', "%{$this->search}%"));
            });
        }

        // Filter Status
        if ($this->status !== 'all') {
            $query->where('status', $this->status);
        }

        // Filter Prioritas
        if ($this->priority !== 'all') {
            $query->where('priority', $this->priority);
        }

        // Filter Status Penugasan
        if ($this->assignment === 'unassigned') {
            $query->whereNull('technician_id');
        } elseif ($this->assignment === 'assigned') {
            $query->whereNotNull('technician_id');
        }

        $tickets = $query->orderByRaw("FIELD(status, 'pending', 'in-progress', 'done')")
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.admin.tiket.index', [
            'tickets' => $tickets,
            'technicians' => User::query()->where('role', 'teknisi')->get(),
            'countUnassigned' => Tickets::whereNull('technician_id')->count(),
            'countPending' => Tickets::query()->where('status', 'pending')->count(),
            'countUrgent' => Tickets::query()->where('priority', 'high')->where('status', '!=', 'done')->count(),
        ]);
    }
}
