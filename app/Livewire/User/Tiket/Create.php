<?php

namespace App\Livewire\User\Tiket;

use App\Models\asset;
use App\Models\tickets;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('Buat Tiket Perbaikan')]
class Create extends Component
{
    #[Validate('required|exists:assets,id')]
    public $asset_id = '';

    #[Validate('required|string|max:255')]
    public $subject = '';

    #[Validate('required|string')]
    public $description = '';

    #[Validate('required|in:low,medium,high')]
    public $priority = 'medium';

    public function save()
    {
        $this->validate();

        // Validasi tambahan: Pastikan asset yang dipilih benar-benar milik user
        $asset = asset::query()->where('id', $this->asset_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        tickets::create([
            'id' => Str::uuid(),
            'user_id' => Auth::id(),
            'asset_id' => $asset->id,
            'subject' => $this->subject,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => 'pending' // Status awal selalu pending
        ]);

        session()->flash('message', 'Laporan kerusakan berhasil dikirim. Menunggu respons teknisi.');
        return $this->redirect(route('user.ticket.index'), navigate: true);
    }

    public function render()
    {
        // Hanya ambil asset yang dimiliki user ini
        $assets = asset::query()->where('user_id', Auth::id())->get();
        return view('livewire.user.tiket.create', compact('assets'));
    }
}
