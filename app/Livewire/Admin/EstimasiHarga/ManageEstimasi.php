<?php

namespace App\Livewire\Admin\EstimasiHarga;

use App\Models\EstimasiHargaJual;
use App\Helpers\RupiahHelper;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.main')]
class ManageEstimasi extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $isEdit = false;

    public ?int $estimasiId = null;
    public string $kode_estimasi = '';
    public string $range_berat = '';
    public string $estimasi_harga_display = ''; // For input display
    public ?string $keterangan = null;

    protected $queryString = ['search'];

    public function mount(): void
    {
        $this->kode_estimasi = $this->generateKodeEstimasi();
    }

    public function rules(): array
    {
        $id = $this->estimasiId ?? 'NULL';
        return [
            'kode_estimasi' => 'required|string|max:50|unique:estimasi_harga_jual,kode_estimasi,' . $id . ',id',
            'range_berat' => 'required|string|max:50',
            'estimasi_harga_display' => 'required|string',
            'keterangan' => 'nullable|string',
        ];
    }

    public function updatedEstimasiHargaDisplay($value): void
    {
        // Auto-format as user types
        if (!empty($value)) {
            $sanitized = RupiahHelper::sanitizeRupiah($value);
            $this->estimasi_harga_display = RupiahHelper::formatRupiahInput($sanitized);
        }
    }

    public function updatedRangeBerat($value): void
    {
        // Auto-append ' kg' if not already present
        if (!empty($value) && !str_ends_with(trim($value), 'kg')) {
            $this->range_berat = trim($value) . ' kg';
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function generateKodeEstimasi(): string
    {
        $prefix = 'EST';
        $last = EstimasiHargaJual::query()->orderByDesc('id')->value('kode_estimasi');
        $num = 0;
        if ($last && preg_match('/^' . $prefix . '([0-9]+)$/', $last, $m)) {
            $num = (int) $m[1];
        }
        return sprintf('%s%03d', $prefix, $num + 1);
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->reset(['estimasiId', 'range_berat', 'estimasi_harga_display', 'keterangan']);
        $this->kode_estimasi = $this->generateKodeEstimasi();
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $item = EstimasiHargaJual::findOrFail($id);
        $this->estimasiId = $item->id;
        $this->kode_estimasi = $item->kode_estimasi;
        $this->range_berat = $item->range_berat;
        $this->estimasi_harga_display = RupiahHelper::formatRupiahInput($item->estimasi_harga);
        $this->keterangan = $item->keterangan;
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();
        
        // Sanitize display value to integer
        $estimasi_harga = RupiahHelper::sanitizeRupiah($this->estimasi_harga_display);
        
        $data = [
            'kode_estimasi' => $validated['kode_estimasi'],
            'range_berat' => $validated['range_berat'],
            'estimasi_harga' => $estimasi_harga,
            'keterangan' => $validated['keterangan'],
        ];

        if ($this->isEdit && $this->estimasiId) {
            $item = EstimasiHargaJual::findOrFail($this->estimasiId);
            $item->update($data);
        } else {
            EstimasiHargaJual::create($data);
        }

        $this->showModal = false;
        session()->flash('status', 'Estimasi harga tersimpan.');
    }

    public function delete(int $id): void
    {
        EstimasiHargaJual::findOrFail($id)->delete();
        session()->flash('status', 'Estimasi harga dihapus.');
    }

    public function render()
    {
        $items = EstimasiHargaJual::query()
            ->when($this->search, fn($q) => $q->where('kode_estimasi', 'like', "%{$this->search}%")->orWhere('range_berat', 'like', "%{$this->search}%"))
            ->orderBy('kode_estimasi')
            ->paginate(10);

        return view('admin.dashboard.estimasi-harga', [
            'items' => $items,
        ]);
    }
}
