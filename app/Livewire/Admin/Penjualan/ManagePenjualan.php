<?php

namespace App\Livewire\Admin\Penjualan;

use App\Models\Kambing;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\PenjualanDetail;
use App\Models\PenjualanHeader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('admin.layouts.main')]
class ManagePenjualan extends Component
{
    use WithPagination, WithFileUploads;

    // Search
    public string $search = '';

    // Modal states
    public bool $showModal = false;
    public bool $showKambingModal = false;
    
    // Multi-step form (now 3 steps)
    public int $currentStep = 1;
    
    // Step 1: Data Pembeli
    public string $nama_pembeli = '';
    public string $nomor_contact = '';
    public string $alamat_pembeli = '';
    
    // Step 2: Selected Kambing
    public array $selectedKambing = [];
    public int $total = 0;

    // Step 3: Payment
    public string $metode_pembayaran = 'cash';
    public ?int $payment_method_id = null;
    public $bukti_transfer = null;

    // Prevent double submit
    public bool $isProcessing = false;

    protected function rules()
    {
        $rules = [
            'nama_pembeli' => 'required|string|max:150',
            'nomor_contact' => 'required|string|max:100',
            'alamat_pembeli' => 'nullable|string',
        ];

        if ($this->currentStep === 3 && $this->metode_pembayaran === 'transfer') {
            $rules['payment_method_id'] = 'required|exists:payment_methods,id';
            $rules['bukti_transfer'] = 'required|image|max:3072'; // 3MB max
        }

        return $rules;
    }

