<?php

namespace App\Livewire\Technician\Tiket;

use App\Models\components;
use App\Models\tickets;
use App\Models\tickets_logs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Ruang Kerja Teknisi - Detail Tiket')]
class Show extends Component
{
    public tickets $ticket;
    public $availableComponents;

    // Properti untuk Update Status
    public $new_status = '';
    public $status_notes = '';

    // Properti untuk Penggunaan Komponen
    public $selected_component = '';
    public $component_qty = 1;
    public $component_notes = '';

    public function mount($id)
    {
        $this->loadTicket($id);
        $this->availableComponents = components::query()->where('stock', '>', 0)->get();
        $this->new_status = $this->ticket->status;

        // Security: Pastikan ini tiket milik teknisi yang login
        if ($this->ticket->technician_id !== Auth::id()) {
            abort(403, 'Anda tidak ditugaskan untuk tiket ini.');
        }
    }

    public function loadTicket($id)
    {
        $this->ticket = tickets::with([
            'asset.brands',
            'user',
            'tickets_logs.changer',
            'components'
        ])->findOrFail($id);
    }

    public function updateStatus()
    {
        $this->validate([
            'new_status' => 'required|in:pending,in-progress,done',
            'status_notes' => 'nullable|string'
        ]);

        if ($this->new_status === $this->ticket->status) {
            session()->flash('error', 'Status sama dengan sebelumnya, tidak ada perubahan.');
            return;
        }

        DB::transaction(function () {
            // 1. Buat Log
            tickets_logs::create([
                'ticket_id' => $this->ticket->id,
                'status_from' => $this->ticket->status,
                'status_to' => $this->new_status,
                'changed_by_id' => Auth::id(),
                'notes' => $this->status_notes
            ]);

            // 2. Update status tiket
            $this->ticket->update(['status' => $this->new_status]);
        });

        $this->status_notes = ''; // reset catatan
        $this->loadTicket($this->ticket->id);
        session()->flash('message', 'Status tiket berhasil diperbarui.');
    }

    public function addComponent()
    {
        $this->validate([
            'selected_component' => 'required|exists:components,id',
            'component_qty' => 'required|integer|min:1',
            'component_notes' => 'nullable|string'
        ]);

        DB::transaction(function () {
            $component = components::findOrFail($this->selected_component);

            // Validasi Stok
            if ($component->stock < $this->component_qty) {
                throw new \Exception('Stok komponen tidak mencukupi! Sisa stok: ' . $component->stock);
            }

            // 1. Attach ke pivot table
            $this->ticket->components()->attach($this->selected_component, [
                'quantity' => $this->component_qty,
                'notes' => $this->component_notes
            ]);

            // 2. Kurangi stok di master data
            $component->decrement('stock', $this->component_qty);
        });

        // Reset form & refresh data
        $this->selected_component = '';
        $this->component_qty = 1;
        $this->component_notes = '';

        $this->loadTicket($this->ticket->id);
        $this->availableComponents = components::query()->where('stock', '>', 0)->get();

        session()->flash('message', 'Komponen berhasil ditambahkan dan stok telah dikurangi.');
    }

    public function render()
    {
        return view('livewire.technician.tiket.show');
    }
}
