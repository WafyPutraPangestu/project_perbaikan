<?php

namespace App\Livewire\Admin\Brand;

use App\Models\brands;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit Brand')]
class Edit extends Component
{
    public brands $brand;
    public $name;

    public function mount($id)
    {
        $this->brand = brands::findOrFail($id);
        $this->name = $this->brand->name;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:brands,name,' . $this->brand->id,
        ];
    }

    public function update()
    {
        $this->validate();

        $this->brand->update(['name' => $this->name]);

        session()->flash('message', 'Brand berhasil diperbarui.');
        return $this->redirect(route('admin.brand.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.brand.edit');
    }
}
