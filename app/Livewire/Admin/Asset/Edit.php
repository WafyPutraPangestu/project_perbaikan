<?php

namespace App\Livewire\Admin\Asset;

use App\Models\asset;
use App\Models\brands;
use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit Asset')]
class Edit extends Component
{
    public asset $asset;
    public $brand_id, $user_id, $serial_number, $specifications, $status;

    public function mount($id)
    {
        $this->asset = asset::findOrFail($id);
        $this->brand_id = $this->asset->brand_id;
        $this->user_id = $this->asset->user_id;
        $this->serial_number = $this->asset->serial_number;

        // Encode kembali array/json dari database agar bisa di-edit di textarea form
        $this->specifications = $this->asset->specifications ? json_encode($this->asset->specifications, JSON_PRETTY_PRINT) : '';
        $this->status = $this->asset->status;
    }

    public function rules()
    {
        return [
            'brand_id' => 'required|exists:brands,id',
            'user_id' => 'nullable|exists:users,id',
            'serial_number' => 'required|string|unique:assets,serial_number,' . $this->asset->id,
            'status' => 'required|string',
        ];
    }

    public function update()
    {
        $this->validate();

        $specs = !empty($this->specifications) ? json_decode($this->specifications, true) : null;

        $this->asset->update([
            'brand_id' => $this->brand_id,
            'user_id' => $this->user_id ?: null,
            'serial_number' => $this->serial_number,
            'specifications' => $specs,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Asset berhasil diperbarui.');
        return $this->redirect(route('admin.asset.index'), navigate: true);
    }

    public function render()
    {
        $brands = brands::all();
        $users = User::all();
        return view('livewire.admin.asset.edit', compact('brands', 'users'));
    }
}
