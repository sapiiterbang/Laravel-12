<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Data Kambing</h1>
            <p class="mt-1 text-sm text-slate-500">Lihat stok kambing yang tersedia</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="flex flex-col sm:flex-row gap-4">
        <div class="relative flex-1 max-w-md">
            <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari kode kambing..."
                   class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"/>
        </div>
        <select wire:model.live="filterRas" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Ras</option>
            @foreach($rasList as $ras)
                <option value="{{ $ras->id }}">{{ $ras->nama_ras }}</option>
            @endforeach
        </select>
        <select wire:model.live="filterStatus" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="Tersedia">Tersedia</option>
            <option value="Dipesan">Dipesan</option>
            <option value="Terjual">Terjual</option>
            <option value="">Semua Status</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Ras</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Range Berat</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jenis Kelamin</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Estimasi Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($kambing as $k)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-medium text-slate-900">{{ $k->kode_kambing }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $k->ras->nama_ras ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $k->estimasiHarga->range_berat ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $k->jenis_kelamin === 'Jantan' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                {{ $k->jenis_kelamin }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium text-emerald-600">
                            Rp {{ number_format($k->estimasiHarga->estimasi_harga ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'Tersedia' => 'bg-emerald-100 text-emerald-800',
                                    'Dipesan' => 'bg-amber-100 text-amber-800',
                                    'Terjual' => 'bg-slate-100 text-slate-800',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$k->status] ?? 'bg-slate-100 text-slate-800' }}">
                                {{ $k->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15c-4 0-7 4-9 4s-5-4-9-4c0-6 4-10 9-10s9 4 9 10Z"/>
                            </svg>
                            <p class="text-slate-500">Tidak ada data kambing</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $kambing->links() }}
    </div>
</div>
