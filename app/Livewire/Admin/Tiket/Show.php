<?php

namespace App\Livewire\Admin\Tiket;

use App\Models\Tickets;
use App\Models\User;
use App\Models\Tickets_logs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail & Kelola Tiket - Admin')]
class Show extends Component
{
    public Tickets $ticket;
    public $technicians;

    // Form Override
    public $status;
    public $priority;
    public $technician_id;

    public function mount($id)
    {
        $this->ticket = Tickets::with([
            'user',
            'asset.brands',
            'technician',
            'tickets_logs.changer',
            'components'
        ])->findOrFail($id);

        $this->technicians = User::where('role', 'teknisi')->get();

        // Set nilai awal form sesuai data di database
        $this->status = $this->ticket->status;
        $this->priority = $this->ticket->priority;
        $this->technician_id = $this->ticket->technician_id;
    }

    public function updateTicket()
    {
        $this->validate([
            'status' => 'required|in:pending,in-progress,done',
            'priority' => 'required|in:low,medium,high',
            'technician_id' => 'nullable|exists:users,id'
        ]);

        DB::transaction(function () {
            $changes = [];

            // Deteksi perubahan apa saja yang dilakukan Admin
            if ($this->ticket->status !== $this->status) {
                $changes[] = "Status ({$this->ticket->status} -> {$this->status})";
            }
            if ($this->ticket->priority !== $this->priority) {
                $changes[] = "Prioritas ({$this->ticket->priority} -> {$this->priority})";
            }
            if ($this->ticket->technician_id != $this->technician_id) {
                $oldTech = $this->ticket->technician ? $this->ticket->technician->name : 'Belum Ditugaskan';
                $newTech = $this->technician_id ? User::find($this->technician_id)->name : 'Dikosongkan';
                $changes[] = "Teknisi ({$oldTech} -> {$newTech})";
            }

            // Jika ada perubahan, simpan dan buat log khusus
            if (!empty($changes)) {
                // Simpan status lama untuk log
                $oldStatus = $this->ticket->status;

                $this->ticket->update([
                    'status' => $this->status,
                    'priority' => $this->priority,
                    'technician_id' => $this->technician_id ?: null,
                ]);

                // Buat log Admin Override
                Tickets_logs::create([
                    'ticket_id' => $this->ticket->id,
                    'status_from' => $oldStatus,
                    'status_to' => $this->status,
                    'changed_by_id' => Auth::id(),
                    'notes' => 'Admin Override: Memperbarui ' . implode(', ', $changes)
                ]);
            }
        });

        // Refresh model untuk memuat data dan relasi terbaru
        $this->ticket->refresh();
        $this->ticket->load(['technician', 'tickets_logs.changer']);

        session()->flash('message', 'Informasi tiket berhasil diperbarui secara manual.');
    }

    public function deleteTicket()
    {
        $this->ticket->delete();
        session()->flash('message', 'Tiket beserta riwayatnya berhasil dihapus secara permanen.');
        return $this->redirect(route('admin.tiket.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.tiket.show');
    }
}
