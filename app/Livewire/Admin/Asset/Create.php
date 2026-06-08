<?php

namespace App\Livewire\Admin\Asset;

use App\Models\asset;
use App\Models\brands;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('Tambah Asset')]
class Create extends Component
{
    #[Validate('required|exists:brands,id')]
    public $brand_id;

    #[Validate('nullable|exists:users,id')]
    public $user_id;

    #[Validate('required|string|unique:assets,serial_number')]
    public $serial_number = '';

    public $specifications = ''; // Menampung input format JSON/Text sementara

    #[Validate('required|string')]
    public $status = 'active';

    public function save()
    {
        $this->validate();

        // Decode spesifikasi jika berbentuk JSON valid, atau simpan null jika kosong
        $specs = !empty($this->specifications) ? json_decode($this->specifications, true) : null;

        asset::create([
            'id' => Str::uuid(),
            'brand_id' => $this->brand_id,
            'user_id' => $this->user_id ?: null,
            'serial_number' => $this->serial_number,
            'specifications' => $specs,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Asset berhasil ditambahkan.');
        return $this->redirect(route('admin.asset.index'), navigate: true);
    }

    public function render()
    {
        $brands = brands::all();
        $users = User::all(); // Opsional: mungkin hanya user dengan role tertentu jika butuh difilter
        return view('livewire.admin.asset.create', compact('brands', 'users'));
    }
}
