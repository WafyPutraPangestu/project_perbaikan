<?php

namespace App\Livewire\User\Tiket;

use App\Models\tickets;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Tiket')]
class Show extends Component
{
    public tickets $ticket;

    public function mount($id)
    {
        // Load relasi lengkap untuk detail tiket
        $this->ticket = tickets::with([
            'asset.brands',
            'technician',
            'tickets_logs.changer',
            'components'
        ])->findOrFail($id);

        // Security check: cegah intip tiket orang lain
        if ($this->ticket->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tiket ini.');
        }
    }

    public function render()
    {
        return view('livewire.user.tiket.show');
    }
}
