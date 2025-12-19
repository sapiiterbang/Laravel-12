<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Penjualan</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola transaksi penjualan kambing</p>
        </div>
        <button wire:click="openModal"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 
                       text-white font-medium rounded-xl shadow-lg shadow-emerald-200 
                       hover:from-emerald-700 hover:to-emerald-800 hover:shadow-xl
                       transition-all duration-300 transform hover:scale-105">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Transaksi Baru
        </button>
    </div>

    {{-- Flash Messages --}}
    @if (session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center gap-3">
            <svg class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3">
            <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Search --}}
    <div class="relative max-w-md">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari..."
               class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 bg-white
                      focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-slate-100">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">No. Transaksi</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Pembeli</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Pembayaran</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($penjualan as $item)
                    <tr class="hover:bg-slate-50 transition-colors duration-200">
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $item->nomor_penjualan }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $item->tanggal_penjualan->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-900">{{ $item->nama_pembeli }}</div>
                            <div class="text-xs text-slate-500">{{ $item->nomor_contact ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->payment)
                                @if($item->payment->method === 'cash')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-medium rounded-lg">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        Cash
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-cyan-100 text-cyan-700 text-xs font-medium rounded-lg">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                        {{ $item->payment->paymentMethod->name ?? 'Transfer' }}
                                    </span>
                                @endif
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-emerald-600">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'confirmed' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                    'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                ];
                                $statusLabels = [
                                    'confirmed' => 'Lunas',
                                    'pending' => 'Pending',
                                    'rejected' => 'Ditolak',
                                ];
                            @endphp
                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-lg border {{ $statusColors[$item->payment_status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $statusLabels[$item->payment_status] ?? $item->payment_status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if(auth()->user()->role === 'admin')
                            <button wire:click="delete({{ $item->id }})" 
                                    wire:confirm="Yakin ingin menghapus transaksi ini? Status kambing akan dikembalikan ke Tersedia."
                                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                            @else
                            <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                            <svg class="mx-auto h-12 w-12 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Belum ada transaksi penjualan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($penjualan->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $penjualan->links() }}
            </div>
        @endif
    </div>

    {{-- MAIN MODAL: Transaksi Baru --}}
    @if ($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-auto transform transition-all animate-[slideUp_0.3s_ease-out]">
                <button wire:click="closeModal" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-colors z-10">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="p-8">
                    <h3 class="text-xl font-bold text-slate-900">Transaksi Baru</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Langkah {{ $currentStep }}: 
                        @if($currentStep === 1) Data Pembeli
                        @elseif($currentStep === 2) Pilih Kambing
                        @else Pembayaran
                        @endif
                    </p>

                    {{-- Step Indicator (3 steps now) --}}
                    <div class="mt-6 flex items-center justify-center gap-2">
                        @foreach([1, 2, 3] as $step)
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full flex items-center justify-center text-sm font-bold
                                            {{ $currentStep >= $step ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                                    {{ $step }}
                                </div>
                            </div>
                            @if($step < 3)
                                <div class="w-12 h-1 rounded-full {{ $currentStep > $step ? 'bg-emerald-600' : 'bg-slate-200' }}"></div>
                            @endif
                        @endforeach
                    </div>

                    {{-- Step 1: Data Pembeli --}}
                    @if ($currentStep === 1)
                    <div class="mt-8 space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Pembeli <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="nama_pembeli" placeholder="Masukkan nama pembeli"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all
                                          @error('nama_pembeli') border-red-300 @enderror">
                            @error('nama_pembeli')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Kontak <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="nomor_contact" placeholder="Contoh: 08123456789"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all
                                          @error('nomor_contact') border-red-300 @enderror">
                            @error('nomor_contact')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Alamat</label>
                            <textarea wire:model="alamat_pembeli" rows="3" placeholder="Masukkan alamat pembeli"
                                      class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all resize-none"></textarea>
                        </div>

                        <div class="pt-4">
                            <button wire:click="nextStep"
                                    class="w-full py-3 bg-emerald-600 text-white font-medium rounded-xl
                                           hover:bg-emerald-700 transition-colors focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                Lanjutkan
                            </button>
                        </div>
                    </div>
                    @endif

                    {{-- Step 2: Pilih Kambing --}}
                    @if ($currentStep === 2)
                    <div class="mt-8">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-sm font-medium text-slate-700">Kambing Terpilih ({{ count($selectedKambing) }})</p>
                            <button wire:click="openKambingModal"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg
                                           hover:bg-emerald-700 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah
                            </button>
                        </div>

                        <div class="space-y-3 max-h-48 overflow-y-auto">
                            @forelse ($selectedKambing as $index => $kambing)
                                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $kambing['kode_kambing'] }}</p>
                                        <p class="text-sm text-slate-500">{{ $kambing['ras'] }} • {{ $kambing['range_berat'] }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-semibold text-slate-900">Rp {{ number_format($kambing['harga_jual'], 0, ',', '.') }}</span>
                                        <button wire:click="removeKambing({{ $index }})" class="text-red-500 hover:text-red-700 transition-colors">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <p class="text-sm text-slate-500">Belum ada kambing dipilih</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-4 p-4 bg-emerald-50 rounded-xl border border-emerald-100 flex items-center justify-between">
                            <span class="font-medium text-slate-700">Total</span>
                            <span class="text-xl font-bold text-emerald-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <div class="mt-6 flex gap-3">
                            <button wire:click="prevStep"
                                    class="flex-1 py-3 border border-slate-200 text-slate-700 font-medium rounded-xl
                                           hover:bg-slate-50 transition-colors">
                                Kembali
                            </button>
                            <button wire:click="nextStep"
                                    class="flex-1 py-3 bg-emerald-600 text-white font-medium rounded-xl
                                           hover:bg-emerald-700 transition-colors
                                           disabled:opacity-50 disabled:cursor-not-allowed"
                                    @if(empty($selectedKambing)) disabled @endif>
                                Lanjutkan
                            </button>
                        </div>
                    </div>
                    @endif

                    {{-- Step 3: Pembayaran --}}
                    @if ($currentStep === 3)
                    <div class="mt-8 space-y-5">
                        {{-- Payment Method Selection --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-3">Metode Pembayaran</label>
                            <div class="grid grid-cols-2 gap-3">
                                <button wire:click="$set('metode_pembayaran', 'cash')" type="button"
                                        class="p-4 rounded-xl border-2 text-left transition-all
                                               {{ $metode_pembayaran === 'cash' ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200 hover:border-slate-300' }}">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg {{ $metode_pembayaran === 'cash' ? 'bg-emerald-100' : 'bg-slate-100' }} flex items-center justify-center">
                                            <svg class="h-5 w-5 {{ $metode_pembayaran === 'cash' ? 'text-emerald-600' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold {{ $metode_pembayaran === 'cash' ? 'text-emerald-700' : 'text-slate-700' }}">Cash</p>
                                            <p class="text-xs text-slate-500">Bayar tunai</p>
                                        </div>
                                    </div>
                                </button>
                                <button wire:click="$set('metode_pembayaran', 'transfer')" type="button"
                                        class="p-4 rounded-xl border-2 text-left transition-all
                                               {{ $metode_pembayaran === 'transfer' ? 'border-cyan-500 bg-cyan-50' : 'border-slate-200 hover:border-slate-300' }}">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg {{ $metode_pembayaran === 'transfer' ? 'bg-cyan-100' : 'bg-slate-100' }} flex items-center justify-center">
                                            <svg class="h-5 w-5 {{ $metode_pembayaran === 'transfer' ? 'text-cyan-600' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold {{ $metode_pembayaran === 'transfer' ? 'text-cyan-700' : 'text-slate-700' }}">Transfer</p>
                                            <p class="text-xs text-slate-500">Bank / E-Wallet</p>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>

                        {{-- Transfer Details (shown only if transfer selected) --}}
                        @if ($metode_pembayaran === 'transfer')
                        <div class="space-y-4 p-4 bg-cyan-50 rounded-xl border border-cyan-100">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Pilih Bank / E-Wallet <span class="text-red-500">*</span></label>
                                <select wire:model="payment_method_id"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500
                                               @error('payment_method_id') border-red-300 @enderror">
                                    <option value="">-- Pilih --</option>
                                    <optgroup label="Bank">
                                        @foreach($paymentMethods->where('type', 'bank') as $pm)
                                            <option value="{{ $pm->id }}">{{ $pm->name }} - {{ $pm->account_number }} ({{ $pm->account_name }})</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="E-Wallet">
                                        @foreach($paymentMethods->where('type', 'ewallet') as $pm)
                                            <option value="{{ $pm->id }}">{{ $pm->name }} - {{ $pm->account_number }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                                @error('payment_method_id')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Upload Bukti Transfer <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="file" wire:model="bukti_transfer" accept="image/*"
                                           class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500
                                                  @error('bukti_transfer') border-red-300 @enderror">
                                    <div wire:loading wire:target="bukti_transfer" class="absolute inset-0 bg-white/80 flex items-center justify-center rounded-xl">
                                        <svg class="animate-spin h-5 w-5 text-cyan-600" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Format: JPG, PNG, WEBP. Maksimal 3MB</p>
                                @error('bukti_transfer')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                                @if ($bukti_transfer)
                                    <div class="mt-2">
                                        <img src="{{ $bukti_transfer->temporaryUrl() }}" class="h-24 w-auto rounded-lg border border-slate-200">
                                    </div>
                                @endif
                            </div>

                            <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg">
                                <p class="text-xs text-amber-700 flex items-start gap-2">
                                    <svg class="h-4 w-4 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Transaksi akan menunggu konfirmasi admin sebelum diproses.
                                </p>
                            </div>
                        </div>
                        @endif

                        {{-- Total Summary --}}
                        <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-100 flex items-center justify-between">
                            <span class="font-medium text-slate-700">Total Bayar</span>
                            <span class="text-xl font-bold text-emerald-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex gap-3">
                            <button wire:click="prevStep"
                                    class="flex-1 py-3 border border-slate-200 text-slate-700 font-medium rounded-xl
                                           hover:bg-slate-50 transition-colors">
                                Kembali
                            </button>
                            <button wire:click="save"
                                    wire:loading.attr="disabled"
                                    class="flex-1 py-3 bg-emerald-600 text-white font-medium rounded-xl
                                           hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2
                                           disabled:opacity-50 disabled:cursor-not-allowed">
                                <span wire:loading.remove wire:target="save">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <svg wire:loading wire:target="save" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Selesaikan
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- SUB-MODAL: Pilih Kambing --}}
    @if ($showKambingModal)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeKambingModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md mx-auto transform transition-all animate-[slideUp_0.3s_ease-out]">
                <button wire:click="closeKambingModal" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-colors z-10">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-900">Pilih Kambing</h3>
                    <p class="mt-1 text-sm text-slate-500">Pilih kambing yang akan dijual</p>

                    <div class="mt-6 space-y-3 max-h-80 overflow-y-auto">
                        @forelse ($kambingTersedia as $kambing)
                            @php
                                $isSelected = collect($selectedKambing)->contains('id', $kambing->id);
                            @endphp
                            <div class="flex items-center justify-between p-4 border border-slate-100 rounded-xl hover:border-emerald-200 hover:bg-emerald-50/30 transition-all
                                        {{ $isSelected ? 'bg-emerald-50 border-emerald-200' : '' }}">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $kambing->kode_kambing }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ $kambing->ras?->nama_ras ?? '-' }} • 
                                        {{ $kambing->estimasiHarga?->range_berat ?? '-' }} • 
                                        {{ $kambing->jenis_kelamin }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-semibold text-slate-900">Rp {{ number_format($kambing->estimasiHarga?->estimasi_harga ?? 0, 0, ',', '.') }}</span>
                                    @if ($isSelected)
                                        <span class="px-3 py-1.5 bg-emerald-100 text-emerald-700 text-xs font-medium rounded-lg">Terpilih</span>
                                    @else
                                        <button wire:click="addKambing({{ $kambing->id }})"
                                                class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-medium rounded-lg
                                                       hover:bg-emerald-700 transition-colors">
                                            Pilih
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-sm text-slate-500">Tidak ada kambing tersedia</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <style>
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</div>
