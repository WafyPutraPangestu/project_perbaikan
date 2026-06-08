<?php

namespace App\Livewire\User\Asset;

use App\Models\Asset;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Asset')]
class Show extends Component
{
    public Asset $asset;

    public function mount($id)
    {
        // Load asset beserta relasi brand dan riwayat tiket
        $this->asset = Asset::with(['brands', 'tickets.technician'])->findOrFail($id);

        // SECURITY CHECK: Pastikan asset ini benar-benar milik user yang login
        if ($this->asset->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat asset ini.');
        }
    }

    public function render()
    {
        return view('livewire.user.asset.show');
    }
}
