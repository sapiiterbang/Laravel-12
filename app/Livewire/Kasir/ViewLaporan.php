<?php

namespace App\Livewire\Kasir;

use App\Models\PenjualanHeader;
use App\Models\PenjualanDetail;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('kasir.layouts.main')]
class ViewLaporan extends Component
{
    public string $periode = 'bulan_ini';
    public ?string $tanggalMulai = null;
    public ?string $tanggalAkhir = null;

    public function mount()
    {
        $this->tanggalMulai = now()->startOfMonth()->format('Y-m-d');
        $this->tanggalAkhir = now()->format('Y-m-d');
    }

    public function updatedPeriode($value)
    {
        switch ($value) {
            case 'hari_ini':
                $this->tanggalMulai = now()->format('Y-m-d');
                $this->tanggalAkhir = now()->format('Y-m-d');
                break;
            case 'minggu_ini':
                $this->tanggalMulai = now()->startOfWeek()->format('Y-m-d');
                $this->tanggalAkhir = now()->format('Y-m-d');
                break;
            case 'bulan_ini':
                $this->tanggalMulai = now()->startOfMonth()->format('Y-m-d');
                $this->tanggalAkhir = now()->format('Y-m-d');
                break;
            case 'custom':
                // Keep existing dates
                break;
        }
    }

    public function render()
    {
        $startDate = Carbon::parse($this->tanggalMulai)->startOfDay();
        $endDate = Carbon::parse($this->tanggalAkhir)->endOfDay();

        // Hanya tampilkan transaksi milik kasir ini (confirmed only)
        $penjualan = PenjualanHeader::with(['details.kambing.ras'])
            ->where('user_id', auth()->id())
            ->where('payment_status', 'confirmed')
            ->whereBetween('tanggal_penjualan', [$startDate, $endDate])
            ->orderByDesc('tanggal_penjualan')
            ->get();

        $totalPenjualan = $penjualan->sum('total');
        $totalTransaksi = $penjualan->count();
        $totalKambingTerjual = $penjualan->sum(fn($p) => $p->details->count());

        return view('livewire.kasir.view-laporan', [
            'penjualan' => $penjualan,
            'totalPenjualan' => $totalPenjualan,
            'totalTransaksi' => $totalTransaksi,
            'totalKambingTerjual' => $totalKambingTerjual,
        ]);
    }
}
