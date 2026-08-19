<?php

namespace App\Livewire;

use App\Models\asset;
use App\Models\tickets;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        return view('livewire.home', [
            'totalTiket'    => tickets::count(),
            'tiketSelesai'  => tickets::where('status', 'done')->count(),
            'totalAset'     => asset::count(),
            'totalTeknisi'  => User::where('role', 'teknisi')->count(),
        ]);
    }
}
