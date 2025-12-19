<?php

namespace App\Livewire\Admin\Pembayaran;

use App\Models\Kambing;
use App\Models\Payment;
use App\Models\PenjualanHeader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.main')]
class TransferApproval extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'pending';

    // Modal state
    public bool $showPreviewModal = false;
    public ?Payment $selectedPayment = null;
    public string $rejectNotes = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function openPreview(int $paymentId)
    {
        $this->selectedPayment = Payment::with(['penjualanHeader', 'paymentMethod', 'confirmedBy'])->find($paymentId);
        $this->rejectNotes = '';
        $this->showPreviewModal = true;
    }

    public function closePreview()
    {
        $this->showPreviewModal = false;
        $this->selectedPayment = null;
        $this->rejectNotes = '';
    }

    public function confirmPayment()
    {
        if (!$this->selectedPayment || !$this->selectedPayment->isPending()) {
            session()->flash('error', 'Pembayaran tidak valid atau sudah diproses');
            return;
        }

        try {
            DB::beginTransaction();

            // Update payment status
            $this->selectedPayment->update([
                'status' => 'confirmed',
                'confirmed_by' => auth()->id(),
                'confirmed_at' => now(),
            ]);

            // Update penjualan header status
            $this->selectedPayment->penjualanHeader->update([
                'payment_status' => 'confirmed',
            ]);

            // Update kambing status to "Terjual"
            foreach ($this->selectedPayment->penjualanHeader->details as $detail) {
                Kambing::where('id', $detail->kambing_id)->update(['status' => 'Terjual']);
            }

            DB::commit();

            Log::info('Payment confirmed', [
                'payment_id' => $this->selectedPayment->id,
                'confirmed_by' => auth()->id(),
            ]);

            session()->flash('success', 'Pembayaran berhasil dikonfirmasi!');
            $this->closePreview();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal konfirmasi: ' . $e->getMessage());
        }
    }

    public function rejectPayment()
    {
        if (!$this->selectedPayment || !$this->selectedPayment->isPending()) {
            session()->flash('error', 'Pembayaran tidak valid atau sudah diproses');
            return;
        }

        try {
            DB::beginTransaction();

            // Update payment status
            $this->selectedPayment->update([
                'status' => 'rejected',
                'notes' => $this->rejectNotes,
                'confirmed_by' => auth()->id(),
                'confirmed_at' => now(),
            ]);

            // Update penjualan header status
            $this->selectedPayment->penjualanHeader->update([
                'payment_status' => 'rejected',
            ]);

            // Return kambing status to "Tersedia"
            foreach ($this->selectedPayment->penjualanHeader->details as $detail) {
                Kambing::where('id', $detail->kambing_id)->update(['status' => 'Tersedia']);
            }

            DB::commit();

            Log::info('Payment rejected', [
                'payment_id' => $this->selectedPayment->id,
                'rejected_by' => auth()->id(),
                'reason' => $this->rejectNotes,
            ]);

            session()->flash('success', 'Pembayaran ditolak. Kambing dikembalikan ke status Tersedia.');
            $this->closePreview();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menolak: ' . $e->getMessage());
        }
    }

    public function getPendingCountProperty(): int
    {
        return Payment::where('method', 'transfer')->where('status', 'pending')->count();
    }

    public function render()
    {
        $payments = Payment::with(['penjualanHeader', 'paymentMethod', 'confirmedBy'])
            ->where('method', 'transfer')
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->search, function ($query) {
                $query->whereHas('penjualanHeader', function ($q) {
                    $q->where('nomor_penjualan', 'like', '%' . $this->search . '%')
                      ->orWhere('nama_pembeli', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByRaw("FIELD(status, 'pending', 'confirmed', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.pembayaran.transfer-approval', [
            'payments' => $payments,
        ]);
    }
}
