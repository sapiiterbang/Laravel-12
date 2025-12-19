<?php

namespace App\Livewire\Kasir;

use App\Models\EstimasiHargaJual;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('kasir.layouts.main')]
class ViewEstimasi extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $estimasi = EstimasiHargaJual::query()
            ->when($this->search, function ($query) {
                $query->where('kode_estimasi', 'like', '%' . $this->search . '%')
                    ->orWhere('range_berat', 'like', '%' . $this->search . '%');
            })
            ->orderBy('kode_estimasi')
            ->paginate(10);

        return view('livewire.kasir.view-estimasi', [
            'estimasi' => $estimasi,
        ]);
    }
}

