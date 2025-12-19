<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Konfirmasi Pembayaran</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola pembayaran transfer yang menunggu konfirmasi</p>
        </div>
        @if($this->pendingCount > 0)
            <span class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-700 font-medium rounded-xl">
                <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                {{ $this->pendingCount }} Menunggu
            </span>
        @endif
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

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-4">
        <div class="relative flex-1 max-w-md">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari invoice atau pembeli..."
                   class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
        </div>
        <div class="flex gap-2">
            @foreach(['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $value => $label)
                <button wire:click="$set('statusFilter', '{{ $value }}')"
                        class="px-4 py-2 text-sm font-medium rounded-lg transition-all
                               {{ $statusFilter === $value 
                                   ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-200' 
                                   : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-slate-100">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Invoice</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Pembeli</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Bank/E-Wallet</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Nominal</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $payment)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-slate-900">{{ $payment->penjualanHeader->nomor_penjualan }}</div>
                            <div class="text-xs text-slate-500">{{ $payment->created_at->format('d M Y H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-900">{{ $payment->penjualanHeader->nama_pembeli }}</div>
                            <div class="text-xs text-slate-500">{{ $payment->penjualanHeader->nomor_contact }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($payment->paymentMethod)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium
                                             {{ $payment->paymentMethod->type === 'bank' ? 'bg-blue-100 text-blue-700' : 'bg-violet-100 text-violet-700' }}">
                                    {{ $payment->paymentMethod->name }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-slate-900">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                    'confirmed' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                ];
                            @endphp
                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-lg border {{ $statusColors[$payment->status] ?? '' }}">
                                {{ $payment->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <button wire:click="openPreview({{ $payment->id }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium rounded-lg
                                           {{ $payment->isPending() 
                                               ? 'bg-cyan-600 text-white hover:bg-cyan-700' 
                                               : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{ $payment->isPending() ? 'Review' : 'Lihat' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            <svg class="mx-auto h-12 w-12 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            Tidak ada pembayaran transfer
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($payments->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

    {{-- Preview Modal --}}
    @if ($showPreviewModal && $selectedPayment)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
            <div wire:click="closePreview" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-auto">
                <button wire:click="closePreview" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-colors z-10">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="p-8">
                    <h3 class="text-xl font-bold text-slate-900">Detail Pembayaran</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $selectedPayment->penjualanHeader->nomor_penjualan }}</p>

                    <div class="mt-6 grid grid-cols-2 gap-6">
                        {{-- Info Section --}}
                        <div class="space-y-4">
                            <div class="p-4 bg-slate-50 rounded-xl">
                                <p class="text-xs text-slate-500 mb-1">Pembeli</p>
                                <p class="font-semibold text-slate-900">{{ $selectedPayment->penjualanHeader->nama_pembeli }}</p>
                                <p class="text-sm text-slate-600">{{ $selectedPayment->penjualanHeader->nomor_contact }}</p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-xl">
                                <p class="text-xs text-slate-500 mb-1">Bank / E-Wallet</p>
                                <p class="font-semibold text-slate-900">{{ $selectedPayment->paymentMethod->name ?? '-' }}</p>
                                <p class="text-sm text-slate-600">{{ $selectedPayment->paymentMethod->account_number ?? '' }} ({{ $selectedPayment->paymentMethod->account_name ?? '' }})</p>
                            </div>
                            <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-xl">
                                <p class="text-xs text-emerald-600 mb-1">Nominal</p>
                                <p class="text-2xl font-bold text-emerald-700">Rp {{ number_format($selectedPayment->amount, 0, ',', '.') }}</p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-xl">
                                <p class="text-xs text-slate-500 mb-1">Status</p>
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-lg border {{ $statusColors[$selectedPayment->status] ?? '' }}">
                                    {{ $selectedPayment->status_label }}
                                </span>
                                @if($selectedPayment->confirmed_at)
                                    <p class="mt-2 text-xs text-slate-500">
                                        Diproses oleh {{ $selectedPayment->confirmedBy->name ?? 'Unknown' }} 
                                        pada {{ $selectedPayment->confirmed_at->format('d M Y H:i') }}
                                    </p>
                                @endif
                                @if($selectedPayment->notes)
                                    <p class="mt-2 text-sm text-red-600">Catatan: {{ $selectedPayment->notes }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Proof Section --}}
                        <div>
                            <p class="text-sm font-medium text-slate-700 mb-3">Bukti Transfer</p>
                            @if($selectedPayment->proof_path)
                                <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                                    <img src="{{ $selectedPayment->proof_url }}" 
                                         alt="Bukti Transfer" 
                                         class="w-full h-auto max-h-80 object-contain">
                                </div>
                                <a href="{{ $selectedPayment->proof_url }}" target="_blank"
                                   class="mt-2 inline-flex items-center gap-1.5 text-sm text-cyan-600 hover:text-cyan-700">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    Buka gambar baru
                                </a>
                            @else
                                <div class="p-8 bg-slate-100 rounded-xl text-center text-slate-500">
                                    <svg class="mx-auto h-12 w-12 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Tidak ada bukti transfer
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Actions (only for pending) --}}
                    @if($selectedPayment->isPending())
                    <div class="mt-6 pt-6 border-t border-slate-200">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Catatan (jika ditolak)</label>
                            <textarea wire:model="rejectNotes" rows="2" placeholder="Alasan penolakan..."
                                      class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 resize-none"></textarea>
                        </div>
                        <div class="flex gap-3">
                            <button wire:click="rejectPayment"
                                    wire:confirm="Yakin ingin menolak pembayaran ini? Kambing akan dikembalikan ke status Tersedia."
                                    class="flex-1 py-3 border-2 border-red-200 text-red-600 font-medium rounded-xl
                                           hover:bg-red-50 transition-colors flex items-center justify-center gap-2">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Tolak
                            </button>
                            <button wire:click="confirmPayment"
                                    class="flex-1 py-3 bg-emerald-600 text-white font-medium rounded-xl
                                           hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Konfirmasi
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
