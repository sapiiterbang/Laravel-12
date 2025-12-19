<?php

namespace App\Services;

use App\Models\PenjualanDetail;
use App\Models\PenjualanHeader;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProfitService
{
    /**
     * Get profit summary for a date range.
     *
     * @return array{total_omzet: int, total_modal: int, total_keuntungan: int, margin_percentage: float}
     */
    public function getSummary(Carbon $startDate, Carbon $endDate): array
    {
        $result = DB::table('penjualan_header')
            ->join('penjualan_detail', 'penjualan_header.id', '=', 'penjualan_detail.penjualan_header_id')
            ->join('kambing', 'penjualan_detail.kambing_id', '=', 'kambing.id')
            ->where('penjualan_header.payment_status', 'confirmed')
            ->whereBetween('penjualan_header.tanggal_penjualan', [$startDate, $endDate])
            ->select([
                DB::raw('COALESCE(SUM(penjualan_detail.harga_jual), 0) as total_omzet'),
                DB::raw('COALESCE(SUM(kambing.harga_beli), 0) as total_modal'),
            ])
            ->first();

        $totalOmzet = (int) ($result->total_omzet ?? 0);
        $totalModal = (int) ($result->total_modal ?? 0);
        $totalKeuntungan = $totalOmzet - $totalModal;
        $marginPercentage = $totalModal > 0 ? round(($totalKeuntungan / $totalModal) * 100, 2) : 0;

        return [
            'total_omzet' => $totalOmzet,
            'total_modal' => $totalModal,
            'total_keuntungan' => $totalKeuntungan,
            'margin_percentage' => $marginPercentage,
        ];
    }

    /**
     * Get monthly breakdown of profits within a date range.
     */
    public function getMonthlyBreakdown(Carbon $startDate, Carbon $endDate): Collection
    {
        return DB::table('penjualan_header')
            ->join('penjualan_detail', 'penjualan_header.id', '=', 'penjualan_detail.penjualan_header_id')
            ->join('kambing', 'penjualan_detail.kambing_id', '=', 'kambing.id')
            ->where('penjualan_header.payment_status', 'confirmed')
            ->whereBetween('penjualan_header.tanggal_penjualan', [$startDate, $endDate])
            ->select([
                DB::raw('YEAR(penjualan_header.tanggal_penjualan) as tahun'),
                DB::raw('MONTH(penjualan_header.tanggal_penjualan) as bulan'),
                DB::raw('COALESCE(SUM(penjualan_detail.harga_jual), 0) as total_omzet'),
                DB::raw('COALESCE(SUM(kambing.harga_beli), 0) as total_modal'),
                DB::raw('COUNT(DISTINCT penjualan_header.id) as jumlah_transaksi'),
                DB::raw('COUNT(penjualan_detail.id) as jumlah_kambing'),
            ])
            ->groupBy(DB::raw('YEAR(penjualan_header.tanggal_penjualan)'), DB::raw('MONTH(penjualan_header.tanggal_penjualan)'))
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get()
            ->map(function ($item) {
                $keuntungan = $item->total_omzet - $item->total_modal;
                $margin = $item->total_modal > 0 ? round(($keuntungan / $item->total_modal) * 100, 2) : 0;
                
                return (object) [
                    'tahun' => $item->tahun,
                    'bulan' => $item->bulan,
                    'nama_bulan' => Carbon::create($item->tahun, $item->bulan, 1)->translatedFormat('F Y'),
                    'total_omzet' => (int) $item->total_omzet,
                    'total_modal' => (int) $item->total_modal,
                    'keuntungan' => $keuntungan,
                    'margin_percentage' => $margin,
                    'jumlah_transaksi' => (int) $item->jumlah_transaksi,
                    'jumlah_kambing' => (int) $item->jumlah_kambing,
                ];
            });
    }

    /**
     * Get detailed transactions with profit calculation for export.
     */
    public function getDetailedTransactions(Carbon $startDate, Carbon $endDate): Collection
    {
        return DB::table('penjualan_header')
            ->join('penjualan_detail', 'penjualan_header.id', '=', 'penjualan_detail.penjualan_header_id')
            ->join('kambing', 'penjualan_detail.kambing_id', '=', 'kambing.id')
            ->where('penjualan_header.payment_status', 'confirmed')
            ->whereBetween('penjualan_header.tanggal_penjualan', [$startDate, $endDate])
            ->select([
                'penjualan_header.id',
                'penjualan_header.nomor_penjualan',
                'penjualan_header.tanggal_penjualan',
                'penjualan_header.nama_pembeli',
                DB::raw('SUM(penjualan_detail.harga_jual) as total_penjualan'),
                DB::raw('SUM(kambing.harga_beli) as total_modal'),
            ])
            ->groupBy(
                'penjualan_header.id',
                'penjualan_header.nomor_penjualan',
                'penjualan_header.tanggal_penjualan',
                'penjualan_header.nama_pembeli'
            )
            ->orderBy('penjualan_header.tanggal_penjualan', 'desc')
            ->get()
            ->map(function ($item) {
                $keuntungan = $item->total_penjualan - $item->total_modal;
                
                return (object) [
                    'nomor_penjualan' => $item->nomor_penjualan,
                    'tanggal_penjualan' => Carbon::parse($item->tanggal_penjualan)->format('d/m/Y'),
                    'nama_pembeli' => $item->nama_pembeli,
                    'total_penjualan' => (int) $item->total_penjualan,
                    'total_modal' => (int) $item->total_modal,
                    'keuntungan' => $keuntungan,
                ];
            });
    }
}
