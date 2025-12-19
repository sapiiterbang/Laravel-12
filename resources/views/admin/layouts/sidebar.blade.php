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
                <div class="text-sm text-slate-400">Management System</div>
            </div>
        </div>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 px-4 py-6 space-y-2">

        {{-- Dashboard - All Users --}}
        <a href="{{ route('admin.dashboard') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.dashboard')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            <span>Dashboard</span>
        </a>

        @if(auth()->user()?->role === 'admin')
        {{-- Manajemen Ras - Admin Only --}}
        <a href="{{ route('admin.manajemen-ras') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.manajemen-ras')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.manajemen-ras') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
            </svg>
            <span>Manajemen Ras</span>
        </a>

        {{-- Estimasi Harga - Admin Only --}}
        <a href="{{ route('admin.estimasi-harga') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.estimasi-harga')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.estimasi-harga') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
            </svg>
            <span>Estimasi Harga</span>
        </a>

        {{-- Data Kambing - Admin Only --}}
        <a href="{{ route('admin.data-kambing') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.data-kambing')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.data-kambing') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15c-4 0-7 4-9 4s-5-4-9-4c0-6 4-10 9-10s9 4 9 10Z"/>
                <path d="M9 10s.9-1 3-1 3 1 3 1"/>
            </svg>
            <span>Data Kambing</span>
        </a>
        @endif

        {{-- Penjualan - All Users --}}
        <a href="{{ route('admin.penjualan') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.penjualan')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.penjualan') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="21" r="1"/>
                <circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
            </svg>
            <span>Penjualan</span>
        </a>

        @if(auth()->user()?->role === 'admin')
        {{-- Pembayaran - Admin Only --}}
        @php
            $pendingPayments = \App\Models\Payment::where('method', 'transfer')->where('status', 'pending')->count();
        @endphp
        <a href="{{ route('admin.pembayaran') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.pembayaran')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.pembayaran') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            <span class="flex-1">Pembayaran</span>
            @if($pendingPayments > 0)
                <span class="h-5 min-w-[20px] px-1.5 rounded-full bg-amber-500 text-white text-xs font-bold flex items-center justify-center">
                    {{ $pendingPayments }}
                </span>
            @endif
        </a>

        {{-- Laporan - Admin Only --}}
        <a href="{{ route('admin.laporan') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.laporan')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.laporan') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span>Laporan</span>
        </a>

        {{-- Users - Admin Only --}}
        <a href="{{ route('admin.users') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.users')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.users') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                <path d="M16 3.13a4 4 0 010 7.75"/>
            </svg>
            <span>Users</span>
        </a>

        {{-- Settings - Admin Only --}}
        <a href="{{ route('admin.settings') }}"
           class="group flex items-center gap-4 px-4 py-3 rounded-xl text-base font-medium
                  transition-all duration-300 ease-in-out
           {{ request()->routeIs('admin.settings')
               ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg shadow-emerald-600/30'
               : 'text-slate-400 hover:text-white hover:bg-slate-800 hover:translate-x-1' }}">
            <svg class="h-6 w-6 {{ request()->routeIs('admin.settings') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z"/>
            </svg>
            <span>Settings</span>
        </a>
        @endif

    </nav>

    {{-- Footer --}}
    <div class="p-5 border-t border-slate-800">
        <div class="flex items-center gap-3">
            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-emerald-600 to-emerald-700
                        text-white flex items-center justify-center text-base font-bold shadow-lg">
                {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="text-sm font-semibold text-white">{{ auth()->user()?->name ?? 'Guest' }}</div>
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
