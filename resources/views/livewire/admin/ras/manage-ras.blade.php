<div class="min-h-screen p-6 bg-slate-50">
  <div class="rounded-xl border border-slate-200 bg-white p-6 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-semibold text-slate-900">Manajemen Ras</h1>
      <p class="text-slate-500">Kelola data ras kambing</p>
    </div>

    <div class="flex items-center gap-3">
      <input
        type="text"
        wire:model.debounce.300ms="search"
        placeholder="Cari kode atau nama..."
        class="w-72 rounded-xl bg-white border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
      />

      <button
        wire:click="openCreateModal"
        class="rounded-xl bg-emerald-600 text-white px-4 py-2 text-sm hover:bg-emerald-700"
      >
        + Tambah Ras
      </button>
    </div>
  </div>

  @if (session()->has('message'))
    <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3">
      {{ session('message') }}
    </div>
  @endif

  @if (session()->has('error'))
    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3">
      {{ session('error') }}
    </div>
  @endif

  <div class="mt-6 bg-white rounded-xl border border-slate-200 overflow-x-auto">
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

            <td class="py-3 px-6 whitespace-nowrap">
              <button
                wire:click="openEditModal({{ $item->id }})"
                class="text-slate-600 hover:text-emerald-700"
              >Edit</button>

              <button
                wire:click="delete({{ $item->id }})"
                onclick="confirm('Hapus data ini?') || event.stopImmediatePropagation()"
                class="ml-4 text-red-600 hover:text-red-700"
              >Hapus</button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="py-6 px-6 text-center text-slate-500">Tidak ada data.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="p-4" wire:key="pagination">{{ $items->links() }}</div>
  </div>

  {{-- Modal - Pure Livewire (No Alpine.js) --}}
  @if($showModal)
    {{-- Overlay --}}
    <div wire:click="closeModal" 
         class="fixed inset-0 bg-black/50 z-40 animate-fade-in">
    </div>

    {{-- Modal Container --}}
    <div class="fixed inset-0 flex items-center justify-center z-50 p-4 animate-fade-in"
         wire:click="closeModal">
      
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg border border-slate-200 animate-scale-in" 
           wire:click.stop>
        <div class="px-6 py-4 border-b flex items-start justify-between">
          <div>
            <h3 class="text-lg font-semibold text-slate-900">
              {{ $isEdit ? 'Edit Data Ras' : 'Tambah Ras Baru' }}
            </h3>
            <p class="text-sm text-slate-500 mt-1">
              {{ $isEdit ? 'Ubah informasi ras kambing' : 'Masukkan informasi ras kambing baru' }}
            </p>
          </div>
          <button type="button" 
                  wire:click="closeModal" 
                  class="text-slate-400 hover:text-slate-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>

        <form class="p-6" wire:submit.prevent="save">
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Kode Ras</label>
              <input wire:model="kode_ras" 
                     readonly 
                     class="w-full rounded-xl border border-slate-200 px-4 py-2.5 bg-slate-50 text-slate-600" />
              @error('kode_ras') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Nama Ras</label>
              <input wire:model="nama_ras" 
                     placeholder="Masukkan nama ras" 
                     class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />
              @error('nama_ras') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan</label>
              <textarea wire:model="keterangan" 
                        rows="4" 
                        placeholder="Deskripsi tentang ras ini" 
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 resize-none focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
              @error('keterangan') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
            <button type="button" 
                    wire:click="closeModal" 
                    class="rounded-xl bg-slate-100 hover:bg-slate-200 px-5 py-2.5 text-slate-700 font-medium transition">
              Batal
            </button>

            <button type="submit" 
                    class="rounded-xl bg-emerald-600 text-white px-5 py-2.5 font-medium hover:bg-emerald-700 transition">
              Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  @endif

  {{-- CSS Animations --}}
  <style>
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes scaleIn {
      from { 
        opacity: 0;
        transform: scale(0.95);
      }
      to { 
        opacity: 1;
        transform: scale(1);
      }
    }
    .animate-fade-in {
      animation: fadeIn 0.2s ease-out;
    }
    .animate-scale-in {
      animation: scaleIn 0.2s ease-out;
    }
  </style>
</div>