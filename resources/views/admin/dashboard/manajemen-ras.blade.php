@extends('admin.layouts.main')
@section('content')
<div class="min-h-screen p-6 bg-[#fafafa]">

  <div class="rounded-xl border border-slate-200 bg-white p-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-semibold text-slate-800">Manajemen Ras</h1>
        <p class="text-slate-500">Kelola data ras kambing</p>
      </div>

      <div class="flex items-center gap-3">
        <button wire:click="openCreateModal" class="rounded-xl bg-emerald-600 text-white px-4 py-2 text-sm hover:bg-emerald-700">+ Tambah Ras</button>
      </div>
    </div>
    <div class="mt-4">
      <div class="relative max-w-sm">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="7"></circle>
          <path d="M21 21l-4.3-4.3"></path>
        </svg>
        <input type="text" wire:model.debounce.300ms="search" placeholder="Cari..." class="w-full rounded-xl bg-white border border-slate-200 pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" />
      </div>
    </div>
  </div>

  <div class="mt-6 bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
      <thead>
        <tr class="text-slate-500 uppercase tracking-wide text-xs border-b">
          <th class="text-left py-3 px-6">Kode Ras</th>
          <th class="text-left py-3 px-6">Nama Ras</th>
          <th class="text-left py-3 px-6">Keterangan</th>
          <th class="text-left py-3 px-6">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($items as $item)
          <tr class="hover:bg-emerald-50/30">
            <td class="py-3 px-6 font-medium text-slate-700">{{ $item->kode_ras }}</td>
            <td class="py-3 px-6">{{ $item->nama_ras }}</td>
            <td class="py-3 px-6 text-slate-600">{{ \Illuminate\Support\Str::limit($item->keterangan, 80) }}</td>
            <td class="py-3 px-6">
              <div class="flex items-center gap-2">
                <button wire:click="openEditModal({{ $item->id }})" class="p-2 rounded-lg hover:bg-slate-100 text-slate-600 hover:text-emerald-700" title="Edit">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/>
                  </svg>
                </button>
                <button wire:click="delete({{ $item->id }})" onclick="confirm('Hapus data ini?') || event.stopImmediatePropagation()" class="p-2 rounded-lg hover:bg-red-50 text-red-600 hover:text-red-700" title="Hapus">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/>
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="py-6 px-6 text-center text-slate-500">Tidak ada data.</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="p-4">{{ $items->links() }}</div>
  </div>

  {{-- Modal (Alpine + Livewire entangle) --}}
  <div x-data="{ open: @entangle('showModal') }" x-cloak>
    <div x-show="open" class="fixed inset-0 bg-black/50 z-40"></div>

    <div x-show="open" x-transition class="fixed inset-0 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg">
        <div class="px-6 py-4 border-b">
          <h3 class="text-lg font-semibold text-slate-800">{{ $isEdit ? 'Edit Ras' : 'Tambah Ras' }}</h3>
        </div>

        <form class="p-6" wire:submit.prevent="save">
          <div class="space-y-3">
            <div>
              <label class="text-sm text-slate-600">Kode Ras</label>
              <input wire:model.defer="kode_ras" readonly class="w-full rounded-xl border px-3 py-2 bg-gray-50" />
              @error('kode_ras') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-sm text-slate-600">Nama Ras</label>
              <input wire:model.defer="nama_ras" class="w-full rounded-xl border px-3 py-2" />
              @error('nama_ras') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-sm text-slate-600">Keterangan</label>
              <textarea wire:model.defer="keterangan" class="w-full rounded-xl border px-3 py-2"></textarea>
              @error('keterangan') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="flex justify-end gap-3 mt-4">
            <button type="button" @click="open = false; $wire.resetForm()" class="rounded-xl bg-slate-100 px-4 py-2">Batal</button>
            <button type="submit" class="rounded-xl bg-emerald-600 text-white px-4 py-2 hover:bg-emerald-700">{{ $isEdit ? 'Simpan' : 'Tambah' }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection
