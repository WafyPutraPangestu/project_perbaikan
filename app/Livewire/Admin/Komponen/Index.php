<?php

namespace App\Livewire\Admin\Komponen;

use App\Models\components;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manajemen Komponen')]
class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';
    public $perPage = 10;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        components::findOrFail($id)->delete();
        session()->flash('message', 'Komponen berhasil dihapus.');
    }

    public function render()
    {
        $data = components::query()->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.admin.komponen.index', compact('data'));
    }
}
