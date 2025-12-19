<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Dashboard Kasir</h1>
        <p class="mt-2 text-base text-slate-500">Ringkasan aktivitas penjualan Anda</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        {{-- Kambing Tersedia --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-base font-medium text-slate-500">Kambing Tersedia</p>
                    <div class="mt-2 text-4xl font-bold text-slate-900">{{ $totalKambing }}</div>
                    <p class="mt-1 text-sm text-slate-400">Stok siap jual</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-cyan-500 to-cyan-600 flex items-center justify-center shadow-lg shadow-cyan-200">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15c-4 0-7 4-9 4s-5-4-9-4c0-6 4-10 9-10s9 4 9 10Z"/>
                        <path d="M9 10s.9-1 3-1 3 1 3 1"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Penjualan Hari Ini --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-base font-medium text-slate-500">Penjualan Hari Ini</p>
                    <div class="mt-2 text-4xl font-bold text-slate-900">{{ $penjualanHariIni }}</div>
                    <p class="mt-1 text-sm text-slate-400">Transaksi</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-200">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Hari Ini --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-base font-medium text-slate-500">Total Hari Ini</p>
                    <div class="mt-2 text-3xl font-bold text-emerald-600">Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</div>
                    <p class="mt-1 text-sm text-slate-400">Pendapatan confirmed</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-violet-500 to-violet-600 flex items-center justify-center shadow-lg shadow-violet-200">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 1v22"/>
                        <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Transaksi Pending --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-base font-medium text-slate-500">Menunggu Konfirmasi</p>
                    <div class="mt-2 text-4xl font-bold text-amber-600">{{ $transaksiPending }}</div>
                    <p class="mt-1 text-sm text-slate-400">Transaksi pending</p>
                </div>
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-200">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent Sales --}}
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900">Transaksi Terbaru Saya</h3>
                        <p class="text-base text-slate-500">Transaksi terakhir yang Anda buat</p>
                    </div>
                    <a href="{{ route('kasir.laporan') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">Lihat Semua →</a>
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
                                <div class="text-base font-medium text-slate-900">{{ $sale->nama_pembeli }}</div>
                                <div class="text-sm text-slate-500">{{ $sale->tanggal_penjualan->format('d M Y') }} • {{ $sale->details->count() }} kambing</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-base font-bold text-emerald-600">Rp {{ number_format($sale->total, 0, ',', '.') }}</div>
                            <div class="text-xs">
                                @if($sale->payment_status === 'confirmed')
                                    <span class="text-emerald-600">✓ Confirmed</span>
                                @else
                                    <span class="text-amber-600">⏳ Pending</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p class="text-slate-500">Belum ada transaksi</p>
                        <a href="{{ route('kasir.penjualan') }}" class="inline-flex mt-3 text-sm text-emerald-600 hover:text-emerald-700">Buat transaksi pertama →</a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <h3 class="text-xl font-semibold text-slate-900 mb-4">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('kasir.penjualan') }}"
                   class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 hover:bg-emerald-50 hover:border-emerald-200 transition-all">
                    <div class="h-10 w-10 rounded-lg bg-emerald-100 flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                        <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-base font-medium text-slate-700 group-hover:text-emerald-700">Buat Transaksi</span>
                        <p class="text-sm text-slate-400">Catat penjualan baru</p>
                    </div>
                </a>

                <a href="{{ route('kasir.data-kambing') }}"
                   class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 hover:bg-cyan-50 hover:border-cyan-200 transition-all">
                    <div class="h-10 w-10 rounded-lg bg-cyan-100 flex items-center justify-center group-hover:bg-cyan-200 transition-colors">
                        <svg class="h-5 w-5 text-cyan-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15c-4 0-7 4-9 4s-5-4-9-4c0-6 4-10 9-10s9 4 9 10Z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-base font-medium text-slate-700 group-hover:text-cyan-700">Lihat Stok</span>
                        <p class="text-sm text-slate-400">Cek kambing tersedia</p>
                    </div>
                </a>

                <a href="{{ route('kasir.estimasi-harga') }}"
                   class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 hover:bg-violet-50 hover:border-violet-200 transition-all">
                    <div class="h-10 w-10 rounded-lg bg-violet-100 flex items-center justify-center group-hover:bg-violet-200 transition-colors">
                        <svg class="h-5 w-5 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 1v22"/>
                            <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-base font-medium text-slate-700 group-hover:text-violet-700">Lihat Harga</span>
                        <p class="text-sm text-slate-400">Cek estimasi harga</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
