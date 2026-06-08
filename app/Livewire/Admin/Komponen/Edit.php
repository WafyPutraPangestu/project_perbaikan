<?php

namespace App\Livewire\Admin\Komponen;

use App\Models\components;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('Edit Komponen')]
class Edit extends Component
{
    public components $komponen;

    #[Validate('required|string|max:255')]
    public $name;

    #[Validate('required|integer|min:0')]
    public $stock;

    public function mount($id)
    {
        $this->komponen = components::findOrFail($id);
        $this->name = $this->komponen->name;
        $this->stock = $this->komponen->stock;
    }

    public function update()
    {
        $this->validate();

        $this->komponen->update([
            'name' => $this->name,
            'stock' => $this->stock,
        ]);

        session()->flash('message', 'Komponen berhasil diperbarui.');
        return $this->redirect(route('admin.komponen.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.komponen.edit');
    }
}
