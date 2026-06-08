<?php

namespace App\Livewire\User\Tiket;

use App\Models\tickets;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Tiket Perbaikan Saya')]
class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    public function render()
    {
        $tickets = tickets::with(['asset', 'technician'])
            ->where('user_id', Auth::id())
            ->where('subject', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.user.tiket.index', compact('tickets'));
    }
}
