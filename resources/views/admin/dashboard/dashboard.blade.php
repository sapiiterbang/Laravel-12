<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-500">Ringkasan data penjualan kambing Anda</p>
    </div>

    {{-- Stats Cards - Row 1 --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        {{-- Total Ras --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Ras</p>
                    <div class="mt-2 text-3xl font-bold text-slate-900">{{ $totalRas }}</div>
                    <p class="mt-1 text-xs text-slate-400">Jenis ras terdaftar</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-violet-500 to-violet-600 flex items-center justify-center shadow-lg shadow-violet-200">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Kambing Tersedia --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Kambing Tersedia</p>
                    <div class="mt-2 text-3xl font-bold text-slate-900">{{ $totalKambing }}</div>
                    <p class="mt-1 text-xs text-slate-400">Stok siap jual</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-cyan-500 to-cyan-600 flex items-center justify-center shadow-lg shadow-cyan-200">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Terjual --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Terjual</p>
                    <div class="mt-2 text-3xl font-bold text-slate-900">{{ $totalTerjual }}</div>
                    <p class="mt-1 text-xs text-slate-400">Kambing terjual</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-200">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Transaksi --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Transaksi</p>
                    <div class="mt-2 text-3xl font-bold text-slate-900">{{ $totalTransaksi }}</div>
                    <p class="mt-1 text-xs text-slate-400">Penjualan tercatat</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-rose-500 to-rose-600 flex items-center justify-center shadow-lg shadow-rose-200">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="14" rx="2"/>
                        <path d="M3 10h18"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Profit Card --}}
    <div class="rounded-2xl bg-gradient-to-r from-emerald-500 via-emerald-600 to-teal-600 p-6 shadow-xl shadow-emerald-200">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-emerald-100">Keuntungan Bulan Ini</p>
                <div class="mt-2 text-4xl font-bold text-white">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</div>
                <div class="mt-2 flex items-center gap-2">
                    @if($marginPercentage >= 0)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-white/20 text-white">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            {{ $marginPercentage }}% margin
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-rose-500/30 text-white">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            {{ $marginPercentage }}% margin
                        </span>
                    @endif
                </div>
            </div>
            <div class="h-16 w-16 rounded-2xl bg-white/20 flex items-center justify-center">
                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Bar Chart - Sales Trend --}}
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Tren Penjualan</h3>
                    <p class="text-sm text-slate-500">6 bulan terakhir</p>
                </div>
            </div>
            @php
                $maxSales = collect($monthlySales)->max('total') ?: 1;
            @endphp
            <div class="h-64 flex items-end justify-between gap-3 px-2">
                @foreach($monthlySales as $month)
                    @php
                        $height = $maxSales > 0 ? ($month['total'] / $maxSales) * 100 : 0;
                        $height = max($height, 5); // minimum 5% height for visibility
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full max-w-[60px] bg-slate-100 rounded-xl overflow-hidden h-48 flex flex-col justify-end">
                            <div class="w-full bg-gradient-to-t from-emerald-600 to-emerald-400 rounded-t-lg transition-all duration-500 hover:from-emerald-500 hover:to-emerald-300" 
                                 style="height: {{ $height }}%"
                                 title="Rp {{ number_format($month['total'], 0, ',', '.') }}">
                            </div>
                        </div>
                        <span class="text-xs font-medium text-slate-500">{{ $month['bulan'] }}</span>
                        <span class="text-xs text-slate-400">{{ $month['total'] > 0 ? 'Rp ' . number_format($month['total']/1000000, 1) . 'jt' : '-' }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Pie Chart - Stock per Ras --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Stok per Ras</h3>
                    <p class="text-sm text-slate-500">Distribusi saat ini</p>
                </div>
            </div>
            @php
                $colors = ['#059669', '#f59e0b', '#0891b2', '#8b5cf6', '#ec4899'];
                $totalStok = collect($stokPerRas)->sum('jumlah') ?: 1;
                $offset = 0;
            @endphp
            <div class="flex flex-col items-center">
                @if(count($stokPerRas) > 0)
                    {{-- Donut Chart --}}
                    <div class="relative h-40 w-40 mb-6">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                            @foreach($stokPerRas as $index => $ras)
                                @php
                                    $percentage = ($ras->jumlah / $totalStok) * 100;
                                    $dashArray = $percentage * 2.51327;
                                    $dashOffset = -$offset * 2.51327;
                                    $offset += $percentage;
                                @endphp
                                <circle cx="50" cy="50" r="40" fill="none" 
                                        stroke="{{ $colors[$index % count($colors)] }}" 
                                        stroke-width="20" 
                                        stroke-dasharray="{{ $dashArray }} 251.327" 
                                        stroke-dashoffset="{{ $dashOffset }}"
                                        class="transition-all duration-500"/>
                            @endforeach
                            <circle cx="50" cy="50" r="30" fill="white"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold text-slate-800">{{ $totalStok }}</span>
                            <span class="text-xs text-slate-500">ekor</span>
                        </div>
                    </div>
                    {{-- Legend --}}
                    <div class="w-full space-y-2">
                        @foreach($stokPerRas as $index => $ras)
                            <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full" style="background-color: {{ $colors[$index % count($colors)] }}"></span>
                                    <span class="text-sm text-slate-700">{{ $ras->nama_ras }}</span>
                                </div>
                                <span class="text-sm font-semibold text-slate-900">{{ $ras->jumlah }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                        <svg class="h-12 w-12 mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <p class="text-sm">Belum ada data stok</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Bottom Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent Sales --}}
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Penjualan Terbaru</h3>
                        <p class="text-sm text-slate-500">Transaksi terakhir</p>
                    </div>
                    <a href="{{ route('admin.laporan') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">Lihat Semua →</a>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentSales as $sale)
                    <div class="flex items-center justify-between p-4 hover:bg-slate-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 text-white flex items-center justify-center text-sm font-bold shadow-md">
                                {{ strtoupper(substr($sale->nama_pembeli, 0, 2)) }}
                            </div>
                            <div>
                                <div class="text-sm font-medium text-slate-900">{{ $sale->nama_pembeli }}</div>
                                <div class="text-xs text-slate-500">{{ $sale->tanggal_penjualan->format('d M Y') }} • {{ $sale->details->count() }} kambing</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-bold text-emerald-600">Rp {{ number_format($sale->total, 0, ',', '.') }}</div>
                            <div class="text-xs text-slate-400">{{ $sale->nomor_penjualan }}</div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p class="text-slate-500">Belum ada transaksi</p>
                        <a href="{{ route('admin.penjualan') }}" class="inline-flex mt-3 text-sm text-emerald-600 hover:text-emerald-700">Buat transaksi pertama →</a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.penjualan') }}"
                   class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 hover:bg-emerald-50 hover:border-emerald-200 transition-all">
                    <div class="h-10 w-10 rounded-lg bg-emerald-100 flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                        <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-medium text-slate-700 group-hover:text-emerald-700">Buat Transaksi</span>
                        <p class="text-xs text-slate-400">Catat penjualan baru</p>
                    </div>
                </a>

                <a href="{{ route('admin.data-kambing') }}"
                   class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 hover:bg-cyan-50 hover:border-cyan-200 transition-all">
                    <div class="h-10 w-10 rounded-lg bg-cyan-100 flex items-center justify-center group-hover:bg-cyan-200 transition-colors">
                        <svg class="h-5 w-5 text-cyan-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-medium text-slate-700 group-hover:text-cyan-700">Tambah Kambing</span>
                        <p class="text-xs text-slate-400">Input stok baru</p>
                    </div>
                </a>

                <a href="{{ route('admin.laporan') }}"
                   class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 hover:bg-violet-50 hover:border-violet-200 transition-all">
                    <div class="h-10 w-10 rounded-lg bg-violet-100 flex items-center justify-center group-hover:bg-violet-200 transition-colors">
                        <svg class="h-5 w-5 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-medium text-slate-700 group-hover:text-violet-700">Lihat Laporan</span>
                        <p class="text-xs text-slate-400">Analisis keuntungan</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
