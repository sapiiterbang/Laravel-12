<aside class="hidden md:flex w-72 min-h-screen bg-slate-900 text-slate-100 flex-col shadow-2xl">

    {{-- Header --}}
    <div class="h-20 flex items-center px-6 border-b border-slate-800">
        <div class="flex items-center gap-3">
            <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-700 
                        flex items-center justify-center shadow-lg">
                <svg class="h-7 w-7 text-white" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15c-4 0-7 4-9 4s-5-4-9-4c0-6 4-10 9-10s9 4 9 10Z"/>
                    <path d="M9 10s.9-1 3-1 3 1 3 1"/>
                </svg>
            </div>
            <div class="leading-tight">
                <div class="text-base font-bold text-white">GoatFarm</div>
                <div class="text-sm text-slate-400">Kasir Panel</div>
            </div>
        </div>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 px-4 py-6 space-y-2">

        {{-- Dashboard --}}
        <a href="{{ route('kasir.dashboard') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('kasir.dashboard')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('kasir.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            <span>Dashboard</span>
        </a>

        {{-- Penjualan --}}
        <a href="{{ route('kasir.penjualan') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('kasir.penjualan')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('kasir.penjualan') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="21" r="1"/>
                <circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
            </svg>
            <span>Penjualan</span>
        </a>

        {{-- Data Kambing (Read Only) --}}
        <a href="{{ route('kasir.data-kambing') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('kasir.data-kambing')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('kasir.data-kambing') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15c-4 0-7 4-9 4s-5-4-9-4c0-6 4-10 9-10s9 4 9 10Z"/>
                <path d="M9 10s.9-1 3-1 3 1 3 1"/>
            </svg>
            <span>Data Kambing</span>
        </a>

        {{-- Estimasi Harga (Read Only) --}}
        <a href="{{ route('kasir.estimasi-harga') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('kasir.estimasi-harga')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('kasir.estimasi-harga') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
            </svg>
            <span>Estimasi Harga</span>
        </a>

        {{-- Laporan (Read Only) --}}
        <a href="{{ route('kasir.laporan') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('kasir.laporan')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('kasir.laporan') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span>Laporan Saya</span>
        </a>

    </nav>

    {{-- Footer --}}
    <div class="p-5 border-t border-slate-800">
        <div class="flex items-center gap-3">
            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-emerald-600 to-emerald-700
                        text-white flex items-center justify-center text-base font-bold shadow-lg">
                {{ strtoupper(substr(auth()->user()?->name ?? 'K', 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="text-sm font-semibold text-white">{{ auth()->user()?->name ?? 'Kasir' }}</div>
                <div class="text-xs text-slate-400">{{ auth()->user()?->email ?? '' }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-colors" title="Logout">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

</aside>
