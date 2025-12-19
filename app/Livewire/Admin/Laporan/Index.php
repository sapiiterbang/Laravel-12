<?php

namespace App\Livewire\Admin\Laporan;

use App\Models\PenjualanDetail;
use App\Models\PenjualanHeader;
use App\Services\ProfitService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('admin.layouts.main')]
class Index extends Component
{
    use WithPagination;

    public string $periode = 'bulan_ini';
    public ?string $tanggal_dari = null;
    public ?string $tanggal_sampai = null;

    protected ProfitService $profitService;

    public function boot(ProfitService $profitService): void
    {
        $this->profitService = $profitService;
    }

    public function mount(): void
    {
        $this->tanggal_dari = now()->startOfMonth()->format('Y-m-d');
        $this->tanggal_sampai = now()->format('Y-m-d');
    }

    public function updatedPeriode($value): void
    {
        switch ($value) {
            case 'hari_ini':
                $this->tanggal_dari = now()->format('Y-m-d');
                $this->tanggal_sampai = now()->format('Y-m-d');
                break;
            case 'minggu_ini':
                $this->tanggal_dari = now()->startOfWeek()->format('Y-m-d');
                $this->tanggal_sampai = now()->format('Y-m-d');
                break;
            case 'bulan_ini':
                $this->tanggal_dari = now()->startOfMonth()->format('Y-m-d');
                $this->tanggal_sampai = now()->format('Y-m-d');
                break;
            case '6_bulan':
                $this->tanggal_dari = now()->subMonths(6)->startOfMonth()->format('Y-m-d');
                $this->tanggal_sampai = now()->format('Y-m-d');
                break;
            case 'tahun_ini':
                $this->tanggal_dari = now()->startOfYear()->format('Y-m-d');
                $this->tanggal_sampai = now()->format('Y-m-d');
                break;
            case 'custom':
                // Keep current values
                break;
        }
        $this->resetPage();
    }

