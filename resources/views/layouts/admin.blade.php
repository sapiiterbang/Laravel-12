<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <aside class="hidden md:flex fixed inset-y-0 left-0 w-64 bg-slate-900 text-slate-100 flex-col">
            <div class="h-16 flex items-center px-5 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-lg bg-emerald-600 flex items-center justify-center">
                        <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15c-4 0-7 4-9 4s-5-4-9-4c0-6 4-10 9-10s9 4 9 10Z"/><path d="M9 10s.9-1 3-1 3 1 3 1"/></svg>
                    </div>
                    <span class="text-sm font-semibold tracking-wide">GoatFarm</span>
                </div>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-emerald-500 text-white' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    <svg class="h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-emerald-400 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12l9-9 9 9"/><path d="M9 21V9h6v12"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800">
                    <svg class="h-5 w-5 text-emerald-400 group-hover:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h7v7H3z"/><path d="M14 3h7v7h-7z"/><path d="M14 14h7v7h-7z"/><path d="M3 14h7v7H3z"/></svg>
                    <span>Manajemen Ras</span>
                </a>
                <a href="#" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800">
                    <svg class="h-5 w-5 text-emerald-400 group-hover:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="12" rx="10" ry="7"/><path d="M2 12h20"/><path d="M12 5v14"/></svg>
                    <span>Data Kambing</span>
                </a>
                <a href="#" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800">
                    <svg class="h-5 w-5 text-emerald-400 group-hover:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"/><path d="M17 5H9a4 4 0 000 8h6a4 4 0 010 8H6"/></svg>
                    <span>Estimasi Harga</span>
                </a>
                <a href="#" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800">
                    <svg class="h-5 w-5 text-emerald-400 group-hover:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2l3 7h8l3-7"/><path d="M3 11h18"/><path d="M16 11a4 4 0 11-8 0"/></svg>
                    <span>Penjualan</span>
                </a>
            </nav>
            <div class="mt-auto p-4 border-t border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-emerald-600 text-white flex items-center justify-center text-sm font-semibold">AI</div>
                    <div>
                        <div class="text-sm font-semibold">Admin</div>
                        <div class="text-xs text-slate-400">admin@example.com</div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="md:ml-64">
            <header class="sticky top-0 z-20 bg-white shadow-sm">
                <div class="px-4 sm:px-6 lg:px-8 h-16 grid grid-cols-3 items-center">
                    <div class="flex items-center gap-2">
                        <button class="md:hidden inline-flex h-9 w-9 items-center justify-center rounded-md text-slate-600 hover:bg-slate-100">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                        </button>
                    </div>
                    <div class="flex items-center justify-center">
                        <label class="relative w-full max-w-xl">
                            <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                            </span>
                            <input type="text" placeholder="Cari kambing, transaksi..." class="w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />
                        </label>
                    </div>
                    <div class="flex items-center justify-end gap-4">
                        <button class="relative inline-flex h-9 w-9 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100">
                            <span class="absolute -top-0.5 -right-0.5 h-2 w-2 rounded-full bg-emerald-500"></span>
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5"/><path d="M9 20h6"/></svg>
                        </button>
                        <div class="h-9 w-9 rounded-full bg-slate-200 overflow-hidden">
                            <img src="https://api.dicebear.com/7.x/initials/svg?seed=AI" alt="avatar" class="h-full w-full object-cover" />
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-4 sm:px-6 lg:px-8 py-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
