<?php

namespace App\Livewire\Admin\Brand;

use App\Models\brands;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manajemen Brand')]
class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';
    public $perPage = 10;

    public function delete($id)
    {
        brands::findOrFail($id)->delete();
        session()->flash('message', 'Brand berhasil dihapus.');
    }

    public function render()
    {
        $data = brands::query()->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.admin.brand.index', compact('data'));
    }
}
