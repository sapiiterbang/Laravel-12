<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Keuntungan</h1>
            <p class="text-sm text-slate-500">Analisis profit dan penjualan kambing</p>
        </div>
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-medium rounded-xl shadow-lg shadow-emerald-200 hover:from-emerald-600 hover:to-emerald-700 transition-all">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
                <svg class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="open" @click.away="open = false" x-cloak
                 class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-2 z-50">
                <button wire:click="exportCsv" @click="open = false" class="w-full px-4 py-2.5 text-left text-sm text-slate-700 hover:bg-slate-50 flex items-center gap-3">
                    <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export CSV
                </button>
                <button wire:click="exportExcel" @click="open = false" class="w-full px-4 py-2.5 text-left text-sm text-slate-700 hover:bg-slate-50 flex items-center gap-3">
                    <svg class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Excel
                </button>
            </div>
        </div>
    </div>

    {{-- Filters Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
        <div class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Periode</label>
                <div class="flex flex-wrap gap-2">
                    <button wire:click="$set('periode', 'hari_ini')" class="px-4 py-2 rounded-xl text-sm font-medium {{ $periode === 'hari_ini' ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Hari Ini</button>
                    <button wire:click="$set('periode', 'minggu_ini')" class="px-4 py-2 rounded-xl text-sm font-medium {{ $periode === 'minggu_ini' ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Minggu Ini</button>
                    <button wire:click="$set('periode', 'bulan_ini')" class="px-4 py-2 rounded-xl text-sm font-medium {{ $periode === 'bulan_ini' ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Bulan Ini</button>
                    <button wire:click="$set('periode', '6_bulan')" class="px-4 py-2 rounded-xl text-sm font-medium {{ $periode === '6_bulan' ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">6 Bulan</button>
                    <button wire:click="$set('periode', 'tahun_ini')" class="px-4 py-2 rounded-xl text-sm font-medium {{ $periode === 'tahun_ini' ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Tahun Ini</button>
                    <button wire:click="$set('periode', 'custom')" class="px-4 py-2 rounded-xl text-sm font-medium {{ $periode === 'custom' ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Custom</button>
                </div>
            </div>
            @if($periode === 'custom')
            <div class="flex gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Tanggal Mulai</label>
                    <input type="date" wire:model.live="tanggal_dari" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Tanggal Akhir</label>
                    <input type="date" wire:model.live="tanggal_sampai" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Profit Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Total Omzet --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Omzet</p>
                    <h3 class="text-2xl font-bold text-emerald-600 mt-2">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
                </div>
                <div class="h-12 w-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-slate-400 mt-3">Penjualan periode ini</p>
        </div>

        {{-- Total Modal --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Modal</p>
                    <h3 class="text-2xl font-bold text-amber-600 mt-2">Rp {{ number_format($totalModal, 0, ',', '.') }}</h3>
                </div>
                <div class="h-12 w-12 rounded-xl bg-amber-100 flex items-center justify-center">
                    <svg class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-slate-400 mt-3">Harga beli kambing</p>
        </div>

        {{-- Total Keuntungan --}}
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl shadow-lg shadow-emerald-200 p-5 hover:shadow-xl transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-emerald-100">Total Keuntungan</p>
                    <h3 class="text-2xl font-bold text-white mt-2">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</h3>
                </div>
                <div class="h-12 w-12 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-emerald-100 mt-3">Profit = Omzet - Modal</p>
        </div>

        {{-- Margin Percentage --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Margin Keuntungan</p>
                    <h3 class="text-2xl font-bold {{ $marginPercentage >= 0 ? 'text-cyan-600' : 'text-rose-600' }} mt-2">{{ $marginPercentage }}%</h3>
                </div>
                <div class="h-12 w-12 rounded-xl {{ $marginPercentage >= 0 ? 'bg-cyan-100' : 'bg-rose-100' }} flex items-center justify-center">
                    <svg class="h-6 w-6 {{ $marginPercentage >= 0 ? 'text-cyan-600' : 'text-rose-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-slate-400 mt-3">(Keuntungan / Modal) × 100</p>
        </div>
    </div>

    {{-- Secondary Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Total Transaksi --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="h-14 w-14 rounded-xl bg-violet-100 flex items-center justify-center">
                        <svg class="h-7 w-7 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Transaksi</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ $totalTransaksi }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kambing Terjual --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="h-14 w-14 rounded-xl bg-rose-100 flex items-center justify-center">
                        <svg class="h-7 w-7 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Kambing Terjual</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ $totalKambingTerjual }} <span class="text-lg font-medium text-slate-400">ekor</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Breakdown & Kambing Terlaris --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Monthly Breakdown --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800">Breakdown Keuntungan per Bulan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Bulan</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Omzet</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Modal</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Keuntungan</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($monthlyBreakdown as $item)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-3">
                                    <span class="font-medium text-slate-700">{{ $item->nama_bulan }}</span>
                                    <span class="block text-xs text-slate-400">{{ $item->jumlah_transaksi }} transaksi</span>
                                </td>
                                <td class="px-4 py-3 text-right text-sm text-slate-600">Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-sm text-slate-600">Rp {{ number_format($item->total_modal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <span class="font-bold {{ $item->keuntungan >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                        Rp {{ number_format($item->keuntungan, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $item->margin_percentage >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $item->margin_percentage }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    <p class="text-slate-500 text-sm">Belum ada data penjualan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kambing Terlaris --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-5">Kambing Terlaris (by Ras)</h3>
            <div class="space-y-4">
                @php
                    $colors = ['bg-emerald-500', 'bg-cyan-500', 'bg-amber-500', 'bg-violet-500', 'bg-rose-500'];
                    $textColors = ['text-emerald-600', 'text-cyan-600', 'text-amber-600', 'text-violet-600', 'text-rose-600'];
                    $bgColors = ['bg-emerald-100', 'bg-cyan-100', 'bg-amber-100', 'bg-violet-100', 'bg-rose-100'];
                    $maxEkor = $kambingTerlaris->max('jumlah_ekor') ?: 1;
                @endphp
                @forelse ($kambingTerlaris as $index => $item)
                    <div class="flex items-center gap-4">
                        <span class="h-8 w-8 rounded-lg {{ $bgColors[$index % 5] }} {{ $textColors[$index % 5] }} text-sm font-bold flex items-center justify-center">
                            {{ $index + 1 }}
                        </span>
                        <div class="flex-1">
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-medium text-slate-700">{{ $item->nama_ras }}</span>
                                <div class="text-right">
                                    <span class="{{ $textColors[$index % 5] }} font-bold">{{ $item->jumlah_ekor }} ekor</span>
                                    <span class="text-slate-400 text-sm ml-2">Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $colors[$index % 5] }} rounded-full transition-all duration-500" style="width: {{ ($item->jumlah_ekor / $maxEkor) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-slate-400">
                        <svg class="h-12 w-12 mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <p class="text-sm">Belum ada data penjualan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Transaction History with Profit --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-800">Detail Transaksi</h3>
            <p class="text-sm text-slate-500">Riwayat penjualan dengan perhitungan keuntungan</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No. Invoice</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Pembeli</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Jual</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Modal</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Keuntungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksi as $item)
                        @php
                            $modalTransaksi = $item->details->sum(fn($d) => $d->kambing->harga_beli ?? 0);
                            $keuntunganTransaksi = $item->total - $modalTransaksi;
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-medium text-slate-700">{{ $item->nomor_penjualan }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">{{ $item->tanggal_penjualan->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $item->nama_pembeli }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-semibold text-slate-700">Rp {{ number_format($item->total, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-amber-600 font-medium">Rp {{ number_format($modalTransaksi, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-bold {{ $keuntunganTransaksi >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    Rp {{ number_format($keuntunganTransaksi, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-slate-500">Belum ada transaksi dalam periode ini</p>
                                <p class="text-slate-400 text-sm mt-1">Silakan ubah filter periode atau input data penjualan terlebih dahulu</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksi->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
</div>