    protected $messages = [
        'nama_pembeli.required' => 'Nama pembeli wajib diisi',
        'nomor_contact.required' => 'Nomor kontak wajib diisi',
        'payment_method_id.required' => 'Pilih metode pembayaran',
        'bukti_transfer.required' => 'Upload bukti transfer',
        'bukti_transfer.image' => 'File harus berupa gambar',
        'bukti_transfer.max' => 'Ukuran file maksimal 3MB',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedMetodePembayaran($value)
    {
        if ($value === 'cash') {
            $this->payment_method_id = null;
            $this->bukti_transfer = null;
        }
    }

    private function generateNomorPenjualan(): string
    {
        $prefix = 'PJL';
        $latest = PenjualanHeader::orderBy('id', 'desc')->first();
        $number = $latest ? ((int) substr($latest->nomor_penjualan, 3)) + 1 : 1;
        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->currentStep = 1;
        $this->nama_pembeli = '';
        $this->nomor_contact = '';
        $this->alamat_pembeli = '';
        $this->selectedKambing = [];
        $this->total = 0;
        $this->metode_pembayaran = 'cash';
        $this->payment_method_id = null;
        $this->bukti_transfer = null;
        $this->isProcessing = false;
        $this->resetValidation();
    }

    public function nextStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'nama_pembeli' => 'required|string|max:150',
                'nomor_contact' => 'required|string|max:100',
            ]);
            $this->currentStep = 2;
        } elseif ($this->currentStep === 2) {
            if (empty($this->selectedKambing)) {
                session()->flash('error', 'Pilih minimal 1 kambing untuk dijual');
                return;
            }
            $this->currentStep = 3;
        }
    }

    public function prevStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function openKambingModal()
    {
        $this->showKambingModal = true;
    }

    public function closeKambingModal()
    {
        $this->showKambingModal = false;
    }

    public function addKambing($kambingId)
    {
        $kambing = Kambing::with(['ras', 'estimasiHarga'])->find($kambingId);
        
        if (!$kambing) return;
        
        foreach ($this->selectedKambing as $selected) {
            if ($selected['id'] == $kambingId) {
                return;
            }
        }

        $hargaJual = $kambing->estimasiHarga?->estimasi_harga ?? 0;
        
        $this->selectedKambing[] = [
            'id' => $kambing->id,
            'kode_kambing' => $kambing->kode_kambing,
            'ras' => $kambing->ras?->nama_ras ?? '-',
            'range_berat' => $kambing->estimasiHarga?->range_berat ?? '-',
            'jenis_kelamin' => $kambing->jenis_kelamin,
            'harga_jual' => $hargaJual,
            'estimasi_harga' => $hargaJual,
        ];

        $this->calculateTotal();
        $this->closeKambingModal();
    }

    public function removeKambing($index)
    {
        unset($this->selectedKambing[$index]);
        $this->selectedKambing = array_values($this->selectedKambing);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = array_sum(array_column($this->selectedKambing, 'harga_jual'));
    }

    public function save()
    {
        if ($this->isProcessing) {
            return;
        }

        if (empty($this->selectedKambing)) {
            session()->flash('error', 'Pilih minimal 1 kambing untuk dijual');
            return;
        }

        // Validate payment for transfer
        if ($this->metode_pembayaran === 'transfer') {
            $this->validate([
                'payment_method_id' => 'required|exists:payment_methods,id',
                'bukti_transfer' => 'required|image|max:3072',
            ]);
        }

        $this->isProcessing = true;

        try {
            DB::beginTransaction();

            // Determine payment status
            $paymentStatus = $this->metode_pembayaran === 'cash' ? 'confirmed' : 'pending';

            // Create header
            $header = PenjualanHeader::create([
                'nomor_penjualan' => $this->generateNomorPenjualan(),
                'tanggal_penjualan' => now()->toDateString(),
                'nama_pembeli' => $this->nama_pembeli,
                'nomor_contact' => $this->nomor_contact,
                'alamat_pembeli' => $this->alamat_pembeli,
                'user_id' => auth()->id(),
                'total' => $this->total,
                'payment_status' => $paymentStatus,
            ]);

            // Create details
            foreach ($this->selectedKambing as $item) {
                PenjualanDetail::create([
                    'penjualan_header_id' => $header->id,
                    'kambing_id' => $item['id'],
                    'harga_jual' => $item['harga_jual'],
                    'range_berat' => $item['range_berat'],
                    'estimasi_harga' => $item['estimasi_harga'],
                ]);

                // Update kambing status - only if cash (confirmed immediately)
                // For transfer, status will be updated when admin confirms
                if ($paymentStatus === 'confirmed') {
                    Kambing::where('id', $item['id'])->update(['status' => 'Terjual']);
                } else {
                    // Mark as "Dipesan" for pending transfer
                    Kambing::where('id', $item['id'])->update(['status' => 'Dipesan']);
                }
            }

            // Handle proof upload for transfer
            $proofPath = null;
            if ($this->metode_pembayaran === 'transfer' && $this->bukti_transfer) {
                $proofPath = $this->bukti_transfer->store('bukti-transfer', 'public');
            }

            // Create payment record
            Payment::create([
                'penjualan_header_id' => $header->id,
                'method' => $this->metode_pembayaran,
                'payment_method_id' => $this->metode_pembayaran === 'transfer' ? $this->payment_method_id : null,
                'amount' => $this->total,
                'status' => $paymentStatus,
                'proof_path' => $proofPath,
            ]);

            DB::commit();

            $message = $paymentStatus === 'confirmed' 
                ? 'Transaksi berhasil disimpan!' 
                : 'Transaksi berhasil dibuat. Menunggu konfirmasi admin.';
            
            session()->flash('success', $message);
            
            Log::info('Transaction created', [
                'header_id' => $header->id,
                'user_id' => auth()->id(),
                'method' => $this->metode_pembayaran,
                'status' => $paymentStatus,
            ]);

            $this->closeModal();

        } catch (\Exception $e) {
            DB::rollBack();
            $this->isProcessing = false;
            session()->flash('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
            Log::error('Transaction failed', ['error' => $e->getMessage()]);
        }
    }

    public function delete($id)
    {
        // Only admin can delete transactions
        if (auth()->user()->role !== 'admin') {
            session()->flash('error', 'Anda tidak memiliki izin untuk menghapus transaksi.');
            return;
        }
        
        try {
            DB::beginTransaction();

            $header = PenjualanHeader::with('details')->find($id);
            
            if ($header) {
                foreach ($header->details as $detail) {
                    Kambing::where('id', $detail->kambing_id)->update(['status' => 'Tersedia']);
                }
                
                // Delete proof file if exists
                if ($header->payment && $header->payment->proof_path) {
                    Storage::disk('public')->delete($header->payment->proof_path);
                }
                
                $header->delete();
            }

            DB::commit();
            session()->flash('success', 'Transaksi berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $penjualan = PenjualanHeader::with(['details.kambing', 'payment.paymentMethod'])
            ->when($this->search, function ($query) {
                $query->where('nomor_penjualan', 'like', '%' . $this->search . '%')
                    ->orWhere('nama_pembeli', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $kambingTersedia = Kambing::with(['ras', 'estimasiHarga'])
            ->where('status', 'Tersedia')
            ->orderBy('kode_kambing')
            ->get();

        $paymentMethods = PaymentMethod::active()->orderBy('type')->orderBy('name')->get();

        return view('livewire.admin.penjualan.manage-penjualan', [
            'penjualan' => $penjualan,
            'kambingTersedia' => $kambingTersedia,
            'paymentMethods' => $paymentMethods,
        ]);
    }
}
