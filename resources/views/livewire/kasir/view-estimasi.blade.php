<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Estimasi Harga</h1>
        <p class="mt-1 text-sm text-slate-500">Lihat daftar estimasi harga kambing berdasarkan berat</p>
    </div>

    {{-- Search --}}
    <div class="relative max-w-md">
        <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </span>
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari kode atau range berat..."
               class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"/>
    </div>

    {{-- Table --}}
    <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Range Berat</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Estimasi Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($estimasi as $e)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-medium text-slate-900">{{ $e->kode_estimasi }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $e->range_berat }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-emerald-600">Rp {{ number_format($e->estimasi_harga, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-500 text-sm">{{ $e->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-slate-500">Tidak ada data estimasi harga</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $estimasi->links() }}
    </div>
</div>

