<?php

namespace App\Livewire\Admin\Asset;

use App\Models\asset;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manajemen Asset')]
class Index extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';
    public $perPage = 10;

    public function delete($id)
    {
        asset::findOrFail($id)->delete();
        session()->flash('message', 'Asset berhasil dihapus.');
    }

    public function render()
    {
        $assets = asset::with(['brands', 'user'])
            ->where('serial_number', 'like', '%' . $this->search . '%')
            ->orWhereHas('brands', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.admin.asset.index', compact('assets'));
    }
}
