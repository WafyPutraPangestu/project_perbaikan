<?php

namespace App\Livewire\Technician\Tiket;

use App\Models\tickets;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Tiket Penugasan Saya')]
class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    public function render()
    {
        $tickets = tickets::with(['asset.brands', 'user'])
            ->where('technician_id', Auth::id())
            ->where(function ($q) {
                $q->where('subject', 'like', '%' . $this->search . '%')
                    ->orWhereHas('asset', function ($query) {
                        $query->where('serial_number', 'like', '%' . $this->search . '%');
                    });
            })
            ->orderByRaw("FIELD(status, 'in-progress', 'pending', 'done')") // Prioritaskan yang sedang dikerjakan
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.technician.tiket.index', compact('tickets'));
    }
}
