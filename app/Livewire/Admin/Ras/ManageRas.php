<?php

namespace App\Livewire\Admin\Ras;

use App\Models\Ras;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

#[Layout('admin.layouts.main')]
class ManageRas extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public bool $showModal = false;
    public bool $isEdit = false;

    public ?int $rasId = null;
    public string $kode_ras = '';
    public string $nama_ras = '';
    public ?string $keterangan = null;

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    protected function rules(): array
    {
        return [
            'kode_ras' => ['required','string','max:50', Rule::unique('ras','kode_ras')->ignore($this->rasId)],
            'nama_ras' => ['required','string','max:150'],
            'keterangan' => ['nullable','string'],
        ];
    }

    public function generateKodeRas(): void
    {
        $last = Ras::orderByDesc('id')->value('kode_ras');
        $num = 0;
        if ($last && preg_match('/^RAS(\d+)$/', $last, $m)) {
            $num = (int) $m[1];
        }
        $this->kode_ras = sprintf('RAS%03d', $num + 1);
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->generateKodeRas();
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $r = Ras::findOrFail($id);
        $this->rasId = $r->id;
        $this->kode_ras = $r->kode_ras;
        $this->nama_ras = $r->nama_ras;
        $this->keterangan = $r->keterangan;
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
            $data = $this->validate();
            
            DB::transaction(function () use ($data) {
                if ($this->isEdit && $this->rasId) {
                    $r = Ras::findOrFail($this->rasId);
                    $r->update($data);
                } else {
                    Ras::create($data);
                }
            });

            session()->flash('message', $this->isEdit ? 'Ras diperbarui.' : 'Ras ditambahkan.');
            $this->resetForm();
            $this->showModal = false;
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation errors will be shown automatically
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error saving Ras: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete(int $id): void
    {
        try {
            Ras::findOrFail($id)->delete();
            session()->flash('message', 'Ras dihapus.');
        } catch (\Exception $e) {
            \Log::error('Error deleting Ras: ' . $e->getMessage());
            session()->flash('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function resetForm(): void
    {
        $this->rasId = null;
        $this->kode_ras = '';
        $this->nama_ras = '';
        $this->keterangan = null;
        $this->resetValidation();
    }

    public function render()
    {
        $items = Ras::query()
            ->when($this->search, function ($q) {
                $s = "%{$this->search}%";
                $q->where(function ($qq) use ($s) {
                    $qq->where('kode_ras', 'like', $s)
                       ->orWhere('nama_ras', 'like', $s);
                });
            })
            ->orderByDesc('id')
            ->paginate($this->perPage);

        return view('livewire.admin.ras.manage-ras', compact('items'));
    }
}