    private function getDateRange(): array
    {
        return [
            Carbon::parse($this->tanggal_dari)->startOfDay(),
            Carbon::parse($this->tanggal_sampai)->endOfDay(),
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        [$startDate, $endDate] = $this->getDateRange();
        
        $transactions = $this->profitService->getDetailedTransactions($startDate, $endDate);
        $summary = $this->profitService->getSummary($startDate, $endDate);

        $filename = 'laporan-keuntungan-' . date('Y-m') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function() use ($transactions, $summary) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header Row
            fputcsv($file, ['Tanggal', 'No. Invoice', 'Pembeli', 'Total Penjualan', 'Total Modal', 'Keuntungan']);

            foreach ($transactions as $item) {
                fputcsv($file, [
                    $item->tanggal_penjualan,
                    $item->nomor_penjualan,
                    $item->nama_pembeli,
                    $item->total_penjualan,
                    $item->total_modal,
                    $item->keuntungan,
                ]);
            }

            // Add summary row
            fputcsv($file, []);
            fputcsv($file, ['RINGKASAN']);
            fputcsv($file, ['Total Omzet', $summary['total_omzet']]);
            fputcsv($file, ['Total Modal', $summary['total_modal']]);
            fputcsv($file, ['Total Keuntungan', $summary['total_keuntungan']]);
            fputcsv($file, ['Margin (%)', $summary['margin_percentage'] . '%']);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportExcel(): StreamedResponse
    {
        [$startDate, $endDate] = $this->getDateRange();
        
        $transactions = $this->profitService->getDetailedTransactions($startDate, $endDate);
        $summary = $this->profitService->getSummary($startDate, $endDate);

        $filename = 'laporan-keuntungan-' . date('Y-m') . '.xlsx';

        // Using native PHP to create a simple Excel XML format (SpreadsheetML)
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function() use ($transactions, $summary) {
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
            $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' . "\n";
            $xml .= '<Worksheet ss:Name="Laporan Keuntungan">' . "\n";
            $xml .= '<Table>' . "\n";
            
            // Header row
            $xml .= '<Row>' . "\n";
            $xml .= '<Cell><Data ss:Type="String">Tanggal</Data></Cell>' . "\n";
            $xml .= '<Cell><Data ss:Type="String">No. Invoice</Data></Cell>' . "\n";
            $xml .= '<Cell><Data ss:Type="String">Pembeli</Data></Cell>' . "\n";
            $xml .= '<Cell><Data ss:Type="String">Total Penjualan</Data></Cell>' . "\n";
            $xml .= '<Cell><Data ss:Type="String">Total Modal</Data></Cell>' . "\n";
            $xml .= '<Cell><Data ss:Type="String">Keuntungan</Data></Cell>' . "\n";
            $xml .= '</Row>' . "\n";

            // Data rows
            foreach ($transactions as $item) {
                $xml .= '<Row>' . "\n";
                $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($item->tanggal_penjualan) . '</Data></Cell>' . "\n";
                $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($item->nomor_penjualan) . '</Data></Cell>' . "\n";
                $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($item->nama_pembeli) . '</Data></Cell>' . "\n";
                $xml .= '<Cell><Data ss:Type="Number">' . $item->total_penjualan . '</Data></Cell>' . "\n";
                $xml .= '<Cell><Data ss:Type="Number">' . $item->total_modal . '</Data></Cell>' . "\n";
                $xml .= '<Cell><Data ss:Type="Number">' . $item->keuntungan . '</Data></Cell>' . "\n";
                $xml .= '</Row>' . "\n";
            }

            // Empty row
            $xml .= '<Row></Row>' . "\n";
            
            // Summary
            $xml .= '<Row><Cell><Data ss:Type="String">RINGKASAN</Data></Cell></Row>' . "\n";
            $xml .= '<Row><Cell><Data ss:Type="String">Total Omzet</Data></Cell><Cell><Data ss:Type="Number">' . $summary['total_omzet'] . '</Data></Cell></Row>' . "\n";
            $xml .= '<Row><Cell><Data ss:Type="String">Total Modal</Data></Cell><Cell><Data ss:Type="Number">' . $summary['total_modal'] . '</Data></Cell></Row>' . "\n";
            $xml .= '<Row><Cell><Data ss:Type="String">Total Keuntungan</Data></Cell><Cell><Data ss:Type="Number">' . $summary['total_keuntungan'] . '</Data></Cell></Row>' . "\n";
            $xml .= '<Row><Cell><Data ss:Type="String">Margin (%)</Data></Cell><Cell><Data ss:Type="String">' . $summary['margin_percentage'] . '%</Data></Cell></Row>' . "\n";

            $xml .= '</Table>' . "\n";
            $xml .= '</Worksheet>' . "\n";
            $xml .= '</Workbook>';

            echo $xml;
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        [$startDate, $endDate] = $this->getDateRange();

        // Profit Summary
        $profitSummary = $this->profitService->getSummary($startDate, $endDate);
        
        // Monthly Breakdown
        $monthlyBreakdown = $this->profitService->getMonthlyBreakdown($startDate, $endDate);

        // Stats
        $totalTransaksi = PenjualanHeader::whereBetween('tanggal_penjualan', [$startDate, $endDate])->count();
        $totalKambingTerjual = PenjualanDetail::whereHas('header', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('tanggal_penjualan', [$startDate, $endDate]);
        })->count();

        // Kambing terlaris (by ras)
        $kambingTerlaris = DB::table('penjualan_detail')
            ->join('penjualan_header', 'penjualan_detail.penjualan_header_id', '=', 'penjualan_header.id')
            ->join('kambing', 'penjualan_detail.kambing_id', '=', 'kambing.id')
            ->join('ras', 'kambing.ras_id', '=', 'ras.id')
            ->whereBetween('penjualan_header.tanggal_penjualan', [$startDate, $endDate])
            ->select('ras.nama_ras', DB::raw('COUNT(*) as jumlah_ekor'), DB::raw('SUM(penjualan_detail.harga_jual) as total_omzet'))
            ->groupBy('ras.id', 'ras.nama_ras')
            ->orderByDesc('jumlah_ekor')
            ->limit(5)
            ->get();

        // Riwayat transaksi with profit
        $transaksi = PenjualanHeader::with(['details.kambing'])
            ->whereBetween('tanggal_penjualan', [$startDate, $endDate])
            ->orderByDesc('tanggal_penjualan')
            ->paginate(10);

        return view('livewire.admin.laporan.index', [
            'totalOmzet' => $profitSummary['total_omzet'],
            'totalModal' => $profitSummary['total_modal'],
            'totalKeuntungan' => $profitSummary['total_keuntungan'],
            'marginPercentage' => $profitSummary['margin_percentage'],
            'totalTransaksi' => $totalTransaksi,
            'totalKambingTerjual' => $totalKambingTerjual,
            'kambingTerlaris' => $kambingTerlaris,
            'monthlyBreakdown' => $monthlyBreakdown,
            'transaksi' => $transaksi,
        ]);
    }
}
