<div class="space-y-6 font-[Inter]">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h1 class="text-2xl font-semibold text-slate-900">Estimasi Harga Jual</h1>
            <p class="text-slate-500">Kelola daftar estimasi harga berdasarkan range berat</p>
        </div>
        <div class="flex items-center gap-3">
            <label class="relative w-80">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                </span>
                <input type="text" placeholder="Cari..." wire:model.debounce.400ms="search" class="w-80 rounded-xl bg-white border border-slate-200 pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D7C66]" />
            </label>
            <button wire:click="openCreateModal" class="rounded-xl bg-[#0D7C66] text-white px-4 py-2 text-sm font-medium hover:bg-[#0b6a58]">+ Tambah</button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-slate-500 uppercase tracking-wide text-xs border-b">
                        <th class="text-left py-3 px-6">ID</th>
                        <th class="text-left py-3 px-6">Range Berat</th>
                        <th class="text-left py-3 px-6">Keterangan</th>
                        <th class="text-left py-3 px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $row)
                        <tr class="hover:bg-emerald-50/30">
                            <td class="py-3 px-6 font-medium text-slate-700">{{ $row->kode_estimasi }}</td>
                            <td class="py-3 px-6">{{ $row->range_berat }} — Rp {{ number_format($row->estimasi_harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-slate-600">{{ \Illuminate\Support\Str::limit($row->keterangan, 100) }}</td>
                            <td class="py-3 px-6 whitespace-nowrap">
                                <button wire:click="openEditModal({{ $row->id }})" class="text-slate-600 hover:text-[#0D7C66] inline-flex items-center gap-1">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                    Edit
                                </button>
                                <button wire:click="delete({{ $row->id }})" class="ml-4 text-red-600 hover:text-red-700 inline-flex items-center gap-1">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6v14"/><path d="M16 6v14"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 6V4h4v2"/></svg>
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 px-6 text-center text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $items->links() }}</div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg">
            <div class="px-6 pt-6">
                <h3 class="text-lg font-semibold text-slate-900">{{ $isEdit ? 'Edit estimasi harga' : 'Tambah estimasi harga' }}</h3>
                <p class="text-sm text-slate-500 mb-2">Masukkan estimasi harga baru</p>
            </div>
            <form wire:submit.prevent="save" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm text-slate-600 mb-1">ID Estimasi</label>
                    <input type="text" wire:model="kode_estimasi" readonly placeholder="EST007" class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-3 py-2 text-sm text-slate-600" />
                    @error('kode_estimasi') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="block text-sm text-slate-600 mb-1">Range Berat</label>
                    <input type="text" wire:model.lazy="range_berat" placeholder="Contoh: 20-30" class="w-full rounded-2xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-[#0D7C66] focus:border-[#0D7C66]" />
                    <p class="text-xs text-slate-500 mt-1">Ketik angka saja (contoh: 20-30), "kg" akan ditambahkan otomatis</p>
                    @error('range_berat') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="block text-sm text-slate-600 mb-1">Estimasi Harga (Rp)</label>
                    <input type="text" 
                           wire:model.lazy="estimasi_harga_display" 
                           placeholder="800.000" 
                           class="w-full rounded-2xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-[#0D7C66] focus:border-[#0D7C66]" />
                    <p class="text-xs text-slate-500 mt-1">Contoh: 800.000 atau 800000</p>
                    @error('estimasi_harga_display') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="block text-sm text-slate-600 mb-1">Keterangan</label>
                    <textarea rows="4" wire:model.defer="keterangan" placeholder="Deskripsi kategori berat" class="w-full rounded-2xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-[#0D7C66] focus:border-[#0D7C66]"></textarea>
                    @error('keterangan') <div class="mt-1 text-xs text-red-600">{{ $message }}</div> @enderror
                </div>
                <div class="px-0 pt-2 border-t flex justify-end gap-3">
                    <button type="button" wire:click="$set('showModal', false)" class="rounded-xl bg-slate-100 text-slate-700 px-4 py-2 text-sm hover:bg-slate-200">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#0D7C66] text-white px-4 py-2 text-sm hover:bg-[#0b6a58]">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
