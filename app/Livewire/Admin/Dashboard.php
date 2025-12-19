<?php

namespace App\Livewire\Admin;

use App\Models\Kambing;
use App\Models\PenjualanDetail;
use App\Models\PenjualanHeader;
use App\Models\Ras;
use App\Services\ProfitService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.main')]
class Dashboard extends Component
{
    protected ProfitService $profitService;

    public function boot(ProfitService $profitService): void
    {
        $this->profitService = $profitService;
    }

    public function render()
    {
        // Basic counts
        $totalRas = Ras::count();
        $totalKambing = Kambing::where('status', 'Tersedia')->count();
        
        // Real sales data (only confirmed payments)
        $totalTerjual = PenjualanDetail::whereHas('penjualanHeader', function ($q) {
            $q->where('payment_status', 'confirmed');
        })->count();
        $totalTransaksi = PenjualanHeader::where('payment_status', 'confirmed')->count();
        
        // Profit calculation (this month, only confirmed)
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfDay();
        $profitSummary = $this->profitService->getSummary($startOfMonth, $endOfMonth);
        
        // Monthly sales for bar chart (last 6 months)
        $monthlySales = $this->getMonthlySales();
        
        // Stock per Ras for pie chart
        $stokPerRas = $this->getStokPerRas();
        
        // Recent sales (last 5 confirmed transactions)
        $recentSales = PenjualanHeader::with('details')
            ->where('payment_status', 'confirmed')
            ->orderByDesc('tanggal_penjualan')
            ->limit(5)
            ->get();

        return view('admin.dashboard.dashboard', [
            'totalRas' => $totalRas,
            'totalKambing' => $totalKambing,
            'totalTerjual' => $totalTerjual,
            'totalTransaksi' => $totalTransaksi,
            'totalKeuntungan' => $profitSummary['total_keuntungan'],
            'marginPercentage' => $profitSummary['margin_percentage'],
            'monthlySales' => $monthlySales,
            'stokPerRas' => $stokPerRas,
            'recentSales' => $recentSales,
        ]);
    }

    private function getMonthlySales(): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();
            
            $total = PenjualanHeader::where('payment_status', 'confirmed')
                ->whereBetween('tanggal_penjualan', [$startOfMonth, $endOfMonth])
                ->sum('total');
            
            $months[] = [
                'bulan' => $date->translatedFormat('M'),
                'total' => (int) $total,
            ];
        }
        return $months;
    }

    private function getStokPerRas(): array
    {
        $stok = DB::table('kambing')
            ->join('ras', 'kambing.ras_id', '=', 'ras.id')
            ->where('kambing.status', 'Tersedia')
            ->select('ras.nama_ras', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('ras.id', 'ras.nama_ras')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->get()
            ->toArray();

        return $stok;
    }
}
