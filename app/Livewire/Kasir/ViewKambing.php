<?php

namespace App\Livewire\Kasir;

use App\Models\Kambing;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('kasir.layouts.main')]
class ViewKambing extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterRas = '';
    public string $filterStatus = 'Tersedia';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $kambing = Kambing::with(['ras', 'estimasiHarga'])
            ->when($this->search, function ($query) {
                $query->where('kode_kambing', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterRas, function ($query) {
                $query->where('ras_id', $this->filterRas);
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status', $this->filterStatus);
            })
            ->orderBy('kode_kambing')
            ->paginate(10);

        $rasList = \App\Models\Ras::orderBy('nama_ras')->get();

        return view('livewire.kasir.view-kambing', [
            'kambing' => $kambing,
            'rasList' => $rasList,
        ]);
    }
}
