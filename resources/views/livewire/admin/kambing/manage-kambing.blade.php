<div class="min-h-screen p-6 bg-slate-50">
  <div class="rounded-xl border border-slate-200 bg-white p-6 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-semibold text-slate-900">Data Kambing</h1>
      <p class="text-slate-500">Kelola inventori kambing</p>
    </div>

    <div class="flex items-center gap-3">
      <input
        type="text"
        wire:model.debounce.300ms="search"
        placeholder="Cari kode, ras, atau status..."
        class="w-72 rounded-xl bg-white border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
      />

      <button
        wire:click="openCreateModal"
        class="rounded-xl bg-emerald-600 text-white px-4 py-2 text-sm hover:bg-emerald-700"
      >
        + Tambah Kambing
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
          <th class="text-left py-3 px-6">Kode Kambing</th>
          <th class="text-left py-3 px-6">Ras</th>
          <th class="text-left py-3 px-6">Tanggal Masuk</th>
          <th class="text-left py-3 px-6">Berat</th>
          <th class="text-left py-3 px-6">Harga Beli</th>
          <th class="text-left py-3 px-6">Estimasi Harga Jual</th>
          <th class="text-left py-3 px-6">Jenis Kelamin</th>
          <th class="text-left py-3 px-6">Status</th>
          <th class="text-left py-3 px-6">Aksi</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-100">
        @forelse($items as $item)
          <tr class="hover:bg-emerald-50/30">
            <td class="py-3 px-6 font-medium text-slate-700">{{ $item->kode_kambing }}</td>
            <td class="py-3 px-6">{{ $item->ras->nama_ras ?? '-' }}</td>
            <td class="py-3 px-6">{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') }}</td>
            <td class="py-3 px-6">{{ $item->range_berat }}</td>
            <td class="py-3 px-6">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
            <td class="py-3 px-6">
              @if($item->estimasiHarga)
                Rp {{ number_format($item->estimasiHarga->estimasi_harga, 0, ',', '.') }}
              @else
                -
              @endif
            </td>
            <td class="py-3 px-6">{{ $item->jenis_kelamin }}</td>
            <td class="py-3 px-6">
              @if($item->status === 'Tersedia')
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                  Tersedia
                </span>
              @elseif($item->status === 'Dalam Perawatan')
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                  Dalam Perawatan
                </span>
              @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                  Terjual
                </span>
              @endif
            </td>

            <td class="py-3 px-6 whitespace-nowrap">
              <button
                wire:click="openEditModal({{ $item->id }})"
                class="text-slate-600 hover:text-emerald-700"
              >Edit</button>

              <button
                wire:click="delete({{ $item->id }})"
                onclick="confirm('Hapus data kambing ini?') || event.stopImmediatePropagation()"
                class="ml-4 text-red-600 hover:text-red-700"
              >Hapus</button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="py-6 px-6 text-center text-slate-500">Tidak ada data kambing.</td>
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
      
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl border border-slate-200 animate-scale-in max-h-[90vh] overflow-y-auto" 
           wire:click.stop>
        <div class="px-6 py-4 border-b flex items-start justify-between sticky top-0 bg-white z-10">
          <div>
            <h3 class="text-lg font-semibold text-slate-900">
              {{ $isEdit ? 'Edit Data Kambing' : 'Tambah Kambing Baru' }}
            </h3>
            <p class="text-sm text-slate-500 mt-1">
              {{ $isEdit ? 'Ubah informasi kambing' : 'Masukkan informasi kambing baru' }}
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
          <div class="grid grid-cols-2 gap-4">
            {{-- Kode Kambing --}}
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Kode Kambing</label>
              <input wire:model="kode_kambing" 
                     readonly 
                     class="w-full rounded-xl border border-slate-200 px-4 py-2.5 bg-slate-50 text-slate-600" />
              @error('kode_kambing') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- Tanggal Masuk --}}
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Masuk</label>
              <input wire:model="tanggal_masuk" 
                     type="date"
                     class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />
              @error('tanggal_masuk') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- Ras --}}
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Ras</label>
              <select wire:model="ras_id"
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Pilih Ras</option>
                @foreach($rasList as $ras)
                  <option value="{{ $ras->id }}">{{ $ras->nama_ras }}</option>
                @endforeach
              </select>
              @error('ras_id') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- Jenis Kelamin --}}
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Kelamin</label>
              <select wire:model="jenis_kelamin"
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Jantan">Jantan</option>
                <option value="Betina">Betina</option>
              </select>
              @error('jenis_kelamin') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- Range Berat --}}
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Range Berat</label>
              <select wire:model.live="range_berat_id"
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Pilih Range Berat</option>
                @foreach($estimasiList as $estimasi)
                  <option value="{{ $estimasi->id }}">{{ $estimasi->range_berat }}</option>
                @endforeach
              </select>
              @error('range_berat_id') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- Estimasi Harga Jual (Auto) --}}
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Harga Jual</label>
              <input 
                     value="{{ $estimasi_harga_jual ? 'Rp ' . number_format($estimasi_harga_jual, 0, ',', '.') : '-' }}"
                     readonly 
                     class="w-full rounded-xl border border-slate-200 px-4 py-2.5 bg-slate-50 text-slate-600" />
              <p class="text-xs text-slate-500 mt-1">Otomatis terisi dari range berat</p>
            </div>

            {{-- Harga Beli --}}
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Harga Beli</label>
              <input wire:model.lazy="harga_beli_display" 
                     type="text"
                     placeholder="800.000"
                     class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />
              <p class="text-xs text-slate-500 mt-1">Contoh: 800.000 atau 800000</p>
              @error('harga_beli_display') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            {{-- Status --}}
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
              <select wire:model="status"
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Pilih Status</option>
                <option value="Dalam Perawatan">Dalam Perawatan</option>
                <option value="Tersedia">Tersedia</option>
                <option value="Terjual">Terjual</option>
              </select>
              @error('status') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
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
