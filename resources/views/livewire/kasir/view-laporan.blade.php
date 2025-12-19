<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Laporan Penjualan Saya</h1>
        <p class="mt-1 text-sm text-slate-500">Lihat riwayat transaksi yang Anda buat</p>
    </div>

    {{-- Period Filter --}}
    <div class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Periode</label>
            <select wire:model.live="periode" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="hari_ini">Hari Ini</option>
                <option value="minggu_ini">Minggu Ini</option>
                <option value="bulan_ini">Bulan Ini</option>
                <option value="custom">Custom</option>
            </select>
        </div>
        @if($periode === 'custom')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Dari</label>
                <input type="date" wire:model.live="tanggalMulai" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"/>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Sampai</label>
                <input type="date" wire:model.live="tanggalAkhir" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"/>
            </div>
        @endif
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm font-medium text-slate-500">Total Penjualan</p>
            <div class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm font-medium text-slate-500">Jumlah Transaksi</p>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $totalTransaksi }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm font-medium text-slate-500">Kambing Terjual</p>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $totalKambingTerjual }}</div>
        </div>
    </div>

    {{-- Table --}}
    <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">No. Penjualan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Pembeli</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jumlah Kambing</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($penjualan as $p)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $p->nomor_penjualan }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $p->tanggal_penjualan->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $p->nama_pembeli }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $p->details->count() }} ekor</td>
                        <td class="px-6 py-4 font-medium text-emerald-600">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <p class="text-slate-500">Tidak ada data penjualan pada periode ini</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
