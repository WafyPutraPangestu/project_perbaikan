<?php

namespace App\Livewire\Admin\Asset;

use App\Models\asset;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Asset')]
class Show extends Component
{
    public asset $asset;

    public function mount($id)
    {
        // Me-load relasi sekaligus
        $this->asset = asset::with(['brands', 'user', 'tickets'])->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.admin.asset.show');
    }
}
