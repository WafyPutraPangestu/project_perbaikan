<?php

namespace App\Livewire\Admin\Brand;

use App\Models\brands;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('Tambah Brand')]
class Create extends Component
{
    #[Validate('required|string|max:255|unique:brands,name')]
    public $name = '';

    public function save()
    {
        $this->validate();

        brands::create(['name' => $this->name]);

        session()->flash('message', 'Brand berhasil ditambahkan.');
        return $this->redirect(route('admin.brand.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.brand.create');
    }
}
