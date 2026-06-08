<?php

namespace App\Livewire\User\Asset;

use App\Models\Asset;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Asset Saya')]
class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    public function render()
    {
        // Hanya ambil asset yang dimiliki oleh user yang sedang login
        $assets = Asset::with(['brands', 'tickets' => function ($q) {
            // Ambil tiket terbaru untuk memunculkan status
            $q->latest()->take(1);
        }])
            ->where('user_id', Auth::id())
            ->where(function ($query) {
                $query->where('serial_number', 'like', '%' . $this->search . '%')
                    ->orWhereHas('brands', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('livewire.user.asset.index', compact('assets'));
    }
}
