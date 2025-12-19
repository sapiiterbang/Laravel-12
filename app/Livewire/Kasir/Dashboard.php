<?php

namespace App\Livewire\Kasir;

use App\Models\Kambing;
use App\Models\PenjualanHeader;
use App\Models\Payment;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('kasir.layouts.main')]
class Dashboard extends Component
{
    public function render()
    {
        // Kambing tersedia
        $totalKambing = Kambing::where('status', 'Tersedia')->count();
        
        // Penjualan hari ini (user's own sales)
        $penjualanHariIni = PenjualanHeader::whereDate('tanggal_penjualan', today())
            ->where('user_id', auth()->id())
            ->count();
        
        $totalPenjualanHariIni = PenjualanHeader::whereDate('tanggal_penjualan', today())
            ->where('user_id', auth()->id())
            ->where('payment_status', 'confirmed')
            ->sum('total');
        
        // Transaksi pending (user's own)
        $transaksiPending = PenjualanHeader::where('user_id', auth()->id())
            ->where('payment_status', 'pending')
            ->count();
        
        // Kambing dipesan (reserved)
        $kambingDipesan = Kambing::where('status', 'Dipesan')->count();
        
        // Transaksi terbaru milik kasir ini
        $recentSales = PenjualanHeader::with('details')
            ->where('user_id', auth()->id())
            ->orderByDesc('tanggal_penjualan')
            ->limit(5)
            ->get();

        return view('livewire.kasir.dashboard', [
            'totalKambing' => $totalKambing,
            'penjualanHariIni' => $penjualanHariIni,
            'totalPenjualanHariIni' => $totalPenjualanHariIni,
            'transaksiPending' => $transaksiPending,
            'kambingDipesan' => $kambingDipesan,
            'recentSales' => $recentSales,
        ]);
    }
}
