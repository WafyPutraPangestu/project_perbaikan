<?php

namespace App\Livewire\Admin\Komponen;

use App\Models\components;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('Tambah Komponen')]
class Create extends Component
{
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('required|integer|min:0')]
    public $stock = 0;

    public function save()
    {
        $this->validate();

        components::create([
            'name' => $this->name,
            'stock' => $this->stock,
        ]);

        session()->flash('message', 'Komponen berhasil ditambahkan.');
        return $this->redirect(route('admin.komponen.index'), navigate: true);
    }
    // Tambahkan ini di class Create
    public function incrementStock()
    {
        $this->stock = (int)$this->stock + 1;
    }

    public function decrementStock()
    {
        if ($this->stock > 0) {
            $this->stock = (int)$this->stock - 1;
        }
    }

    public function render()
    {
        return view('livewire.admin.komponen.create');
    }
}
