<?php

namespace App\Livewire\Admin\Kambing;

use App\Models\Kambing;
use App\Models\Ras;
use App\Models\EstimasiHargaJual;
use App\Helpers\RupiahHelper;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

#[Layout('admin.layouts.main')]
class ManageKambing extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public bool $showModal = false;
    public bool $isEdit = false;

    public ?int $kambingId = null;
    public string $kode_kambing = '';
    public ?string $tanggal_masuk = null;
    public ?int $ras_id = null;
    public ?string $jenis_kelamin = null;
    public ?int $range_berat_id = null;
    public ?int $estimasi_harga_jual = null;
    public string $harga_beli_display = ''; // For input display
    public ?string $status = null;

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    protected function rules(): array
    {
        return [
            'kode_kambing' => ['required', 'string', 'max:50', Rule::unique('kambing', 'kode_kambing')->ignore($this->kambingId)],
            'tanggal_masuk' => ['required', 'date'],
            'ras_id' => ['required', 'integer', 'exists:ras,id'],
            'jenis_kelamin' => ['required', 'string', 'in:Jantan,Betina'],
            'range_berat_id' => ['required', 'integer', 'exists:estimasi_harga_jual,id'],
            'harga_beli_display' => ['required', 'string'],
            'status' => ['required', 'string', 'in:Dalam Perawatan,Tersedia,Terjual'],
        ];
    }

    public function updatedHargaBeliDisplay($value): void
    {
        // Auto-format as user types
        if (!empty($value)) {
            $sanitized = RupiahHelper::sanitizeRupiah($value);
            $this->harga_beli_display = RupiahHelper::formatRupiahInput($sanitized);
        }
    }

    public function generateKodeKambing(): void
    {
        $last = Kambing::orderByDesc('id')->value('kode_kambing');
        $num = 0;
        if ($last && preg_match('/^KMB(\d+)$/', $last, $m)) {
            $num = (int) $m[1];
        }
        $this->kode_kambing = sprintf('KMB%03d', $num + 1);
    }

    public function updatedRangeBeratId($value): void
    {
        if ($value) {
            $estimasi = EstimasiHargaJual::find($value);
            if ($estimasi) {
                $this->estimasi_harga_jual = $estimasi->estimasi_harga;
            }
        } else {
            $this->estimasi_harga_jual = null;
        }
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->generateKodeKambing();
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $kambing = Kambing::findOrFail($id);
        
        $this->kambingId = $kambing->id;
        $this->kode_kambing = $kambing->kode_kambing;
        $this->tanggal_masuk = $kambing->tanggal_masuk;
        $this->ras_id = $kambing->ras_id;
        $this->jenis_kelamin = $kambing->jenis_kelamin;
        $this->range_berat_id = $kambing->estimasi_harga_id;
        $this->harga_beli_display = RupiahHelper::formatRupiahInput($kambing->harga_beli);
        $this->status = $kambing->status;
        
        // Load estimasi harga jual
        if ($kambing->estimasiHarga) {
            $this->estimasi_harga_jual = $kambing->estimasiHarga->estimasi_harga;
        }
        
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function mount(): void
    {
        $this->showModal = false;
    }

    public function save(): void
    {
        try {
            $validated = $this->validate();
            
            // Sanitize harga_beli_display to integer
            $harga_beli = RupiahHelper::sanitizeRupiah($this->harga_beli_display);
            
            DB::transaction(function () use ($validated, $harga_beli) {
                // Get range_berat from estimasi_harga_jual
                $estimasi = EstimasiHargaJual::findOrFail($this->range_berat_id);
                
                $data = [
                    'kode_kambing' => $validated['kode_kambing'],
                    'tanggal_masuk' => $validated['tanggal_masuk'],
                    'ras_id' => $validated['ras_id'],
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                    'range_berat' => $estimasi->range_berat, // Store as string for display
                    'estimasi_harga_id' => $this->range_berat_id,
                    'harga_beli' => $harga_beli, // Use sanitized value
                    'status' => $validated['status'],
                ];
                
                if ($this->isEdit && $this->kambingId) {
                    $kambing = Kambing::findOrFail($this->kambingId);
                    $kambing->update($data);
                } else {
                    Kambing::create($data);
                }
            });

            session()->flash('message', $this->isEdit ? 'Data kambing diperbarui.' : 'Data kambing ditambahkan.');
            $this->resetForm();
            $this->showModal = false;
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error saving Kambing: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete(int $id): void
    {
        try {
            Kambing::findOrFail($id)->delete();
            session()->flash('message', 'Data kambing dihapus.');
        } catch (\Exception $e) {
            \Log::error('Error deleting Kambing: ' . $e->getMessage());
            session()->flash('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function resetForm(): void
    {
        $this->kambingId = null;
        $this->kode_kambing = '';
        $this->tanggal_masuk = null;
        $this->ras_id = null;
        $this->jenis_kelamin = null;
        $this->range_berat_id = null;
        $this->estimasi_harga_jual = null;
        $this->harga_beli_display = '';
        $this->status = null;
        $this->resetValidation();
    }

    public function render()
    {
        // Get all ras for dropdown
        $rasList = Ras::orderBy('nama_ras')->get();
        
        // Get all estimasi harga for dropdown
        $estimasiList = EstimasiHargaJual::orderBy('range_berat')->get();
        
        // Query kambing with relations
        $items = Kambing::query()
            ->with(['ras', 'estimasiHarga'])
            ->when($this->search, function ($q) {
                $s = "%{$this->search}%";
                $q->where(function ($qq) use ($s) {
                    $qq->where('kode_kambing', 'like', $s)
                       ->orWhere('jenis_kelamin', 'like', $s)
                       ->orWhere('status', 'like', $s)
                       ->orWhereHas('ras', function ($qqq) use ($s) {
                           $qqq->where('nama_ras', 'like', $s);
                       });
                });
            })
            ->orderByDesc('id')
            ->paginate($this->perPage);

        return view('livewire.admin.kambing.manage-kambing', [
            'items' => $items,
            'rasList' => $rasList,
            'estimasiList' => $estimasiList,
        ]);
    }
}
