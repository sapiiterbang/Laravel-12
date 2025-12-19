<aside class="hidden md:flex w-64 min-h-screen bg-gradient-to-b from-emerald-700 to-slate-800 text-emerald-50 flex-col rounded-r-2xl shadow-lg">
  <div class="h-16 flex items-center px-5 border-b border-white/10">
    <div class="flex items-center gap-3">
      <div class="h-9 w-9 rounded-lg bg-emerald-500 flex items-center justify-center">
        <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15c-4 0-7 4-9 4s-5-4-9-4c0-6 4-10 9-10s9 4 9 10Z"/><path d="M9 10s.9-1 3-1 3 1 3 1"/></svg>
      </div>
      <div class="leading-tight">
        <div class="text-sm font-semibold text-emerald-200">GoatFarm</div>
        <div class="text-xs text-emerald-100/70">Management System</div>
      </div>
    </div>
  </div>

  <nav class="flex-1 px-3 py-4 space-y-1">
    <a href="{{ route('admin.dashboard') }}"
       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'text-emerald-100/80 hover:text-white hover:bg-white/10' }}">
      <svg class="h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M3 12l9-9 9 9"/><path d="M9 21V9h6v12"/>
      </svg>
      <span>Dashboard</span>
    </a>

    <a href="{{ route('admin.manajemen-ras') }}"
       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.manajemen-ras') ? 'bg-emerald-600 text-white' : 'text-emerald-100/80 hover:text-white hover:bg-white/10' }}">
      <svg class="h-5 w-5 {{ request()->routeIs('admin.manajemen-ras') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M3 3h7v7H3z"/><path d="M14 3h7v7h-7z"/><path d="M14 14h7v7h-7z"/><path d="M3 14h7v7H3z"/>
      </svg>
      <span>Manajemen Ras</span>
    </a>

    <a href="{{ route('admin.estimasi-harga') }}"
       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.estimasi-harga') ? 'bg-emerald-600 text-white' : 'text-emerald-100/80 hover:text-white hover:bg-white/10' }}">
      <svg class="h-5 w-5 {{ request()->routeIs('admin.estimasi-harga') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M12 1v22"/><path d="M17 5H9a4 4 0 000 8h6a4 4 0 010 8H6"/>
      </svg>
      <span>Estimasi Harga</span>
    </a>

    <a href="{{ route('admin.data-kambing') }}"
       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.data-kambing') ? 'bg-emerald-600 text-white' : 'text-emerald-100/80 hover:text-white hover:bg-white/10' }}">
      <svg class="h-5 w-5 {{ request()->routeIs('admin.data-kambing') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <ellipse cx="12" cy="12" rx="10" ry="7"/><path d="M2 12h20"/><path d="M12 5v14"/>
      </svg>
      <span>Data Kambing</span>
    </a>

    <a href="{{ route('admin.penjualan') }}"
       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.penjualan') ? 'bg-emerald-600 text-white' : 'text-emerald-100/80 hover:text-white hover:bg-white/10' }}">
      <svg class="h-5 w-5 {{ request()->routeIs('admin.penjualan') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M6 2l3 7h8l3-7"/><path d="M3 11h18"/><path d="M16 11a4 4 0 11-8 0"/>
      </svg>
      <span>Penjualan</span>
    </a>

    <a href="{{ route('admin.users') }}"
       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.users') ? 'bg-emerald-600 text-white' : 'text-emerald-100/80 hover:text-white hover:bg-white/10' }}">
      <svg class="h-5 w-5 {{ request()->routeIs('admin.users') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
      </svg>
      <span>Users</span>
    </a>

    <a href="{{ route('admin.settings') }}"
       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.settings') ? 'bg-emerald-600 text-white' : 'text-emerald-100/80 hover:text-white hover:bg-white/10' }}">
      <svg class="h-5 w-5 {{ request()->routeIs('admin.settings') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M12 1v4"/><path d="M12 19v4"/><path d="M4.22 4.22l2.83 2.83"/>
      </svg>
      <span>Settings</span>
    </a>
  </nav>

  <div class="mt-auto p-4 border-t border-white/10">
    <div class="flex items-center gap-3">
      <div class="h-10 w-10 rounded-full bg-emerald-500 text-white flex items-center justify-center text-sm font-semibold">A</div>
      <div>
        <div class="text-sm font-semibold">Admin Utama</div>
        <div class="text-xs text-emerald-100/70">admin@goatfarm.id</div>
      </div>
    </div>
  </div>
</aside>
