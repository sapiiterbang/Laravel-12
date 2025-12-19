<div class="space-y-6">
    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Pengaturan</h1>
        <p class="text-sm text-slate-500">Kelola pengaturan sistem aplikasi</p>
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

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- General Settings --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-5 flex items-center gap-2">
                <div class="h-10 w-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <span>Pengaturan Umum</span>
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Nama Peternakan</label>
                    <input type="text" wire:model="nama_peternakan" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Alamat</label>
                    <textarea wire:model="alamat" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Nomor Telepon</label>
                    <input type="text" wire:model="telepon" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <button wire:click="saveGeneral" class="w-full py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-medium rounded-xl hover:from-emerald-600 hover:to-emerald-700 transition-all shadow-lg shadow-emerald-200">
                    Simpan Pengaturan
                </button>
            </div>
        </div>

        {{-- Notifications --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-5 flex items-center gap-2">
                <div class="h-10 w-10 rounded-xl bg-cyan-100 flex items-center justify-center">
                    <svg class="h-5 w-5 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <span>Notifikasi</span>
            </h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 rounded-xl border border-slate-200 hover:border-cyan-200 hover:bg-cyan-50/50 transition-colors">
                    <div>
                        <p class="text-slate-700 font-medium">Email Notifikasi</p>
                        <p class="text-sm text-slate-500">Kirim notifikasi via email</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="email_notifikasi" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:ring-4 peer-focus:ring-cyan-200 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all after:shadow-sm peer-checked:bg-cyan-500"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between p-4 rounded-xl border border-slate-200 hover:border-cyan-200 hover:bg-cyan-50/50 transition-colors">
                    <div>
                        <p class="text-slate-700 font-medium">Notifikasi Stok Rendah</p>
                        <p class="text-sm text-slate-500">Peringatan saat stok menipis</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="notif_stok_rendah" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:ring-4 peer-focus:ring-cyan-200 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all after:shadow-sm peer-checked:bg-cyan-500"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between p-4 rounded-xl border border-slate-200 hover:border-cyan-200 hover:bg-cyan-50/50 transition-colors">
                    <div>
                        <p class="text-slate-700 font-medium">Notifikasi Transaksi Baru</p>
                        <p class="text-sm text-slate-500">Notifikasi saat ada penjualan</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="notif_transaksi_baru" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:ring-4 peer-focus:ring-cyan-200 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all after:shadow-sm peer-checked:bg-cyan-500"></div>
                    </label>
                </div>
                <button wire:click="saveNotifications" class="w-full py-3 bg-gradient-to-r from-cyan-500 to-cyan-600 text-white font-medium rounded-xl hover:from-cyan-600 hover:to-cyan-700 transition-all shadow-lg shadow-cyan-200">
                    Simpan Notifikasi
                </button>
            </div>
        </div>

        {{-- Security --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-5 flex items-center gap-2">
                <div class="h-10 w-10 rounded-xl bg-amber-100 flex items-center justify-center">
                    <svg class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <span>Keamanan</span>
            </h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 rounded-xl border border-slate-200 hover:border-amber-200 hover:bg-amber-50/50 transition-colors">
                    <div>
                        <p class="text-slate-700 font-medium">Two Factor Authentication</p>
                        <p class="text-sm text-slate-500">Keamanan 2 langkah</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="two_factor_auth" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:ring-4 peer-focus:ring-amber-200 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all after:shadow-sm peer-checked:bg-amber-500"></div>
                    </label>
                </div>
                <div class="p-4 rounded-xl border border-slate-200">
                    <label class="block text-sm font-medium text-slate-600 mb-2">Session Timeout (menit)</label>
                    <input type="number" wire:model="session_timeout" min="5" max="1440" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                </div>
                <button wire:click="saveSecurity" class="w-full py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white font-medium rounded-xl hover:from-amber-600 hover:to-amber-700 transition-all shadow-lg shadow-amber-200">
                    Simpan Keamanan
                </button>
            </div>
        </div>

        {{-- Backup & Restore --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-5 flex items-center gap-2">
                <div class="h-10 w-10 rounded-xl bg-violet-100 flex items-center justify-center">
                    <svg class="h-5 w-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                </div>
                <span>Data & Backup</span>
            </h3>
            <div class="space-y-4">
                <button wire:click="createBackup" class="w-full py-3 bg-gradient-to-r from-violet-500 to-violet-600 text-white font-medium rounded-xl hover:from-violet-600 hover:to-violet-700 transition-all shadow-lg shadow-violet-200 flex items-center justify-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    Buat Backup Sekarang
                </button>

                <div class="border border-slate-200 rounded-xl p-4">
                    <p class="text-sm font-medium text-slate-600 mb-3 flex items-center gap-2">
                        <svg class="h-4 w-4 text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"/>
                        </svg>
                        File Backup Tersedia
                    </p>
                    <div class="space-y-2 max-h-48 overflow-y-auto">
                        @forelse ($backupFiles as $file)
                            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100 hover:border-violet-200 hover:bg-violet-50/50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-lg {{ $file['valid'] ? 'bg-emerald-100' : 'bg-red-100' }} flex items-center justify-center">
                                        @if($file['valid'])
                                            <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        @else
                                            <svg class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-700">{{ $file['name'] }}</p>
                                        <p class="text-xs text-slate-500">{{ $file['size'] }} • {{ $file['date'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button wire:click="downloadBackup('{{ $file['name'] }}')"
                                            class="p-2 text-violet-500 hover:bg-violet-100 rounded-lg transition-colors" title="Download">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </button>
                                    <button wire:click="deleteBackup('{{ $file['name'] }}')" wire:confirm="Yakin ingin menghapus backup ini?"
                                            class="p-2 text-red-500 hover:bg-red-100 rounded-lg transition-colors" title="Hapus">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center py-6 text-slate-400">
                                <svg class="h-10 w-10 mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-sm">Belum ada file backup</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
